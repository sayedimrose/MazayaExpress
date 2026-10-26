<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\System\CustomerNotification;
use App\Support\NotificationRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * In-app notification feed for the app's top-bar bell.
 *
 * Only the customer-facing rows of `customer_notifications` (channel `in_app`)
 * are returned, so OTP / password-reset audit entries never show up there.
 * No Firebase credentials are needed — the app simply fetches this list.
 */
class MobileNotificationController extends Controller
{
    protected const PER_PAGE = 50;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $items = CustomerNotification::where('user_id', $user->id)
            ->where('channel', NotificationRecorder::CHANNEL_IN_APP)
            ->orderByDesc('id')
            ->limit(self::PER_PAGE)
            ->get()
            ->map(fn($n) => $this->payload($n))
            ->values();

        $unread = CustomerNotification::where('user_id', $user->id)
            ->where('channel', NotificationRecorder::CHANNEL_IN_APP)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'notifications' => $items,
            'unread_count' => $unread,
        ]);
    }

    /** Mark a single notification as read (idempotent). */
    public function markRead(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        $notification = CustomerNotification::where('user_id', $user->id)
            ->where('channel', NotificationRecorder::CHANNEL_IN_APP)
            ->find($id);

        if (!$notification) return response()->json(['success' => false, 'message' => 'Notification not found'], 404);

        if (!$notification->read_at) {
            $notification->read_at = now();
            $notification->save();
        }

        return response()->json(['success' => true]);
    }

    /** Clear the whole feed's unread dots. */
    public function markAllRead(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);

        CustomerNotification::where('user_id', $user->id)
            ->where('channel', NotificationRecorder::CHANNEL_IN_APP)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    /** Shape one row for the app (metadata flattened so taps can deep-link). */
    protected function payload(CustomerNotification $n): array
    {
        $meta = is_array($n->metadata) ? $n->metadata : [];

        return [
            'id' => $n->id,
            'type' => $n->type,
            'title' => $n->title ?: ($meta['status'] ?? 'Update'),
            'message' => $n->message,
            'order_number' => $meta['order_number'] ?? null,
            'status' => $meta['status'] ?? null,
            'status_code' => $meta['status_code'] ?? null,
            'read' => $n->read_at !== null,
            'created_at' => $n->created_at ? $n->created_at->toISOString() : null,
        ];
    }
}
