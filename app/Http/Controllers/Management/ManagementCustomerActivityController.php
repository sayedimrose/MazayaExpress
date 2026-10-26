<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\System\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementCustomerActivityController extends Controller
{
    protected const PER_PAGE = 25;

    protected const LOG_TYPES = ['info', 'warning', 'error', 'debug'];

    public function index(Request $request)
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $paginator = $this->paginatorForTab($tab, $filters, 1);
        $tabMeta = $this->tabMeta();

        return view('management.customers.activities', compact('tab', 'filters', 'paginator', 'tabMeta'));
    }

    public function loadMore(Request $request): JsonResponse
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $page = max(2, (int) $request->integer('page', 2));

        $paginator = $this->paginatorForTab($tab, $filters, $page);

        $html = view('management.customers.activities-rows', [
            'rows' => $paginator->items(),
            'tab' => $tab,
        ])->render();

        return response()->json([
            'html' => $html,
            'hasMore' => $paginator->hasMorePages(),
            'nextPage' => $page + 1,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);

        $rows = $this->activitiesQuery($tab, $filters)->limit(10000)->get();

        $filename = 'customer_activities_' . ($tab === 'all' ? 'all' : $tab) . '_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Customer', 'Action', 'Module', 'Type', 'Description', 'Reference', 'IP Address', 'Created At']);

            foreach ($rows as $row) {
                fputcsv($out, $this->csvRow($row));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        ActivityLog::whereKey($id)->delete();

        return redirect()->back()->with('success', 'Activity log entry deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tab' => 'nullable|string|max:100',
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $count = ActivityLog::whereIn('id', $validated['ids'])->delete();

        return redirect()->back()->with('success', "Deleted {$count} activity entr" . ($count === 1 ? 'y' : 'ies') . '.');
    }

    public function retention(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tab' => 'nullable|string|max:100',
            'days' => 'required|integer|min:1|max:3650',
        ]);

        $cutoff = now()->subDays($validated['days']);
        $query = ActivityLog::query()->where('created_at', '<', $cutoff);

        if (!empty($validated['tab']) && $validated['tab'] !== 'all') {
            $query->where('module', $validated['tab']);
        }

        $deleted = $query->delete();

        return redirect()->back()->with('success', "Retention cleanup removed {$deleted} activity entr" . ($deleted === 1 ? 'y' : 'ies') . " older than {$validated['days']} days.");
    }

    protected function resolveTab(Request $request): string
    {
        $tab = (string) $request->input('tab', 'all');
        if ($tab === 'all') {
            return 'all';
        }
        return array_key_exists($tab, $this->tabMeta()) ? $tab : 'all';
    }

    protected function tabMeta(): array
    {
        $moduleCounts = ActivityLog::query()
            ->select('module', DB::raw('COUNT(*) AS total'))
            ->whereNotNull('module')
            ->where('module', '!=', '')
            ->groupBy('module')
            ->orderByDesc('total')
            ->pluck('total', 'module')
            ->all();

        $tabs = ['all' => ['label' => 'All Activities', 'total' => ActivityLog::count()]];
        foreach ($moduleCounts as $module => $total) {
            $tabs[$module] = ['label' => ucfirst($module), 'total' => (int) $total];
        }
        return $tabs;
    }

    protected function filtersFromRequest(Request $request, string $tab): array
    {
        $logType = $request->input('log_type');
        if (!in_array($logType, self::LOG_TYPES, true)) {
            $logType = '';
        }

        return [
            'tab' => $tab,
            'search' => trim((string) $request->input('search')),
            'log_type' => $logType,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
    }

    protected function paginatorForTab(string $tab, array $filters, int $page)
    {
        return $this->activitiesQuery($tab, $filters)->paginate(self::PER_PAGE, ['*'], 'page', $page);
    }

    protected function activitiesQuery(string $tab, array $filters)
    {
        $query = ActivityLog::query()->with('user');

        if ($tab !== 'all') {
            $query->where('module', $tab);
        }

        if ($filters['search']) {
            $query->where(function ($q) use ($filters) {
                $s = $filters['search'];
                $q->where('action', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")
                    ->orWhere('module', 'like', "%{$s}%")
                    ->orWhere('ip_address', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }

        if ($filters['log_type']) {
            $query->where('log_type', $filters['log_type']);
        }

        if ($filters['from']) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if ($filters['to']) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        return $query->latest('created_at');
    }

    protected function csvRow(ActivityLog $row): array
    {
        $customer = $row->user ? ($row->user->name . ' <' . $row->user->email . '>') : 'Guest';
        $reference = $row->reference_id
            ? ($row->reference_type ? $row->reference_type . ':' . $row->reference_id : $row->reference_id)
            : '';

        return [
            $row->id,
            $customer,
            $row->action,
            $row->module,
            $row->log_type,
            $row->description,
            $reference,
            $row->ip_address,
            $row->created_at?->toDateTimeString(),
        ];
    }
}
