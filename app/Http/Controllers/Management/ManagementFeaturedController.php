<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\FeaturedProduct;
use App\Models\Item;
use App\Support\StaffRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ManagementFeaturedController extends Controller
{
    protected const PER_PAGE = 50;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));

        $featured = FeaturedProduct::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $itemNos = $featured->getCollection()->pluck('item_no')->unique()->values()->all();
        $itemsByNo = $itemNos ? Item::whereIn('item_no', $itemNos)->get()->groupBy('item_no') : collect();

        $rows = [];
        foreach ($featured->getCollection() as $f) {
            $match = null;
            foreach (($itemsByNo[$f->item_no] ?? collect()) as $cand) {
                if ((string) $cand->barcode_no === (string) $f->barcode_no
                    && (string) $cand->unit_of_measure_code === (string) $f->unit_of_measure_code) {
                    $match = $cand;
                    break;
                }
            }
            if (!$match) $match = ($itemsByNo[$f->item_no] ?? collect())->first();
            $rows[] = ['featured' => $f, 'item' => $match];
        }

        return view('management.featured.index', [
            'featured' => $featured,
            'rows' => $rows,
            'search' => $search,
            'total' => FeaturedProduct::count(),
        ]);
    }

    public function itemSearch(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q'));
        if (mb_strlen($term) < 2) return response()->json(['rows' => []]);

        $items = Item::query()
            ->where(function ($q) use ($term) {
                $q->where('barcode_no', 'like', "%{$term}%")
                    ->orWhere('item_no', 'like', "%{$term}%")
                    ->orWhere('item_description', 'like', "%{$term}%")
                    ->orWhere('item_description_2', 'like', "%{$term}%");
            })
            ->where('has_image', true)
            ->where('status', 'active')
            ->limit(60)
            ->get();

        $rows = [];
        $seen = [];
        foreach ($items as $item) {
            if (isItemBlocked($item->item_category_code)) continue;
            $key = $item->item_no . '|' . $item->barcode_no . '|' . $item->unit_of_measure_code;
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $rows[] = [
                'item_no' => $item->item_no,
                'barcode' => (string) $item->barcode_no,
                'uom' => $item->unit_of_measure_code,
                'description' => $item->item_description,
                'description_2' => $item->item_description_2,
                'sales_price' => (float) $item->sales_price,
            ];
            if (count($rows) >= 25) break;
        }
        return response()->json(['rows' => $rows]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_no' => ['required', 'string', 'max:100'],
            'barcode_no' => ['nullable', 'string', 'max:100'],
            'unit_of_measure_code' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
        ]);

        $barcode = $validated['barcode_no'] ?? null;
        $uom = $validated['unit_of_measure_code'] ?? '';
        $item = Item::query()
            ->where('item_no', $validated['item_no'])
            ->when($barcode, fn ($q) => $q->where('barcode_no', $barcode))
            ->when($uom !== '', fn ($q) => $q->where('unit_of_measure_code', $uom))
            ->first();
        if (!$item) $item = Item::where('item_no', $validated['item_no'])->first();
        if (!$item) return redirect()->back()->with('error', 'Item not found: ' . $validated['item_no']);

        $exists = FeaturedProduct::where('item_no', $item->item_no)
            ->where('barcode_no', $item->barcode_no)
            ->where('unit_of_measure_code', $item->unit_of_measure_code)
            ->exists();
        if ($exists) return redirect()->route('management.featured')->with('error', 'This item is already in Finest Products.');

        $max = (int) (FeaturedProduct::max('sort_order') ?? 0);
        $fp = FeaturedProduct::create([
            'item_no' => $item->item_no,
            'barcode_no' => $item->barcode_no,
            'unit_of_measure_code' => $item->unit_of_measure_code,
            'sort_order' => $validated['sort_order'] ?? ($max + 10),
            'status' => 'active',
        ]);
        $this->record('featured_added', 'Added ' . $item->item_no . ' to Finest Products.', ['featured_id' => $fp->id]);
        return redirect()->route('management.featured')->with('success', 'Item added to Finest Products.');
    }

    public function updateOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'orders' => ['required', 'array'],
            'orders.*.id' => ['required', 'integer'],
            'orders.*.sort_order' => ['required', 'integer', 'min:0', 'max:999999'],
        ]);
        foreach ($validated['orders'] as $row) {
            FeaturedProduct::where('id', $row['id'])->update(['sort_order' => $row['sort_order']]);
        }
        return redirect()->route('management.featured')->with('success', 'Display order updated.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $fp = FeaturedProduct::findOrFail($id);
        $fp->status = $fp->status === 'active' ? 'inactive' : 'active';
        $fp->save();
        $this->record($fp->status === 'active' ? 'featured_activated' : 'featured_deactivated', 'Finest product ' . $fp->item_no . ' marked ' . $fp->status . '.', ['featured_id' => $fp->id]);
        return redirect()->route('management.featured')->with('success', 'Item marked ' . $fp->status . '.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $fp = FeaturedProduct::findOrFail($id);
        $itemNo = $fp->item_no;
        $fp->delete();
        $this->record('featured_removed', 'Removed ' . $itemNo . ' from Finest Products.', ['featured_id' => $id]);
        return redirect()->route('management.featured')->with('success', 'Item removed from Finest Products.');
    }

    protected function record(string $action, string $description, array $metadata = []): void
    {
        app(StaffRecorder::class)->activity(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            $action,
            $description,
            'featured_products',
            'info',
            $metadata,
        );
    }
}
