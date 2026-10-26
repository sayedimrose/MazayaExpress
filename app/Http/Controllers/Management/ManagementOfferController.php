<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Offer;
use App\Models\OfferLine;
use App\Support\StaffRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementOfferController extends Controller
{
    protected const PER_PAGE = 25;

    public function index(Request $request): View
    {
        $filters = $this->filtersFromRequest($request);

        $offers = $this->offerQuery($filters)
            ->with('lines')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $statusCounts = Offer::query()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $typeCounts = Offer::query()
            ->selectRaw('offer_type, COUNT(*) AS total')
            ->groupBy('offer_type')
            ->pluck('total', 'offer_type')
            ->all();

        $totalOffers = Offer::count();

        return view('management.offers.index', compact('offers', 'filters', 'statusCounts', 'typeCounts', 'totalOffers'));
    }

    public function loadRows(Request $request): JsonResponse
    {
        $filters = $this->filtersFromRequest($request);
        $page = max(1, (int) $request->input('page', 1));

        $offers = $this->offerQuery($filters)
            ->with('lines')
            ->paginate(self::PER_PAGE, ['*'], 'page', $page);

        $html = view('management.offers.rows', ['offers' => $offers])->render();

        return response()->json([
            'html' => $html,
            'hasMore' => $offers->hasMorePages(),
            'nextPage' => $offers->currentPage() + 1,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filtersFromRequest($request);
        $offers = $this->offerQuery($filters)
            ->with('lines')
            ->limit(20000)
            ->get();

        $filename = 'offers_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($offers) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'ID', 'Name', 'Description', 'Offer Type', 'Status',
                'Min Qty (per line)', 'Max Qty (per line)', 'Lines Count', 'Created At',
            ]);

            foreach ($offers as $offer) {
                $mins = $offer->lines->map(fn($l) => (int) ($l->min_order_qty ?? 1))->all();
                $maxs = $offer->lines->map(fn($l) => isset($l->max_order_qty) ? (int) $l->max_order_qty : 999)->all();
                $min = $mins ? min($mins) : 1;
                $max = $maxs ? max($maxs) : 999;

                fputcsv($out, [
                    $offer->id,
                    $offer->name,
                    $offer->description,
                    $offer->offer_type,
                    $offer->status,
                    $min,
                    $max >= 999 ? '∞' : $max,
                    $offer->lines->count(),
                    $offer->created_at?->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function create(Request $request): View
    {
        return view('management.offers.create', [
            'types' => Offer::types(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        try {
            DB::connection('mysql')->beginTransaction();

            $offer = Offer::create($data['offer']);

            foreach ($data['lines'] as $line) {
                OfferLine::create($line + ['offer_id' => $offer->id]);
            }

            DB::connection('mysql')->commit();
        } catch (\Throwable $e) {
            DB::connection('mysql')->rollBack();
            return redirect()->back()->withInput()
                ->withErrors(['offer' => 'Could not save the offer: ' . $e->getMessage()]);
        }

        $this->record('offer_created', 'Offer "' . $offer->name . '" created with ' . count($data['lines']) . ' line(s).', [
            'offer_id' => $offer->id,
        ]);

        return redirect()->route('management.offers')
            ->with('success', 'Offer "' . $offer->name . '" created successfully.');
    }

    public function edit(Request $request, int $id): View
    {
        $offer = Offer::with('lines')->findOrFail($id);

        return view('management.offers.edit', [
            'offer' => $offer,
            'types' => Offer::types(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $offer = Offer::findOrFail($id);
        $data = $this->validatedData($request);

        try {
            DB::connection('mysql')->beginTransaction();

            $offer->update($data['offer']);
            $offer->lines()->delete();

            foreach ($data['lines'] as $line) {
                OfferLine::create($line + ['offer_id' => $offer->id]);
            }

            DB::connection('mysql')->commit();
        } catch (\Throwable $e) {
            DB::connection('mysql')->rollBack();
            return redirect()->back()->withInput()
                ->withErrors(['offer' => 'Could not update the offer: ' . $e->getMessage()]);
        }

        $this->record('offer_updated', 'Offer "' . $offer->name . '" updated with ' . count($data['lines']) . ' line(s).', [
            'offer_id' => $offer->id,
        ]);

        return redirect()->route('management.offers')
            ->with('success', 'Offer "' . $offer->name . '" updated successfully.');
    }

    public function toggle(Request $request, int $id): RedirectResponse
    {
        $offer = Offer::findOrFail($id);
        $offer->status = $offer->status === 'active' ? 'inactive' : 'active';
        $offer->save();

        $this->record(
            $offer->status === 'active' ? 'offer_activated' : 'offer_deactivated',
            'Offer "' . $offer->name . '" marked ' . $offer->status . '.',
            ['offer_id' => $offer->id],
        );

        return redirect()->route('management.offers')
            ->with('success', 'Offer "' . $offer->name . '" marked ' . $offer->status . '.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $offer = Offer::findOrFail($id);
        $name = $offer->name;

        $offer->lines()->delete();
        $offer->delete();

        $this->record('offer_deleted', 'Offer "' . $name . '" deleted.', [
            'offer_id' => $id,
        ]);

        return redirect()->route('management.offers')
            ->with('success', 'Offer "' . $name . '" deleted.');
    }

    public function itemSearch(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q'));

        if (mb_strlen($term) < 2) {
            return response()->json(['rows' => []]);
        }

        $items = Item::query()
            ->where(function ($q) use ($term) {
                $q->where('barcode_no', 'like', "%{$term}%")
                    ->orWhere('item_no', 'like', "%{$term}%")
                    ->orWhere('item_description', 'like', "%{$term}%");
            })
            ->where('has_image', true)
            ->where('status', 'active')
            ->get();

        $rows = [];
        $seen = [];

        foreach ($items as $item) {
            if (isItemBlocked($item->item_category_code)) continue;

            $key = $item->item_no . '|' . $item->unit_of_measure_code;
            if (isset($seen[$key])) continue;
            $seen[$key] = true;

            $rows[] = [
                'barcode' => (string) $item->barcode_no,
                'item_no' => $item->item_no,
                'uom' => $item->unit_of_measure_code,
                'description' => $item->item_description,
                'sales_price' => (float) $item->sales_price,
            ];

            if (count($rows) >= 25) break;
        }

        return response()->json(['rows' => $rows]);
    }

    protected function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:1000'],
            'offer_type' => ['required', 'in:price,bundle'],
            'status' => ['required', 'in:active,inactive'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.barcode_no' => ['required', 'string', 'max:100'],
            'lines.*.item_no' => ['required', 'string', 'max:100'],
            'lines.*.uom' => ['required', 'string', 'max:50'],
            'lines.*.qty' => ['required', 'integer', 'min:1'],
            'lines.*.offer_price' => ['required', 'numeric', 'min:0'],
            'lines.*.min_order_qty' => ['required', 'integer', 'min:1'],
            'lines.*.max_order_qty' => ['nullable', 'integer', 'gte:lines.*.min_order_qty'],
        ]);

        $lines = [];
        foreach ($validated['lines'] as $line) {
            $lines[] = [
                'barcode' => $line['barcode_no'],
                'item_no' => $line['item_no'],
                'uom' => $line['uom'],
                'qty' => (int) $line['qty'],
                'offer_price' => (float) $line['offer_price'],
                'min_order_qty' => (int) $line['min_order_qty'],
                'max_order_qty' => isset($line['max_order_qty']) ? (int) $line['max_order_qty'] : null,
            ];
        }

        return [
            'offer' => [
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'offer_type' => $validated['offer_type'],
                'status' => $validated['status'],
                'starts_at' => $validated['starts_at'] ?? null,
                'ends_at' => $validated['ends_at'] ?? null,
            ],
            'lines' => $lines,
        ];
    }

    protected function filtersFromRequest(Request $request): array
    {
        $status = (string) $request->input('status');
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = '';
        }

        $type = (string) $request->input('type');
        if (!in_array($type, array_keys(Offer::types()), true)) {
            $type = '';
        }

        return [
            'search' => trim((string) $request->input('search')),
            'status' => $status,
            'type' => $type,
        ];
    }

    protected function offerQuery(array $filters)
    {
        $query = Offer::query();

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if ($filters['type'] !== '') {
            $query->where('offer_type', $filters['type']);
        }

        if ($filters['search'] !== '') {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%");
            });
        }

        return $query->latest('id');
    }

    protected function record(string $action, string $description, array $metadata = []): void
    {
        app(StaffRecorder::class)->activity(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            $action,
            $description,
            'offers',
            'info',
            $metadata,
        );
    }
}