<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Item;
use App\Models\CartItem;
use App\Models\Wishlist;

function activeOfferLine(?string $barcode, ?string $itemNo, ?string $uom): ?object
{
    static $map = null;
    if ($map === null) {
        $map = [];
        try {
            $now = now();
            $offers = \App\Models\Offer::query()
                ->where('status', 'active')
                ->where(fn($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
                ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
                ->with('lines')
                ->get();
            foreach ($offers as $offer) {
                foreach ($offer->lines as $ln) {
                    $entry = (object) [
                        'barcode'       => (string) $ln->barcode,
                        'item_no'       => (string) $ln->item_no,
                        'uom'           => (string) $ln->uom,
                        'qty'           => max(1, (int) $ln->qty),
                        'offer_price'   => (float) $ln->offer_price,
                        'min_order_qty' => max(1, (int) ($ln->min_order_qty ?? 1)),
                        'max_order_qty' => $ln->max_order_qty !== null ? (int) $ln->max_order_qty : null,
                        'offer_id'      => $offer->id,
                        'offer_type'    => $offer->offer_type ?: 'price',
                    ];
                    foreach ([$entry->barcode . '|' . $entry->item_no . '|' . $entry->uom, $entry->item_no . '|' . $entry->uom] as $k) {
                        if (!isset($map[$k])) $map[$k] = $entry;
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('activeOfferLine failed: ' . $e->getMessage());
            $map = [];
        }
    }
    $barcode = (string) ($barcode ?? '');
    $itemNo = (string) ($itemNo ?? '');
    $uom = (string) ($uom ?? '');
    return $map[$barcode . '|' . $itemNo . '|' . $uom] ?? $map[$itemNo . '|' . $uom] ?? null;
}

function productToArray($item): array
{
    $locale = app()->getLocale();
    $name = $locale === 'ar' && $item->item_description_2
        ? $item->item_description_2
        : ($item->item_description ?: $item->item_no);
    $price = (float) $item->sales_price;

    $image = null;
    if ($item->barcode_no) {
        $barcode = (string) $item->barcode_no;
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (is_file(public_path('products-images/' . $barcode . '.' . $ext))) {
                $image = url('products-images/' . $barcode . '.' . $ext);
                break;
            }
        }
    }

    $offer = activeOfferLine((string) $item->barcode_no, $item->item_no, $item->unit_of_measure_code);
    $offerPrice = null;
    $offerQty = 1;
    $offerType = null;
    $offerMinQty = 1;
    $offerMaxQty = null;
    if ($offer) {
        $offerPrice = (float) $offer->offer_price;
        $offerQty = max(1, (int) $offer->qty);
        $offerType = $offer->offer_type ?? 'price';
        $offerMinQty = max(1, (int) ($offer->min_order_qty ?? 1));
        $offerMaxQty = isset($offer->max_order_qty) ? (int) $offer->max_order_qty : null;
    }

    $hasOffer = $offerPrice !== null && $offerPrice > 0 && ($offerPrice < $price || ($offerType === 'bundle' && $offerQty > 1));
    $fmt = fn($v) => (rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.') ?: '0') . ' ' . __("currency.sar");

    $offerBadge = null;
    if ($hasOffer) {
        $offerBadge = $offerType === 'bundle' && $offerQty > 1
            ? $offerQty . ' PCS @ ' . $fmt($offerPrice)
            : 'Offer ' . $fmt($offerPrice);
    }

    $showPrice = $price;
    $showOriginal = null;
    if ($hasOffer) {
        if ($offerType === 'bundle' && $offerQty > 1) {
            $showPrice = round($offerPrice / $offerQty, 2);
            $showOriginal = $fmt($price);
        } else {
            $showPrice = $offerPrice;
            $showOriginal = $fmt($price);
        }
    }

    return [
        'item_no' => $item->item_no,
        'name' => $name,
        'price' => $fmt($showPrice),
        'price_value' => $showPrice,
        'original_price' => $showOriginal,
        'offer_badge' => $offerBadge,
        'offer_qty' => $hasOffer ? $offerQty : 1,
        'offer_type' => $hasOffer ? $offerType : null,
        'offer_min_qty' => $hasOffer ? $offerMinQty : null,
        'offer_max_qty' => ($hasOffer && $offerMaxQty !== null) ? $offerMaxQty : null,
        'unit' => $item->unit_of_measure_code ?: '',
        'barcode' => (string) $item->barcode_no,
        'category' => $item->ecommerce_category_name ?: '',
        'category_code' => $item->ecommerce_category_code ?: '',
        'description' => $item->item_description_2 ?: $item->item_description,
        'in_stock' => true,
        'rating' => 4.5,
        'reviews' => 0,
        'image' => $image,
        'icon' => productIconKey($item->ecommerce_category_code),
    ];
}

function productIconKey(?string $code): string
{
    static $map = null;
    if ($map === null) {
        $map = \App\Models\CategoryIcon::whereNotNull('icon')
            ->where('icon', '!=', '')
            ->pluck('icon', 'ecommerce_category_code')
            ->all();
    }
    return ($code && isset($map[$code]) && $map[$code]) ? $map[$code] : 'default';
}

function blockedCategoryCodes(): array
{
    static $blocked = null;
    if ($blocked === null) {
        $blocked = \App\Models\Category::where('status', '!=', 'active')
            ->pluck('category_code')
            ->map(fn($c) => (string) $c)
            ->filter(fn($c) => $c !== '')
            ->values()
            ->all();
    }
    return $blocked;
}

function isItemBlocked(?string $itemCategoryCode): bool
{
    return $itemCategoryCode !== null && in_array((string) $itemCategoryCode, blockedCategoryCodes(), true);
}

function pickupOnlyCategoryCodes(): array
{
    // Cold-chain categories that cannot be home-delivered (no chiller in the vehicle).
    return ['ECAT03', 'ECAT04', 'ECAT07'];
}

function applyCatalogVisibility($query)
{
    $query->where('has_image', true)->where('status', 'active');

    $blocked = blockedCategoryCodes();
    if (empty($blocked)) return $query;

    return $query->where(function ($q) use ($blocked) {
        $q->whereNotIn('item_category_code', $blocked)
          ->orWhereNull('item_category_code')
          ->orWhere('item_category_code', '');
    });
}

function isVisibleItem(?string $itemCategoryCode, $hasImage, ?string $status): bool
{
    if (!$hasImage || $status === 'inactive') return false;
    return !isItemBlocked($itemCategoryCode);
}

function allProducts(int $limit = 100): array
{
    $out = [];
    foreach (distinctItems(applyCatalogVisibility(Item::where('item_description', '!=', '')
        ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG')), $limit) as $item) {
        if (isset($out[$item->item_no])) continue;
        $out[$item->item_no] = productToArray($item);
        if (count($out) >= $limit) break;
    }
    return $out;
}

function cartLineKey(string $itemNo, string $uom, string $barcode): string
{
    return $itemNo . '|' . $uom . '|' . $barcode;
}

function cartLineParts(string $key): array
{
    return array_pad(explode('|', $key, 3), 3, '');
}

function cartRaw(): array
{
    if (Auth::check()) {
        $cart = [];
        foreach (CartItem::where('user_id', Auth::id())->get(['item_no', 'uom', 'barcode', 'qty']) as $row) {
            $cart[cartLineKey($row->item_no, $row->uom, $row->barcode)] = (int) $row->qty;
        }
        return $cart;
    }
    return session('cart', []);
}

function cartPersist(array $cart): void
{
    if (Auth::check()) {
        $uid = Auth::id();
        $current = CartItem::where('user_id', $uid)->get(['id', 'item_no', 'uom', 'barcode'])->keyBy(function ($r) {
            return cartLineKey($r->item_no, $r->uom, $r->barcode);
        });

        foreach ($cart as $key => $qty) {
            [$itemNo, $uom, $barcode] = cartLineParts((string) $key);
            $qty = (int) $qty;

            if ($current->has($key)) {
                CartItem::where('id', $current[$key]->id)->update(['qty' => $qty]);
            } else {
                CartItem::create([
                    'user_id' => $uid,
                    'item_no' => $itemNo,
                    'uom' => $uom,
                    'barcode' => $barcode,
                    'qty' => $qty,
                ]);
            }
        }

        $removed = $current->keys()->diff(array_keys($cart));
        if ($removed->isNotEmpty()) {
            CartItem::where('user_id', $uid)
                ->whereIn('id', $removed->map(fn ($k) => $current[$k]->id))
                ->delete();
        }
        return;
    }

    session(['cart' => $cart]);
}

function cartLines(): array
{
    $cart = cartRaw();
    if (!$cart) return [];

    $items = Item::whereIn('item_no', array_map(fn ($k) => cartLineParts((string) $k)[0], array_keys($cart)))
        ->where('has_image', true)
        ->where('status', 'active')
        ->get();
    $lines = [];
    foreach ($cart as $key => $qty) {
        [$itemNo, $uom, $barcode] = cartLineParts((string) $key);

        $item = $items->first(fn ($i) =>
            $i->item_no === $itemNo
            && $i->unit_of_measure_code === $uom
            && (string) $i->barcode_no === $barcode);

        if (!$item) {
            $item = $items->first(fn ($i) => $i->item_no === $itemNo);
        }
        if (!$item || isItemBlocked($item->item_category_code)) continue;

        $p = productToArray($item);
        $offerQty = (int) ($p['offer_qty'] ?? 1);
        $offerType = $p['offer_type'] ?? null;
        $unitPrice = round((float) ($p['price_value'] ?? $item->sales_price), 2);
        $lines[] = [
            'item_no' => $itemNo,
            'uom' => $p['unit'],
            'barcode' => $p['barcode'],
            'name' => $p['name'],
            'price' => $unitPrice,
            'original_price' => isset($p['original_price']) ? $p['original_price'] : null,
            'offer_badge' => $p['offer_badge'] ?? null,
            'offer_qty' => $offerQty,
            'offer_type' => $offerType,
            'offer_min_qty' => $p['offer_min_qty'] ?? null,
            'offer_max_qty' => $p['offer_max_qty'] ?? null,
            'unit' => $p['unit'],
            'image' => $p['image'],
            'icon' => $p['icon'],
            'ecommerce_category_code' => $item->ecommerce_category_code ?? '',
            'qty' => (int) $qty,
        ];
    }
    return $lines;
}

function cartCount(): int
{
    return array_sum(cartRaw());
}

function cartQty(string $itemNo, string $uom, string $barcode): int
{
    $cart = cartRaw();
    $key = cartLineKey($itemNo, $uom, $barcode);
    return (int) ($cart[$key] ?? 0);
}

function cartSubtotal(array $lines = null): float
{
    $lines = $lines ?? cartLines();
    return array_sum(array_map(fn ($l) => $l['price'] * $l['qty'], $lines));
}

function cartAdd(string $itemNo, string $uom, string $barcode, int $qty = 1): array
{
    if ($qty < 1) {
        return ['count' => cartCount(), 'maxed' => false, 'max_qty' => null, 'line_qty' => cartQty($itemNo, $uom, $barcode)];
    }
    $cart = cartRaw();
    $key = cartLineKey($itemNo, $uom, $barcode);
    $current = (int) ($cart[$key] ?? 0);
    $maxed = false;
    $maxQty = null;

    // enforce offer min/max order qty (per line) on additions
    $p = productToArray(Item::where('item_no', $itemNo)
        ->where(function ($q) use ($uom, $barcode) {
            $q->where(function ($qq) use ($uom, $barcode) {
                $qq->where('unit_of_measure_code', $uom)
                    ->where('barcode_no', $barcode);
            })->orWhere(function ($qq) use ($uom) {
                $qq->where('unit_of_measure_code', $uom)
                    ->whereNull('barcode_no');
            });
        })->where('has_image', true)->where('status', 'active')->first());
    if ($p && ($p['offer_min_qty'] ?? null)) {
        $min = (int) $p['offer_min_qty'];
        $maxQty = isset($p['offer_max_qty']) ? (int) $p['offer_max_qty'] : null;
        $target = $qty < $min ? $min : $qty;
        if ($maxQty !== null && $current + $target > $maxQty) {
            $target = $maxQty - $current;
            $maxed = true; // requested more than the offer allows
        }
        if ($target > 0) {
            $cart[$key] = min(99, $current + $target);
        }
    } else {
        if ($current + $qty > 99) {
            $maxed = true;
            $maxQty = 99;
        }
        $cart[$key] = min(99, $current + $qty);
    }

    cartPersist($cart);
    return [
        'count' => array_sum($cart),
        'maxed' => $maxed,
        'max_qty' => $maxQty,
        'line_qty' => (int) ($cart[$key] ?? 0),
    ];
}

function cartUpdate(string $itemNo, string $uom, string $barcode, int $qty): array
{
    $cart = cartRaw();
    $key = cartLineKey($itemNo, $uom, $barcode);
    $maxed = false;
    $maxQty = null;

    if ($qty < 1) {
        unset($cart[$key]);
    } else {
        // enforce offer min/max order qty (per line)
        $p = productToArray(Item::where('item_no', $itemNo)
            ->where(function ($q) use ($uom, $barcode) {
                $q->where(function ($qq) use ($uom, $barcode) {
                    $qq->where('unit_of_measure_code', $uom)
                        ->where('barcode_no', $barcode);
                })->orWhere(function ($qq) use ($uom) {
                    $qq->where('unit_of_measure_code', $uom)
                        ->whereNull('barcode_no');
                });
            })->where('has_image', true)->where('status', 'active')->first());
        $effective = $qty;
        if ($p && ($p['offer_min_qty'] ?? null)) {
            $min = (int) $p['offer_min_qty'];
            $maxQty = isset($p['offer_max_qty']) ? (int) $p['offer_max_qty'] : null;
            $effective = $effective < $min ? $min : $effective;
            if ($maxQty !== null && $effective > $maxQty) {
                $effective = $maxQty;
                $maxed = true; // requested more than the offer allows
            }
        }
        if (!$maxed && $effective > 99) {
            $effective = 99;
            $maxQty = 99;
            $maxed = true;
        }
        $cart[$key] = $effective;
    }

    cartPersist($cart);
    return [
        'count' => array_sum($cart),
        'maxed' => $maxed,
        'max_qty' => $maxQty,
        'line_qty' => (int) ($cart[$key] ?? 0),
    ];
}

function cartRemove(string $itemNo, string $uom, string $barcode): int
{
    $cart = cartRaw();
    unset($cart[cartLineKey($itemNo, $uom, $barcode)]);
    cartPersist($cart);
    return cartCount();
}

function cartClear(): int
{
    cartPersist([]);
    return 0;
}

function wishlistRaw(bool $fresh = false): array
{
    static $cache = null;
    if ($fresh || $cache === null) {
        if (Auth::check()) {
            $cache = [];
            foreach (Wishlist::where('user_id', Auth::id())->get(['item_no', 'uom', 'barcode']) as $row) {
                $cache[cartLineKey($row->item_no, $row->uom, $row->barcode)] = true;
            }
        } else {
            $cache = session('wishlist', []);
        }
    }
    return $cache;
}

function wishlistPersist(array $wishlist): void
{
    if (Auth::check()) {
        $uid = Auth::id();
        $current = Wishlist::where('user_id', $uid)
            ->get(['id', 'item_no', 'uom', 'barcode'])
            ->keyBy(fn ($r) => cartLineKey($r->item_no, $r->uom, $r->barcode));

        foreach (array_keys($wishlist) as $key) {
            if ($current->has($key)) continue;
            [$itemNo, $uom, $barcode] = cartLineParts((string) $key);
            Wishlist::create([
                'user_id' => $uid,
                'item_no' => $itemNo,
                'uom' => $uom,
                'barcode' => $barcode,
            ]);
        }

        $removed = $current->keys()->diff(array_keys($wishlist));
        if ($removed->isNotEmpty()) {
            Wishlist::where('user_id', $uid)
                ->whereIn('id', $removed->map(fn ($k) => $current[$k]->id))
                ->delete();
        }
        return;
    }

    session(['wishlist' => $wishlist]);
}

function wishlistCount(): int
{
    return count(wishlistRaw());
}

function wishlistHas(string $itemNo, string $uom, string $barcode): bool
{
    return isset(wishlistRaw()[cartLineKey($itemNo, $uom, $barcode)]);
}

function wishlistAdd(string $itemNo, string $uom, string $barcode): void
{
    $wl = wishlistRaw();
    $wl[cartLineKey($itemNo, $uom, $barcode)] = true;
    wishlistPersist($wl);
    wishlistRaw(true);
}

function wishlistRemove(string $itemNo, string $uom, string $barcode): void
{
    $wl = wishlistRaw();
    unset($wl[cartLineKey($itemNo, $uom, $barcode)]);
    wishlistPersist($wl);
    wishlistRaw(true);
}

function wishlistToggle(string $itemNo, string $uom, string $barcode): bool
{
    if (wishlistHas($itemNo, $uom, $barcode)) {
        wishlistRemove($itemNo, $uom, $barcode);
        return false;
    }
    wishlistAdd($itemNo, $uom, $barcode);
    return true;
}

function wishlistLines(): array
{
    $wl = wishlistRaw();
    if (!$wl) return [];

    $items = Item::whereIn('item_no', array_map(fn ($k) => cartLineParts((string) $k)[0], array_keys($wl)))
        ->where('has_image', true)
        ->where('status', 'active')
        ->get();
    $lines = [];
    foreach (array_keys($wl) as $key) {
        [$itemNo, $uom, $barcode] = cartLineParts((string) $key);

        $item = $items->first(fn ($i) =>
            $i->item_no === $itemNo
            && $i->unit_of_measure_code === $uom
            && (string) $i->barcode_no === $barcode);

        if (!$item) {
            $item = $items->first(fn ($i) => $i->item_no === $itemNo);
        }
        if (!$item || isItemBlocked($item->item_category_code)) continue;

        $p = productToArray($item);
        $lines[] = [
            'item_no' => $itemNo,
            'uom' => $p['unit'],
            'barcode' => $p['barcode'],
            'name' => $p['name'],
            'price' => (float) $item->sales_price,
            'unit' => $p['unit'],
            'image' => $p['image'],
            'icon' => $p['icon'],
        ];
    }
    return $lines;
}

function categoryProducts(string $slug, int $limit = 12): array
{
    $cat = collect(allCategories())->firstWhere('slug', $slug);
    if (!$cat) return array_slice(allProducts($limit), 0, $limit, true);

    $out = [];
    foreach (distinctItems(applyCatalogVisibility(Item::where('ecommerce_category_code', $cat['code'])), $limit) as $item) {
        $out[$item->item_no] = productToArray($item);
        if (count($out) >= $limit) break;
    }
    return $out;
}

function finestProducts(int $limit = 12): array
{
    $out = [];
    try {
        $rows = \App\Models\FeaturedProduct::where('status', 'active')
            ->orderBy('sort_order')->orderBy('id')->limit($limit)->get();
    } catch (\Throwable $e) {
        return $out;
    }
    if ($rows->isEmpty()) return $out;
    $itemNos = $rows->pluck('item_no')->unique()->values()->all();
    $itemsByNo = Item::whereIn('item_no', $itemNos)->get()->groupBy('item_no');
    foreach ($rows as $f) {
        $match = null;
        foreach (($itemsByNo[$f->item_no] ?? collect()) as $cand) {
            if ((string) $cand->barcode_no === (string) $f->barcode_no
                && (string) $cand->unit_of_measure_code === (string) $f->unit_of_measure_code) {
                $match = $cand;
                break;
            }
        }
        if (!$match) $match = ($itemsByNo[$f->item_no] ?? collect())->first();
        if (!$match) continue;
        if (!isVisibleItem($match->item_category_code, $match->has_image, $match->status ?? 'active')) continue;
        if (isset($out[$match->item_no])) continue;
        $out[$match->item_no] = productToArray($match);
    }
    return $out;
}

function dailyEssentials(int $limit = 12): array
{
    $codes = ['ECAT01', 'ECAT02', 'ECAT03', 'ECAT04', 'ECAT07', 'ECAT18'];

    $out = [];
    foreach (distinctItems(applyCatalogVisibility(Item::whereIn('ecommerce_category_code', $codes)
        ->where('item_description', '!=', '')
        ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG')
        ->inRandomOrder()), $limit) as $item) {
        $out[$item->item_no] = productToArray($item);
        if (count($out) >= $limit) break;
    }
    return $out;
}

function distinctItems(\Illuminate\Database\Eloquent\Builder $query, int $limit = 120, int $offset = 0)
{
    $sub = (clone $query)
        ->reorder()
        ->selectRaw('MIN(id) AS id')
        ->groupBy('item_no');

    return $query
        ->whereIn('id', $sub)
        ->limit($limit)
        ->offset($offset)
        ->get();
}

function normalizeSearchText(string $s): string
{
    $s = mb_strtolower(trim((string) $s));
    $s = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{0640}]/u', '', $s);
    $s = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $s);
    return trim(preg_replace('/\s+/u', ' ', $s));
}

function searchCategoryMatchScore(array $queryTokens, string $phrase, array $candidates): ?int
{
    $best = null;
    foreach ($candidates as $cname) {
        if ($cname === '') continue;
        $catTokens = array_values(array_filter(explode(' ', $cname)));

        if ($phrase !== '' && $phrase === $cname) {
            $best = max($best ?? 0, 100);
        }
        if ($phrase !== '' && (str_contains($cname, $phrase) || str_contains($phrase, $cname))) {
            $best = max($best ?? 0, 80);
        }
        if ($phrase !== '' && mb_strlen($phrase) >= 3 && levenshtein($phrase, $cname) <= 2) {
            $best = max($best ?? 0, 72);
        }
        foreach ($queryTokens as $qt) {
            foreach ($catTokens as $ct) {
                if ($qt === $ct) {
                    $best = max($best ?? 0, 90);
                } elseif (mb_strlen($qt) >= 2 && mb_strlen($ct) >= 2 && levenshtein($qt, $ct) <= 1) {
                    $best = max($best ?? 0, 62);
                } elseif (mb_strlen($ct) >= mb_strlen($qt) && mb_strlen($qt) >= 3 && str_starts_with($ct, $qt)) {
                    $best = max($best ?? 0, 70);
                } elseif (mb_strlen($qt) >= mb_strlen($ct) && mb_strlen($ct) >= 3 && str_starts_with($qt, $ct)) {
                    $best = max($best ?? 0, 60);
                }
            }
        }
    }
    return $best;
}

function searchMatchedCategories(string $q): array
{
    $nq = normalizeSearchText($q);
    $queryTokens = array_values(array_filter(explode(' ', $nq)));
    $phrase = implode(' ', $queryTokens);
    if ($queryTokens === []) return [];

    $cats = allCategories();
    $rows = \App\Models\Category::where('status', 'active')->get()->groupBy('ecommerce_category_code');

    $matched = [];
    foreach ($cats as $cat) {
        $candidates = [];
        foreach (($rows[$cat['code']] ?? collect()) as $r) {
            $candidates[] = normalizeSearchText($r->ecommerce_category_name ?? '');
            $candidates[] = normalizeSearchText($r->ecommerce_category_name_ar ?? '');
            $candidates[] = normalizeSearchText($r->category_name ?? '');
        }
        $candidates = array_values(array_unique(array_filter($candidates)));
        if ($candidates === []) continue;

        $score = searchCategoryMatchScore($queryTokens, $phrase, $candidates);
        if ($score !== null) {
            $matched[] = ['slug' => $cat['slug'], 'name' => $cat['name'], 'icon' => $cat['icon'], 'score' => $score];
        }
    }

    usort($matched, fn($a, $b) => $b['score'] <=> $a['score']);
    return array_slice($matched, 0, 4);
}

function smartSearchItemIds(string $q, int $cap = 3000, ?string $categoryCode = null): array
{
    $nq = normalizeSearchText($q);
    $tokens = array_values(array_filter(explode(' ', $nq)));
    $phrase = implode(' ', $tokens);
    if ($tokens === []) return [];

    $base = applyCatalogVisibility(Item::where('item_description', '!=', '')
        ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG'));

    if ($categoryCode) {
        $base->where('ecommerce_category_code', $categoryCode);
    }

    $ftTokens = array_values(array_filter($tokens, fn($t) => mb_strlen($t) >= 3));
    $shortTokens = array_values(array_filter($tokens, fn($t) => mb_strlen($t) < 3));

    if (preg_match('/^\d{4,}$/', $phrase)) {
        $digits = preg_replace('/\D+/', '', $q);
        $ids = array_merge(
            (clone $base)->where('barcode_no', 'like', '%' . $phrase . '%')->limit($cap)->pluck('id')->all(),
            ($digits !== '' && $digits !== $phrase)
                ? (clone $base)->where('barcode_no', 'like', '%' . $digits . '%')->limit($cap)->pluck('id')->all()
                : [],
            (clone $base)->whereFullText(['barcode_no'], $phrase . '*', ['mode' => 'boolean'])->limit($cap)->pluck('id')->all(),
            (clone $base)->where('item_description', 'like', '%' . $phrase . '%')->limit($cap)->pluck('id')->all()
        );
        return array_values(array_unique($ids));
    }

    if (preg_match('/\d{4,}/', $nq)) {
        $digits = preg_replace('/\D+/', '', $q);
        if ($digits !== '' && mb_strlen($digits) >= 4) {
            $ids = array_merge(
                (clone $base)->where('barcode_no', 'like', '%' . $digits . '%')->limit($cap)->pluck('id')->all(),
                (clone $base)->where('item_no', 'like', '%' . $digits . '%')->limit($cap)->pluck('id')->all()
            );
            if ($ids !== []) return array_values(array_unique($ids));
        }
    }

    $ids = [];
    if ($shortTokens === []) {
        $boolExpr = trim(implode(' ', array_map(fn($t) => '+' . $t . '*', $ftTokens)));
        if ($boolExpr !== '') {
            $ids = (clone $base)->whereFullText(['item_description', 'item_description_2'], $boolExpr, ['mode' => 'boolean'])->limit($cap)->pluck('id')->all();
        }
        if (!$categoryCode && count($ids) < 6) {
            $phon = \App\Support\SearchIndexer::encodeQuery($ftTokens);
            if ($phon !== '') {
                $ids = array_merge($ids, (clone $base)->whereFullText(['search_key'], $phon, ['mode' => 'boolean'])->limit($cap)->pluck('id')->all());
            }
        }
        return array_values(array_unique($ids));
    }

    $q2 = clone $base;
    $q2->where(function ($qq) use ($tokens) {
        $first = $tokens[0];
        $qq->where('item_description', 'like', '%' . $first . '%')
           ->orWhere('item_description_2', 'like', '%' . $first . '%')
           ->orWhere('barcode_no', 'like', '%' . $first . '%');
        foreach (array_slice($tokens, 1) as $token) {
            $qq->orWhere(function ($w) use ($token) {
                $w->where('item_description', 'like', '%' . $token . '%')
                  ->orWhere('item_description_2', 'like', '%' . $token . '%');
            });
        }
    });
    return array_values(array_unique($q2->limit($cap)->pluck('id')->all()));
}

function listingQuery(string $q, string $category, string $sort)
{
    $categoryCode = null;
    if ($category) {
        $catRow = collect(allCategories())->firstWhere('slug', $category);
        if ($catRow) $categoryCode = $catRow['code'];
    }

    $query = applyCatalogVisibility(Item::where('item_description', '!=', '')
        ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG'));

    if ($q) {
        $ids = smartSearchItemIds($q);
        if ($ids === []) {
            $query->whereRaw('1 = 0');
        } else {
            $query->whereIn('id', $ids);
        }
        $nq = normalizeSearchText($q);
        $tokens = array_values(array_filter(explode(' ', $nq)));
        $phrase = implode(' ', $tokens);
    } else {
        $phrase = '';
    }

    if ($categoryCode) {
        $query->where('ecommerce_category_code', $categoryCode);
    }

    if ($q && $sort === '') {
        $like = '%' . ($phrase !== '' ? $phrase : normalizeSearchText($q)) . '%';
        $query->orderByRaw(
            "CASE WHEN item_description LIKE ? OR item_description_2 LIKE ? THEN 0 ELSE 1 END",
            [$like, $like]
        );
        $query->orderBy('id');
    } else {
        switch ($sort) {
            case 'price_asc': $query->orderBy('sales_price'); break;
            case 'price_desc': $query->orderByDesc('sales_price'); break;
            case 'name_asc': $query->orderBy('item_description'); break;
            case 'name_desc': $query->orderByDesc('item_description'); break;
            default: $query->orderBy('id'); break;
        }
    }

    return $query;
}

function applyPriceFilters($query, string $priceMin, string $priceMax)
{
    if ($priceMin !== '') $query->where('sales_price', '>=', (float) $priceMin);
    if ($priceMax !== '') $query->where('sales_price', '<=', (float) $priceMax);
    return $query;
}

function priceRangeFor($query): array
{
    $bounds = (clone $query)
        ->reorder()
        ->selectRaw('MIN(sales_price) AS min_price, MAX(sales_price) AS max_price')
        ->first();

    $min = (float) ($bounds->min_price ?? 0);
    $max = (float) ($bounds->max_price ?? 0);

    return [$min, $max];
}

function sliderBounds(string $priceMin, string $priceMax, float $rangeMin, float $rangeMax): array
{
    $selectedMin = $priceMin !== '' ? (float) $priceMin : $rangeMin;
    $selectedMax = $priceMax !== '' ? (float) $priceMax : $rangeMax;

    $selectedMin = max($rangeMin, min($selectedMin, $rangeMax));
    $selectedMax = min($rangeMax, max($selectedMax, $rangeMin));

    return [$selectedMin, $selectedMax];
}

function paginatedProducts($query, int $page = 1, int $perPage = 120): array
{
    $offset = max(0, ($page - 1) * $perPage);
    $items = distinctItems($query, $perPage + 1, $offset);
    $hasMore = $items->count() > $perPage;
    $items = $items->take($perPage);

    $filtered = [];
    foreach ($items as $item) {
        $filtered[$item->item_no] = productToArray($item);
    }

    return [$filtered, $hasMore];
}

function categoryProductCounts(): array
{
    return \Illuminate\Support\Facades\Cache::remember('category_product_counts', 60, function () {
        $counts = applyCatalogVisibility(
            DB::connection('mysql')
                ->table('items')
                ->selectRaw('ecommerce_category_code, COUNT(DISTINCT item_no) AS total')
                ->where('ecommerce_category_name', '!=', '')
        )
            ->groupBy('ecommerce_category_code')
            ->pluck('total', 'ecommerce_category_code')
            ->all();

        $map = [];
        foreach (allCategories() as $cat) {
            $map[$cat['slug']] = (int) ($counts[$cat['code']] ?? 0);
        }
        return $map;
    });
}

function allCategories(): array
{
    $locale = session('locale', 'en');
    $iconMap = \App\Models\CategoryIcon::whereNotNull('icon')
        ->where('icon', '!=', '')
        ->pluck('icon', 'ecommerce_category_code')
        ->all();

    return \App\Models\Category::where('status', 'active')
        ->orderBy('id')
        ->get()
        ->unique('ecommerce_category_code')
        ->map(fn($c) => [
            'code' => $c->ecommerce_category_code,
            'name' => $locale === 'ar'
                ? ($c->ecommerce_category_name_ar ?: $c->ecommerce_category_name)
                : ($c->ecommerce_category_name ?: $c->category_name),
            'slug' => \Illuminate\Support\Str::slug($c->ecommerce_category_name ?: $c->category_name),
            'icon' => $iconMap[$c->ecommerce_category_code] ?? 'default',
        ])
        ->values()
        ->all();
}

function categoryTitle(?string $slug): string
{
    if (!$slug) return '';
    $cat = collect(allCategories())->firstWhere('slug', $slug);
    if ($cat) return $cat['name'];
    return str_replace('-', ' ', ucwords($slug));
}

function categoryIcon(string $key, string $class = 'w-5 h-5'): string
{
    $icons = [
        'produce'    => 'M12 19l7-7 3 3-7 7-3-3zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z',
        'vegetables' => 'M12 19l7-7 3 3-7 7-3-3zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z',
        'dairy'      => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'meat'       => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657zM9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z',
        'bakery'     => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z',
        'beverages'  => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'roastery'   => 'M8 9l2-1-6-4-2 1 5 3 1 1zm0 2L6 7 2 11l2 1 4-1zm4 0l4 1 2-1-4-4-2 1 4 1-4 3zm3 5v2a1 1 0 001 1h1a1 1 0 001-1v-2h-3z',
        'frozen'     => 'M20 12H4m16 0a8 8 0 11-16 0 8 8 0 0116 0z',
        'deli'       => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'groceries'  => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z',
        'health'     => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
        'home'       => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'stationery' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
        'toys'       => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
        'travel'     => 'M3.478 2.404a.75.75 0 00-.926.941l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.404z',
        'electronics' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9z',
        'appliances' => 'M13 10V3L4 14h7v7l9-11h-7z',
        'fashion'    => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
        'local'      => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
        'gifts'      => 'M20 12v10H4V12M2 7h20v5H2zM12 22V7M12 7H7.5a2.5 2.5 0 010-5C11 2 12 7 12 7zm0 0h4.5a2.5 2.5 0 000-5C13 2 12 7 12 7z',
        'loyalty'    => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z',
        'pets'       => 'M12 8c-2.5 0-4 1.6-4 3.5 0 1.1.5 2 1.3 2.7.6.5 1.1.8 1.1 1.3 0 .6-.5 1.5-1.5 1.5h-1.8C5.4 17 4 15.8 4 14.2 4 11 7 8 12 8zm0 0c2.5 0 4 1.6 4 3.5 0 1.1-.5 2-1.3 2.7-.6.5-1.1.8-1.1 1.3 0 .6.5 1.5 1.5 1.5h1.8c1.8 0 3.2-1.2 3.2-2.8 0-3.2-3-6.2-8-6.2zM7 5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm5-2a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm5 2a1.5 1.5 0 110 3 1.5 1.5 0 010-3z',
        'default'    => 'M4 6h16M4 12h16M4 18h16',
    ];
    $d = $icons[$key] ?? $icons['default'];
    return '<svg class="' . $class . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="' . $d . '"/></svg>';
}

function pickupBranches(): array
{
    return [
        ['id' => 1, 'name' => 'Majidiyah', 'address' => '8981 Al Quds St, Warehouse Area, Al Qatif 32632', 'hours' => '8:00 AM – 11:00 PM', 'lat' => 26.549977, 'lng' => 50.015731, 'maps' => 'https://maps.app.goo.gl/MwB3B42MvZ5M36ND7'],
        ['id' => 2, 'name' => 'Tarout', 'address' => 'Al Sadafah, Tarout 32613', 'hours' => '8:00 AM – 11:00 PM', 'lat' => 26.570249884580413, 'lng' => 50.07455823640022, 'maps' => 'https://maps.app.goo.gl/9HHsKeBKmoV6Nj9M7'],
        ['id' => 3, 'name' => 'Nasirah', 'address' => '3288 Uhud Rd, An Nassirah, Al Qatif 32641', 'hours' => '8:00 AM – 10:00 PM', 'lat' => 26.568347640427948, 'lng' => 50.0050023529441, 'maps' => 'https://maps.app.goo.gl/b4TkZHDy87Jtp5399'],
        ['id' => 4, 'name' => 'Saihat', 'address' => 'Al Salam, Saihat 32437', 'hours' => '9:00 AM – 10:00 PM', 'lat' => 26.476686031320405, 'lng' => 50.04026033961279, 'maps' => 'https://maps.app.goo.gl/Fx48uRxXS9vbx1eL7'],
        ['id' => 5, 'name' => 'Shati', 'address' => 'Ash Shati, Al Qatif 32617', 'hours' => '8:00 AM – 11:00 PM', 'lat' => 26.56897290444783, 'lng' => 50.04955762117787, 'maps' => 'https://maps.app.goo.gl/yBGbEfuzpob7KDUz6'],
        ['id' => 6, 'name' => 'Qudaih', 'address' => '3114 Uhud Rd, Al Mashtal, Al Qatif 32661', 'hours' => '8:00 AM – 11:00 PM', 'lat' => 26.564127238302817, 'lng' => 49.98099458679957, 'maps' => 'https://maps.app.goo.gl/avmSe8E3odVZvi226'],
        ['id' => 7, 'name' => 'Zahra', 'address' => 'Al Zahra, Al Qatif 32642', 'hours' => '8:00 AM – 11:00 PM', 'lat' => 26.58374406213338, 'lng' => 50.011267922008095, 'maps' => 'https://maps.app.goo.gl/u9xkHzcr3n52pb5U6'],
    ];
}

function pickupBranchesActive(): array
{
    return array_values(array_filter(pickupBranches(), fn ($b) => $b['name'] === 'Majidiyah'));
}

function pickupBranchByName(string $name): ?array
{
    foreach (pickupBranches() as $branch) {
        if ($branch['name'] === $name) return $branch;
    }
    return null;
}

function pickupBranchLink(?string $branchName): ?string
{
    if (!$branchName) return null;
    $branch = pickupBranchByName($branchName);
    if ($branch && $branch['maps']) return $branch['maps'];
    if ($branch && $branch['lat'] && $branch['lng']) {
        return 'https://www.google.com/maps/search/?api=1&query=' . $branch['lat'] . ',' . $branch['lng'];
    }
    return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($branchName . ' Branch Saudi Arabia');
}

function locale_url($path)
{
    $locale = session('locale', 'en');
    $base = rtrim((string) request()->getBaseUrl(), '/');
    return $base . '/' . $locale . ($path ? '/' . ltrim($path, '/') : '');
}

function activityUserKey(): string
{
    return Auth::check() ? 'u' . Auth::id() : 's' . session()->getId();
}

function recordActivity(?int $userId, string $action, string $description, string $module, array $metadata = [], ?string $refType = null, ?string $refId = null): void
{
    try {
        app(\App\Support\ActivityRecorder::class)->activity($userId, $action, $description, $module, 'info', $metadata, null, null, $refType, $refId);
    } catch (\Throwable $e) {
        // analytics must never break the storefront
    }
}

function throttledActivity(string $cacheKey, int $minutes, ?int $userId, string $action, string $description, string $module, array $metadata = [], ?string $refType = null, ?string $refId = null): void
{
    if (\Illuminate\Support\Facades\Cache::has($cacheKey)) return;
    \Illuminate\Support\Facades\Cache::put($cacheKey, true, now()->addMinutes($minutes));
    recordActivity($userId, $action, $description, $module, $metadata, $refType, $refId);
}

Route::group(['prefix' => '{locale?}', 'where' => ['locale' => 'en|ar']], function () {

Route::get('/', function () {
    $all = allProducts(12);
    $finest = finestProducts(12);
    $suggested = array_slice($all, 4, 6, true);
    $essentials = dailyEssentials(10);

    return view('home.index', compact('finest', 'suggested', 'essentials'));
})->name('home');

Route::get('/product/{itemNo}', function ($locale, $itemNo) {
    $item = Item::where('item_no', $itemNo)->where('has_image', true)->where('status', 'active')->first();
    if (!$item || isItemBlocked($item->item_category_code)) abort(404);

    $product = productToArray($item);

    $related = [];
    if ($product['category_code']) {
        foreach (applyCatalogVisibility(Item::where('item_no', '!=', $itemNo)
            ->where('ecommerce_category_code', $product['category_code'])
            ->where('item_description', '!=', '')
            ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG')
            ->orderBy('id')
            ->limit(12))->get() as $r) {
            if (isset($related[$r->item_no])) continue;
            $related[$r->item_no] = productToArray($r);
            if (count($related) >= 6) break;
        }
    }
    if (count($related) < 6) {
        foreach (allProducts(12) as $rNo => $r) {
            if (isset($related[$rNo])) continue;
            $related[$rNo] = $r;
            if (count($related) >= 6) break;
        }
    }

    throttledActivity(
        'pv_' . activityUserKey() . '_' . $itemNo,
        10,
        Auth::id(),
        'product_viewed',
        "Viewed product: {$product['name']}",
        'catalog',
        ['item_no' => $itemNo, 'name' => $product['name'], 'price' => $product['price'], 'category' => $product['category_code'] ?? ''],
        'item',
        (string) $itemNo
    );

    return view('product.show', compact('product', 'related'));
})->name('product.show');

Route::get('/cart', function () {
    return view('cart.index', [
        'cartItems' => cartLines(),
        'cartSubtotal' => cartSubtotal(),
        'cartCount' => cartCount(),
    ]);
})->name('cart');

Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [\App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/data', [\App\Http\Controllers\CartController::class, 'data'])->name('cart.data');

Route::get('/wishlist', function () {
    return view('wishlist.index', [
        'wishlistItems' => wishlistLines(),
        'wishlistCount' => wishlistCount(),
    ]);
})->name('wishlist');

Route::post('/wishlist/add', [\App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove', [\App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
Route::post('/wishlist/toggle', [\App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::get('/wishlist/data', [\App\Http\Controllers\WishlistController::class, 'data'])->name('wishlist.data');
Route::get('/offers', function () {
    return redirect(locale_url('listing') . '?offer=all_offers');
})->name('offers');

Route::get('/listing', function () {
    $q = request('q', '');
    $digits = preg_replace('/\D+/', '', (string) $q);
    if ($digits !== '' && mb_strlen($digits) >= 6 && !request()->ajax() && request('load_more') !== '1') {
        $exact = applyCatalogVisibility(Item::where('item_description', '!=', '')
            ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG'))
            ->where(function ($w) use ($digits) {
                $w->where('barcode_no', $digits)->orWhere('barcode_no', 'like', '%' . $digits . '%');
            })
            ->orderByRaw('CASE WHEN barcode_no = ? THEN 0 ELSE 1 END', [$digits])
            ->limit(5)->get();
        if ($exact->isNotEmpty() && (string) $exact->first()->barcode_no === (string) $digits) {
            return redirect(locale_url('product/' . $exact->first()->item_no));
        }
    }
    $category = request('category', '');
    $sort = request('sort', '');
    $priceMin = request('price_min', '');
    $priceMax = request('price_max', '');
    $rating = request('rating', '');
    $offer = request('offer', '');
    $page = max(1, (int) request('page', 1));

    if ($offer !== '') {
        // offer mode: show only offer items, bypassing blocked categories
        $query = Item::where('has_image', true)->where('status', 'active')
            ->where('item_description', '!=', '')
            ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG');
        if ($q !== '') {
            $ids = smartSearchItemIds($q);
            if (empty($ids)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('id', $ids);
            }
        }
    } else {
        $query = listingQuery($q, $category, $sort);
    }
// apply offer-type filter: only items that have an active offer of the selected types
    if ($offer !== '') {
        $offerTypes = array_filter(explode(',', $offer));
        $query->where(function ($q) use ($offerTypes) {
            $sub = \App\Models\OfferLine::query()
                ->selectRaw('DISTINCT offer_lines.item_no')
                ->join('offers', 'offers.id', '=', 'offer_lines.offer_id')
                ->where('offers.status', 'active')
                ->where(function ($w) {
                    $w->whereNull('offers.starts_at')->orWhere('offers.starts_at', '<=', now());
                })
                ->where(function ($w) {
                    $w->whereNull('offers.ends_at')->orWhere('offers.ends_at', '>=', now());
                });

            if (in_array('all_offers', $offerTypes) && in_array('ending_today', $offerTypes)) {
                // All + Today: any active offer ending today (price or bundle)
                $sub->where(function ($w2) {
                    $w2->where('offers.offer_type', 'price')->orWhere('offers.offer_type', 'bundle');
                })->whereDate('offers.ends_at', today());
            } elseif (in_array('all_offers', $offerTypes)) {
                // All Discount Offers: any active offer (price or bundle)
                $sub->where(function ($w2) {
                    $w2->where('offers.offer_type', 'price')->orWhere('offers.offer_type', 'bundle');
                });
            } elseif (in_array('ending_today', $offerTypes) && in_array('bundles', $offerTypes)) {
                // Bundles + Today: bundle offers ending today
                $sub->where('offers.offer_type', 'bundle')
                    ->whereDate('offers.ends_at', today());
            } elseif (in_array('ending_today', $offerTypes) && !in_array('bundles', $offerTypes)) {
                // Ending Today alone: any active offer ending today (price or bundle)
                $sub->where(function ($w2) {
                    $w2->where('offers.offer_type', 'price')->orWhere('offers.offer_type', 'bundle');
                })->whereDate('offers.ends_at', today());
            } elseif (in_array('bundles', $offerTypes)) {
                // Bundles & Combos only
                $sub->where('offers.offer_type', 'bundle');
            } else {
                $sub->whereRaw('1 = 0');
            }

            $q->whereIn('items.item_no', $sub);
        });
    }
    [$rangeMin, $rangeMax] = priceRangeFor($query);
    [$selectedMin, $selectedMax] = sliderBounds($priceMin, $priceMax, $rangeMin, $rangeMax);
    applyPriceFilters($query, $priceMin, $priceMax);
    [$filtered, $hasMore] = paginatedProducts($query, $page);

    $matchedCategories = $q !== '' ? searchMatchedCategories($q) : [];

    if (trim($q) !== '' && $page === 1) {
        throttledActivity(
            'srch_' . activityUserKey(),
            1,
            Auth::id(),
            'search_performed',
            "Searched for \"{$q}\"",
            'search',
            ['query' => $q, 'results' => count($filtered)],
            'search',
            (string) $q
        );
    }

    $title = $q ? __("listing.search_results") . ' "' . $q . '"' : (categoryTitle($category) ?: __("listing.title_all"));

    if (request()->header('X-Requested-With') === 'XMLHttpRequest' || request()->input('load_more') === '1') {
        return response()->json([
            'html' => view('listing.cards', compact('filtered'))->render(),
            'hasMore' => $hasMore,
        ]);
    }

    return view('listing.index', compact('filtered', 'q', 'category', 'sort', 'title', 'priceMin', 'priceMax', 'rating', 'offer', 'page', 'hasMore', 'rangeMin', 'rangeMax', 'selectedMin', 'selectedMax', 'matchedCategories'));
})->name('listing');

Route::get('/search/suggestions', function () {
    $q = trim((string) request('q', ''));
    $category = (string) request('category', '');
    if ($q === '') return response()->json([]);

    $categoryCode = null;
    if ($category) {
        $catRow = collect(allCategories())->firstWhere('slug', $category);
        if ($catRow) $categoryCode = $catRow['code'];
    }

    $ids = smartSearchItemIds($q, 60, $categoryCode);
    if ($ids === []) return response()->json([]);

    $digits = preg_replace('/\D+/', '', $q);
    if ($digits !== '' && mb_strlen($digits) >= 4) {
        $barcodes = applyCatalogVisibility(
            DB::connection('mysql')
                ->table('items')
                ->where('barcode_no', 'like', '%' . $digits . '%')
        )
            ->orderBy('id')
            ->limit(8)
            ->pluck('barcode_no')
            ->all();
        if ($barcodes !== []) return response()->json(array_values(array_unique($barcodes)));
    }

    $rows = applyCatalogVisibility(
        DB::connection('mysql')
            ->table('items')
            ->whereIn('id', $ids)
            ->where('item_description', '!=', '')
            ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG')
    )
        ->orderBy('id')
        ->limit(100)
        ->pluck('item_description')
        ->all();

    return response()->json(array_values(array_slice(array_unique($rows), 0, 8)));
})->name('search.suggestions');

Route::get('/category/{slug}', function ($locale, $slug) {
    $catRow = collect(allCategories())->firstWhere('slug', $slug);
    if (!$catRow) abort(404);

    $page = max(1, (int) request('page', 1));

    $query = listingQuery('', $slug, '');
    [$rangeMin, $rangeMax] = priceRangeFor($query);
    [$selectedMin, $selectedMax] = sliderBounds('', '', $rangeMin, $rangeMax);
    [$filtered, $hasMore] = paginatedProducts($query, $page);

    $title = categoryTitle($slug);

    if (request()->header('X-Requested-With') === 'XMLHttpRequest' || request()->input('load_more') === '1') {
        return response()->json([
            'html' => view('listing.cards', compact('filtered'))->render(),
            'hasMore' => $hasMore,
        ]);
    }

    return view('listing.index', [
        'filtered' => $filtered,
        'q' => '',
        'category' => $slug,
        'sort' => '',
        'title' => $title,
        'priceMin' => '',
        'priceMax' => '',
        'rating' => '',
        'offer' => '',
        'page' => $page,
        'hasMore' => $hasMore,
        'rangeMin' => $rangeMin,
        'rangeMax' => $rangeMax,
        'selectedMin' => $selectedMin,
        'selectedMax' => $selectedMax,
        'matchedCategories' => [],
    ]);
})->name('category');

Route::get('/checkout', function () {
    $checkoutItems = collect(cartLines())->map(function ($line) {
        $line['iconSvg'] = categoryIcon($line['icon'], 'w-6 h-6');
        $line['pickupOnly'] = in_array((string) ($line['ecommerce_category_code'] ?? ''), pickupOnlyCategoryCodes(), true);
        return $line;
    })->values()->all();

    $user = Auth::user();

    return view('checkout.index', [
        'checkoutItems' => $checkoutItems,
        'cartSubtotal' => cartSubtotal(),
        'cartCount' => cartCount(),
        'userPhone' => $user?->phone,
        'userPhoneVerified' => (bool) ($user?->phone_verified_at),
        'moyasarKey' => config('services.moyasar.publishable_key'),
    ]);
})->middleware('auth')->name('checkout');

Route::get('/login', function () {
    if (Auth::check()) { return redirect(locale_url('')); }
    return view('auth.login');
});

Route::get('/register', function () {
    if (Auth::check()) { return redirect(locale_url('')); }
    return view('auth.register');
});

Route::get('/account', function () {
    return view('account.index');
})->middleware('auth')->name('account');

Route::get('/help-center', function () {
    return view('pages.help-center');
})->name('help.center');

Route::get('/returns', function () {
    return view('pages.returns');
})->name('returns');

Route::get('/delivery-info', function () {
    return view('pages.delivery-info');
})->name('delivery.info');

Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

});

// Auth pages (outside locale group so /login and /register work without locale prefix)
Route::get('/login', function () {
    if (Auth::check()) { return redirect(locale_url('')); }
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    if (Auth::check()) { return redirect(locale_url('')); }
    return view('auth.register');
})->name('register');

// Auth API (outside locale group to avoid subdirectory URL issues)
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->middleware('throttle:3,1')->name('register.post');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::post('/login/2fa', [App\Http\Controllers\AuthController::class, 'verify2faLogin'])->middleware('throttle:10,1')->name('login.2fa');
Route::post('/login/2fa/resend', [App\Http\Controllers\AuthController::class, 'resend2faLogin'])->middleware('throttle:3,1')->name('login.2fa.resend');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/auth/check', [App\Http\Controllers\AuthController::class, 'check'])->name('auth.check');

// Password Reset (outside locale group — emails link here without locale prefix)
Route::get('/forgot-password', function () {
    if (Auth::check()) { return redirect(locale_url('')); }
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', [App\Http\Controllers\AuthController::class, 'sendResetLink'])->middleware('throttle:3,1')->name('password.email');

Route::get('/reset-password', [App\Http\Controllers\AuthController::class, 'showResetForm'])->name('password.reset');

Route::post('/reset-password', [App\Http\Controllers\AuthController::class, 'resetPassword'])->middleware('throttle:3,30')->name('password.update');

// Address API (outside locale group)
Route::get('/addresses', [App\Http\Controllers\AddressController::class, 'index'])->middleware('auth')->name('addresses.index');
Route::post('/addresses', [App\Http\Controllers\AddressController::class, 'store'])->middleware('auth')->name('addresses.store');
Route::put('/addresses/{id}', [App\Http\Controllers\AddressController::class, 'update'])->middleware('auth')->name('addresses.update');
Route::delete('/addresses/{id}', [App\Http\Controllers\AddressController::class, 'destroy'])->middleware('auth')->name('addresses.destroy');

// Payment Methods API (outside locale group)
Route::get('/payment-methods', [App\Http\Controllers\PaymentMethodController::class, 'index'])->middleware('auth')->name('payment-methods.index');
Route::post('/payment-methods', [App\Http\Controllers\PaymentMethodController::class, 'store'])->middleware('auth')->name('payment-methods.store');
Route::put('/payment-methods/{id}', [App\Http\Controllers\PaymentMethodController::class, 'update'])->middleware('auth')->name('payment-methods.update');
Route::delete('/payment-methods/{id}', [App\Http\Controllers\PaymentMethodController::class, 'destroy'])->middleware('auth')->name('payment-methods.destroy');

// Profile update
Route::post('/profile/update', [App\Http\Controllers\AuthController::class, 'updateProfile'])->middleware('auth')->name('profile.update');

// Delete account
Route::post('/profile/delete', [App\Http\Controllers\AuthController::class, 'deleteAccount'])->middleware('auth')->name('profile.delete');

// Password change (authenticated)
Route::post('/password/change', [App\Http\Controllers\AuthController::class, 'changePassword'])->middleware('auth')->name('password.change');

// Two-factor authentication
Route::post('/auth/2fa/send-otp', [App\Http\Controllers\AuthController::class, 'send2faOtp'])->middleware('auth')->name('auth.2fa.send-otp');
Route::post('/auth/2fa/confirm', [App\Http\Controllers\AuthController::class, 'confirm2fa'])->middleware('auth')->name('auth.2fa.confirm');
Route::post('/auth/2fa/disable', [App\Http\Controllers\AuthController::class, 'disable2fa'])->middleware('auth')->name('auth.2fa.disable');

// Email verification for email change
Route::post('/auth/verify-email/send', [App\Http\Controllers\AuthController::class, 'sendEmailVerifyOtp'])->middleware('auth')->name('auth.verify-email.send');
Route::post('/auth/verify-email/confirm', [App\Http\Controllers\AuthController::class, 'confirmEmailVerify'])->middleware('auth')->name('auth.verify-email.confirm');

// Phone verification
Route::post('/auth/verify-phone/send', [App\Http\Controllers\AuthController::class, 'sendPhoneVerifyOtp'])->middleware('auth')->name('auth.verify-phone.send');
Route::post('/auth/verify-phone/confirm', [App\Http\Controllers\AuthController::class, 'confirmPhoneVerify'])->middleware('auth', 'throttle:5,1')->name('auth.verify-phone.confirm');

// Active sessions
Route::get('/auth/sessions', [App\Http\Controllers\AuthController::class, 'getSessions'])->middleware('auth')->name('auth.sessions');
Route::post('/auth/sessions/logout-all', [App\Http\Controllers\AuthController::class, 'logoutAllSessions'])->middleware('auth')->name('auth.sessions.logout-all');

// Orders API (outside locale group)
Route::middleware('auth')->group(function () {
    Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{id}/reorder', [App\Http\Controllers\OrderController::class, 'reorder'])->name('orders.reorder');
Route::post('/returns', [App\Http\Controllers\ReturnRequestController::class, 'store'])->name('returns.store');
});

// Moyasar payment callback (outside the locale group — fixed /payment/callback URL)
Route::get('/payment/callback', [App\Http\Controllers\PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/mobile-return', [App\Http\Controllers\PaymentController::class, 'mobileReturn'])->name('payment.mobile.return');
Route::get('/payment/mobile/{order}', [App\Http\Controllers\PaymentController::class, 'mobilePage'])->middleware('signed')->name('payment.mobile');

// Dev-only sitemap (outside locale group — fixed URL /sitemap-web, not linked from the storefront)
Route::get('/sitemap-web', function () {
    return view('pages.sitemap-web');
})->name('sitemap.web');

// Management panel (outside locale group — fixed URL /management)
Route::middleware('auth.management')->group(function () {
    Route::get('/management', [App\Http\Controllers\ManagementController::class, 'index'])->name('management.dashboard');
    Route::get('/management/dashboard/chart', [App\Http\Controllers\Management\ManagementOrderController::class, 'dashboardChart'])->name('management.dashboard.chart');

    Route::get('/management/catalog/items/images', [App\Http\Controllers\Management\ManagementItemImageController::class, 'index'])->name('management.items.images');
    Route::post('/management/catalog/items/images', [App\Http\Controllers\Management\ManagementItemImageController::class, 'validate'])->name('management.items.images.validate');

    Route::get('/management/profile', [App\Http\Controllers\ManagementAccountController::class, 'showProfile'])->name('management.profile');
    Route::put('/management/profile', [App\Http\Controllers\ManagementAccountController::class, 'updateProfile'])->name('management.profile.update');

    Route::get('/management/settings', [App\Http\Controllers\ManagementAccountController::class, 'showSettings'])->name('management.settings');
    Route::put('/management/settings', [App\Http\Controllers\ManagementAccountController::class, 'updateSettings'])->name('management.settings.update');

    Route::post('/management/logout', [App\Http\Controllers\ManagementAuthController::class, 'logout'])->name('management.logout');

    Route::get('/management/customers/security-logs', [App\Http\Controllers\Management\ManagementSecurityLogController::class, 'index'])->name('management.customers.security-logs');
    Route::get('/management/customers/security-logs/export', [App\Http\Controllers\Management\ManagementSecurityLogController::class, 'export'])->name('management.customers.security-logs.export');
    Route::get('/management/customers/security-logs/load', [App\Http\Controllers\Management\ManagementSecurityLogController::class, 'loadMore'])->name('management.customers.security-logs.load-more');
    Route::post('/management/customers/security-logs/{tab}/{id}', [App\Http\Controllers\Management\ManagementSecurityLogController::class, 'destroy'])->name('management.customers.security-logs.destroy');
    Route::post('/management/customers/security-logs/bulk-delete', [App\Http\Controllers\Management\ManagementSecurityLogController::class, 'bulkDestroy'])->name('management.customers.security-logs.bulk-delete');
    Route::patch('/management/customers/security-logs/{id}/resolve', [App\Http\Controllers\Management\ManagementSecurityLogController::class, 'resolve'])->name('management.customers.security-logs.resolve');
    Route::post('/management/customers/security-logs/retention', [App\Http\Controllers\Management\ManagementSecurityLogController::class, 'retention'])->name('management.customers.security-logs.retention');

    Route::get('/management/customers', [App\Http\Controllers\Management\ManagementCustomerController::class, 'index'])->name('management.customers');
    Route::get('/management/customers/load', [App\Http\Controllers\Management\ManagementCustomerController::class, 'loadRows'])->name('management.customers.load');
    Route::get('/management/customers/export', [App\Http\Controllers\Management\ManagementCustomerController::class, 'export'])->name('management.customers.export');

    Route::get('/management/customers/activities', [App\Http\Controllers\Management\ManagementCustomerActivityController::class, 'index'])->name('management.customers.activities');
    Route::get('/management/customers/activities/export', [App\Http\Controllers\Management\ManagementCustomerActivityController::class, 'export'])->name('management.customers.activities.export');
    Route::get('/management/customers/activities/load', [App\Http\Controllers\Management\ManagementCustomerActivityController::class, 'loadMore'])->name('management.customers.activities.load-more');
    Route::post('/management/customers/activities/{id}', [App\Http\Controllers\Management\ManagementCustomerActivityController::class, 'destroy'])->name('management.customers.activities.destroy');
    Route::post('/management/customers/activities/bulk-delete', [App\Http\Controllers\Management\ManagementCustomerActivityController::class, 'bulkDestroy'])->name('management.customers.activities.bulk-delete');
    Route::post('/management/customers/activities/retention', [App\Http\Controllers\Management\ManagementCustomerActivityController::class, 'retention'])->name('management.customers.activities.retention');

    Route::get('/management/customers/notifications', [App\Http\Controllers\Management\ManagementCustomerNotificationController::class, 'index'])->name('management.customers.notifications');
    Route::get('/management/customers/notifications/load', [App\Http\Controllers\Management\ManagementCustomerNotificationController::class, 'loadRows'])->name('management.customers.notifications.load');
    Route::get('/management/customers/notifications/export', [App\Http\Controllers\Management\ManagementCustomerNotificationController::class, 'export'])->name('management.customers.notifications.export');

    Route::get('/management/users/activities', [App\Http\Controllers\Management\ManagementUserActivityController::class, 'index'])->name('management.users.activities');
    Route::get('/management/users/activities/export', [App\Http\Controllers\Management\ManagementUserActivityController::class, 'export'])->name('management.users.activities.export');
    Route::get('/management/users/activities/load', [App\Http\Controllers\Management\ManagementUserActivityController::class, 'loadMore'])->name('management.users.activities.load-more');
    Route::post('/management/users/activities/{type}/{id}', [App\Http\Controllers\Management\ManagementUserActivityController::class, 'destroy'])->name('management.users.activities.destroy');
    Route::post('/management/users/activities/bulk-delete', [App\Http\Controllers\Management\ManagementUserActivityController::class, 'bulkDestroy'])->name('management.users.activities.bulk-delete');
    Route::post('/management/users/activities/retention', [App\Http\Controllers\Management\ManagementUserActivityController::class, 'retention'])->name('management.users.activities.retention');

    Route::get('/management/users/security-logs', [App\Http\Controllers\Management\ManagementUserSecurityLogController::class, 'index'])->name('management.users.security-logs');
    Route::get('/management/users/security-logs/export', [App\Http\Controllers\Management\ManagementUserSecurityLogController::class, 'export'])->name('management.users.security-logs.export');
    Route::get('/management/users/security-logs/load', [App\Http\Controllers\Management\ManagementUserSecurityLogController::class, 'loadMore'])->name('management.users.security-logs.load-more');
    Route::patch('/management/users/security-logs/resolve/{type}/{id}', [App\Http\Controllers\Management\ManagementUserSecurityLogController::class, 'resolve'])->name('management.users.security-logs.resolve');
    Route::post('/management/users/security-logs/bulk-delete', [App\Http\Controllers\Management\ManagementUserSecurityLogController::class, 'bulkDestroy'])->name('management.users.security-logs.bulk-delete');
    Route::post('/management/users/security-logs/retention', [App\Http\Controllers\Management\ManagementUserSecurityLogController::class, 'retention'])->name('management.users.security-logs.retention');
    Route::post('/management/users/security-logs/{tab}/{type}/{id}', [App\Http\Controllers\Management\ManagementUserSecurityLogController::class, 'destroy'])->name('management.users.security-logs.destroy');

    Route::get('/management/orders/summary', [App\Http\Controllers\Management\ManagementOrderController::class, 'summary'])->name('management.orders.summary');
    Route::get('/management/orders/summary/chart', [App\Http\Controllers\Management\ManagementOrderController::class, 'chart'])->name('management.orders.summary.chart');
    Route::get('/management/orders', [App\Http\Controllers\Management\ManagementOrderController::class, 'index'])->name('management.orders');
    Route::get('/management/orders/load', [App\Http\Controllers\Management\ManagementOrderController::class, 'loadRows'])->name('management.orders.load');
    Route::get('/management/orders/export', [App\Http\Controllers\Management\ManagementOrderController::class, 'export'])->name('management.orders.export');
    Route::get('/management/orders/{id}', [App\Http\Controllers\Management\ManagementOrderController::class, 'show'])->name('management.orders.show')->whereNumber('id');
    Route::post('/management/orders/{id}/status', [App\Http\Controllers\Management\ManagementOrderController::class, 'updateStatus'])->name('management.orders.status')->whereNumber('id');
Route::get('/management/returns', [App\Http\Controllers\Management\ManagementReturnController::class, 'index'])->name('management.returns');
Route::get('/management/returns/{id}', [App\Http\Controllers\Management\ManagementReturnController::class, 'show'])->name('management.returns.show')->whereNumber('id');
Route::post('/management/returns/{id}/process', [App\Http\Controllers\Management\ManagementReturnController::class, 'process'])->name('management.returns.process')->whereNumber('id');
Route::post('/management/returns/{id}/otp', [App\Http\Controllers\Management\ManagementReturnController::class, 'requestOtp'])->name('management.returns.otp')->whereNumber('id');
Route::post('/management/returns/{id}/confirm', [App\Http\Controllers\Management\ManagementReturnController::class, 'confirmRefund'])->name('management.returns.confirm')->whereNumber('id');

    Route::get('/management/offers', [App\Http\Controllers\Management\ManagementOfferController::class, 'index'])->name('management.offers');
    Route::get('/management/offers/load', [App\Http\Controllers\Management\ManagementOfferController::class, 'loadRows'])->name('management.offers.load');
    Route::get('/management/offers/export', [App\Http\Controllers\Management\ManagementOfferController::class, 'export'])->name('management.offers.export');
    Route::get('/management/offers/create', [App\Http\Controllers\Management\ManagementOfferController::class, 'create'])->name('management.offers.create');
    Route::post('/management/offers', [App\Http\Controllers\Management\ManagementOfferController::class, 'store'])->name('management.offers.store');
    Route::get('/management/offers/{id}/edit', [App\Http\Controllers\Management\ManagementOfferController::class, 'edit'])->name('management.offers.edit')->whereNumber('id');
    Route::put('/management/offers/{id}', [App\Http\Controllers\Management\ManagementOfferController::class, 'update'])->name('management.offers.update')->whereNumber('id');
    Route::delete('/management/offers/{id}', [App\Http\Controllers\Management\ManagementOfferController::class, 'destroy'])->name('management.offers.destroy')->whereNumber('id');
    Route::post('/management/offers/{id}/toggle', [App\Http\Controllers\Management\ManagementOfferController::class, 'toggle'])->name('management.offers.toggle')->whereNumber('id');
    Route::get('/management/offers/items/search', [App\Http\Controllers\Management\ManagementOfferController::class, 'itemSearch'])->name('management.offers.items.search');

    Route::get('/management/featured', [App\Http\Controllers\Management\ManagementFeaturedController::class, 'index'])->name('management.featured');
    Route::get('/management/featured/items/search', [App\Http\Controllers\Management\ManagementFeaturedController::class, 'itemSearch'])->name('management.featured.items.search');
    Route::post('/management/featured', [App\Http\Controllers\Management\ManagementFeaturedController::class, 'store'])->name('management.featured.store');
    Route::post('/management/featured/order', [App\Http\Controllers\Management\ManagementFeaturedController::class, 'updateOrder'])->name('management.featured.order');
    Route::post('/management/featured/{id}/toggle', [App\Http\Controllers\Management\ManagementFeaturedController::class, 'toggle'])->name('management.featured.toggle')->whereNumber('id');
    Route::post('/management/featured/{id}/delete', [App\Http\Controllers\Management\ManagementFeaturedController::class, 'destroy'])->name('management.featured.destroy')->whereNumber('id');

    Route::get('/management/announcements', [App\Http\Controllers\Management\ManagementAnnouncementController::class, 'index'])->name('management.announcements');
    Route::get('/management/announcements/create', [App\Http\Controllers\Management\ManagementAnnouncementController::class, 'create'])->name('management.announcements.create');
    Route::post('/management/announcements', [App\Http\Controllers\Management\ManagementAnnouncementController::class, 'store'])->name('management.announcements.store');
    Route::get('/management/announcements/{id}/edit', [App\Http\Controllers\Management\ManagementAnnouncementController::class, 'edit'])->name('management.announcements.edit')->whereNumber('id');
    Route::put('/management/announcements/{id}', [App\Http\Controllers\Management\ManagementAnnouncementController::class, 'update'])->name('management.announcements.update')->whereNumber('id');
    Route::delete('/management/announcements/{id}', [App\Http\Controllers\Management\ManagementAnnouncementController::class, 'destroy'])->name('management.announcements.destroy')->whereNumber('id');
    Route::post('/management/announcements/{id}/toggle', [App\Http\Controllers\Management\ManagementAnnouncementController::class, 'toggle'])->name('management.announcements.toggle')->whereNumber('id');

    Route::get('/management/users', [App\Http\Controllers\Management\ManagementUserController::class, 'index'])->name('management.users');
    Route::get('/management/users/create', [App\Http\Controllers\Management\ManagementUserController::class, 'create'])->name('management.users.create');
    Route::post('/management/users', [App\Http\Controllers\Management\ManagementUserController::class, 'store'])->name('management.users.store');
    Route::get('/management/users/{type}/{id}/edit', [App\Http\Controllers\Management\ManagementUserController::class, 'edit'])->name('management.users.edit');
    Route::put('/management/users/{type}/{id}', [App\Http\Controllers\Management\ManagementUserController::class, 'update'])->name('management.users.update');
    Route::get('/management/users/{type}/{id}/password', [App\Http\Controllers\Management\ManagementUserController::class, 'showResetPassword'])->name('management.users.password.show');
    Route::post('/management/users/{type}/{id}/password', [App\Http\Controllers\Management\ManagementUserController::class, 'resetPassword'])->name('management.users.password.reset');
    Route::post('/management/users/{type}/{id}/toggle', [App\Http\Controllers\Management\ManagementUserController::class, 'toggleActive'])->name('management.users.toggle');
    Route::delete('/management/users/{type}/{id}', [App\Http\Controllers\Management\ManagementUserController::class, 'destroy'])->name('management.users.destroy');
});

// Management panel auth (own guard — independent of storefront and PM sessions)
Route::get('/management/login', [App\Http\Controllers\ManagementAuthController::class, 'showLogin'])->name('management.login');
Route::post('/management/login', [App\Http\Controllers\ManagementAuthController::class, 'login'])->middleware('throttle:10,1')->name('management.login.post');
