@extends('layouts.app')

@section('title', __("pages.returns.title") . ' — Hyper Mazaya')

@section('content')
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("pages.returns.breadcrumb") }}</span>
    </div>
</div>

<section class="py-12">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#1A1A1A] mb-3">{{ __("pages.returns.heading") }}</h1>
            <p class="text-[#6B7280] text-sm">{{ __("pages.returns.subtitle") }}</p>
        </div>

        <div class="space-y-6">
            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">30-Day Return Policy</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">We accept returns within 30 days of delivery for most products. Items must be unused, in their original packaging, and in the same condition as received. Perishable goods such as fresh produce, dairy, and meat are eligible for return only if defective or damaged upon arrival.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">How to Initiate a Return</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">To start a return, contact our customer support team at <a href="mailto:marketing@mazayahyper.com" class="text-[#40916C] hover:underline">marketing@mazayahyper.com</a> or call <a href="tel:+966572218728" class="text-[#40916C] hover:underline">+966572218728</a>. Please have your order number ready. Our team will guide you through the process and arrange for pickup if needed.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">Refund Processing</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">Once we receive and inspect your returned item, we will process your refund within 5-7 business days. Refunds are issued to the original payment method. For Cash on Delivery orders, refunds are processed via bank transfer.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">Non-Returnable Items</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">The following items cannot be returned: gift cards, downloadable software, personal care items that have been opened, and any items marked as final sale. If you have any questions about whether an item is eligible for return, please contact us before making a purchase.</p>
            </div>
        </div>
    </div>
</section>
@endsection
