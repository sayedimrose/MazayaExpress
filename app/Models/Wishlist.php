<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $connection = 'mysql';

    protected $table = 'wishlists';

    protected $fillable = [
        'user_id',
        'item_no',
        'uom',
        'barcode',
    ];

    public static function mergeSessionWishlist(int $userId): void
    {
        $wishlist = session('wishlist', []);
        if (!$wishlist) return;

        foreach (array_keys($wishlist) as $key) {
            [$itemNo, $uom, $barcode] = array_pad(explode('|', (string) $key, 3), 3, '');

            $exists = static::where('user_id', $userId)
                ->where('item_no', $itemNo)
                ->where('uom', $uom)
                ->where('barcode', $barcode)
                ->exists();

            if (!$exists) {
                static::create([
                    'user_id' => $userId,
                    'item_no' => (string) $itemNo,
                    'uom' => (string) $uom,
                    'barcode' => (string) $barcode,
                ]);
            }
        }

        session()->forget('wishlist');
    }
}
