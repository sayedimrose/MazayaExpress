<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WishlistController extends Controller
{
    public function add(Request $request): JsonResponse
    {
        $validated = $this->validateLine($request);
        if (!$validated) {
            return response()->json(['success' => false, 'message' => 'Invalid request'], 422);
        }

        $item = $this->findItem($validated['item_no'], $validated['uom'], $validated['barcode']);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        wishlistAdd($item->item_no, $item->unit_of_measure_code, (string) $item->barcode_no);

        try {
            app(\App\Support\ActivityRecorder::class)->activity(
                \Illuminate\Support\Facades\Auth::id(),
                'wishlist_item_added',
                "Added {$item->item_description} to wishlist",
                'wishlist',
                'info',
                [
                    'item_no' => $item->item_no,
                    'uom' => $item->unit_of_measure_code,
                    'barcode' => (string) $item->barcode_no,
                    'price' => (float) $item->sales_price,
                ],
                null,
                null,
                'item',
                (string) $item->item_no
            );
        } catch (\Throwable $e) {
            // analytics must never break the wishlist
        }

        return response()->json([
            'success' => true,
            'active' => true,
            'count' => wishlistCount(),
        ]);
    }

    public function remove(Request $request): JsonResponse
    {
        $itemNo = (string) $request->input('item_no', '');
        $uom = (string) $request->input('uom', '');
        $barcode = (string) $request->input('barcode', '');

        wishlistRemove($itemNo, $uom, $barcode);

        try {
            app(\App\Support\ActivityRecorder::class)->activity(
                \Illuminate\Support\Facades\Auth::id(),
                'wishlist_item_removed',
                "Removed {$itemNo} from wishlist",
                'wishlist',
                'info',
                ['item_no' => $itemNo, 'uom' => $uom, 'barcode' => $barcode],
                null,
                null,
                'item',
                $itemNo
            );
        } catch (\Throwable $e) {
            // analytics must never break the wishlist
        }

        return response()->json([
            'success' => true,
            'active' => false,
            'count' => wishlistCount(),
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $validated = $this->validateLine($request);
        if (!$validated) {
            return response()->json(['success' => false, 'message' => 'Invalid request'], 422);
        }

        $item = $this->findItem($validated['item_no'], $validated['uom'], $validated['barcode']);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $active = wishlistToggle($item->item_no, $item->unit_of_measure_code, (string) $item->barcode_no);

        try {
            app(\App\Support\ActivityRecorder::class)->activity(
                \Illuminate\Support\Facades\Auth::id(),
                $active ? 'wishlist_item_added' : 'wishlist_item_removed',
                ($active ? "Added {$item->item_description} to wishlist" : "Removed {$item->item_description} from wishlist"),
                'wishlist',
                'info',
                [
                    'item_no' => $item->item_no,
                    'uom' => $item->unit_of_measure_code,
                    'barcode' => (string) $item->barcode_no,
                    'price' => (float) $item->sales_price,
                ],
                null,
                null,
                'item',
                (string) $item->item_no
            );
        } catch (\Throwable $e) {
            // analytics must never break the wishlist
        }

        return response()->json([
            'success' => true,
            'active' => $active,
            'count' => wishlistCount(),
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'count' => wishlistCount(),
            'items' => wishlistLines(),
        ]);
    }

    protected function validateLine(Request $request): ?array
    {
        try {
            return $request->validate([
                'item_no' => 'required|string',
                'uom' => 'required|string',
                'barcode' => 'nullable|string',
            ]);
        } catch (ValidationException $e) {
            return null;
        }
    }

    protected function findItem(string $itemNo, string $uom, string $barcode): ?Item
    {
        $query = Item::where('item_no', $itemNo)
            ->where('unit_of_measure_code', $uom)
            ->where('has_image', true)
            ->where('status', 'active');

        if ($barcode !== '') {
            $query->where('barcode_no', $barcode);
        }

        $item = $query->first();
        if ($item && isItemBlocked($item->item_category_code)) return null;

        return $item;
    }
}
