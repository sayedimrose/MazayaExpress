<?php

namespace App\Models;

use App\Models\System\User;
use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    protected $connection = 'mysql';

    protected $table = 'return_requests';

    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_APPROVED_PENDING_ADMIN = 'approved_pending_admin';
    public const STATUS_REFUNDED = 'refunded';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING_REVIEW,
        self::STATUS_APPROVED_PENDING_ADMIN,
        self::STATUS_REFUNDED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'order_id', 'user_id', 'type', 'reason', 'items', 'refund_amount',
        'status', 'refund_method', 'moyasar_refund_id', 'refund_error',
        'reject_reason', 'processed_by', 'approved_by', 'approved_at',
        'refunded_at', 'otp_code', 'otp_expires_at',
    ];

    protected $casts = [
        'items' => 'array',
        'refund_amount' => 'float',
        'approved_at' => 'datetime',
        'refunded_at' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            self::STATUS_PENDING_REVIEW => 'Pending Review',
            self::STATUS_APPROVED_PENDING_ADMIN => 'Approved · Awaiting Admin Confirmation',
            self::STATUS_REFUNDED => 'Refunded',
            self::STATUS_REJECTED => 'Rejected',
            default => ucwords(str_replace('_', ' ', $status)),
        };
    }

    public static function statusBadge(string $status): string
    {
        return match ($status) {
            self::STATUS_PENDING_REVIEW => 'bg-amber-100 text-amber-700',
            self::STATUS_APPROVED_PENDING_ADMIN => 'bg-blue-100 text-blue-700',
            self::STATUS_REFUNDED => 'bg-green-100 text-green-700',
            self::STATUS_REJECTED => 'bg-red-100 text-red-600',
            default => 'bg-gray-100 text-gray-600',
        };
    }

    public static function isOpen(string $status): bool
    {
        return in_array($status, [self::STATUS_PENDING_REVIEW, self::STATUS_APPROVED_PENDING_ADMIN], true);
    }

    /**
     * Build the return request (items + refund amount) from the order's lines and persist it.
     * Shared by the web and mobile controllers so the two stay in sync.
     */
    public static function createFor(User $user, Order $order, string $reason, ?array $items): array
    {
        $isFull = empty($items);
        $selectedItems = [];
        $refundAmount = 0.0;

        foreach ($order->items as $line) {
            $qty = null;
            if ($isFull) {
                $qty = (int) $line->qty;
            } else {
                foreach ($items as $sel) {
                    if ((string) ($sel['item_no'] ?? '') === (string) $line->item_no) {
                        $qty = (int) ($sel['qty'] ?? 0);
                        break;
                    }
                }
            }

            if ($qty === null || $qty <= 0) {
                continue;
            }

            $qty = min($qty, max(1, (int) $line->qty));
            $selectedItems[] = [
                'item_no' => (string) $line->item_no,
                'uom' => (string) $line->uom,
                'barcode' => (string) $line->barcode,
                'name' => (string) $line->product_name,
                'qty' => $qty,
                'price' => (float) $line->price,
            ];
            $refundAmount += (float) $line->price * $qty;
        }

        if (empty($selectedItems)) {
            return ['success' => false, 'message' => __('account.return_no_items')];
        }

        $returnRequest = static::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'type' => $isFull ? 'full' : 'partial',
            'reason' => $reason,
            'items' => $selectedItems,
            'refund_amount' => round($refundAmount, 2),
            'status' => static::STATUS_PENDING_REVIEW,
        ]);

        return ['success' => true, 'return_request' => $returnRequest];
    }
}
