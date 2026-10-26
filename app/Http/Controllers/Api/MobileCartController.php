<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\System\UserAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MobileCartController extends Controller
{
    /**
     * Hard ceiling per cart line (server-side, applies to all items).
     */
    private const ABSOLUTE_MAX = 99;

    public function data(Request $request): JsonResponse
    {
        return response()->json(['success' => true, 'cart' => $this->payload($request)]);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_no' => 'required|string',
            'uom' => 'required|string',
            'barcode' => 'nullable|string',
            'qty' => 'sometimes|integer|min:1',
        ]);

        $item = Item::where('item_no', $validated['item_no'])
            ->where('unit_of_measure_code', $validated['uom'])
            ->where('has_image', true)
            ->where('status', 'active')
            ->when(($validated['barcode'] ?? '') !== '', fn($q) => $q->where('barcode_no', $validated['barcode']))
            ->first();

        if (!$item || isItemBlocked($item->item_category_code)) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $offer = activeOfferLine((string) $item->barcode_no, $item->item_no, $item->unit_of_measure_code);
        $cap = $this->maxQtyFor($item, $offer);

        $cart = $this->cartFor($request);
        $key = $item->item_no . '|' . $item->unit_of_measure_code . '|' . (string) $item->barcode_no;
        $current = (int) ($cart[$key] ?? 0);
        $requested = $current + (int) ($validated['qty'] ?? 1);

        if ($cap !== null && $requested > $cap) {
            return response()->json([
                'success' => false,
                'reason' => 'max_qty',
                'max_qty' => $cap,
                'message' => 'Maximum quantity for this offer reached',
                'cart' => $this->payload($request),
            ], 422);
        }

        $cart[$key] = min(self::ABSOLUTE_MAX, $requested);
        $this->persist($request, $cart);

        return response()->json(['success' => true, 'cart' => $this->payload($request)]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_no' => 'required|string',
            'uom' => 'required|string',
            'barcode' => 'nullable|string',
            'qty' => 'required|integer|min:0',
        ]);

        $item = Item::where('item_no', $validated['item_no'])
            ->where('unit_of_measure_code', $validated['uom'])
            ->where('has_image', true)
            ->where('status', 'active')
            ->when(($validated['barcode'] ?? '') !== '', fn($q) => $q->where('barcode_no', $validated['barcode']))
            ->first();

        $cart = $this->cartFor($request);
        $key = $validated['item_no'] . '|' . $validated['uom'] . '|' . ($validated['barcode'] ?? '');
        $requested = (int) $validated['qty'];

        if ($requested <= 0) {
            unset($cart[$key]);
            $this->persist($request, $cart);
            return response()->json(['success' => true, 'cart' => $this->payload($request)]);
        }

        $cap = $item ? $this->maxQtyFor($item, activeOfferLine((string) $item->barcode_no, $item->item_no, $item->unit_of_measure_code)) : null;
        if ($cap !== null && $requested > $cap) {
            $cart[$key] = $cap; // apply silently for stepper drag; UI also caps client-side
        } else {
            $cart[$key] = min(self::ABSOLUTE_MAX, $requested);
        }
        $this->persist($request, $cart);

        return response()->json(['success' => true, 'cart' => $this->payload($request)]);
    }

    /**
     * Resolve the per-line max for an item, considering any active offer.
     * Returns null when no cap applies.
     */
    protected function maxQtyFor($item, $offer = null): ?int
    {
        if ($offer !== null && isset($offer->max_order_qty) && (int) $offer->max_order_qty > 0) {
            return min(self::ABSOLUTE_MAX, (int) $offer->max_order_qty);
        }
        return null;
    }

    public function remove(Request $request): JsonResponse
    {
        $key = (string) $request->input('item_no', '')
            . '|' . (string) $request->input('uom', '')
            . '|' . (string) $request->input('barcode', '');
        $cart = $this->cartFor($request);
        unset($cart[$key]);
        $this->persist($request, $cart);

        return response()->json(['success' => true, 'cart' => $this->payload($request)]);
    }

    public function clear(Request $request): JsonResponse
    {
        $this->persist($request, []);
        return response()->json(['success' => true, 'cart' => $this->payload($request)]);
    }

    /**
     * Place an order from the current mobile cart (auth required).
     */
    public function checkout(Request $request): JsonResponse
    {
        $this->applyLocale($request);

        $user = $this->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Login required to place an order'], 401);
        }

        $validated = $request->validate([
            'delivery_type' => 'required|in:delivery,pickup',
            'payment_method' => 'required|in:cod,card,apple',
            'address_id' => 'nullable|integer',
            'landmark' => 'nullable|string|max:255',
            'branch_name' => 'nullable|string|max:100',
            'pickup_date' => 'nullable|string|max:20',
            'pickup_time' => 'nullable|string|max:50',
            'pickup_time_start' => 'nullable|string|max:10',
            'someone_else' => 'nullable|boolean',
            'recipient_name' => 'nullable|string|max:100',
            'recipient_phone' => 'nullable|string|max:50',
        ]);

        $payload = $this->payload($request);
        $lines = $payload['items'] ?? [];
        if (empty($lines)) {
            return response()->json(['success' => false, 'message' => 'Your cart is empty'], 422);
        }

        $pickupOnlyCodes = pickupOnlyCategoryCodes();
        $pickupLines = array_values(array_filter($lines, fn ($l) => in_array((string) ($l['ecommerce_category_code'] ?? ''), $pickupOnlyCodes, true)));
        $deliveryLines = array_values(array_filter($lines, fn ($l) => !in_array((string) ($l['ecommerce_category_code'] ?? ''), $pickupOnlyCodes, true)));

        $isDelivery = $validated['delivery_type'] === 'delivery';

        // Split cold-chain items (meat/dairy/frozen) into a separate pickup order.
        $ordersToCreate = [];
        if ($isDelivery) {
            if (empty($pickupLines)) {
                $ordersToCreate[] = ['type' => 'delivery', 'lines' => $lines];
            } elseif (empty($deliveryLines)) {
                $ordersToCreate[] = ['type' => 'pickup', 'lines' => $lines];
            } else {
                $ordersToCreate[] = ['type' => 'delivery', 'lines' => $deliveryLines];
                $ordersToCreate[] = ['type' => 'pickup', 'lines' => $pickupLines];
            }
        } else {
            $ordersToCreate[] = ['type' => 'pickup', 'lines' => $lines];
        }

        $hasPickupOrder = collect($ordersToCreate)->contains(fn ($o) => $o['type'] === 'pickup');

        if ($hasPickupOrder) {
            $branch = pickupBranchByName((string) ($validated['branch_name'] ?? ''));
            if (!$branch || $branch['name'] !== 'Majidiyah') {
                return response()->json(['success' => false, 'message' => __('checkout.branch_unavailable')], 422);
            }
            if (empty($validated['pickup_date']) || empty($validated['pickup_time'])) {
                return response()->json(['success' => false, 'message' => __('checkout.select_time_slot')], 422);
            }
            $today = now()->format('Y-m-d');
            if ($validated['pickup_date'] < $today) {
                return response()->json(['success' => false, 'message' => __('checkout.pickup_date_past')], 422);
            }
            if ($validated['pickup_date'] === $today) {
                $start = (string) $request->input('pickup_time_start', '');
                if (!preg_match('/^([01]?\d|2[0-3]):([0-5]\d)$/', $start, $m)) {
                    return response()->json(['success' => false, 'message' => __('checkout.time_slot_unavailable')], 422);
                }
                $slotStart = now()->setTime((int) $m[1], (int) $m[2], 0);
                if ($slotStart->lessThan(now()->addHours(6))) {
                    return response()->json(['success' => false, 'message' => __('checkout.time_slot_unavailable')], 422);
                }
            }
        }

        $addressLabel = null;
        $addressFull = null;
        if ($isDelivery && !empty($validated['address_id'])) {
            $addr = UserAddress::where('user_id', $user->id)->find($validated['address_id']);
            if ($addr) {
                $addressLabel = $addr->label ?: 'Delivery';
                $addressFull = collect([$addr->address_line1, $addr->city, $addr->state, $addr->country])
                    ->filter()->join(', ');
            }
        }

        $recipientName = !empty($validated['someone_else']) ? ($validated['recipient_name'] ?? null) : null;
        $recipientPhone = !empty($validated['someone_else']) ? ($validated['recipient_phone'] ?? null) : null;
        $splitGroup = count($ordersToCreate) > 1 ? (string) Str::uuid() : null;

        try {
            $created = DB::connection('mysql')->transaction(function () use ($ordersToCreate, $validated, $addressLabel, $addressFull, $recipientName, $recipientPhone, $splitGroup, $user) {
                $out = [];

                foreach ($ordersToCreate as $spec) {
                    $type = $spec['type'];
                    $orderLines = $spec['lines'];

                    $subtotal = array_sum(array_map(fn ($l) => (float) ($l['price'] ?? 0) * (int) ($l['qty'] ?? 1), $orderLines));
                    $shipping = $type === 'pickup' ? 0 : ($subtotal >= 100 ? 0 : 10);
                    $total = round($subtotal + $shipping, 2);

                    $order = Order::create([
                        'user_id' => $user->id,
                        'order_number' => Order::generateNumber(),
                        'status_code' => 'pending',
                        'delivery_type' => $type,
                        'payment_method' => $validated['payment_method'],
                        'split_group' => $splitGroup,
                        'subtotal' => $subtotal,
                        'shipping' => $shipping,
                        'total' => $total,
                        'address_label' => $type === 'delivery' ? $addressLabel : null,
                        'address_full' => $type === 'delivery' ? $addressFull : null,
                        'landmark' => $type === 'delivery' ? ($validated['landmark'] ?? null) : null,
                        'recipient_name' => $type === 'delivery' ? $recipientName : null,
                        'recipient_phone' => $type === 'delivery' ? $recipientPhone : null,
                        'branch_name' => $type === 'pickup' ? ($validated['branch_name'] ?? null) : null,
                        'pickup_date' => $type === 'pickup' ? ($validated['pickup_date'] ?? null) : null,
                        'pickup_time' => $type === 'pickup' ? ($validated['pickup_time'] ?? null) : null,
                    ]);

                    foreach ($orderLines as $line) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'item_no' => (string) ($line['item_no'] ?? ''),
                            'uom' => (string) ($line['uom'] ?? $line['unit'] ?? ''),
                            'barcode' => (string) ($line['barcode'] ?? ''),
                            'product_name' => (string) ($line['name'] ?? ''),
                            'price' => (float) ($line['price'] ?? 0),
                            'qty' => (int) ($line['qty'] ?? 1),
                            'subtotal' => round((float) ($line['price'] ?? 0) * (int) ($line['qty'] ?? 1), 2),
                        ]);
                    }

                    $out[] = $order;
                }

                return $out;
            });
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Could not place order'], 500);
        }

        $primary = $created[0];
        $isSplit = count($created) > 1;
        $paymentTotal = array_sum(array_map(fn ($o) => (float) $o->total, $created));

        if (!Order::isOnlinePayment($validated['payment_method'])) {
            $this->persist($request, []);
        }

        return response()->json([
            'success' => true,
            'is_split' => $isSplit,
            'order_id' => $primary->id,
            'order_number' => $primary->order_number,
            'total' => $paymentTotal,
            'orders' => array_map(fn ($o) => [
                'order_id' => $o->id,
                'order_number' => $o->order_number,
                'delivery_type' => $o->delivery_type,
                'total' => (float) $o->total,
            ], $created),
        ]);
    }

    /**
     * Signed URL for the hosted Moyasar card form (opened in the app's WebView).
     */
    public function paymentUrl(Request $request, $id): JsonResponse
    {
        $user = $this->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Login required'], 401);
        }

        $order = Order::where('user_id', $user->id)->find($id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        return response()->json([
            'success' => true,
            'url' => \Illuminate\Support\Facades\URL::temporarySignedRoute('payment.mobile', now()->addMinutes(30), ['order' => $order->id]),
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total' => (float) $order->total,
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

    protected function cartFor(Request $request): array
    {
        if ($user = $this->user()) {
            $cart = [];
            foreach (CartItem::where('user_id', $user->id)->get(['item_no', 'uom', 'barcode', 'qty']) as $r) {
                $cart[$r->item_no . '|' . $r->uom . '|' . $r->barcode] = (int) $r->qty;
            }
            return $cart;
        }
        $guestId = $this->guestId($request);
        return $guestId === '' ? [] : (Cache::get('guest_cart_' . $guestId, []) ?? []);
    }

    protected function persist(Request $request, array $cart): void
    {
        if ($user = $this->user()) {
            CartItem::where('user_id', $user->id)->delete();
            foreach ($cart as $key => $qty) {
                [$itemNo, $uom, $barcode] = array_pad(explode('|', (string) $key, 3), 3, '');
                CartItem::create([
                    'user_id' => $user->id,
                    'item_no' => $itemNo,
                    'uom' => $uom,
                    'barcode' => $barcode,
                    'qty' => (int) $qty,
                ]);
            }
            return;
        }
        $guestId = $this->guestId($request);
        if ($guestId !== '') {
            Cache::put('guest_cart_' . $guestId, $cart, now()->addDays(30));
        }
    }

    protected function applyLocale(Request $request): string
    {
        $locale = in_array($request->query('locale'), ['en', 'ar'], true)
            ? (string) $request->query('locale')
            : 'en';

        App::setLocale($locale);

        return $locale;
    }

    protected function payload(Request $request): array
    {
        $this->applyLocale($request);
        $cart = $this->cartFor($request);
        if (!$cart) {
            return ['items' => [], 'count' => 0, 'subtotal' => 0];
        }

        $items = Item::whereIn('item_no', array_map(fn($k) => explode('|', (string) $k)[0], array_keys($cart)))
            ->where('has_image', true)
            ->where('status', 'active')
            ->get();

        $lines = [];
        $subtotal = 0.0;
        foreach ($cart as $key => $qty) {
            [$itemNo, $uom, $barcode] = array_pad(explode('|', (string) $key, 3), 3, '');
            $item = $items->first(fn($i) => $i->item_no === $itemNo && $i->unit_of_measure_code === $uom && (string) $i->barcode_no === $barcode);
            if (!$item) $item = $items->first(fn($i) => $i->item_no === $itemNo);
            if (!$item || isItemBlocked($item->item_category_code)) continue;

            $p = productToArray($item);
            $unitPrice = round((float) ($p['price_value'] ?? $item->sales_price), 2);
            $offer = activeOfferLine((string) $item->barcode_no, $item->item_no, $item->unit_of_measure_code);
            $maxQty = $this->maxQtyFor($item, $offer);
            $lines[] = [
                'item_no' => $itemNo,
                'uom' => $p['unit'],
                'barcode' => $p['barcode'],
                'name' => $p['name'],
                'price' => $unitPrice,
                'price_text' => $p['price'],
                'original_price' => $p['original_price'] ?? null,
                'offer_badge' => $p['offer_badge'] ?? null,
                'offer_min_qty' => $p['offer_min_qty'] ?? null,
                'offer_max_qty' => $maxQty, // null when no cap, else the cap
                'unit' => $p['unit'],
                'image' => $p['image'],
                'icon' => $p['icon'],
                'qty' => (int) $qty,
                'max_qty' => $maxQty,
                'ecommerce_category_code' => $item->ecommerce_category_code ?? '',
                'pickup_only' => in_array((string) ($item->ecommerce_category_code ?? ''), pickupOnlyCategoryCodes(), true),
            ];
            $subtotal += $unitPrice * (int) $qty;
        }

        return [
            'items' => $lines,
            'count' => array_sum($cart),
            'subtotal' => round($subtotal, 2),
        ];
    }
}
