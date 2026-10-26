<?php

namespace App\Http\Controllers;

use App\Models\System\UserPaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentMethodController extends Controller
{
    public function index(): JsonResponse
    {
        $methods = UserPaymentMethod::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(fn ($m) => [
                'id' => $m->id,
                'brand' => $m->brand,
                'masked' => $m->masked_number,
                'expiry' => $m->expiry,
                'is_default' => $m->is_default,
            ]);

        return response()->json([
            'success' => true,
            'methods' => $methods,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:50',
            'number' => 'required|string|max:19',
            'expiry' => 'required|string|max:10',
        ]);

        $last4 = substr(preg_replace('/\s+/', '', $validated['number']), -4);

        $hasExisting = UserPaymentMethod::where('user_id', Auth::id())->exists();
        $makeDefault = !$hasExisting || !empty($validated['is_default']);

        if ($makeDefault) {
            UserPaymentMethod::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        $method = UserPaymentMethod::create([
            'user_id' => Auth::id(),
            'brand' => $validated['brand'],
            'masked_number' => '•••• ' . $last4,
            'expiry' => $validated['expiry'],
            'is_default' => $makeDefault,
        ]);

        return response()->json([
            'success' => true,
            'method' => [
                'id' => $method->id,
                'brand' => $method->brand,
                'masked' => $method->masked_number,
                'expiry' => $method->expiry,
                'is_default' => $method->is_default,
            ],
        ]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $method = UserPaymentMethod::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'brand' => 'sometimes|required|string|max:50',
            'expiry' => 'sometimes|required|string|max:10',
            'is_default' => 'nullable|boolean',
        ]);

        if (!empty($validated['is_default'])) {
            UserPaymentMethod::where('user_id', Auth::id())
                ->where('id', '!=', $id)
                ->update(['is_default' => false]);
        }

        $method->fill($validated)->save();

        return response()->json([
            'success' => true,
            'method' => [
                'id' => $method->id,
                'brand' => $method->brand,
                'masked' => $method->masked_number,
                'expiry' => $method->expiry,
                'is_default' => $method->is_default,
            ],
        ]);
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $method = UserPaymentMethod::where('user_id', Auth::id())->findOrFail($id);

        $wasDefault = $method->is_default;

        $method->delete();

        if ($wasDefault) {
            $next = UserPaymentMethod::where('user_id', Auth::id())->latest()->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment method removed.',
        ]);
    }
}
