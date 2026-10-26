<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ReturnRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnRequestController extends Controller
{
    /**
     * Customer submits a return request for a delivered order (full or partial).
     */
    public function store(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => __('account.return_login_required')], 401);
        }

        $validated = $request->validate([
            'order_id' => 'required|integer',
            'reason' => 'required|string|max:1000',
            'items' => 'nullable|array',
            'items.*.item_no' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $order = Order::where('user_id', $user->id)->findOrFail($validated['order_id']);

        if ($order->status_code !== 'delivered') {
            return response()->json(['success' => false, 'message' => __('account.return_only_delivered')], 422);
        }

        if (ReturnRequest::where('order_id', $order->id)->whereIn('status', [ReturnRequest::STATUS_PENDING_REVIEW, ReturnRequest::STATUS_APPROVED_PENDING_ADMIN])->exists()) {
            return response()->json(['success' => false, 'message' => __('account.return_already_requested')], 422);
        }

        $result = ReturnRequest::createFor($user, $order, $validated['reason'], $validated['items'] ?? null);

        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 422);
        }

        $returnRequest = $result['return_request'];

        return response()->json([
            'success' => true,
            'message' => __('account.return_success'),
            'return_request' => [
                'id' => $returnRequest->id,
                'status' => $returnRequest->status,
            ],
        ]);
    }
}
