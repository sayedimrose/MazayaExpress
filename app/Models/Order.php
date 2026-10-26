<?php

namespace App\Models;

use App\Models\System\User;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $connection = 'mysql';

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'order_number',
        'status_code',
        'delivery_type',
        'payment_method',
        'split_group',
        'subtotal',
        'shipping',
        'discount',
        'total',
        'address_label',
        'address_full',
        'landmark',
        'recipient_name',
        'recipient_phone',
        'branch_name',
        'pickup_date',
        'pickup_time',
        'payment_status',
        'payment_id',
        'payment_error',
        'gateway_payload',
        'paid_at',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Payment methods collected online (card / Apple Pay). Their orders are only
     * confirmed once Moyasar has verified the payment.
     */
    public const ONLINE_PAYMENT_METHODS = ['card', 'apple'];

    public static function isOnlinePayment(string $paymentMethod): bool
    {
        return in_array(strtolower($paymentMethod), self::ONLINE_PAYMENT_METHODS, true);
    }

    /**
     * Mark this order as paid and advance it to "confirmed" (when still pending).
     */
    public function markPaid(?string $paymentId = null): void
    {
        $this->payment_status = 'paid';
        if ($paymentId) {
            $this->payment_id = $paymentId;
        }
        $this->paid_at = now();

        if ($this->status_code === 'pending') {
            $this->status_code = 'confirmed';
        }

        $this->save();
    }

    /**
     * Mark the payment attempt as failed. The order itself stays "pending".
     */
    public function markPaymentFailed(?string $error = null): void
    {
        $this->payment_status = 'failed';
        if ($error) {
            $this->payment_error = mb_substr($error, 0, 255);
        }

        $this->save();
    }

    public static function generateNumber(): string
    {
        $year = date('y');
        $prefix = 'HYM-' . $year;

        do {
            $number = $prefix . str_pad((string) (static::where('order_number', 'like', $prefix . '%')->count() + 1), 7, '0', STR_PAD_LEFT);
        } while (static::where('order_number', $number)->exists());

        return $number;
    }
}
