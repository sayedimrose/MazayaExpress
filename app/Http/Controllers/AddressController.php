<?php

namespace App\Http\Controllers;

use App\Models\System\ActivityLog;
use App\Models\System\UserAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = UserAddress::where('user_id', Auth::id());

        if ($request->has('default')) {
            $address = (clone $query)->where('is_default', true)->first();
            if (!$address) {
                $address = (clone $query)->latest()->first();
            }
            return response()->json([
                'success' => true,
                'address' => $address,
            ]);
        }

        $addresses = $query->latest()->get();

        return response()->json([
            'success' => true,
            'addresses' => $addresses,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'label' => 'nullable|string|max:100',
            'type' => ['nullable', Rule::in(['billing', 'shipping', 'both'])],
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

        $hasExisting = UserAddress::where('user_id', Auth::id())->exists();
        $makeDefault = !$hasExisting || !empty($validated['is_default']);

        if ($makeDefault) {
            UserAddress::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        $address = UserAddress::create([
            'user_id' => Auth::id(),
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

        ActivityLog::create([
            'user_id' => Auth::id(),
            'log_type' => 'info',
            'action' => 'address_saved',
            'description' => "User saved address: {$address->label} - {$address->address_line1}, {$address->city}",
            'module' => 'address',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'address' => $address,
        ]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $address = UserAddress::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'label' => 'nullable|string|max:100',
            'type' => ['nullable', Rule::in(['billing', 'shipping', 'both'])],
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
            UserAddress::where('user_id', Auth::id())->where('id', '!=', $id)->update(['is_default' => false]);
        }

        $address->fill($validated)->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'log_type' => 'info',
            'action' => 'address_updated',
            'description' => "User updated address: {$address->label} - {$address->address_line1}, {$address->city}",
            'module' => 'address',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'address' => $address,
        ]);
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $address = UserAddress::where('user_id', Auth::id())->findOrFail($id);

        $wasDefault = $address->is_default;

        $address->delete();

        if ($wasDefault) {
            $next = UserAddress::where('user_id', Auth::id())->latest()->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'log_type' => 'warning',
            'action' => 'address_deleted',
            'description' => "User deleted address: {$address->label} - {$address->address_line1}, {$address->city}",
            'module' => 'address',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('addresses.deleted'),
        ]);
    }
}
