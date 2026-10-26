<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MobileWishlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'wishlist' => $this->payload($request),
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_no' => 'required|string',
            'uom' => 'required|string',
            'barcode' => 'nullable|string',
        ]);

        $item = Item::where('item_no', $validated['item_no'])
            ->where('unit_of_measure_code', $validated['uom'])
            ->when(($validated['barcode'] ?? '') !== '', fn($q) => $q->where('barcode_no', $validated['barcode']))
            ->first();

        if (!$item || isItemBlocked($item->item_category_code)) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $wishlist = $this->wishlistFor($request);
        $key = $item->item_no . '|' . $item->unit_of_measure_code . '|' . (string) $item->barcode_no;
        $wishlist[$key] = true;
        $this->persist($request, $wishlist);

        return response()->json([
            'success' => true,
            'wishlist' => $this->payload($request),
        ]);
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_no' => 'required|string',
            'uom' => 'required|string',
            'barcode' => 'nullable|string',
        ]);

        $wishlist = $this->wishlistFor($request);
        $key = $validated['item_no'] . '|' . $validated['uom'] . '|' . ($validated['barcode'] ?? '');
        unset($wishlist[$key]);
        $this->persist($request, $wishlist);

        return response()->json([
            'success' => true,
            'wishlist' => $this->payload($request),
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $this->persist($request, []);
        return response()->json([
            'success' => true,
            'wishlist' => $this->payload($request),
        ]);
    }

    protected function user()
    {
        return auth('sanctum')->user();
    }

    protected function guestId(Request $request): string
    {
        return (string) ($request->input('guest_id', $request->header('X-Guest-Id', '')));
    }

    protected function wishlistFor(Request $request): array
    {
        if ($user = $this->user()) {
            $map = [];
            foreach (Wishlist::where('user_id', $user->id)->get(['item_no', 'uom', 'barcode']) as $r) {
                $map[$r->item_no . '|' . $r->uom . '|' . $r->barcode] = true;
            }
            return $map;
        }
        $guestId = $this->guestId($request);
        return $guestId === '' ? [] : (Cache::get('guest_wishlist_' . $guestId, []) ?? []);
    }

    protected function persist(Request $request, array $wishlist): void
    {
        if ($user = $this->user()) {
            Wishlist::where('user_id', $user->id)->delete();
            foreach (array_keys($wishlist) as $key) {
                [$itemNo, $uom, $barcode] = array_pad(explode('|', (string) $key, 3), 3, '');
                Wishlist::create([
                    'user_id' => $user->id,
                    'item_no' => (string) $itemNo,
                    'uom' => (string) $uom,
                    'barcode' => (string) $barcode,
                ]);
            }
            return;
        }
        $guestId = $this->guestId($request);
        if ($guestId !== '') {
            Cache::put('guest_wishlist_' . $guestId, $wishlist, now()->addDays(30));
        }
    }

    protected function payload(Request $request): array
    {
        $wishlist = $this->wishlistFor($request);
        if (!$wishlist) {
            return ['items' => [], 'count' => 0];
        }

        $items = Item::whereIn('item_no', array_map(fn($k) => explode('|', (string) $k)[0], array_keys($wishlist)))
            ->where('has_image', true)
            ->where('status', 'active')
            ->get();

        $lines = [];
        foreach ($wishlist as $key => $_) {
            [$itemNo, $uom, $barcode] = array_pad(explode('|', (string) $key, 3), 3, '');
            $item = $items->first(fn($i) => $i->item_no === $itemNo && $i->unit_of_measure_code === $uom && (string) $i->barcode_no === $barcode);
            if (!$item) $item = $items->first(fn($i) => $i->item_no === $itemNo);
            if (!$item || isItemBlocked($item->item_category_code)) continue;

            $p = productToArray($item);
            $lines[] = [
                'item_no' => $itemNo,
                'uom' => $p['unit'],
                'barcode' => $p['barcode'],
                'name' => $p['name'],
                'price' => $p['price'],
                'price_value' => $p['price_value'],
                'original_price' => $p['original_price'] ?? null,
                'offer_badge' => $p['offer_badge'] ?? null,
                'unit' => $p['unit'],
                'image' => $p['image'],
                'icon' => $p['icon'],
            ];
        }

        return [
            'items' => $lines,
            'count' => count($lines),
        ];
    }
}