<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\PushToken;
use App\Models\ReturnRequest;
use App\Models\System\UserAddress;
use App\Models\System\UserPaymentMethod;
use App\Models\System\UserProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MobileAccountController extends Controller
{
    public function orders(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $orders = Order::where('user_id', $user->id)
            ->with('items')
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->map(fn($o) => [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'status' => $o->status_code,
                'status_label' => OrderStatus::labelFor($o->status_code),
                'payment_status' => $o->payment_status,
                'payment_error' => $o->payment_error,
                'total' => (float) $o->total,
                'created_at' => $o->created_at ? $o->created_at->toISOString() : null,
                'delivery_type' => $o->delivery_type,
                'payment_method' => $o->payment_method,
                'items_count' => $o->items->count(),
            ])
            ->values();

        return response()->json(['success' => true, 'orders' => $orders]);
    }

    public function order(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $order = Order::where('user_id', $user->id)->with('items')->find($id);
        if (!$order) return response()->json(['success' => false, 'message' => 'Order not found'], 404);

        return response()->json(['success' => true, 'order' => $this->orderPayload($order)]);
    }

    /**
     * Reorder — push every line of a past order back into the customer's cart
     * (quantities are merged with anything already in the cart, capped at 99).
     */
    public function reorder(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $order = Order::where('user_id', $user->id)->with('items')->find($id);
        if (!$order) return response()->json(['success' => false, 'message' => 'Order not found'], 404);

        $cart = [];
        foreach (CartItem::where('user_id', $user->id)->get(['item_no', 'uom', 'barcode', 'qty']) as $row) {
            $cart[$row->item_no . '|' . $row->uom . '|' . $row->barcode] = (int) $row->qty;
        }

        $added = 0;
        foreach ($order->items as $line) {
            $key = $line->item_no . '|' . $line->uom . '|' . (string) $line->barcode;
            $cart[$key] = min(99, (int) ($cart[$key] ?? 0) + max(1, (int) $line->qty));
            $added++;
        }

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

        return response()->json([
            'success' => true,
            'message' => 'Items added to your cart',
            'added' => $added,
        ]);
    }

    public function requestReturn(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $validated = $request->validate([
            'order_id' => 'required|integer',
            'reason' => 'required|string|max:1000',
            'items' => 'nullable|array',
            'items.*.item_no' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $order = Order::where('user_id', $user->id)->findOrFail($validated['order_id']);

        if ($order->status_code !== 'delivered') {
            return response()->json(['success' => false, 'message' => 'Only delivered orders can be returned.'], 422);
        }

        if (ReturnRequest::where('order_id', $order->id)->whereIn('status', [ReturnRequest::STATUS_PENDING_REVIEW, ReturnRequest::STATUS_APPROVED_PENDING_ADMIN])->exists()) {
            return response()->json(['success' => false, 'message' => 'A return request already exists for this order.'], 422);
        }

        $result = ReturnRequest::createFor($user, $order, $validated['reason'], $validated['items'] ?? null);
        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Return request submitted.',
            'return_request' => ['id' => $result['return_request']->id, 'status' => $result['return_request']->status],
        ]);
    }


    /**
     * Full order payload used by the app's order-details / tracking screen.
     */
    protected function orderPayload(Order $o): array
    {
        $items = $o->items->map(function ($line) {
            $item = Item::where('item_no', $line->item_no)
                ->when((string) $line->uom !== '', fn($q) => $q->where('unit_of_measure_code', $line->uom))
                ->when((string) $line->barcode !== '', fn($q) => $q->where('barcode_no', $line->barcode))
                ->first();

            if (!$item) {
                $item = Item::where('item_no', $line->item_no)->first();
            }

            $visual = $item ? productToArray($item) : null;

            return [
                'item_no' => $line->item_no,
                'uom' => $line->uom,
                'barcode' => $line->barcode,
                'name' => $line->product_name ?: ($visual['name'] ?? $line->item_no),
                'price' => (float) $line->price,
                'qty' => (int) $line->qty,
                'subtotal' => (float) $line->subtotal,
                'unit' => $visual['unit'] ?? $line->uom,
                'image' => $visual['image'] ?? null,
                'icon' => $visual['icon'] ?? null,
            ];
        })->values();

        // Tracking timeline: every active status up to the current one is "done".
        $currentSort = (int) (OrderStatus::where('code', $o->status_code)->value('sort_order') ?? 0);
        $timeline = OrderStatus::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['code', 'label_en', 'label_ar', 'sort_order'])
            ->map(fn($s) => [
                'code' => $s->code,
                'label' => OrderStatus::labelFor($s->code),
                'done' => $currentSort > 0 && (int) $s->sort_order <= $currentSort,
                'current' => $s->code === $o->status_code,
            ])
            ->values();

        return [
            'id' => $o->id,
            'order_number' => $o->order_number,
            'status' => $o->status_code,
            'status_label' => OrderStatus::labelFor($o->status_code),
            'status_badge' => OrderStatus::badgeFor($o->status_code),
            'payment_status' => $o->payment_status,
            'payment_error' => $o->payment_error,
            'payment_method' => $o->payment_method,
            'delivery_type' => $o->delivery_type,
            'subtotal' => (float) $o->subtotal,
            'shipping' => (float) $o->shipping,
            'discount' => (float) $o->discount,
            'total' => (float) $o->total,
            'address_label' => $o->address_label,
            'address_full' => $o->address_full,
            'landmark' => $o->landmark,
            'recipient_name' => $o->recipient_name,
            'recipient_phone' => $o->recipient_phone,
            'branch_name' => $o->branch_name,
            'pickup_date' => $o->pickup_date,
            'pickup_time' => $o->pickup_time,
            'paid_at' => $o->paid_at ? \Illuminate\Support\Carbon::parse($o->paid_at)->toISOString() : null,
            'created_at' => $o->created_at ? $o->created_at->toISOString() : null,
            'items' => $items,
            'items_count' => $items->count(),
            'return_status' => ReturnRequest::where('order_id', $o->id)->latest('id')->value('status'),
            'can_return' => $o->status_code === 'delivered' && !ReturnRequest::where('order_id', $o->id)->whereIn('status', [ReturnRequest::STATUS_PENDING_REVIEW, ReturnRequest::STATUS_APPROVED_PENDING_ADMIN])->exists(),
            'timeline' => $timeline,
        ];
    }

    /**
     * Register (or refresh) the device's FCM token so order-status pushes reach it.
     */
    public function registerPushToken(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $validated = $request->validate([
            'token' => 'required|string|max:191',
            'platform' => 'nullable|string|max:20',
        ]);

        $token = trim($validated['token']);

        // One device = one row, so signing in on the same phone doesn't duplicate pushes.
        PushToken::where('token', $token)->where('user_id', '!=', $user->id)->delete();

        PushToken::updateOrCreate(
            ['token' => $token],
            ['user_id' => $user->id, 'platform' => $validated['platform'] ?? 'android']
        );

        return response()->json(['success' => true, 'push_enabled' => true]);
    }

    public function addresses(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $addresses = UserAddress::where('user_id', $user->id)->latest()->get()
            ->map(fn($a) => $this->addressPayload($a))
            ->values();

        return response()->json(['success' => true, 'addresses' => $addresses]);
    }

    public function defaultAddress(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => true, 'address' => null]);

        $address = UserAddress::where('user_id', $user->id)->where('is_default', true)->first()
            ?? UserAddress::where('user_id', $user->id)->latest()->first();

        return response()->json([
            'success' => true,
            'address' => $address ? $this->addressPayload($address) : null,
        ]);
    }

    public function storeAddress(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $validated = $request->validate([
            'label' => 'nullable|string|max:100',
            'type' => 'nullable|in:billing,shipping,both',
            'address_line1' => 'required|string|max:500',
            'address_line2' => 'nullable|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_default' => 'nullable|boolean',
            'house_apt' => 'nullable|string|max:100',
            'room_office' => 'nullable|string|max:100',
            'landmark' => 'nullable|string|max:255',
        ]);

        $hasExisting = UserAddress::where('user_id', $user->id)->exists();
        $makeDefault = !$hasExisting || !empty($validated['is_default']);
        if ($makeDefault) {
            UserAddress::where('user_id', $user->id)->update(['is_default' => false]);
        }

        $address = UserAddress::create([
            'user_id' => $user->id,
            'label' => $validated['label'] ?? 'Home',
            'type' => $validated['type'] ?? 'both',
            'address_line1' => $validated['address_line1'],
            'address_line2' => $validated['address_line2'] ?? null,
            'city' => $validated['city'],
            'state' => $validated['state'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'country' => $validated['country'] ?? 'Saudi Arabia',
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'is_default' => $makeDefault,
            'house_apt' => $validated['house_apt'] ?? null,
            'room_office' => $validated['room_office'] ?? null,
            'landmark' => $validated['landmark'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'address' => $this->addressPayload($address),
        ]);
    }

    public function updateAddress(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $address = UserAddress::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'label' => 'nullable|string|max:100',
            'type' => 'nullable|in:billing,shipping,both',
            'address_line1' => 'sometimes|required|string|max:500',
            'address_line2' => 'nullable|string|max:500',
            'city' => 'sometimes|required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_default' => 'nullable|boolean',
            'house_apt' => 'nullable|string|max:100',
            'room_office' => 'nullable|string|max:100',
            'landmark' => 'nullable|string|max:255',
        ]);

        if (!empty($validated['is_default'])) {
            UserAddress::where('user_id', $user->id)
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $address->fill($validated)->save();

        return response()->json([
            'success' => true,
            'address' => $this->addressPayload($address),
        ]);
    }

    public function deleteAddress(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $address = UserAddress::where('user_id', $user->id)->findOrFail($id);
        $wasDefault = (bool) $address->is_default;

        $address->delete();

        if ($wasDefault) {
            $next = UserAddress::where('user_id', $user->id)->latest()->first();
            if ($next) $next->update(['is_default' => true]);
        }

        return response()->json(['success' => true]);
    }

    public function setDefaultAddress(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $address = UserAddress::where('user_id', $user->id)->findOrFail($id);

        UserAddress::where('user_id', $user->id)
            ->where('id', '!=', $address->id)
            ->update(['is_default' => false]);

        $address->is_default = true;
        $address->save();

        return response()->json([
            'success' => true,
            'address' => $this->addressPayload($address),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:190'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'in:male,female,other'],
            'age' => ['nullable', 'integer', 'min:1', 'max:150'],
        ]);

        if (array_key_exists('name', $validated)) {
            $user->name = $validated['name'];
        }
        if (array_key_exists('email', $validated)) {
            // Only update if actually changed — triggers re-verification logic
            if ($validated['email'] !== $user->email) {
                $user->email = $validated['email'];
                $user->email_verified_at = null;
            }
        }
        if (array_key_exists('phone', $validated)) {
            $normalized = preg_replace('/[^0-9+]/', '', $validated['phone']);
            if ($normalized !== $user->phone) {
                $user->phone = $normalized;
                $user->phone_verified_at = null;
            }
        }

        $user->save();

        // Gender + age live on the linked user profile (same as the website).
        if (array_key_exists('gender', $validated) || array_key_exists('age', $validated)) {
            $profile = $user->profile;
            if (!$profile) {
                $profile = new UserProfile(['user_id' => $user->id]);
            }
            if (array_key_exists('gender', $validated)) {
                $profile->gender = $validated['gender'] ?: null;
            }
            if (array_key_exists('age', $validated)) {
                $profile->date_of_birth = $validated['age']
                    ? now()->subYears((int) $validated['age'])->format('Y-m-d')
                    : null;
            }
            $profile->save();
        }

        $user->load('profile');

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'phone_verified' => !is_null($user->phone_verified_at),
                'email_verified' => !is_null($user->email_verified_at),
                'gender' => $user->profile?->gender,
                'age' => $user->profile?->date_of_birth?->age,
            ],
        ]);
    }

    public function paymentMethods(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $methods = UserPaymentMethod::where('user_id', $user->id)->latest()->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'brand' => $m->brand,
                'masked' => $m->masked_number,
                'expiry' => $m->expiry,
                'is_default' => (bool) $m->is_default,
            ])
            ->values();

        return response()->json(['success' => true, 'methods' => $methods]);
    }

    protected function addressPayload(UserAddress $a): array
    {
        return [
            'id' => $a->id,
            'label' => $a->label,
            'type' => $a->type,
            'line1' => $a->address_line1,
            'line2' => $a->address_line2,
            'city' => $a->city,
            'state' => $a->state,
            'postal_code' => $a->postal_code,
            'country' => $a->country,
            'house_apt' => $a->house_apt,
            'room_office' => $a->room_office,
            'landmark' => $a->landmark,
            'latitude' => $a->latitude !== null ? (float) $a->latitude : null,
            'longitude' => $a->longitude !== null ? (float) $a->longitude : null,
            'full' => collect([$a->address_line1, $a->city, $a->state, $a->country])->filter()->join(', '),
            'is_default' => (bool) $a->is_default,
        ];
    }
}
