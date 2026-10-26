<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferLine extends Model
{
    use HasFactory;

    protected $connection = 'mysql';

    protected $table = 'offer_lines';

    protected $fillable = [
        'offer_id',
        'barcode',
        'item_no',
        'uom',
        'qty',
        'offer_price',
        'min_order_qty',
        'max_order_qty',
    ];

    protected $casts = [
        'qty' => 'integer',
        'offer_price' => 'float',
        'min_order_qty' => 'integer',
        'max_order_qty' => 'integer',
    ];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class, 'offer_id');
    }
}