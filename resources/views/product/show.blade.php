@extends('layouts.app')

@php $wishlisted = wishlistHas($product['item_no'], $product['unit'], $product['barcode']); @endphp

@section('title', $product['name'] . ' — Hyper Mazaya')

@section('content')
{{-- Breadcrumb --}}
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <a href="{{ locale_url('listing?category=' . \Illuminate\Support\Str::slug($product['category'])) }}" class="hover:text-[#1B4332] transition">{{ $product['category'] }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ $product['name'] }}</span>
    </div>
</div>

{{-- Product Detail --}}
<section class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8">
            {{-- Left: Image with Maximize --}}
            <div x-data="{ full: false }" class="w-full md:w-[30%]">
                <div class="relative overflow-hidden aspect-square product-image-bg border border-[#E8E6E1] select-none w-full group">
                    @isset($product['image'])
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="absolute inset-0 w-full h-full object-contain">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-[#40916C]">
                        {!! categoryIcon($product['icon'], 'w-24 h-24 md:w-32 md:h-32') !!}
                    </div>
                    @endisset
                    <button @click="full = true" class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition-colors cursor-pointer">
                        <span class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="w-10 h-10 bg-white/90 flex items-center justify-center shadow-md">
                                <svg class="w-5 h-5 text-[#1A1A1A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                            </span>
                            <span class="text-sm font-medium text-white">{{ __("product.view_image") }}</span>
                        </span>
                    </button>
                </div>
                {{-- Fullscreen Modal --}}
                <div x-show="full" x-cloak @keydown.escape.window="full = false" class="fixed inset-0 z-50 flex items-center justify-center product-image-bg" @click="full = false">
                    <button @click.stop="full = false" class="absolute top-4 right-4 w-10 h-10 bg-white/90 border border-[#E8E6E1] shadow-md flex items-center justify-center text-[#1A1A1A] hover:bg-white transition text-xl">&times;</button>
                    @isset($product['image'])
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="max-w-[90vw] max-h-[90vh] object-contain" @click.stop>
                    @else
                    <div class="text-[#40916C]" @click.stop>{!! categoryIcon($product['icon'], 'w-40 h-40 md:w-52 md:h-52') !!}</div>
                    @endisset
                </div>
            </div>

            {{-- Right: Details --}}
            <div class="w-full md:flex-1">
                @isset($product['discount'])
                <span class="inline-block bg-[#E08520] text-white text-xs px-2 py-0.5 font-semibold mb-3">{{ $product['discount'] }}</span>
                @endisset
                @isset($product['offer_badge'])
                <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-[#40916C] to-[#E08520] text-white text-xs px-2.5 py-1 font-semibold mb-3 rounded-full">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.28 3.94 4.14.03c.97.02 1.37 1.25.59 1.83l-3.33 2.45 1.26 3.95c.3.93-.76 1.7-1.54 1.14l-3.35-2.4-3.35 2.4c-.78.56-1.84-.21-1.54-1.14l1.26-3.95-3.33-2.45c-.78-.58-.38-1.81.6-1.83l4.13-.03 1.28-3.94z"/></svg>
                    <span>{{ $product['offer_badge'] }}</span>
                </span>
                @endisset
                @isset($product['offer_min_qty'])
                <p class="text-xs text-[#6B7280] mb-3">
                    <svg class="w-3.5 h-3.5 inline mr-1 text-[#E08520]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    Min order: {{ $product['offer_min_qty'] }} pc(s){{ isset($product['offer_max_qty']) ? ' · Max: ' . $product['offer_max_qty'] . ' pcs' : '' }}
                </p>
                @endisset

                <h1 class="text-2xl md:text-3xl font-extrabold text-[#1A1A1A] mb-2">{{ $product['name'] }}</h1>

                <div class="flex items-center gap-2 mb-3">
                    <div class="flex items-center text-[#E08520] text-sm">
                        @for($i = 1; $i <= 5; $i++)
                            <span>{{ $i <= round($product['rating']) ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                    <span class="text-xs text-[#6B7280]">({{ $product['reviews'] }} {{ __("product.reviews") }})</span>
                </div>

                <p class="text-sm text-[#6B7280] mb-4 leading-relaxed">{{ $product['description'] }}</p>

                <div class="flex items-end gap-3 mb-4">
                    <span class="text-3xl font-extrabold text-[#1A1A1A]">{{ $product['price'] }}</span>
                    @isset($product['original_price'])
                    <span class="text-base text-[#9CA3AF] line-through mb-1">{{ $product['original_price'] }}</span>
                    @endisset
                </div>

                <div class="text-xs text-[#6B7280] mb-6">
                    <span class="inline-flex items-center gap-1 {{ $product['in_stock'] ? 'text-[#40916C]' : 'text-red-500' }}">
                        <span class="w-2 h-2 rounded-full {{ $product['in_stock'] ? 'bg-[#40916C]' : 'bg-red-500' }}"></span>
                        {{ $product['in_stock'] ? __("product.in_stock") : __("product.out_of_stock") }}
                    </span>
                    <span class="mx-2">|</span>
                    <span>{{ $product['unit'] }}</span>
                </div>

                {{-- Quantity + Add to Cart --}}
                <div x-data="{ qty: 1 }" class="flex items-center gap-4 mb-6">
                    <div class="flex items-center border border-[#E8E6E1]">
                        <button @click="qty = Math.max(1, qty - 1)" class="w-9 h-9 flex items-center justify-center text-sm text-[#6B7280] hover:bg-[#F5F5F4] transition">−</button>
                        <span class="w-12 h-9 flex items-center justify-center text-sm font-medium text-[#1A1A1A] border-x border-[#E8E6E1]" x-text="qty"></span>
                        <button @click="qty = Math.min(99, qty + 1)" class="w-9 h-9 flex items-center justify-center text-sm text-[#6B7280] hover:bg-[#F5F5F4] transition">+</button>
                    </div>
                    <button @click="addToCart('{{ $product['item_no'] }}', '{{ $product['unit'] }}', '{{ $product['barcode'] }}', qty)" class="flex-1 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        {{ __("product.add_to_cart") }}
                    </button>
                </div>

                <div class="flex items-center gap-4 text-xs text-[#6B7280]">
                    <button onclick="toggleWishlist('{{ $product['item_no'] }}', '{{ $product['unit'] }}', '{{ $product['barcode'] }}', this)" title="{{ __("product.wishlist") }}" aria-label="{{ __("product.wishlist") }}" class="flex items-center transition {{ $wishlisted ? 'text-[#E08520]' : 'hover:text-[#E08520]' }}">
                        <svg class="w-4 h-4" fill="{{ $wishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Products --}}
<section class="py-10 bg-[#F5F5F4]">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="section-title mb-6">{{ __("product.related_products") }}</h2>
        <div x-data="{ s(px) { const d = document.dir === 'rtl' ? -1 : 1; $refs.c.scrollBy({ left: px * d, behavior: 'smooth' }) } }" class="relative">
            <button @click="s(-260)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&lsaquo;</button>
            <div x-ref="c" class="flex gap-5 overflow-x-auto scrollbar-hide pb-2 snap-x snap-mandatory">
                @foreach($related as $relItem)
                @php
                    $relWishlisted = wishlistHas($relItem['item_no'], $relItem['unit'], $relItem['barcode']);
                    $relInCart = cartQty($relItem['item_no'], $relItem['unit'], $relItem['barcode']);
                @endphp
                <a href="{{ locale_url('product/' . $relItem['item_no']) }}" class="bg-white border border-[#E8E6E1] overflow-hidden rounded-lg hover:shadow-md transition group shrink-0 w-52 snap-start flex flex-col">
                    <div class="aspect-[4/3] product-image-bg relative flex items-center justify-center text-[#40916C] overflow-hidden">
                        @isset($relItem['image'])
                        <img src="{{ $relItem['image'] }}" alt="{{ $relItem['name'] }}" loading="lazy" class="absolute inset-0 w-full h-full object-contain group-hover:scale-105 transition-transform">
                        @else
                        <span class="group-hover:scale-105 transition-transform">{!! categoryIcon($relItem['icon'], 'w-16 h-16') !!}</span>
                        @endisset
                        @isset($relItem['discount'])
                        <span class="absolute top-2 left-2 bg-[#E08520] text-white text-xs px-2 py-0.5 font-semibold">{{ $relItem['discount'] }}</span>
                        @endisset
                        @if($relInCart > 0)
                        <span class="absolute top-2 right-2 bg-[#1B4332]/90 text-white text-[10px] px-2 py-0.5 font-semibold rounded-full flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            {{ __("product.in_cart") }}
                        </span>
                        @endif
                    </div>
                    <div class="p-3 flex flex-col flex-1">
                        <p class="text-sm font-medium text-[#1B4332] mb-1 leading-snug min-h-[2.5rem] line-clamp-2">{{ $relItem['name'] }}</p>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-[#1A1A1A]">{{ $relItem['price'] }}</span>
                            @isset($relItem['original_price'])
                            <span class="text-xs text-[#9CA3AF] line-through">{{ $relItem['original_price'] }}</span>
                            @endisset
                        </div>
                        <div class="pt-2 mt-auto flex items-center gap-1.5">
                            <button onclick="event.preventDefault(); event.stopPropagation(); addToCart('{{ $relItem['item_no'] }}', '{{ $relItem['unit'] }}', '{{ $relItem['barcode'] }}')" class="flex-1 py-2 text-xs font-medium text-[#6B7280] bg-white border border-[#E8E6E1] group-hover:bg-[#1B4332] group-hover:text-white group-hover:border-[#1B4332] hover:bg-[#143A2A] hover:border-[#143A2A] transition">{{ __("product.add_to_cart") }}</button>
                            <button onclick="event.preventDefault(); event.stopPropagation(); toggleWishlist('{{ $relItem['item_no'] }}', '{{ $relItem['unit'] }}', '{{ $relItem['barcode'] }}', this)" title="{{ __("product.wishlist") }}" aria-label="{{ __("product.wishlist") }}" class="w-8 h-8 border border-[#E8E6E1] text-[#9CA3AF] flex items-center justify-center hover:text-[#E08520] hover:border-[#E08520] transition {{ $relWishlisted ? 'text-[#E08520] border-[#E08520]' : '' }}">
                                <svg class="w-3.5 h-3.5" fill="{{ $relWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            <button @click="s(260)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&rsaquo;</button>
        </div>
    </div>
</section>
@endsection
