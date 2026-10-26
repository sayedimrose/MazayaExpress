<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $connection = 'mysql';

    protected $table = 'cart_items';

    protected $fillable = [
        'user_id',
        'item_no',
        'uom',
        'barcode',
        'qty',
    ];

    public static function mergeSessionCart(int $userId): void
    {
        $cart = session('cart', []);
        if (!$cart) return;

        foreach ($cart as $key => $qty) {
            [$itemNo, $uom, $barcode] = array_pad(explode('|', (string) $key, 3), 3, '');
            $qty = min(99, max(1, (int) $qty));

            $existing = static::where('user_id', $userId)
                ->where('item_no', $itemNo)
                ->where('uom', $uom)
                ->where('barcode', $barcode)
                ->first();

            if ($existing) {
                $existing->update(['qty' => min(99, $existing->qty + $qty)]);
            } else {
                static::create([
                    'user_id' => $userId,
                    'item_no' => (string) $itemNo,
                    'uom' => (string) $uom,
                    'barcode' => (string) $barcode,
                    'qty' => $qty,
                ]);
            }
        }

        session()->forget('cart');
    }
}
