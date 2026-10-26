<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offer extends Model
{
    use HasFactory;

    protected $connection = 'mysql';

    protected $table = 'offers';

    public const TYPE_PRICE = 'price';
    public const TYPE_BUNDLE = 'bundle';

    public const TYPES = [
        self::TYPE_PRICE => 'Price',
        self::TYPE_BUNDLE => 'Bundle',
    ];

    public const STATUSES = ['active', 'inactive'];

    public static function types(): array
    {
        return self::TYPES;
    }

    protected $fillable = [
        'name',
        'description',
        'offer_type',
        'min_order_qty',
        'max_order_qty',
        'status',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'min_order_qty' => 'integer',
        'max_order_qty' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function lines(): HasMany
    {
        return $this->hasMany(OfferLine::class, 'offer_id');
    }
}