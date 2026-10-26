<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    protected $connection = 'mysql';

    protected $table = 'order_statuses';

    protected $fillable = [
        'code',
        'label_en',
        'label_ar',
        'badge_class',
        'sort_order',
        'is_active',
    ];

    public static function labelFor(string $code): string
    {
        $locale = session('locale', 'en');
        $status = static::where('code', $code)->first();
        if (!$status) return $code;
        return $locale === 'ar' && $status->label_ar
            ? $status->label_ar
            : ($status->label_en ?: $code);
    }

    public static function badgeFor(string $code): string
    {
        return static::where('code', $code)->value('badge_class') ?: '';
    }
}
