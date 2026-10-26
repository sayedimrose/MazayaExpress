@extends('layouts.app')

@section('title', 'Wishlist — Hyper Mazaya')
@section('meta_description', 'View your saved products at Hyper Mazaya and move them to your cart.')

@section('content')
@php
    $wlAppItems = collect($wishlistItems)->map(fn ($i) => $i + [
        'icon_svg' => categoryIcon($i['icon'] ?? 'default', 'w-16 h-16'),
        'in_cart' => cartQty($i['item_no'], $i['uom'], $i['barcode']),
    ])->values()->all();
@endphp
{{-- Breadcrumb --}}
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("wishlist.title") }}</span>
    </div>
</div>

<section x-data="{
    items: @js($wlAppItems),
    remove(i) { removeFromWishlist(i.item_no, i.uom, i.barcode).then(d => { if (d && d.success) { this.items = this.items.filter(x => x.item_no + '|' + x.uom + '|' + x.barcode !== i.item_no + '|' + i.uom + '|' + i.barcode); } }); },
    moveToCart(i) { addToCart(i.item_no, i.uom, i.barcode).then(d => { if (d && d.success) { this.items = this.items.filter(x => x.item_no + '|' + x.uom + '|' + x.barcode !== i.item_no + '|' + i.uom + '|' + i.barcode); } }); }
}" class="py-8 overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-lg md:text-xl font-extrabold text-[#1A1A1A]">{{ __("wishlist.title") }}</h1>
            <a href="{{ locale_url('') }}" class="text-sm font-medium text-[#40916C] hover:text-[#1B4332] transition">&larr; {{ __("cart.continue_shopping") }}</a>
        </div>

        {{-- Empty Wishlist --}}
        <div x-show="items.length === 0" x-cloak class="text-center py-20 border border-[#E8E6E1] bg-[#F5F5F4]">
            <svg class="w-16 h-16 mx-auto mb-4 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            <h2 class="text-xl font-bold text-[#1A1A1A] mb-2">{{ __("wishlist.empty_title") }}</h2>
            <p class="text-sm text-[#6B7280] mb-6">{{ __("wishlist.empty_text") }}</p>
            <a href="{{ locale_url('') }}" class="inline-block px-6 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("wishlist.start_shopping") }}</a>
        </div>

        {{-- Items --}}
        <div x-show="items.length > 0" x-cloak class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            <template x-for="item in items" :key="item.item_no + '|' + item.uom + '|' + item.barcode">
                <div class="bg-white border border-[#E8E6E1] overflow-hidden rounded-lg hover:shadow-md transition group flex flex-col">
                    <a :href="'{{ locale_url('product/') }}' + item.item_no" class="relative block aspect-[4/3] product-image-bg flex items-center justify-center text-[#40916C] overflow-hidden">
                        <img x-show="item.image" :src="item.image" :alt="item.name" x-cloak class="absolute inset-0 w-full h-full object-contain group-hover:scale-105 transition-transform">
                        <span x-show="!item.image" x-html="item.icon_svg" x-cloak class="absolute inset-0 flex items-center justify-center group-hover:scale-105 transition-transform"></span>
                        <template x-if="item.in_cart > 0">
                            <span class="absolute top-2 right-2 bg-[#1B4332]/90 text-white text-[10px] px-2 py-0.5 font-semibold rounded-full flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ __("product.in_cart") }} <span x-text="item.in_cart"></span>
                            </span>
                        </template>
                    </a>
                    <div class="p-3 flex flex-col flex-1 min-w-0">
                        <p class="text-sm font-medium text-[#1B4332] mb-1 leading-snug min-h-[2.5rem] line-clamp-2" x-text="item.name"></p>
                        <span class="text-sm font-bold text-[#1A1A1A]" x-text="item.price"></span>
                        <div class="pt-2 mt-auto flex items-center gap-1.5">
                            <button @click="moveToCart(item)" class="flex-1 py-2 text-xs font-medium text-[#6B7280] bg-white border border-[#E8E6E1] hover:bg-[#1B4332] hover:text-white hover:border-[#1B4332] transition whitespace-nowrap">{{ __("product.add_to_cart") }}</button>
                            <button @click="remove(item)" title="{{ __("wishlist.remove") }}" class="px-2.5 h-8 text-xs border border-[#E8E6E1] text-[#E08520] flex items-center gap-1 hover:bg-red-50 hover:border-red-200 hover:text-red-500 transition whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

{{-- You May Also Like --}}
<section class="py-10 bg-[#F5F5F4] overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h2 class="section-title">{{ __("cart.you_may_also_like") }}</h2>
            <a href="{{ locale_url('listing') }}" class="section-link">{{ __("home.view_all") }} &rarr;</a>
        </div>
        <div x-data="{ s(px) { const d = document.dir === 'rtl' ? -1 : 1; $refs.c.scrollBy({ left: px * d, behavior: 'smooth' }) } }" class="relative">
            <button @click="s(-260)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&lsaquo;</button>
            <div x-ref="c" class="flex gap-5 overflow-x-auto scrollbar-hide pb-2 snap-x snap-mandatory">
                @foreach(array_slice(allProducts(6), 0, 6, true) as $item)
                @php $ylInCart = cartQty($item['item_no'], $item['unit'], $item['barcode']); @endphp
                <a href="{{ locale_url('product/' . $item['item_no']) }}" class="bg-white border border-[#E8E6E1] overflow-hidden rounded-lg hover:shadow-md transition group shrink-0 w-52 snap-start flex flex-col">
                    <div class="aspect-[4/3] product-image-bg relative flex items-center justify-center text-[#40916C] overflow-hidden">
                        @isset($item['image'])
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy" class="absolute inset-0 w-full h-full object-contain group-hover:scale-105 transition-transform">
                        @else
                        <span class="group-hover:scale-105 transition-transform">{!! categoryIcon($item['icon'], 'w-16 h-16') !!}</span>
                        @endisset
                        @if($ylInCart > 0)
                        <span class="absolute top-2 right-2 bg-[#1B4332]/90 text-white text-[10px] px-2 py-0.5 font-semibold rounded-full flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            {{ __("product.in_cart") }}
                        </span>
                        @endif
                    </div>
                    <div class="p-3 flex flex-col flex-1">
                        <p class="text-sm font-medium text-[#1B4332] mb-1 leading-snug min-h-[2.5rem] line-clamp-2">{{ $item['name'] }}</p>
                        <span class="text-sm font-bold text-[#1A1A1A] mt-auto">{{ $item['price'] }}</span>
                        <button onclick="event.preventDefault(); event.stopPropagation(); addToCart('{{ $item['item_no'] }}', '{{ $item['unit'] }}', '{{ $item['barcode'] }}')" class="mt-2 py-2 text-xs font-medium text-[#6B7280] bg-white border border-[#E8E6E1] hover:bg-[#1B4332] hover:text-white hover:border-[#1B4332] transition">{{ __("product.add_to_cart") }}</button>
                    </div>
                </a>
                @endforeach
            </div>
            <button @click="s(260)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&rsaquo;</button>
        </div>
    </div>
</section>
@endsection
