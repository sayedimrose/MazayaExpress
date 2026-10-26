<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function add(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'item_no' => 'required|string',
                'uom' => 'required|string',
                'barcode' => 'nullable|string',
                'qty' => 'sometimes|integer|min:1',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Invalid request'], 422);
        }

        $item = $this->findItem($validated['item_no'], $validated['uom'], $validated['barcode'] ?? '');
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $res = cartAdd($item->item_no, $item->unit_of_measure_code, (string) $item->barcode_no, $validated['qty'] ?? 1);

        wishlistRemove($item->item_no, $item->unit_of_measure_code, (string) $item->barcode_no);

        try {
            app(\App\Support\ActivityRecorder::class)->activity(
                \Illuminate\Support\Facades\Auth::id(),
                'cart_item_added',
                "Added {$item->item_description} to cart",
                'cart',
                'info',
                [
                    'item_no' => $item->item_no,
                    'uom' => $item->unit_of_measure_code,
                    'barcode' => (string) $item->barcode_no,
                    'qty' => $validated['qty'] ?? 1,
                    'price' => (float) $item->sales_price,
                ],
                null,
                null,
                'item',
                (string) $item->item_no
            );
        } catch (\Throwable $e) {
            // analytics must never break the cart
        }

        return response()->json([
            'success' => true,
            'count' => $res['count'],
            'maxed' => $res['maxed'],
            'max_qty' => $res['max_qty'],
            'line_qty' => $res['line_qty'],
            'cart' => $this->cartPayload(),
            'wishlist_count' => wishlistCount(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'item_no' => 'required|string',
                'uom' => 'required|string',
                'barcode' => 'nullable|string',
                'qty' => 'required|integer|min:0',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Invalid request'], 422);
        }

        $res = cartUpdate($validated['item_no'], $validated['uom'], $validated['barcode'] ?? '', $validated['qty']);

        try {
            app(\App\Support\ActivityRecorder::class)->activity(
                \Illuminate\Support\Facades\Auth::id(),
                $validated['qty'] > 0 ? 'cart_item_updated' : 'cart_item_removed',
                ($validated['qty'] > 0 ? "Updated quantity of {$validated['item_no']} to {$validated['qty']}" : "Removed {$validated['item_no']} from cart"),
                'cart',
                'info',
                [
                    'item_no' => $validated['item_no'],
                    'uom' => $validated['uom'],
                    'barcode' => $validated['barcode'] ?? '',
                    'qty' => $validated['qty'],
                ],
                null,
                null,
                'item',
                $validated['item_no']
            );
        } catch (\Throwable $e) {
            // analytics must never break the cart
        }

        return response()->json([
            'success' => true,
            'count' => $res['count'],
            'maxed' => $res['maxed'],
            'max_qty' => $res['max_qty'],
            'line_qty' => $res['line_qty'],
            'cart' => $this->cartPayload(),
        ]);
    }

    public function remove(Request $request): JsonResponse
    {
        $itemNo = (string) $request->input('item_no', '');
        $uom = (string) $request->input('uom', '');
        $barcode = (string) $request->input('barcode', '');
        $count = cartRemove($itemNo, $uom, $barcode);

        try {
            app(\App\Support\ActivityRecorder::class)->activity(
                \Illuminate\Support\Facades\Auth::id(),
                'cart_item_removed',
                "Removed {$itemNo} from cart",
                'cart',
                'info',
                ['item_no' => $itemNo, 'uom' => $uom, 'barcode' => $barcode],
                null,
                null,
                'item',
                $itemNo
            );
        } catch (\Throwable $e) {
            // analytics must never break the cart
        }

        return response()->json([
            'success' => true,
            'count' => $count,
            'cart' => $this->cartPayload(),
        ]);
    }

    public function clear(): JsonResponse
    {
        $count = cartClear();

        try {
            app(\App\Support\ActivityRecorder::class)->activity(
                \Illuminate\Support\Facades\Auth::id(),
                'cart_cleared',
                'Cleared cart',
                'cart',
                'info',
                []
            );
        } catch (\Throwable $e) {
            // analytics must never break the cart
        }

        return response()->json([
            'success' => true,
            'count' => $count,
            'cart' => $this->cartPayload(),
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'count' => cartCount(),
            'cart' => $this->cartPayload(),
        ]);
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

    protected function cartPayload(): array
    {
        $lines = cartLines();

        return [
            'items' => $lines,
            'count' => cartCount(),
            'subtotal' => cartSubtotal($lines),
        ];
    }
}
