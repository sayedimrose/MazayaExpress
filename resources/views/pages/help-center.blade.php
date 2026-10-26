@extends('layouts.app')

@section('title', __("pages.help_center.title") . ' — Hyper Mazaya')

@section('content')
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("pages.help_center.breadcrumb") }}</span>
    </div>
</div>

<section class="py-12">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#1A1A1A] mb-3">{{ __("pages.help_center.heading") }}</h1>
            <p class="text-[#6B7280] text-sm">{{ __("pages.help_center.subtitle") }}</p>
        </div>

        <div class="space-y-6">
            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">How do I place an order?</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">Browse our catalog, add items to your cart, and proceed to checkout. Choose delivery or pickup, select a payment method, and confirm your order. You'll receive a confirmation email with your order details.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">What payment methods do you accept?</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">We accept Cash on Delivery (COD), Credit/Debit Cards (VISA, Mastercard, MADA, AMEX), and Apple Pay. All card transactions are processed securely.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">Can I modify or cancel my order?</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">You can modify or cancel your order within 30 minutes of placing it. After that, the order is processed and cannot be changed. Contact our support team for assistance.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">How do I contact customer support?</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">You can reach us by phone at <a href="tel:+966572218728" class="text-[#40916C] hover:underline">+966572218728</a> or email us at <a href="mailto:marketing@mazayahyper.com" class="text-[#40916C] hover:underline">marketing@mazayahyper.com</a>. You can also join our <a href="https://www.whatsapp.com/channel/0029Vb6LK5ILNSaAwQwPNe05" target="_blank" rel="noopener" class="text-[#40916C] hover:underline">WhatsApp channel</a> or follow us on <a href="https://www.instagram.com/mazayafoods/" target="_blank" rel="noopener" class="text-[#40916C] hover:underline">Instagram</a>. Our support team is available Sunday through Thursday, 9 AM to 9 PM.</p>
            </div>
        </div>
    </div>
</section>
@endsection
