<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Management\ManagementUserPreference;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\System\User;
use App\Support\StaffRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementOrderController extends Controller
{
    protected const PER_PAGE = 25;

    protected const PAYMENT_LABELS = ['cod' => 'Cash on Delivery', 'card' => 'Card', 'apple' => 'Apple Pay'];

    protected const DELIVERY_LABELS = ['delivery' => 'Delivery', 'pickup' => 'Pickup'];

    protected const PAYMENT_METHODS = ['cod', 'card', 'apple'];

    protected const DELIVERY_TYPES = ['delivery', 'pickup'];

    protected const DASHBOARD_CHARTS = [
        'trend', 'weekday', 'hour', 'status', 'payment', 'delivery', 'category_revenue',
    ];

    protected const CHART_DEFINITIONS = [
        'trend' => ['title' => 'Orders & Revenue Over Time', 'filters' => ['period'], 'types' => ['line', 'vbar']],
        'weekday' => ['title' => 'Orders by Weekday', 'filters' => ['period'], 'types' => ['vbar', 'line', 'hbar']],
        'hour' => ['title' => 'Orders by Hour', 'filters' => ['period'], 'types' => ['vbar', 'line']],
        'status' => ['title' => 'Orders by Status', 'filters' => ['period'], 'types' => ['doughnut', 'vbar', 'hbar']],
        'revenue_status' => ['title' => 'Revenue by Status', 'filters' => ['period'], 'types' => ['hbar', 'vbar', 'doughnut']],
        'value' => ['title' => 'Order Value Distribution', 'filters' => ['period'], 'types' => ['hbar', 'vbar']],
        'payment' => ['title' => 'Orders by Payment Method', 'filters' => ['period'], 'types' => ['doughnut', 'hbar', 'vbar']],
        'delivery' => ['title' => 'Orders by Delivery Type', 'filters' => ['period'], 'types' => ['doughnut', 'hbar', 'vbar']],
        'category_orders' => ['title' => 'Orders by Item Category', 'filters' => ['period'], 'types' => ['doughnut', 'hbar', 'vbar']],
        'category_revenue' => ['title' => 'Revenue by Item Category', 'filters' => ['period'], 'types' => ['hbar', 'vbar', 'doughnut']],
        'top_products_qty' => ['title' => 'Top Products by Units Sold', 'filters' => ['period', 'category'], 'types' => ['hbar', 'vbar']],
        'top_products_rev' => ['title' => 'Top Products by Revenue', 'filters' => ['period', 'category'], 'types' => ['hbar', 'vbar']],
    ];

    public function index(Request $request)
    {
        $filters = $this->filtersFromRequest($request);
        $orders = $this->ordersQuery($filters)
            ->with('user')
            ->withCount('items')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $statuses = OrderStatus::orderBy('sort_order')->get();
        $statusCounts = Order::query()
            ->selectRaw('status_code, COUNT(*) AS total')
            ->groupBy('status_code')
            ->pluck('total', 'status_code')
            ->all();
        $totalOrders = Order::count();

        return view('management.orders.index', compact('orders', 'filters', 'statuses', 'statusCounts', 'totalOrders'));
    }

    public function loadRows(Request $request)
    {
        $filters = $this->filtersFromRequest($request);
        $page = max(1, (int) $request->input('page', 1));

        $orders = $this->ordersQuery($filters)
            ->with('user')
            ->withCount('items')
            ->paginate(self::PER_PAGE, ['*'], 'page', $page);

        $html = view('management.orders.rows', [
            'orders' => $orders,
            'paymentLabels' => self::PAYMENT_LABELS,
        ])->render();

        return response()->json([
            'html' => $html,
            'hasMore' => $orders->hasMorePages(),
            'nextPage' => $orders->currentPage() + 1,
        ]);
    }

    public function show(int $id)
    {
        $order = Order::with('user', 'items')->findOrFail($id);
        $statuses = OrderStatus::orderBy('sort_order')->get();

        return view('management.orders.show', compact('order', 'statuses'));
    }

    public function summary(Request $request)
    {
        $filters = $this->filtersFromRequest($request);
        $tab = in_array($request->input('view'), ['summary', 'charts'], true) ? $request->input('view') : 'summary';

        // ---- Summary tab data (global filters) ----
        $query = $this->ordersQuery($filters);

        $kpis = (clone $query)->reorder()->selectRaw(
            'COUNT(*) AS total_orders,
             COALESCE(SUM(total), 0) AS revenue,
             COALESCE(SUM(subtotal), 0) AS subtotal,
             COALESCE(SUM(shipping), 0) AS shipping,
             COALESCE(SUM(discount), 0) AS discount'
        )->first();

        $itemsSold = (clone $query)->reorder()
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->sum('order_items.qty');

        $aov = $kpis->total_orders > 0 ? round($kpis->revenue / $kpis->total_orders, 2) : 0.0;

        $statusDist = (clone $query)->reorder()->selectRaw('status_code, COUNT(*) AS cnt, COALESCE(SUM(total), 0) AS revenue')
            ->groupBy('status_code')->orderByDesc('cnt')->get();

        $paymentDist = (clone $query)->reorder()->selectRaw('payment_method, COUNT(*) AS cnt')
            ->groupBy('payment_method')->orderByDesc('cnt')->get();

        $deliveryDist = (clone $query)->reorder()->selectRaw('delivery_type, COUNT(*) AS cnt')
            ->groupBy('delivery_type')->orderByDesc('cnt')->get();

        $orders = (clone $query)->with('user')->withCount('items')
            ->paginate(self::PER_PAGE)->withQueryString();

        // ---- Charts tab data (per-chart filters) ----
        $chartFilters = $this->parseChartFilters($request);
        $savedTypes = $this->chartTypePreferences();
        foreach (self::CHART_DEFINITIONS as $id => $def) {
            if (!$request->filled($id . '_type')) {
                $chartFilters[$id]['type'] = $this->validateChartType($id, $savedTypes[$id] ?? '');
            }
        }
        $categories = $this->categoryList();
        $charts = $this->buildCharts($chartFilters);
        $filterOptions = $this->filterOptions($categories);

        $statuses = OrderStatus::orderBy('sort_order')->get();
        $paymentLabels = self::PAYMENT_LABELS;
        $deliveryLabels = self::DELIVERY_LABELS;

        return view('management.orders.summary', compact(
            'filters', 'tab', 'kpis', 'itemsSold', 'aov',
            'statusDist', 'paymentDist', 'deliveryDist', 'orders',
            'statuses', 'paymentLabels', 'deliveryLabels',
            'charts', 'chartFilters', 'filterOptions', 'categories',
        ));
    }

    public function chart(Request $request)
    {
        $chartId = (string) $request->input('id');
        if (!array_key_exists($chartId, self::CHART_DEFINITIONS)) {
            abort(404);
        }

        $chartFilters = $this->parseChartFilters($request);
        $charts = $this->buildCharts($chartFilters);

        if ($request->filled($chartId . '_type')) {
            $this->saveChartTypePreference($chartId, $chartFilters[$chartId]['type']);
        }

        return response()->json(['chart' => $charts[$chartId] ?? null]);
    }

    public function dashboardData(Request $request): array
    {
        // ---- KPIs (all-time snapshot) ----
        $kpi = Order::query()->selectRaw(
            'COUNT(*) AS total_orders,
             COALESCE(SUM(total), 0) AS revenue,
             COALESCE(SUM(subtotal), 0) AS subtotal,
             COALESCE(SUM(shipping), 0) AS shipping,
             COALESCE(SUM(discount), 0) AS discount'
        )->first();

        $aov = $kpi->total_orders > 0 ? round((float) $kpi->revenue / $kpi->total_orders, 2) : 0.0;

        $totalCustomers = User::count();

        $firstOrderAt = Order::min('created_at');
        $daysSpan = $firstOrderAt
            ? max(1, (int) Carbon::parse($firstOrderAt)->startOfDay()->diffInDays(now()->startOfDay()) + 1)
            : 0;
        $dailyAvgIncome = $daysSpan > 0 ? round((float) $kpi->revenue / $daysSpan, 2) : 0.0;

        $kpis = [
            'total_orders' => (int) $kpi->total_orders,
            'revenue' => round((float) $kpi->revenue, 2),
            'aov' => $aov,
            'total_customers' => $totalCustomers,
            'daily_avg_income' => $dailyAvgIncome,
            'days_span' => $daysSpan,
        ];

        // ---- Charts (dashboard subset, per-chart filters + saved types) ----
        $chartFilters = $this->parseChartFilters($request);
        $savedTypes = $this->chartTypePreferences();
        foreach (self::CHART_DEFINITIONS as $id => $def) {
            if (!$request->filled($id . '_type')) {
                $chartFilters[$id]['type'] = $this->validateChartType($id, $savedTypes[$id] ?? '');
            }
        }

        $charts = $this->buildCharts($chartFilters);
        $charts = array_intersect_key($charts, array_flip(self::DASHBOARD_CHARTS));
        $chartFilters = array_intersect_key($chartFilters, $charts);

        $categories = $this->categoryList();
        $filterOptions = $this->filterOptions($categories);

        return [
            'kpis' => $kpis,
            'charts' => $charts,
            'chartFilters' => $chartFilters,
            'filterOptions' => $filterOptions,
        ];
    }

    public function dashboardChart(Request $request)
    {
        $chartId = (string) $request->input('id');
        if (!in_array($chartId, self::DASHBOARD_CHARTS, true)) {
            abort(404);
        }

        $chartFilters = $this->parseChartFilters($request);
        $charts = $this->buildCharts($chartFilters);

        if ($request->filled($chartId . '_type')) {
            $this->saveChartTypePreference($chartId, $chartFilters[$chartId]['type']);
        }

        return response()->json(['chart' => $charts[$chartId] ?? null]);
    }

    protected function chartTypePreferences(): array
    {
        $user = Auth::guard('management')->user();
        if (!$user) {
            return [];
        }

        $pref = ManagementUserPreference::where('user_id', $user->id)->first();

        return $pref ? ($pref->preferences['chart_types'] ?? []) : [];
    }

    protected function saveChartTypePreference(string $chartId, string $type): void
    {
        $user = Auth::guard('management')->user();
        if (!$user) {
            return;
        }

        $pref = ManagementUserPreference::firstOrNew(['user_id' => $user->id]);
        $preferences = $pref->preferences ?? [];
        $chartTypes = $preferences['chart_types'] ?? [];
        $chartTypes[$chartId] = $type;
        $preferences['chart_types'] = $chartTypes;
        $pref->preferences = $preferences;
        $pref->save();
    }

    protected function parseChartFilters(Request $request): array
    {
        $out = [];
        foreach (self::CHART_DEFINITIONS as $id => $def) {
            $out[$id] = [];
            foreach ($def['filters'] as $field) {
                $out[$id][$field] = $this->validateChartFilter($field, (string) $request->input($id . '_' . $field));
            }
            $out[$id]['type'] = $this->validateChartType($id, (string) $request->input($id . '_type'));
        }
        return $out;
    }

    protected function validateChartType(string $id, string $value): string
    {
        $allowed = self::CHART_DEFINITIONS[$id]['types'] ?? [];
        if ($value !== '' && in_array($value, $allowed, true)) {
            return $value;
        }

        return $allowed[0] ?? 'vbar';
    }

    protected function validateChartFilter(string $field, string $value): string
    {
        if ($value === '') {
            return '';
        }

        switch ($field) {
            case 'status':
                return OrderStatus::where('code', $value)->exists() ? $value : '';
            case 'payment':
                return in_array($value, self::PAYMENT_METHODS, true) ? $value : '';
            case 'delivery':
                return in_array($value, self::DELIVERY_TYPES, true) ? $value : '';
            case 'period':
                return in_array($value, ['today', '7d', '30d', '90d'], true) ? $value : '';
            case 'category':
                return $this->categoryExists($value) ? $value : '';
        }

        return '';
    }

    protected function categoryExists(string $code): bool
    {
        return Item::where('ecommerce_category_code', $code)->exists();
    }

    protected function categoryList(): array
    {
        return Item::whereNotNull('ecommerce_category_code')
            ->where('ecommerce_category_code', '!=', '')
            ->selectRaw('ecommerce_category_code AS code, MAX(ecommerce_category_name) AS name')
            ->groupBy('ecommerce_category_code')
            ->orderBy('name')
            ->pluck('name', 'code')
            ->all();
    }

    protected function filterOptions(array $categories): array
    {
        $statuses = OrderStatus::orderBy('sort_order')->get();

        return [
            'status' => $statuses->pluck('label_en', 'code')->all(),
            'payment' => self::PAYMENT_LABELS,
            'delivery' => self::DELIVERY_LABELS,
            'period' => ['today' => 'Today', '7d' => 'Last 7 days', '30d' => 'Last 30 days', '90d' => 'Last 90 days'],
            'category' => $categories,
        ];
    }

    protected function chartQuery(array $filters)
    {
        $query = Order::query();

        if (!empty($filters['status'])) {
            $query->where('status_code', $filters['status']);
        }
        if (!empty($filters['payment'])) {
            $query->where('payment_method', $filters['payment']);
        }
        if (!empty($filters['delivery'])) {
            $query->where('delivery_type', $filters['delivery']);
        }
        if (!empty($filters['period'])) {
            $query->where('orders.created_at', '>=', $this->periodStart($filters['period']));
        }

        return $query;
    }

    protected function periodStart(string $period): Carbon
    {
        switch ($period) {
            case 'today':
                return now()->startOfDay();
            case '7d':
                return now()->subDays(7);
            case '30d':
                return now()->subDays(30);
            case '90d':
                return now()->subDays(90);
        }

        return now()->subYears(10);
    }

    protected function categoryBaseQuery(array $filters)
    {
        return $this->chartQuery($filters)
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('items', 'items.barcode_no', '=', 'order_items.barcode');
    }

    protected function buildCharts(array $chartFilters): array
    {
        $charts = [];
        $statuses = OrderStatus::orderBy('sort_order')->get();
        $statusCodes = $statuses->pluck('code')->all();

        // 1. Trend — line, dual axis (orders + revenue)
        $rows = $this->chartQuery($chartFilters['trend'])->reorder()
            ->selectRaw('DATE(created_at) AS d, COUNT(*) AS cnt, COALESCE(SUM(total), 0) AS revenue')
            ->groupBy('d')->orderBy('d')->get();
        $trend = $this->buildTrend($rows);
        $charts['trend'] = [
            'title' => 'Orders & Revenue Over Time',
            'subtitle' => ucfirst($trend['mode']) . ' trend, dual axis',
            'filters' => self::CHART_DEFINITIONS['trend']['filters'],
            'types' => self::CHART_DEFINITIONS['trend']['types'],
            'kind' => $chartFilters['trend']['type'],
            'labels' => $trend['labels'],
            'datasets' => [
                ['label' => 'Orders', 'values' => $trend['orders']],
                ['label' => 'Revenue (SAR)', 'values' => $trend['revenue'], 'sar' => true, 'axis' => 'right'],
            ],
            'has_data' => array_sum($trend['orders']) > 0,
        ];

        // 2. Weekday — vertical bars
        $rows = $this->chartQuery($chartFilters['weekday'])->reorder()
            ->selectRaw('DAYOFWEEK(created_at) AS dow, COUNT(*) AS cnt')
            ->groupBy('dow')->get();
        $weekday = $this->buildWeekdayChart($rows);
        $charts['weekday'] = [
            'title' => 'Orders by Weekday',
            'subtitle' => 'Monday to Sunday',
            'filters' => self::CHART_DEFINITIONS['weekday']['filters'],
            'types' => self::CHART_DEFINITIONS['weekday']['types'],
            'kind' => $chartFilters['weekday']['type'],
            'labels' => $weekday['labels'],
            'datasets' => [['label' => 'Orders', 'values' => $weekday['counts']]],
            'has_data' => array_sum($weekday['counts']) > 0,
        ];

        // 3. Hour — vertical bars
        $rows = $this->chartQuery($chartFilters['hour'])->reorder()
            ->selectRaw('HOUR(created_at) AS hr, COUNT(*) AS cnt')
            ->groupBy('hr')->get();
        $hour = $this->buildHourChart($rows);
        $charts['hour'] = [
            'title' => 'Orders by Hour',
            'subtitle' => 'Peak order times (24h)',
            'filters' => self::CHART_DEFINITIONS['hour']['filters'],
            'types' => self::CHART_DEFINITIONS['hour']['types'],
            'kind' => $chartFilters['hour']['type'],
            'labels' => $hour['labels'],
            'datasets' => [['label' => 'Orders', 'values' => $hour['counts']]],
            'has_data' => array_sum($hour['counts']) > 0,
        ];

        // 4. Status — doughnut
        $rows = $this->chartQuery($chartFilters['status'])->reorder()
            ->selectRaw('status_code, COUNT(*) AS cnt')
            ->groupBy('status_code')->get();
        $counts = $rows->pluck('cnt', 'status_code')->all();
        $labels = [];
        $vals = [];
        foreach ($statusCodes as $code) {
            if (isset($counts[$code]) && (int) $counts[$code] > 0) {
                $labels[] = OrderStatus::labelFor($code);
                $vals[] = (int) $counts[$code];
            }
        }
        $charts['status'] = [
            'title' => 'Orders by Status',
            'subtitle' => 'Share of orders in scope',
            'filters' => self::CHART_DEFINITIONS['status']['filters'],
            'types' => self::CHART_DEFINITIONS['status']['types'],
            'kind' => $chartFilters['status']['type'],
            'labels' => $labels,
            'datasets' => [['label' => 'Orders', 'values' => $vals]],
            'has_data' => array_sum($vals) > 0,
        ];

        // 5. Revenue by status — horizontal bars
        $rows = $this->chartQuery($chartFilters['revenue_status'])->reorder()
            ->selectRaw('status_code, COALESCE(SUM(total), 0) AS revenue')
            ->groupBy('status_code')->get();
        $counts = $rows->pluck('revenue', 'status_code')->all();
        $labels = [];
        $vals = [];
        foreach ($statusCodes as $code) {
            if (isset($counts[$code]) && (float) $counts[$code] > 0) {
                $labels[] = OrderStatus::labelFor($code);
                $vals[] = round((float) $counts[$code], 2);
            }
        }
        $charts['revenue_status'] = [
            'title' => 'Revenue by Status',
            'subtitle' => 'SAR per order status',
            'filters' => self::CHART_DEFINITIONS['revenue_status']['filters'],
            'types' => self::CHART_DEFINITIONS['revenue_status']['types'],
            'kind' => $chartFilters['revenue_status']['type'],
            'labels' => $labels,
            'datasets' => [['label' => 'Revenue (SAR)', 'values' => $vals, 'sar' => true]],
            'has_data' => array_sum($vals) > 0,
        ];

        // 6. Order value distribution — horizontal bars
        $rows = $this->chartQuery($chartFilters['value'])->reorder()
            ->selectRaw(
                "CASE
                    WHEN total < 50 THEN '0-49'
                    WHEN total < 100 THEN '50-99'
                    WHEN total < 200 THEN '100-199'
                    WHEN total < 500 THEN '200-499'
                    WHEN total < 1000 THEN '500-999'
                    ELSE '1000+'
                 END AS bucket, COUNT(*) AS cnt"
            )->groupBy('bucket')->get();
        $value = $this->buildValueChart($rows);
        $charts['value'] = [
            'title' => 'Order Value Distribution',
            'subtitle' => 'Order totals by value band (SAR)',
            'filters' => self::CHART_DEFINITIONS['value']['filters'],
            'types' => self::CHART_DEFINITIONS['value']['types'],
            'kind' => $chartFilters['value']['type'],
            'labels' => $value['labels'],
            'datasets' => [['label' => 'Orders', 'values' => $value['counts']]],
            'has_data' => array_sum($value['counts']) > 0,
        ];

        // 7. Payment method — doughnut
        $rows = $this->chartQuery($chartFilters['payment'])->reorder()
            ->selectRaw('payment_method, COUNT(*) AS cnt')
            ->groupBy('payment_method')->get();
        $counts = $rows->pluck('cnt', 'payment_method')->all();
        $labels = [];
        $vals = [];
        foreach (self::PAYMENT_METHODS as $pm) {
            if (isset($counts[$pm]) && (int) $counts[$pm] > 0) {
                $labels[] = self::PAYMENT_LABELS[$pm] ?? ucfirst($pm);
                $vals[] = (int) $counts[$pm];
            }
        }
        $charts['payment'] = [
            'title' => 'Orders by Payment Method',
            'subtitle' => 'Share of orders in scope',
            'filters' => self::CHART_DEFINITIONS['payment']['filters'],
            'types' => self::CHART_DEFINITIONS['payment']['types'],
            'kind' => $chartFilters['payment']['type'],
            'labels' => $labels,
            'datasets' => [['label' => 'Orders', 'values' => $vals]],
            'has_data' => array_sum($vals) > 0,
        ];

        // 8. Delivery type — doughnut
        $rows = $this->chartQuery($chartFilters['delivery'])->reorder()
            ->selectRaw('delivery_type, COUNT(*) AS cnt')
            ->groupBy('delivery_type')->get();
        $counts = $rows->pluck('cnt', 'delivery_type')->all();
        $labels = [];
        $vals = [];
        foreach (self::DELIVERY_TYPES as $dt) {
            if (isset($counts[$dt]) && (int) $counts[$dt] > 0) {
                $labels[] = self::DELIVERY_LABELS[$dt] ?? ucfirst($dt);
                $vals[] = (int) $counts[$dt];
            }
        }
        $charts['delivery'] = [
            'title' => 'Orders by Delivery Type',
            'subtitle' => 'Share of orders in scope',
            'filters' => self::CHART_DEFINITIONS['delivery']['filters'],
            'types' => self::CHART_DEFINITIONS['delivery']['types'],
            'kind' => $chartFilters['delivery']['type'],
            'labels' => $labels,
            'datasets' => [['label' => 'Orders', 'values' => $vals]],
            'has_data' => array_sum($vals) > 0,
        ];

        // 9. Orders by item category — doughnut (distinct orders per category)
        $rows = $this->categoryBaseQuery($chartFilters['category_orders'])->reorder()
            ->selectRaw(
                "COALESCE(NULLIF(items.ecommerce_category_code, ''), 'unknown') AS cat_code,
                 COALESCE(NULLIF(items.ecommerce_category_name, ''), 'Other') AS cat_name,
                 COUNT(DISTINCT orders.id) AS cnt"
            )->groupBy('cat_code', 'cat_name')->orderByDesc('cnt')->get();
        $charts['category_orders'] = [
            'title' => 'Orders by Item Category',
            'subtitle' => 'Orders containing items in each category',
            'filters' => self::CHART_DEFINITIONS['category_orders']['filters'],
            'types' => self::CHART_DEFINITIONS['category_orders']['types'],
            'kind' => $chartFilters['category_orders']['type'],
            'labels' => $rows->pluck('cat_name')->all(),
            'datasets' => [['label' => 'Orders', 'values' => $rows->pluck('cnt')->map(fn ($v) => (int) $v)->all()]],
            'has_data' => $rows->sum('cnt') > 0,
        ];

        // 10. Revenue by item category — horizontal bars
        $rows = $this->categoryBaseQuery($chartFilters['category_revenue'])->reorder()
            ->selectRaw(
                "COALESCE(NULLIF(items.ecommerce_category_code, ''), 'unknown') AS cat_code,
                 COALESCE(NULLIF(items.ecommerce_category_name, ''), 'Other') AS cat_name,
                 SUM(order_items.subtotal) AS revenue"
            )->groupBy('cat_code', 'cat_name')->orderByDesc('revenue')->get();
        $charts['category_revenue'] = [
            'title' => 'Revenue by Item Category',
            'subtitle' => 'Item subtotal per category',
            'filters' => self::CHART_DEFINITIONS['category_revenue']['filters'],
            'types' => self::CHART_DEFINITIONS['category_revenue']['types'],
            'kind' => $chartFilters['category_revenue']['type'],
            'labels' => $rows->pluck('cat_name')->all(),
            'datasets' => [['label' => 'Revenue (SAR)', 'values' => $rows->pluck('revenue')->map(fn ($v) => round((float) $v, 2))->all(), 'sar' => true]],
            'has_data' => $rows->sum('revenue') > 0,
        ];

        // 11. Top products by units sold — horizontal bars
        $rows = $this->topProductsQuery($chartFilters['top_products_qty'], 'qty')->get();
        $charts['top_products_qty'] = [
            'title' => 'Top Products by Units Sold',
            'subtitle' => 'Highest quantity sold',
            'filters' => self::CHART_DEFINITIONS['top_products_qty']['filters'],
            'types' => self::CHART_DEFINITIONS['top_products_qty']['types'],
            'kind' => $chartFilters['top_products_qty']['type'],
            'labels' => $rows->pluck('pname')->all(),
            'datasets' => [['label' => 'Units', 'values' => $rows->pluck('qty')->map(fn ($v) => (int) $v)->all()]],
            'has_data' => $rows->sum('qty') > 0,
        ];

        // 12. Top products by revenue — horizontal bars
        $rows = $this->topProductsQuery($chartFilters['top_products_rev'], 'revenue')->get();
        $charts['top_products_rev'] = [
            'title' => 'Top Products by Revenue',
            'subtitle' => 'Highest item subtotal',
            'filters' => self::CHART_DEFINITIONS['top_products_rev']['filters'],
            'types' => self::CHART_DEFINITIONS['top_products_rev']['types'],
            'kind' => $chartFilters['top_products_rev']['type'],
            'labels' => $rows->pluck('pname')->all(),
            'datasets' => [['label' => 'Revenue (SAR)', 'values' => $rows->pluck('revenue')->map(fn ($v) => round((float) $v, 2))->all(), 'sar' => true]],
            'has_data' => $rows->sum('revenue') > 0,
        ];

        return $charts;
    }

    protected function topProductsQuery(array $filters, string $metric)
    {
        $query = $this->chartQuery($filters)
            ->join('order_items', 'order_items.order_id', '=', 'orders.id');

        if (!empty($filters['category'])) {
            $query->join('items', 'items.barcode_no', '=', 'order_items.barcode')
                ->where('items.ecommerce_category_code', $filters['category']);
        }

        $select = $metric === 'revenue'
            ? "COALESCE(NULLIF(TRIM(order_items.product_name), ''), order_items.item_no) AS pname, SUM(order_items.subtotal) AS revenue"
            : "COALESCE(NULLIF(TRIM(order_items.product_name), ''), order_items.item_no) AS pname, SUM(order_items.qty) AS qty";

        return $query->reorder()
            ->selectRaw($select)
            ->groupBy('pname')
            ->orderByDesc($metric)
            ->limit(8);
    }

    protected function buildTrend(iterable $rows): array
    {
        $daily = [];
        foreach ($rows as $r) {
            $daily[(string) $r->d] = ['cnt' => (int) $r->cnt, 'revenue' => (float) $r->revenue];
        }

        $keys = array_keys($daily);
        if (!$keys) {
            return ['labels' => [], 'orders' => [], 'revenue' => [], 'mode' => 'daily'];
        }

        $start = Carbon::parse(min($keys))->startOfDay();
        $end = Carbon::parse(max($keys))->startOfDay();
        $spanDays = $start->diffInDays($end) + 1;

        $mode = $spanDays <= 31 ? 'daily' : ($spanDays <= 183 ? 'weekly' : 'monthly');

        $labels = [];
        $orders = [];
        $revenue = [];

        if ($mode === 'daily') {
            $cursor = $start->copy();
            while ($cursor->lte($end)) {
                $key = $cursor->format('Y-m-d');
                $labels[] = $cursor->format('M d');
                $orders[] = $daily[$key]['cnt'] ?? 0;
                $revenue[] = round($daily[$key]['revenue'] ?? 0, 2);
                $cursor->addDay();
            }
        } elseif ($mode === 'weekly') {
            $cursor = $start->copy()->startOfWeek();
            $endWeek = $end->copy()->startOfWeek();
            while ($cursor->lte($endWeek)) {
                $ws = $cursor->format('Y-m-d');
                $we = $cursor->copy()->endOfWeek()->format('Y-m-d');
                $cnt = 0;
                $rev = 0;
                foreach ($daily as $d => $v) {
                    if ($d >= $ws && $d <= $we) {
                        $cnt += $v['cnt'];
                        $rev += $v['revenue'];
                    }
                }
                $labels[] = 'w/c ' . $cursor->format('M d');
                $orders[] = $cnt;
                $revenue[] = round($rev, 2);
                $cursor->addWeek();
            }
        } else {
            $cursor = $start->copy()->startOfMonth();
            $endMonth = $end->copy()->startOfMonth();
            while ($cursor->lte($endMonth)) {
                $ms = $cursor->format('Y-m');
                $cnt = 0;
                $rev = 0;
                foreach ($daily as $d => $v) {
                    if (str_starts_with($d, $ms)) {
                        $cnt += $v['cnt'];
                        $rev += $v['revenue'];
                    }
                }
                $labels[] = $cursor->format('M Y');
                $orders[] = $cnt;
                $revenue[] = round($rev, 2);
                $cursor->addMonth();
            }
        }

        return ['labels' => $labels, 'orders' => $orders, 'revenue' => $revenue, 'mode' => $mode];
    }

    protected function buildWeekdayChart(iterable $rows): array
    {
        $names = [1 => 'Sun', 2 => 'Mon', 3 => 'Tue', 4 => 'Wed', 5 => 'Thu', 6 => 'Fri', 7 => 'Sat'];
        $counts = [];
        foreach ($rows as $r) {
            $counts[(int) $r->dow] = (int) $r->cnt;
        }

        $labels = [];
        $data = [];
        foreach ([2, 3, 4, 5, 6, 7, 1] as $dow) {
            $labels[] = $names[$dow];
            $data[] = $counts[$dow] ?? 0;
        }

        return ['labels' => $labels, 'counts' => $data];
    }

    protected function buildHourChart(iterable $rows): array
    {
        $counts = array_fill(0, 24, 0);
        foreach ($rows as $r) {
            $h = (int) $r->hr;
            if ($h >= 0 && $h <= 23) {
                $counts[$h] = (int) $r->cnt;
            }
        }

        $labels = [];
        foreach ($counts as $h => $c) {
            $labels[] = sprintf('%02d:00', $h);
        }

        return ['labels' => $labels, 'counts' => array_values($counts)];
    }

    protected function buildValueChart(iterable $rows): array
    {
        $order = ['0-49', '50-99', '100-199', '200-499', '500-999', '1000+'];
        $counts = array_fill_keys($order, 0);
        foreach ($rows as $r) {
            if (isset($counts[$r->bucket])) {
                $counts[$r->bucket] = (int) $r->cnt;
            }
        }

        return ['labels' => array_keys($counts), 'counts' => array_values($counts)];
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $order = Order::findOrFail($id);
        $validCodes = OrderStatus::orderBy('sort_order')->pluck('code')->all();

        $validated = $request->validate([
            'status_code' => ['required', 'string', 'max:50', 'in:' . implode(',', $validCodes)],
        ]);

        $newCode = $validated['status_code'];

        if ($newCode === $order->status_code) {
            return redirect()->route('management.orders.show', $order->id)
                ->with('info', 'Order "' . $order->order_number . '" is already ' . OrderStatus::labelFor($newCode) . '.');
        }

        $oldCode = $order->status_code;
        $fromLabel = OrderStatus::labelFor($oldCode);
        $toLabel = OrderStatus::labelFor($newCode);

        $order->update(['status_code' => $newCode]);

        // Real push notification to the customer's devices (no-op until FCM is configured).
        \App\Support\PushNotifier::sendOrderStatus(
            $order->user_id ? (int) $order->user_id : null,
            (string) $order->order_number,
            $toLabel,
            'Your order ' . $order->order_number . ' is now ' . $toLabel . '.',
            (string) $newCode,
            (int) $order->id
        );

        $this->record('order_status_updated', 'Order "' . $order->order_number . '" status changed from "' . $fromLabel . '" to "' . $toLabel . '".', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'from' => $oldCode,
            'to' => $newCode,
        ]);

        return redirect()->route('management.orders.show', $order->id)
            ->with('success', 'Order "' . $order->order_number . '" marked as ' . $toLabel . '.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filtersFromRequest($request);
        $orders = $this->ordersQuery($filters)
            ->with('user', 'items')
            ->limit(10000)
            ->get();

        $filename = 'orders_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'ID', 'Order Number', 'Placed At', 'Customer', 'Email', 'Phone', 'Status',
                'Delivery Type', 'Payment Method', 'Items', 'Subtotal', 'Shipping', 'Discount',
                'Total', 'Recipient', 'Recipient Phone', 'Address', 'Branch', 'Pickup Date', 'Pickup Time',
            ]);

            foreach ($orders as $order) {
                $customer = $order->user;

                fputcsv($out, [
                    $order->id,
                    $order->order_number,
                    $order->created_at?->toDateTimeString(),
                    $customer?->name ?? $order->recipient_name,
                    $customer?->email ?? '',
                    $customer?->phone ?? '',
                    OrderStatus::labelFor($order->status_code),
                    $order->delivery_type,
                    $order->payment_method,
                    $order->items->count(),
                    $order->subtotal,
                    $order->shipping,
                    $order->discount,
                    $order->total,
                    $order->recipient_name,
                    $order->recipient_phone,
                    $order->address_full,
                    $order->branch_name,
                    $order->pickup_date,
                    $order->pickup_time,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function filtersFromRequest(Request $request): array
    {
        $status = (string) $request->input('status');
        if ($status && !OrderStatus::where('code', $status)->exists()) {
            $status = '';
        }

        return [
            'status' => $status,
            'search' => trim((string) $request->input('search')),
            'payment' => in_array($request->input('payment'), self::PAYMENT_METHODS, true) ? $request->input('payment') : '',
            'delivery' => in_array($request->input('delivery'), self::DELIVERY_TYPES, true) ? $request->input('delivery') : '',
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
    }

    protected function ordersQuery(array $filters)
    {
        $query = Order::query();

        if ($filters['status']) {
            $query->where('status_code', $filters['status']);
        }
        if ($filters['payment']) {
            $query->where('payment_method', $filters['payment']);
        }
        if ($filters['delivery']) {
            $query->where('delivery_type', $filters['delivery']);
        }
        if ($filters['search']) {
            $s = $filters['search'];
            $userIds = User::where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
                ->orWhere('phone', 'like', "%{$s}%")
                ->pluck('id');

            $query->where(function ($q) use ($s, $userIds) {
                $q->where('order_number', 'like', "%{$s}%")
                    ->orWhere('recipient_name', 'like', "%{$s}%")
                    ->orWhere('recipient_phone', 'like', "%{$s}%");
                if ($userIds->isNotEmpty()) {
                    $q->orWhereIn('user_id', $userIds);
                }
            });
        }
        if ($filters['from']) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if ($filters['to']) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        return $query->latest('created_at');
    }

    protected function record(string $action, string $description, array $metadata = []): void
    {
        app(StaffRecorder::class)->activity(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            $action,
            $description,
            'orders',
            'info',
            $metadata,
        );
    }
}
