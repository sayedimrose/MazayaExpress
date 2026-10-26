<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * Mobile home payload — reuses the exact same storefront helpers as the website
 * (allProducts / finestProducts / dailyEssentials / allCategories).
 */
class MobileHomeController extends Controller
{
    /**
     * Minimum app version required — older clients must update.
     * Bump this whenever a breaking change is deployed.
     */
    private const MIN_APP_VERSION = '1.0.7';

    /**
     * Returns the minimum required version so the mobile app can
     * force users to update before continuing.
     */
    public function version(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'min_version' => self::MIN_APP_VERSION,
            'latest_version' => self::MIN_APP_VERSION,
        ]);
    }

    /**
     * Active in-app announcements / promotions shown as a popup on app open.
     * Each entry carries the locale-matched title/body/CTA + an optional image.
     */
    public function announcements(Request $request): JsonResponse
    {
        $locale = $this->applyLocale($request);
        $now = now();

        $items = Announcement::query()
            ->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $list = [];
        foreach ($items as $a) {
            $list[] = [
                'id' => $a->id,
                'type' => $a->type ?: 'post',
                'title' => $locale === 'ar' && $a->title_ar ? $a->title_ar : $a->title_en,
                'body' => $locale === 'ar' && $a->body_ar ? $a->body_ar : ($a->body_en ?: ''),
                'image' => $a->image ? url('announcements/' . ltrim($a->image, '/')) : null,
                'action_label' => $locale === 'ar' && $a->action_label_ar ? $a->action_label_ar : ($a->action_label_en ?: null),
                'action_url' => $a->action_url ?: null,
                'display_mode' => $a->display_mode,
            ];
        }

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'announcements' => $list,
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $locale = $this->applyLocale($request);

        $all = allProducts(12);
        $finest = finestProducts(12);
        $suggested = array_slice($all, 4, 6, true);
        $essentials = dailyEssentials(10);

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'currency' => __('currency.sar'),
            'hero' => $this->hero(),
            'features' => $this->features(),
            'categories' => array_values(allCategories()),
            'sections' => [
                $this->section('finest', __('home.finest_products'), __('home.finest_subtitle'), $finest),
                $this->section('suggested', __('home.suggested_products'), null, $suggested),
                $this->section('essentials', __('home.daily_essentials'), __('home.daily_essentials_subtitle'), $essentials),
            ],
            'branches' => count(pickupBranches()),
        ]);
    }

    public function categories(Request $request): JsonResponse
    {
        $locale = $this->applyLocale($request);

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'categories' => array_values(allCategories()),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $locale = $this->applyLocale($request);

        $q = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        // Category browse — a specific category or "all" (mirrors the storefront listing).
        if ($category !== '') {
            $categoryCode = $this->resolveCategoryCode($category);

            $query = applyCatalogVisibility(
                Item::where('item_description', '!=', '')
                    ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG')
            );

            if ($categoryCode !== null) {
                $query->where('ecommerce_category_code', $categoryCode);
            }

            if ($q !== '') {
                $ids = smartSearchItemIds($q);
                if ($ids === []) {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->whereIn('id', $ids);
                }
            }

            $items = [];
            foreach ($query->orderBy('id')->limit(300)->get() as $item) {
                $items[$item->item_no] = productToArray($item);
            }

            return response()->json([
                'success' => true,
                'locale' => $locale,
                'currency' => __('currency.sar'),
                'query' => $q,
                'category' => $category,
                'categories' => [],
                'items' => array_values($items),
            ]);
        }

        if ($q === '') {
            return response()->json([
                'success' => true,
                'locale' => $locale,
                'currency' => __('currency.sar'),
                'query' => '',
                'categories' => [],
                'items' => [],
            ]);
        }

        $ids = smartSearchItemIds($q, 60);

        $items = [];
        if ($ids) {
            $rows = applyCatalogVisibility(
                Item::whereIn('id', $ids)
                    ->where('item_description', '!=', '')
                    ->where('item_description', '!=', 'MAZAYA BAKERY ITEM KG')
            )
                ->orderBy('id')
                ->limit(100)
                ->get();

            foreach ($rows as $item) {
                $items[$item->item_no] = productToArray($item);
            }
            $items = array_values($items);
        }

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'currency' => __('currency.sar'),
            'query' => $q,
            'categories' => array_values(searchMatchedCategories($q)),
            'items' => $items,
        ]);
    }

    /**
     * Resolve a category request value ("all" or an ECAT code/slug) to a
     * category code, or null when browsing every category.
     */
    protected function resolveCategoryCode(string $category): ?string
    {
        $category = strtolower(trim($category));

        if ($category === '' || $category === 'all') {
            return null;
        }

        foreach (allCategories() as $cat) {
            if (
                strtolower((string) $cat['code']) === $category
                || strtolower((string) $cat['slug']) === $category
            ) {
                return (string) $cat['code'];
            }
        }

        return strtoupper($category);
    }

    /**
     * Barcode / item-code lookup — used by the app's "Scan Item" flow.
     * Accepts a scanned barcode, an item number, or a typed code.
     */
    public function product(Request $request): JsonResponse
    {
        $locale = $this->applyLocale($request);

        $code = trim((string) $request->query('code', $request->query('barcode', '')));
        if ($code === '') {
            return response()->json(['success' => false, 'message' => 'code is required'], 422);
        }

        $digits = preg_replace('/^0+/', '', $code);

        $item = applyCatalogVisibility(Item::query())
            ->where(function ($q) use ($code, $digits) {
                $q->where('barcode_no', $code)
                    ->orWhere('item_no', $code);
                if ($digits !== '') {
                    $q->orWhere('barcode_no', $digits)
                        ->orWhere('item_no', $digits);
                }
            })
            ->orderByRaw('CASE WHEN barcode_no = ? OR barcode_no = ? THEN 0 WHEN item_no = ? THEN 1 ELSE 2 END', [$code, $digits, $code])
            ->first();

        // Fallback — let the storefront search resolve a typed/partial code.
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'currency' => __('currency.sar'),
            'product' => productToArray($item),
        ]);
    }

    public function offers(Request $request): JsonResponse
    {
        $locale = $this->applyLocale($request);

        $now = now();
        $offers = \App\Models\Offer::query()
            ->where('status', 'active')
            ->where(fn($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
            ->with('lines')
            ->get();

        $items = [];
        foreach ($offers as $offer) {
            foreach ($offer->lines as $ln) {
                $item = Item::where('item_no', (string) $ln->item_no)
                    ->where(function ($q) use ($ln) {
                        $q->where(function ($qq) use ($ln) {
                            $qq->where('barcode_no', (string) $ln->barcode)
                                ->where('unit_of_measure_code', (string) $ln->uom);
                        })->orWhere(function ($qq) use ($ln) {
                            $qq->where('unit_of_measure_code', (string) $ln->uom)
                                ->whereNull('barcode_no');
                        });
                    })
                    ->where('has_image', true)
                    ->where('status', 'active')
                    ->first();

                if (!$item) {
                    continue;
                }
                if (!isVisibleItem($item->item_category_code, $item->has_image, $item->status ?? 'active')) {
                    continue;
                }

                $items[$item->item_no] = productToArray($item);
            }
        }

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'currency' => __('currency.sar'),
            'items' => array_values($items),
        ]);
    }

    protected function applyLocale(Request $request): string
    {
        $locale = in_array($request->query('locale'), ['en', 'ar'], true)
            ? (string) $request->query('locale')
            : 'en';

        App::setLocale($locale);

        try {
            session(['locale' => $locale]);
        } catch (\Throwable $e) {
            // api requests have no session middleware — helper defaults to 'en'
        }

        return $locale;
    }

    protected function section(string $key, string $title, ?string $subtitle, array $items): array
    {
        return [
            'key' => $key,
            'title' => $title,
            'subtitle' => $subtitle,
            'items' => array_values($items),
        ];
    }

    protected function hero(): array
    {
        return [
            [
                'badge' => __('home.hero.weekly_special'),
                'headline' => __('home.hero.headline_0'),
                'subhead' => __('home.hero.subhead_0'),
                'description' => __('home.hero.desc_0'),
                'cta' => __('home.hero.shop_now'),
                'cta2' => __('home.hero.view_offers'),
                'tone' => 'green',
            ],
            [
                'badge' => __('home.hero.new_arrivals'),
                'headline' => __('home.hero.headline_1'),
                'subhead' => __('home.hero.subhead_1'),
                'description' => __('home.hero.desc_1'),
                'cta' => __('home.hero.shop_fruits'),
                'cta2' => __('home.hero.learn_more'),
                'tone' => 'orange',
            ],
            [
                'badge' => __('home.hero.free_delivery'),
                'headline' => __('home.hero.headline_2'),
                'subhead' => __('home.hero.subhead_2'),
                'description' => __('home.hero.desc_2'),
                'cta' => __('home.hero.order_now'),
                'cta2' => __('home.hero.see_locations'),
                'tone' => 'green',
            ],
        ];
    }

    protected function features(): array
    {
        return [
            [
                'icon' => 'delivery',
                'title' => __('home.features.free_delivery'),
                'subtitle' => __('home.features.free_delivery_sub'),
            ],
            [
                'icon' => 'store',
                'title' => __('home.features.branches'),
                'subtitle' => __('home.features.branches_sub'),
            ],
            [
                'icon' => 'fresh',
                'title' => __('home.features.fresh'),
                'subtitle' => __('home.features.fresh_sub'),
            ],
            [
                'icon' => 'app',
                'title' => __('home.features.app_web'),
                'subtitle' => __('home.features.app_web_sub'),
            ],
        ];
    }
}
