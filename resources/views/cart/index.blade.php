@extends('layouts.app')

@section('title', 'Shopping Cart — Hyper Mazaya')
@section('meta_description', 'Review your shopping cart at Hyper Mazaya. Update quantities, remove items, or proceed to checkout.')

@section('content')
@php
    $cur = __('currency.sar');
    $shipping = $cartSubtotal >= 100 ? 0 : 10;
    $total = $cartSubtotal + $shipping;
    $cartAppItems = collect($cartItems)->map(fn ($i) => $i + [
        'icon_svg' => categoryIcon($i['icon'] ?? 'default', 'w-8 h-8'),
    ])->values()->all();
@endphp
{{-- Breadcrumb --}}
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("breadcrumb.cart") }}</span>
    </div>
</div>

<section x-data="{
    items: @js($cartAppItems),
    get subtotal() { return this.items.reduce((s, i) => s + parseFloat(i.price) * parseInt(i.qty), 0); },
    get shipping() { return this.subtotal >= 100 ? 0 : 10; },
    get total() { return this.subtotal + this.shipping; },
    fmt(n) { return parseFloat(Number(n).toFixed(2)).toString(); },
    inc(i) { updateCartQty(i.item_no, i.uom, i.barcode, parseInt(i.qty) + 1).then(d => { if (d && d.success) i.qty = d.line_qty ?? (parseInt(i.qty) + 1); }); },
    dec(i) { const q = parseInt(i.qty) - 1; if (q < 1) { this.remove(i); return; } updateCartQty(i.item_no, i.uom, i.barcode, q).then(d => { if (d && d.success) i.qty = q; }); },
    remove(i) { removeFromCart(i.item_no, i.uom, i.barcode).then(d => { if (d && d.success) { this.items = this.items.filter(x => x.item_no + '|' + x.uom + '|' + x.barcode !== i.item_no + '|' + i.uom + '|' + i.barcode); } }); },
    clear() { clearCart().then(d => { if (d && d.success) this.items = []; }); }
}" class="py-8 overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4">
        {{-- Title --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-lg md:text-xl font-extrabold text-[#1A1A1A]">{{ __("cart.title") }}</h1>
            <div class="flex items-center gap-4">
                <button x-show="items.length > 0" x-cloak @click="clear()" class="text-sm font-medium text-red-500 hover:text-red-700 transition">{{ __("cart.clear") }}</button>
                <a href="{{ locale_url('') }}" class="text-sm font-medium text-[#40916C] hover:text-[#1B4332] transition">&larr; {{ __("cart.continue_shopping") }}</a>
            </div>
        </div>

        {{-- Empty Cart --}}
        <div x-show="items.length === 0" x-cloak class="text-center py-20 border border-[#E8E6E1] bg-[#F5F5F4]">
            <svg class="w-16 h-16 mx-auto mb-4 text-[#9CA3AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            <h2 class="text-xl font-bold text-[#1A1A1A] mb-2">{{ __("cart.empty_title") }}</h2>
            <p class="text-sm text-[#6B7280] mb-6">{{ __("cart.empty_text") }}</p>
            <a href="{{ locale_url('') }}" class="inline-block px-6 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("cart.start_shopping") }}</a>
        </div>

        {{-- Cart Items + Summary --}}
        <div x-show="items.length > 0" x-cloak class="flex flex-col lg:flex-row gap-8 min-w-0">
            {{-- Cart Items --}}
            <div class="flex-1 min-w-0">
                {{-- Header Row --}}
                <div class="hidden md:flex items-center text-xs text-[#9CA3AF] uppercase tracking-wider pb-3 border-b border-[#E8E6E1]">
                    <span class="flex-1">{{ __("cart.product_col") }}</span>
                    <span class="w-24 text-center">{{ __("cart.price_col") }}</span>
                    <span class="w-28 text-center">{{ __("cart.quantity_col") }}</span>
                    <span class="w-24 text-right">{{ __("cart.total_col") }}</span>
                    <span class="w-10"></span>
                </div>

                {{-- Items --}}
                <template x-for="item in items" :key="item.item_no + '|' + item.uom + '|' + item.barcode">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 py-4 border-b border-[#E8E6E1] min-w-0">
                        {{-- Product --}}
                        <div class="flex-1 flex items-center gap-3 min-w-0">
                            <a :href="'{{ locale_url('product/') }}' + item.item_no" class="w-16 h-16 product-image-bg border border-[#E8E6E1] flex items-center justify-center text-[#40916C] shrink-0 hover:border-[#40916C]/40 transition overflow-hidden">
                                <img x-show="item.image" :src="item.image" :alt="item.name" x-cloak class="w-full h-full object-contain">
                                <span x-show="!item.image" x-html="item.icon_svg" x-cloak class="w-8 h-8"></span>
                            </a>
                            <div class="min-w-0">
                                <a :href="'{{ locale_url('product/') }}' + item.item_no" class="text-sm font-medium text-[#1A1A1A] hover:text-[#1B4332] transition block truncate" x-text="item.name"></a>
                                <template x-if="item.unit">
                                    <p class="text-xs text-[#6B7280] mt-0.5" x-text="item.unit"></p>
                                </template>
                                <template x-if="item.offer_badge">
                                    <span class="mt-1 inline-flex items-center gap-1 bg-gradient-to-r from-[#40916C] to-[#E08520] text-white text-[10px] px-2 py-0.5 font-semibold rounded-full">
                                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.28 3.94 4.14.03c.97.02 1.37 1.25.59 1.83l-3.33 2.45 1.26 3.95c.3.93-.76 1.7-1.54 1.14l-3.35-2.4-3.35 2.4c-.78.56-1.84-.21-1.54-1.14l1.26-3.95-3.33-2.45c-.78-.58-.38-1.81.6-1.83l4.13-.03 1.28-3.94z"/></svg>
                                        <span x-text="item.offer_badge"></span>
                                    </span>
                                    <template x-if="item.offer_min_qty || item.offer_max_qty">
                                        <p class="text-[10px] text-[#6B7280] mt-0.5" x-text="'Min ' + (item.offer_min_qty||1) + ' · Max ' + (item.offer_max_qty||99)"></p>
                                    </template>
                                </template>
                                <p class="text-xs text-[#6B7280] mt-0.5 flex sm:hidden"><span x-text="fmt(item.price)"></span> {{ $cur }} {{ __("cart.each") }}</p>
                            </div>
                        </div>

                        {{-- Price --}}
                        <span class="hidden sm:block w-20 text-center text-sm text-[#6B7280]"><span x-text="fmt(item.price)"></span> {{ $cur }}</span>

                        <div class="flex items-center justify-between sm:justify-start gap-3 sm:gap-0">
                            {{-- Quantity --}}
                            <div class="flex items-center border border-[#E8E6E1]">
                                <button @click="dec(item)" class="w-8 h-8 flex items-center justify-center text-sm text-[#6B7280] hover:bg-[#F5F5F4] transition">−</button>
                                <span class="w-10 h-8 flex items-center justify-center text-sm font-medium text-[#1A1A1A] border-x border-[#E8E6E1]" x-text="item.qty"></span>
                                <button @click="inc(item)" class="w-8 h-8 flex items-center justify-center text-sm text-[#6B7280] hover:bg-[#F5F5F4] transition">+</button>
                            </div>

                            {{-- Total --}}
                            <span class="w-20 text-right text-sm font-semibold text-[#1A1A1A]"><span x-text="fmt(item.price * item.qty)"></span> {{ $cur }}</span>

                            {{-- Remove --}}
                            <button @click="remove(item)" title="{{ __("cart.remove") }}" class="w-8 flex items-center justify-center text-[#9CA3AF] hover:text-red-500 transition text-lg">&times;</button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Order Summary --}}
            <div class="w-full lg:w-80 shrink-0">
                <div class="bg-[#F5F5F4] border border-[#E8E6E1] p-4 sm:p-6">
                    <h3 class="text-sm font-bold text-[#1A1A1A] uppercase tracking-wider mb-4">{{ __("cart.order_summary") }}</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-[#6B7280]">{{ __("cart.subtotal") }}</span>
                            <span class="text-[#1A1A1A] font-medium"><span x-text="fmt(subtotal)"></span> {{ $cur }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#6B7280]">{{ __("cart.shipping") }}</span>
                            <span class="font-medium" :class="shipping === 0 ? 'text-[#40916C]' : 'text-[#1A1A1A]'">
                                <template x-if="shipping === 0"><span>{{ __("cart.free_shipping") }}</span></template>
                                <template x-if="shipping !== 0"><span x-text="fmt(shipping)"></span></template><template x-if="shipping !== 0"> {{ $cur }}</template>
                            </span>
                        </div>
                        <div class="pt-3 border-t border-[#E8E6E1] flex justify-between">
                            <span class="font-bold text-[#1A1A1A]">{{ __("cart.total") }}</span>
                            <span class="font-bold text-[#1A1A1A] text-lg"><span x-text="fmt(total)"></span> {{ $cur }}</span>
                        </div>
                    </div>

                    <a href="{{ locale_url('checkout') }}" class="w-full py-3 mt-5 bg-[#E08520] text-white font-semibold text-sm hover:bg-[#C77018] transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        {{ __("cart.proceed_checkout") }}
                    </a>

                    <p class="text-xs text-[#6B7280] mt-3 text-center">{{ __("cart.free_shipping_note") }}</p>
                </div>

                {{-- Promo Code --}}
                <div class="mt-4 border border-[#E8E6E1] p-4">
                    <p class="text-xs font-semibold text-[#1A1A1A] mb-2 uppercase tracking-wider">{{ __("cart.promo") }}</p>
                    <div class="flex">
                        <input type="text" placeholder="{{ __("cart.promo_placeholder") }}" class="flex-1 px-3 py-2 text-sm border border-[#E8E6E1] bg-white focus:outline-none focus:border-[#1B4332] transition">
                        <button class="px-4 py-2 bg-[#1B4332] text-white text-sm font-medium hover:bg-[#143A2A] transition">{{ __("cart.apply") }}</button>
                    </div>
                </div>
            </div>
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
