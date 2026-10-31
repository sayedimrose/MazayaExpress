@extends('layouts.app')

@section('title', __("pages.terms.title") . ' — Hyper Mazaya')

@section('content')
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("pages.terms.breadcrumb") }}</span>
    </div>
</div>

<section class="py-12">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#1A1A1A] mb-3">{{ __("pages.terms.heading") }}</h1>
            <p class="text-[#6B7280] text-sm">{{ __("pages.terms.subtitle") }}</p>
        </div>

        <div class="space-y-6">
            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">1. Acceptance of Terms</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">By creating an account or using the Hyper Mazaya website or app, you accept these Privacy &amp; Terms and agree to follow our policies and services as described here.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">2. Privacy &amp; Data Confidentiality</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">Your account and personal data are private and confidential. We never sell, rent, or share your data with any third party for marketing, promotions, or any other purpose. Your data is used only to give you a personalised shopping experience, deliver your orders, and improve customer service.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">3. We Never Share Your Data</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">We do not share your information with other users or with our staff, and we never change your data. You have full control over your information and can update it at any time.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">4. Account Verification</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">To prevent fraud, your account must be verified through your phone number and email. Only verified users can place orders.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">5. Pricing &amp; Availability</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">All prices are shown in Saudi Riyal (SAR). We only show products that are available, and we do not display fake or out-of-stock items, so you can shop with trust and confidence.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">6. Customer Support</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">If any item you purchased online has an issue, you can contact us anytime and our team will assist you. You can also visit our stores for any queries &mdash; we provide both online and offline support.</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">7. Updates to These Terms</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">If we update these Privacy &amp; Terms, we will notify our customers so you always know what has changed.</p>
            </div>
        </div>
    </div>
</section>
@endsection
