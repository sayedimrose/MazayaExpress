@props(['product', 'width' => 'w-full'])
@php
    $wishlisted = wishlistHas($product['item_no'], $product['unit'], $product['barcode']);
    $inCart = cartQty($product['item_no'], $product['unit'], $product['barcode']);
@endphp
<div onclick="window.location='{{ locale_url('product/' . $product['item_no']) }}'" x-data="{ qty: {{ $inCart }} }" class="bg-white border border-[#E8E6E1] overflow-hidden rounded-lg hover:shadow-md transition group cursor-pointer flex flex-col h-full {{ $width }}">
    <div class="aspect-[4/3] product-image-bg relative flex items-center justify-center text-[#40916C] overflow-hidden">
        @isset($product['image'])
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy" class="absolute inset-0 w-full h-full object-contain group-hover:scale-105 transition-transform">
        @else
        <span class="group-hover:scale-105 transition-transform">{!! categoryIcon($product['icon'], 'w-16 h-16') !!}</span>
        @endisset
        @isset($product['discount'])
        <span class="absolute top-2 left-2 bg-[#E08520] text-white text-xs px-2 py-0.5 font-semibold">{{ $product['discount'] }}</span>
        @endisset
        @isset($product['offer_badge'])
        <span class="absolute top-2 left-2 bg-gradient-to-r from-[#40916C] to-[#E08520] text-white text-[11px] px-2 py-1 font-semibold flex items-center gap-1 rounded-full">
            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.28 3.94 4.14.03c.97.02 1.37 1.25.59 1.83l-3.33 2.45 1.26 3.95c.3.93-.76 1.7-1.54 1.14l-3.35-2.4-3.35 2.4c-.78.56-1.84-.21-1.54-1.14l1.26-3.95-3.33-2.45c-.78-.58-.38-1.81.6-1.83l4.13-.03 1.28-3.94z"/></svg>
            <span>{{ $product['offer_badge'] }}</span>
        </span>
        @endisset
        <span x-show="qty > 0" x-cloak class="absolute top-2 right-2 bg-[#1B4332]/90 text-white text-[10px] px-2 py-0.5 font-semibold rounded-full flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            {{ __("product.in_cart") }}
        </span>
    </div>
    <div class="p-3 flex flex-col flex-1">
        <p class="text-sm font-medium text-[#1B4332] mb-1 leading-snug min-h-[2.5rem] line-clamp-2">{{ $product['name'] }}</p>
        <div class="flex items-center gap-2">
            <span class="text-sm font-bold text-[#1A1A1A]">{{ $product['price'] }}</span>
            @isset($product['original_price'])
            <span class="text-xs text-[#9CA3AF] line-through">{{ $product['original_price'] }}</span>
            @endisset
        </div>
        <div class="pt-2 mt-auto flex items-center gap-1.5">
            {{-- Add to Cart (qty === 0) --}}
            <div x-show="qty === 0" class="flex-1">
                <button @click.prevent.stop="addToCart('{{ $product['item_no'] }}', '{{ $product['unit'] }}', '{{ $product['barcode'] }}').then(d => { if (d && d.success) qty = 1; })" class="w-full py-2 text-xs font-medium text-[#6B7280] bg-white border border-[#E8E6E1] group-hover:bg-[#1B4332] group-hover:text-white group-hover:border-[#1B4332] hover:bg-[#143A2A] hover:border-[#143A2A] transition">{{ __("product.add_to_cart") }}</button>
            </div>
            {{-- Quantity stepper (qty > 0) --}}
            <div x-show="qty > 0" x-cloak class="flex-1 flex items-center justify-between border border-[#1B4332] bg-white">
                <button @click.prevent.stop="if (qty <= 1) { removeFromCart('{{ $product['item_no'] }}', '{{ $product['unit'] }}', '{{ $product['barcode'] }}').then(d => { if (d && d.success) qty = 0; }); } else { updateCartQty('{{ $product['item_no'] }}', '{{ $product['unit'] }}', '{{ $product['barcode'] }}', qty - 1).then(d => { if (d && d.success) qty--; }); }" class="w-8 h-9 flex items-center justify-center text-sm text-[#6B7280] hover:bg-[#F5F5F4] transition">−</button>
                <span class="text-sm font-semibold text-[#1B4332]" x-text="qty"></span>
                <button @click.prevent.stop="updateCartQty('{{ $product['item_no'] }}', '{{ $product['unit'] }}', '{{ $product['barcode'] }}', qty + 1).then(d => { if (d && d.success) qty = d.line_qty ?? (qty + 1); })" class="w-8 h-9 flex items-center justify-center text-sm text-[#6B7280] hover:bg-[#F5F5F4] transition">+</button>
            </div>
            <button @click.prevent.stop="toggleWishlist('{{ $product['item_no'] }}', '{{ $product['unit'] }}', '{{ $product['barcode'] }}', $el)" title="{{ __("product.wishlist") }}" aria-label="{{ __("product.wishlist") }}" class="w-9 h-9 border border-[#E8E6E1] text-[#9CA3AF] flex items-center justify-center hover:text-[#E08520] hover:border-[#E08520] transition {{ $wishlisted ? 'text-[#E08520] border-[#E08520]' : '' }}">
                <svg class="w-3.5 h-3.5" fill="{{ $wishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </button>
        </div>
    </div>
</div>
