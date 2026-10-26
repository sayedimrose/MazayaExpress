@extends('layouts.app')

@section('title', __("pages.delivery.title") . ' — Hyper Mazaya')

@section('content')
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("pages.delivery.breadcrumb") }}</span>
    </div>
</div>

<section class="py-12">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#1A1A1A] mb-3">{{ __("pages.delivery.heading") }}</h1>
            <p class="text-[#6B7280] text-sm">{{ __("pages.delivery.subtitle") }}</p>
        </div>

        <div class="space-y-6">
            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">Delivery Areas</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">We currently deliver across Al Qatif and its surrounding areas in the Eastern Province of Saudi Arabia. Our network of 7 stores — Majidiyah, Tarout, Nasirah, Saihat, Shati, Qudaih and Zahra — ensures that most locations receive delivery within 24 hours. Enter your address during checkout to check if we deliver to your area.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">Delivery Fees</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">Delivery is free for all orders above 100 SAR. For orders under 100 SAR, a flat delivery fee of 10 SAR applies. No hidden charges — the price you see is the price you pay.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">Delivery Time Slots</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">We offer delivery in the following time slots: Morning (9 AM – 12 PM), Afternoon (12 PM – 4 PM), and Evening (4 PM – 9 PM). Choose your preferred slot at checkout. Same-day delivery is available for orders placed before 12 PM.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">Store Pickup</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">Prefer to pick up your order? Select "Store Pickup" at checkout and choose from any of our 7 branches. Your order will be ready within 2 hours, and we'll notify you when it's ready for collection.</p>
            </div>
        </div>
    </div>
</section>
@endsection
