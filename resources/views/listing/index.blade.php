@extends('layouts.app')

@section('title', $title . ' — Hyper Mazaya')
@section('meta_description', 'Browse ' . strtolower($title) . ' at Hyper Mazaya. Shop fresh groceries, dairy, meat, and more with fast delivery.')
@section('og_title', $title . ' — Hyper Mazaya')

@section('content')
{{-- Rating filter is hidden until product ratings are implemented. Set to true to re-enable. --}}
@php $showRatingFilter = false; @endphp
{{-- Breadcrumb --}}
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        @if($q || $category)
        <span>/</span>
        <a href="{{ locale_url('listing') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.products") }}</a>
        @endif
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ $title }}</span>
    </div>
</div>

<section class="py-8" x-data="{ filterOpen: false }">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex gap-8">
            {{-- Sidebar Filters (desktop) --}}
            <div class="w-60 shrink-0 hidden lg:block sticky top-24 self-start max-h-[calc(100vh-8rem)] overflow-y-auto listing-sidebar">
                <form method="GET" action="{{ locale_url('listing') }}" class="space-y-5" style="padding-bottom: 224px">
                    <input type="hidden" name="q" value="{{ $q }}">
                    <input type="hidden" name="sort" value="{{ $sort }}">

                    {{-- Categories --}}
                    <div class="border border-[#E8E6E1] p-4">
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.categories") }}</h3>
                        <ul class="space-y-1">
                            @php $categories = allCategories(); @endphp
                            <li>
                                <a href="{{ locale_url('listing?q=' . $q . '&sort=' . $sort) }}" class="flex items-center text-sm py-1.5 {{ !$q && !$category ? 'text-[#1B4332] font-semibold' : 'text-[#6B7280] hover:text-[#1B4332]' }} transition">
                                    <span>{{ __("listing.all_products") }}</span>
                                </a>
                            </li>
                            @foreach($categories as $cat)
                            <li>
                                <a href="{{ locale_url('listing?category=' . $cat['slug'] . '&sort=' . $sort) }}" class="flex items-center gap-2 text-sm py-1.5 {{ $category === $cat['slug'] ? 'text-[#1B4332] font-semibold' : 'text-[#6B7280] hover:text-[#1B4332]' }} transition">
                                    <span class="text-[#40916C] shrink-0">{!! categoryIcon($cat['icon']) !!}</span>
                                    <span>{{ $cat['name'] }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Offer Type --}}
                    <div class="border border-[#E8E6E1] p-4">
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.offer_type") }}</h3>
                        <div x-data="{ sel: '{{ $offer }}'.split(',').filter(Boolean) }" class="space-y-1">
                            @php $offerTypes = [['key' => 'all_offers', 'label' => __('listing.offer_all')], ['key' => 'bundles', 'label' => __('listing.offer_bundles')], ['key' => 'ending_today', 'label' => __('listing.offer_ending_today')]]; @endphp
                            @foreach($offerTypes as $ot)
                            <label class="flex items-center gap-2 text-sm py-1 cursor-pointer text-[#6B7280]">
                                <input type="checkbox" @change="sel.includes('{{ $ot['key'] }}') ? sel.splice(sel.indexOf('{{ $ot['key'] }}'), 1) : sel.push('{{ $ot['key'] }}'); $nextTick(() => $el.closest('form').submit())" {{ in_array($ot['key'], explode(',', $offer)) ? 'checked' : '' }} class="accent-[#1B4332] cursor-pointer">
                                <span>{{ $ot['label'] }}</span>
                            </label>
                            @endforeach
                            <input type="hidden" name="offer" :value="sel.join(',')">
                        </div>
                    </div>

                    {{-- Price Range --}}
                    <div class="border border-[#E8E6E1] p-4">
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.price_range") }}</h3>
                        <div x-data="{ minVal: {{ $selectedMin }}, maxVal: {{ $selectedMax }}, rangeMin: {{ $rangeMin }}, rangeMax: {{ $rangeMax }}, span() { return (this.rangeMax - this.rangeMin) || 1; }, pct(v) { return (v - this.rangeMin) / this.span() * 100; } }" class="price-slider">
                            <div class="flex items-center justify-between text-sm text-[#1A1A1A] mb-2">
                                <span x-text="minVal + ' ' + window.CURRENCY"></span>
                                <span x-text="maxVal + ' ' + window.CURRENCY"></span>
                            </div>
                            <div class="relative h-6">
                                <div class="absolute top-1/2 -translate-y-1/2 left-0 right-0 h-1 bg-[#E8E6E1]"></div>
                                <div class="absolute top-1/2 -translate-y-1/2 h-1 bg-[#1B4332]" :style="'left: ' + pct(minVal) + '%; right: ' + (100 - pct(maxVal)) + '%'"></div>
                                <input type="range" :min="rangeMin" :max="rangeMax" step="0.01" x-model="minVal" @input="if (minVal > maxVal) minVal = maxVal" @change="$el.closest('form').submit()" style="position:absolute;top:0;left:0;width:100%;height:100%;-webkit-appearance:none;appearance:none;background:transparent;pointer-events:none;z-index:2;margin:0">
                                <input type="range" :min="rangeMin" :max="rangeMax" step="0.01" x-model="maxVal" @input="if (maxVal < minVal) maxVal = minVal" @change="$el.closest('form').submit()" style="position:absolute;top:0;left:0;width:100%;height:100%;-webkit-appearance:none;appearance:none;background:transparent;pointer-events:none;z-index:3;margin:0">
                            </div>
                            <input type="hidden" name="price_min" :value="minVal">
                            <input type="hidden" name="price_max" :value="maxVal">
                        </div>
                        <style>
                            .price-slider input[type=range]::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 16px; height: 16px; background: #1B4332; border: 2px solid #fff; cursor: pointer; pointer-events: auto; }
                            .price-slider input[type=range]::-moz-range-thumb { width: 16px; height: 16px; background: #1B4332; border: 2px solid #fff; cursor: pointer; pointer-events: auto; }
                        </style>
                    </div>

                    {{-- Rating --}}
                    @if($showRatingFilter)
                    <div class="border border-[#E8E6E1] p-4">
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.min_rating") }}</h3>
                        <ul class="space-y-2">
                            @foreach([4, 3, 2, 1] as $star)
                            <li>
                                <a href="{{ locale_url('listing?q=' . $q . '&category=' . $category . '&sort=' . $sort . '&price_min=' . $priceMin . '&price_max=' . $priceMax . '&rating=' . $star) }}" class="flex items-center gap-2 text-sm {{ $rating == $star ? 'text-[#E08520] font-semibold' : 'text-[#6B7280] hover:text-[#1B4332]' }} transition">
                                    <span class="flex items-center gap-0.5">
                                        @for($i = 0; $i < 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i < $star ? 'text-[#E08520]' : 'text-[#E8E6E1]' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </span>
                                    <span>{{ __("listing.and_up") }}</span>
                                </a>
                            </li>
                            @endforeach
                            @if($rating !== '')
                            <li>
                                <a href="{{ locale_url('listing?q=' . $q . '&category=' . $category . '&sort=' . $sort . '&price_min=' . $priceMin . '&price_max=' . $priceMax) }}" class="text-xs text-[#E08520] hover:underline">{{ __("listing.clear_rating") }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    @endif

                    {{-- Active Filters Summary --}}
                    @if($q || $category || $priceMin !== '' || $priceMax !== '' || $rating !== '')
                    <div class="border border-[#E8E6E1] p-4 bg-[#F5F5F4]">
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.active_filters") }}</h3>
                        <div class="flex flex-wrap gap-1.5">
                            @if($q)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#1B4332]/10 text-[#1B4332] text-xs">{{ __("listing.search_label") }} {{ $q }}</span>
                            @endif
                            @if($category)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#1B4332]/10 text-[#1B4332] text-xs">{{ categoryTitle($category) }}</span>
                            @endif
                            @if($priceMin !== '' || $priceMax !== '')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#1B4332]/10 text-[#1B4332] text-xs">{{ __("listing.price_label") }} {{ $priceMin !== '' ? $priceMin : '0' }} — {{ $priceMax !== '' ? $priceMax : '∞' }} {{ __("currency.sar") }}</span>
                            @endif
                            @if($rating !== '')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#1B4332]/10 text-[#1B4332] text-xs">{{ $rating }}{{ __("listing.stars_label") }}</span>
                            @endif
                        </div>
                        <a href="{{ locale_url('listing') }}" class="mt-3 inline-block text-xs text-[#E08520] hover:underline font-medium">{{ __("listing.clear_all") }}</a>
                    </div>
                    @endif
                </form>
            </div>

            {{-- Main Content --}}
            <div class="flex-1 min-w-0">
                {{-- Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                    <div>
                        <h1 class="text-lg md:text-xl font-extrabold text-[#1A1A1A]">{{ $title }}</h1>
                        <p class="text-sm text-[#6B7280] mt-0.5">{{ count($filtered) }} {{ count($filtered) === 1 ? __("listing.product_found") : __("listing.products_found") }}</p>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <button @click="filterOpen = true" class="lg:hidden flex items-center gap-1.5 px-3 py-1.5 border border-[#E8E6E1] text-[#1B4332] font-medium hover:bg-[#F5F5F4] transition rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            {{ __("listing.filters") }}
                        </button>
                        <label for="sort" class="text-[#6B7280]">{{ __("listing.sort_by") }}</label>
                        <select id="sort" onchange="window.location='{{ locale_url('listing') }}?q=' + encodeURIComponent(@js($q)) + '&category=' + encodeURIComponent(@js($category)) + '&sort=' + encodeURIComponent(this.value)" class="border border-[#E8E6E1] px-3 py-1.5 text-sm text-[#1A1A1A] bg-white focus:outline-none focus:border-[#1B4332]">
                            <option value="">{{ __("listing.sort_default") }}</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>{{ __("listing.sort_price_asc") }}</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>{{ __("listing.sort_price_desc") }}</option>
                            <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>{{ __("listing.sort_name_asc") }}</option>
                            <option value="name_desc" {{ $sort === 'name_desc' ? 'selected' : '' }}>{{ __("listing.sort_name_desc") }}</option>
                        </select>
                    </div>
                </div>

                {{-- Active Filters --}}
                @if($q)
                <div class="flex items-center gap-2 mb-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#1B4332]/10 text-[#1B4332] text-xs font-medium">
                        {{ __("listing.search_label") }} "{{ $q }}"
                        <a href="{{ locale_url('listing?category=' . $category) }}" class="ml-1 hover:text-[#E08520]">&times;</a>
                    </span>
                </div>
                @endif

                {{-- Matched Category Suggestions --}}
                @if($q && count($matchedCategories) > 0)
                <div class="mb-5">
                    <p class="text-xs font-medium text-[#6B7280] mb-2">{{ __("listing.see_results_for") }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($matchedCategories as $mc)
                        <a href="{{ locale_url('listing?category=' . $mc['slug']) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-[#E8E6E1] text-[#1B4332] text-xs font-medium hover:border-[#1B4332] hover:shadow-sm transition">
                            <span class="text-[#40916C] shrink-0">{!! categoryIcon($mc['icon'], 'w-4 h-4') !!}</span>
                            <span>{{ $mc['name'] }}</span>
                            <svg class="w-3 h-3 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Empty State --}}
                @if(count($filtered) === 0)
                <div class="text-center py-20 border border-[#E8E6E1] bg-[#F5F5F4]">
                    <span class="text-6xl block mb-4">🔍</span>
                    <h2 class="text-xl font-bold text-[#1A1A1A] mb-2">{{ __("listing.no_results_title") }}</h2>
                    <p class="text-sm text-[#6B7280] mb-6">{{ __("listing.no_results_text") }}</p>
                    @if(count($matchedCategories) > 0)
                    <p class="text-sm font-medium text-[#1B4332] mb-3">{{ __("listing.try_category") }}</p>
                    <div class="flex flex-wrap justify-center gap-2 mb-6">
                        @foreach($matchedCategories as $mc)
                        <a href="{{ locale_url('listing?category=' . $mc['slug']) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-[#E8E6E1] text-[#1B4332] text-sm font-medium hover:border-[#1B4332] transition">
                            <span class="text-[#40916C] shrink-0">{!! categoryIcon($mc['icon'], 'w-4 h-4') !!}</span>
                            <span>{{ $mc['name'] }}</span>
                        </a>
                        @endforeach
                    </div>
                    @endif
                    <a href="{{ locale_url('listing') }}" class="inline-block px-6 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("listing.view_all") }}</a>
                </div>
                @endif

                {{-- Product Grid --}}
                @if(count($filtered) > 0)
                <div id="product-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @include('listing.cards')
                </div>

                {{-- Load More --}}
                <div id="listing-loadmore" class="mt-8 flex flex-col items-center gap-3">
                    <button id="load-more-btn" type="button" class="inline-flex items-center gap-2 px-8 py-3 border border-[#1B4332] text-[#1B4332] font-semibold text-sm hover:bg-[#1B4332] hover:text-white transition rounded-lg {{ $hasMore ? '' : 'hidden' }}">
                        <svg class="w-4 h-4 animate-spin hidden" id="load-more-spinner" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        {{ __("listing.load_more") }}
                    </button>
                    <div id="load-more-sentinel" class="h-1"></div>
                    <p id="load-more-status" class="text-sm text-[#6B7280]" x-cloak x-show="false"></p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Mobile Filter Drawer --}}
    <div x-show="filterOpen" x-cloak class="fixed inset-0 z-[200] lg:hidden">
        <div @click="filterOpen = false" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute top-0 right-0 bottom-0 w-80 max-w-[85vw] bg-white shadow-xl overflow-y-auto">
            <div class="flex items-center justify-between p-4 border-b border-[#E8E6E1]">
                <h3 class="text-sm font-bold text-[#1A1A1A]">{{ __("listing.filters") }}</h3>
                <button @click="filterOpen = false" class="text-[#6B7280] hover:text-[#1A1A1A] text-xl leading-none">&times;</button>
            </div>
            <div class="p-4">
                <form method="GET" action="{{ locale_url('listing') }}" class="space-y-5">
                    <input type="hidden" name="q" value="{{ $q }}">
                    <input type="hidden" name="sort" value="{{ $sort }}">

                    {{-- Categories --}}
                    <div>
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.categories") }}</h3>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ locale_url('listing?q=' . $q . '&sort=' . $sort) }}" class="flex items-center text-sm py-1.5 {{ !$q && !$category ? 'text-[#1B4332] font-semibold' : 'text-[#6B7280] hover:text-[#1B4332]' }} transition">
                                    <span>{{ __("listing.all_products") }}</span>
                                </a>
                            </li>
                            @foreach($categories as $cat)
                            <li>
                                <a href="{{ locale_url('listing?category=' . $cat['slug'] . '&sort=' . $sort) }}" class="flex items-center gap-2 text-sm py-1.5 {{ $category === $cat['slug'] ? 'text-[#1B4332] font-semibold' : 'text-[#6B7280] hover:text-[#1B4332]' }} transition">
                                    <span class="text-[#40916C] shrink-0">{!! categoryIcon($cat['icon']) !!}</span>
                                    <span>{{ $cat['name'] }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Offer Type --}}
                    <div>
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.offer_type") }}</h3>
                        <div x-data="{ sel: '{{ $offer }}'.split(',').filter(Boolean) }" class="space-y-1">
                            @foreach($offerTypes as $ot)
                            <label class="flex items-center gap-2 text-sm py-1 cursor-pointer text-[#6B7280]">
                                <input type="checkbox" @change="sel.includes('{{ $ot['key'] }}') ? sel.splice(sel.indexOf('{{ $ot['key'] }}'), 1) : sel.push('{{ $ot['key'] }}'); $nextTick(() => $el.closest('form').submit())" {{ in_array($ot['key'], explode(',', $offer)) ? 'checked' : '' }} class="accent-[#1B4332] cursor-pointer">
                                <span>{{ $ot['label'] }}</span>
                            </label>
                            @endforeach
                            <input type="hidden" name="offer" :value="sel.join(',')">
                        </div>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.price_range") }}</h3>
                        <div x-data="{ minVal: {{ $selectedMin }}, maxVal: {{ $selectedMax }}, rangeMin: {{ $rangeMin }}, rangeMax: {{ $rangeMax }}, span() { return (this.rangeMax - this.rangeMin) || 1; }, pct(v) { return (v - this.rangeMin) / this.span() * 100; } }" class="price-slider">
                            <div class="flex items-center justify-between text-sm text-[#1A1A1A] mb-2">
                                <span x-text="minVal + ' ' + window.CURRENCY"></span>
                                <span x-text="maxVal + ' ' + window.CURRENCY"></span>
                            </div>
                            <div class="relative h-6">
                                <div class="absolute top-1/2 -translate-y-1/2 left-0 right-0 h-1 bg-[#E8E6E1]"></div>
                                <div class="absolute top-1/2 -translate-y-1/2 h-1 bg-[#1B4332]" :style="'left: ' + pct(minVal) + '%; right: ' + (100 - pct(maxVal)) + '%'"></div>
                                <input type="range" :min="rangeMin" :max="rangeMax" step="0.01" x-model="minVal" @input="if (minVal > maxVal) minVal = maxVal" @change="$el.closest('form').submit()" style="position:absolute;top:0;left:0;width:100%;height:100%;-webkit-appearance:none;appearance:none;background:transparent;pointer-events:none;z-index:2;margin:0">
                                <input type="range" :min="rangeMin" :max="rangeMax" step="0.01" x-model="maxVal" @input="if (maxVal < minVal) maxVal = minVal" @change="$el.closest('form').submit()" style="position:absolute;top:0;left:0;width:100%;height:100%;-webkit-appearance:none;appearance:none;background:transparent;pointer-events:none;z-index:3;margin:0">
                            </div>
                            <input type="hidden" name="price_min" :value="minVal">
                            <input type="hidden" name="price_max" :value="maxVal">
                        </div>
                    </div>

                    {{-- Rating --}}
                    @if($showRatingFilter)
                    <div>
                        <h3 class="text-xs font-bold text-[#1A1A1A] mb-3">{{ __("listing.min_rating") }}</h3>
                        <ul class="space-y-2">
                            @foreach([4, 3, 2, 1] as $star)
                            <li>
                                <a href="{{ locale_url('listing?q=' . $q . '&category=' . $category . '&sort=' . $sort . '&price_min=' . $priceMin . '&price_max=' . $priceMax . '&rating=' . $star) }}" class="flex items-center gap-2 text-sm {{ $rating == $star ? 'text-[#E08520] font-semibold' : 'text-[#6B7280] hover:text-[#1B4332]' }} transition">
                                    <span class="flex items-center gap-0.5">
                                        @for($i = 0; $i < 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i < $star ? 'text-[#E08520]' : 'text-[#E8E6E1]' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </span>
                                    <span>{{ __("listing.and_up") }}</span>
                                </a>
                            </li>
                            @endforeach
                            @if($rating !== '')
                            <li>
                                <a href="{{ locale_url('listing?q=' . $q . '&category=' . $category . '&sort=' . $sort . '&price_min=' . $priceMin . '&price_max=' . $priceMax) }}" class="text-xs text-[#E08520] hover:underline">{{ __("listing.clear_rating") }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    @endif

                    {{-- Active Filters --}}
                    @if($q || $category || $priceMin !== '' || $priceMax !== '' || $rating !== '')
                    <a href="{{ locale_url('listing') }}" class="block w-full py-2.5 text-center text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("listing.clear_all") }}</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .listing-sidebar::-webkit-scrollbar { width: 4px; }
    .listing-sidebar::-webkit-scrollbar-track { background: transparent; }
    .listing-sidebar::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 4px; }
    .listing-sidebar { scrollbar-width: thin; scrollbar-color: #D1D5DB transparent; }
</style>

<script>
(function () {
    const grid = document.getElementById('product-grid');
    const btn = document.getElementById('load-more-btn');
    const sentinel = document.getElementById('load-more-sentinel');
    const spinner = document.getElementById('load-more-spinner');
    const status = document.getElementById('load-more-status');
    if (!grid) return;

    let page = @json($page);
    let hasMore = @json($hasMore);
    let loading = false;

    function setLoading(on) {
        loading = on;
        if (btn) {
            btn.disabled = on;
            btn.classList.toggle('pointer-events-none', on);
        }
        if (spinner) spinner.classList.toggle('hidden', !on);
    }

    async function loadNext() {
        if (loading || !hasMore) return;
        setLoading(true);
        const url = new URL(window.location.href, window.location.origin);
        url.searchParams.set('page', page + 1);
        url.searchParams.set('load_more', '1');
        try {
            const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('load more failed');
            const data = await res.json();
            if (data.html && data.html.trim() !== '') {
                grid.insertAdjacentHTML('beforeend', data.html);
                if (window.Alpine && window.Alpine.initTree) window.Alpine.initTree(grid);
                page += 1;
            }
            hasMore = !!data.hasMore;
        } catch (e) {
            hasMore = false;
            if (status) { status.textContent = '⚠'; status.classList.remove('hidden'); }
        }
        setLoading(false);
        if (!hasMore) {
            if (btn) btn.classList.add('hidden');
            if (sentinel) sentinel.style.display = 'none';
            if (status) { status.textContent = ''; status.classList.add('hidden'); }
        }
    }

    if (btn) btn.addEventListener('click', loadNext);

    if (hasMore && 'IntersectionObserver' in window && sentinel) {
        new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) loadNext();
        }, { rootMargin: '300px' }).observe(sentinel);
    }
})();
</script>
@endsection
