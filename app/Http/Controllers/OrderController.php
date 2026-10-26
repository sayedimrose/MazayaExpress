<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\ReturnRequest;
use App\Models\System\UserAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items')
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->map(fn ($o) => $this->payload($o))
            ->values();

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        if (!$user->phone_verified_at) {
            return response()->json([
                'success' => false,
                'message' => __('checkout.phone_verification_required'),
                'needs_verification' => true,
            ], 422);
        }

        $validated = $request->validate([
            'delivery_type' => 'required|in:delivery,pickup',
            'payment_method' => 'required|in:cod,card,apple',
            'address_id' => 'nullable|integer',
            'landmark' => 'nullable|string|max:255',
            'someone_else' => 'nullable|boolean',
            'recipient_name' => 'nullable|string|max:100',
            'recipient_phone' => 'nullable|string|max:50',
            'branch_name' => 'nullable|string|max:100',
            'pickup_date' => 'nullable|string|max:20',
            'pickup_time' => 'nullable|string|max:50',
            'pickup_time_start' => 'nullable|string|max:10',
        ]);

        $lines = cartLines();
        if (!$lines) {
            return response()->json(['success' => false, 'message' => __('checkout.order_empty_cart')], 422);
        }

        $pickupOnlyCodes = pickupOnlyCategoryCodes();
        $pickupLines = array_values(array_filter($lines, fn ($l) => in_array((string) ($l['ecommerce_category_code'] ?? ''), $pickupOnlyCodes, true)));
        $deliveryLines = array_values(array_filter($lines, fn ($l) => !in_array((string) ($l['ecommerce_category_code'] ?? ''), $pickupOnlyCodes, true)));

        $isDelivery = $validated['delivery_type'] === 'delivery';

        // When a home delivery contains cold-chain items (meat/dairy/frozen) we
        // split it into a delivery order + a mandatory store-pickup order.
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
            $addr = UserAddress::where('user_id', Auth::id())->find($validated['address_id']);
            if ($addr) {
                $addressLabel = $addr->label ?: 'Delivery';
                $addressFull = collect([
                    $addr->address_line1,
                    $addr->city,
                    $addr->state,
                    $addr->postal_code,
                    $addr->country,
                ])->filter()->join(', ');
            }
        }

        $recipientName = !empty($validated['someone_else']) ? ($validated['recipient_name'] ?? null) : null;
        $recipientPhone = !empty($validated['someone_else']) ? ($validated['recipient_phone'] ?? null) : null;
        $splitGroup = count($ordersToCreate) > 1 ? (string) Str::uuid() : null;

        try {
            $created = DB::connection('mysql')->transaction(function () use ($ordersToCreate, $validated, $addressLabel, $addressFull, $recipientName, $recipientPhone, $splitGroup) {
                $out = [];

                foreach ($ordersToCreate as $spec) {
                    $type = $spec['type'];
                    $orderLines = $spec['lines'];

                    $subtotal = cartSubtotal($orderLines);
                    $shipping = $type === 'pickup' ? 0 : ($subtotal >= 100 ? 0 : 10);
                    $total = $subtotal + $shipping;

                    $order = $this->persistOrder([
                        'user_id' => Auth::id(),
                        'order_number' => Order::generateNumber(),
                        'status_code' => 'pending',
                        'delivery_type' => $type,
                        'payment_method' => $validated['payment_method'],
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
                        'split_group' => $splitGroup,
                    ], $orderLines);

                    $out[] = $order;
                }

                return $out;
            });
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => __('checkout.order_place_failed')], 500);
        }

        $primary = $created[0];
        $isSplit = count($created) > 1;
        $paymentTotal = array_sum(array_map(fn ($o) => (float) $o->total, $created));

        if (Order::isOnlinePayment($primary->payment_method)) {
            // Card payment happens next on the Moyasar form — keep the cart until
            // the payment is verified, and remember which order is being paid.
            session(['moyasar_order_id' => $primary->id]);
        } else {
            cartClear();
        }

        foreach ($created as $order) {
            try {
                app(\App\Support\ActivityRecorder::class)->activity(
                    Auth::id(),
                    'order_placed',
                    "Placed order {$order->order_number}",
                    'order',
                    'info',
                    [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'total' => (float) $order->total,
                        'subtotal' => (float) $order->subtotal,
                        'shipping' => (float) $order->shipping,
                        'delivery_type' => $order->delivery_type,
                        'payment_method' => $order->payment_method,
                        'item_count' => $order->items()->count(),
                        'split_group' => $order->split_group,
                    ],
                    null,
                    null,
                    'order',
                    (string) $order->id
                );
            } catch (\Throwable $e) {
                // analytics must never break checkout
            }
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

    protected function persistOrder(array $fields, array $lines): Order
    {
        $order = Order::create($fields);

        foreach ($lines as $line) {
            OrderItem::create([
                'order_id' => $order->id,
                'item_no' => $line['item_no'],
                'uom' => $line['uom'],
                'barcode' => $line['barcode'],
                'product_name' => $line['name'],
                'price' => $line['price'],
                'qty' => $line['qty'],
                'subtotal' => round($line['price'] * $line['qty'], 2),
            ]);
        }

        return $order;
    }

    public function reorder(Request $request, $id): JsonResponse
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        foreach ($order->items as $item) {
            cartAdd($item->item_no, $item->uom, $item->barcode, max(1, (int) $item->qty));
        }

        return response()->json([
            'success' => true,
            'count' => cartCount(),
        ]);
    }

    protected function payload(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status_code,
            'status_label' => OrderStatus::labelFor($order->status_code),
            'status_badge' => OrderStatus::badgeFor($order->status_code),
            'created_at' => $order->created_at ? $order->created_at->toISOString() : null,
            'delivery_type' => $order->delivery_type,
            'payment_method' => $order->payment_method,
            'subtotal' => (float) $order->subtotal,
            'shipping' => (float) $order->shipping,
            'total' => (float) $order->total,
            'address' => $order->address_full,
            'address_label' => $order->address_label,
            'branch_name' => $order->branch_name,
            'branch_maps_url' => $order->delivery_type === 'pickup' ? pickupBranchLink($order->branch_name) : null,
            'return_status' => $this->returnStatusFor($order),
            'can_return' => $order->status_code === 'delivered' && !ReturnRequest::where('order_id', $order->id)->whereIn('status', [ReturnRequest::STATUS_PENDING_REVIEW, ReturnRequest::STATUS_APPROVED_PENDING_ADMIN])->exists(),
            'items_count' => $order->items->count(),
            'items' => $order->items->map(fn ($i) => $this->itemPayload($i))->values(),
        ];
    }

    protected function returnStatusFor(Order $order): ?string
    {
        return ReturnRequest::where('order_id', $order->id)->latest('id')->value('status');
    }

    protected function itemPayload(OrderItem $item): array
    {
        $visual = $this->visualFor($item->item_no, $item->uom, $item->barcode);

        return [
            'item_no' => $item->item_no,
            'uom' => $item->uom,
            'barcode' => $item->barcode,
            'product_name' => $visual['name'] ?: $item->product_name,
            'product_image' => $visual['image'],
            'product_icon_svg' => $visual['icon_svg'],
            'quantity' => (int) $item->qty,
            'price' => (float) $item->price,
            'subtotal' => (float) $item->subtotal,
        ];
    }

    protected function visualFor(string $itemNo, string $uom, string $barcode): array
    {
        $query = Item::where('item_no', $itemNo)
            ->when($uom !== '', fn ($q) => $q->where('unit_of_measure_code', $uom))
            ->when($barcode !== '', fn ($q) => $q->where('barcode_no', $barcode));

        $item = $query->first();
        if (!$item) {
            $item = Item::where('item_no', $itemNo)->first();
        }
        if (!$item) {
            return ['image' => null, 'icon_svg' => categoryIcon('default', 'w-5 h-5'), 'name' => null];
        }

        $p = productToArray($item);
        return [
            'image' => $p['image'],
            'icon_svg' => categoryIcon($p['icon'], 'w-5 h-5'),
            'name' => $p['name'],
        ];
    }
}
