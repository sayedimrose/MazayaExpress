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
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">{{ __("pages.terms.section1_title") }}</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">{{ __("pages.terms.section1_body") }}</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">{{ __("pages.terms.section2_title") }}</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">{{ __("pages.terms.section2_body") }}</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">{{ __("pages.terms.section3_title") }}</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">{{ __("pages.terms.section3_body") }}</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">{{ __("pages.terms.section4_title") }}</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">{{ __("pages.terms.section4_body") }}</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">{{ __("pages.terms.section5_title") }}</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">{{ __("pages.terms.section5_body") }}</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">{{ __("pages.terms.section6_title") }}</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">{{ __("pages.terms.section6_body") }}</p>
            </div>

            <div class="border border-[#E8E6E1] rounded-lg p-6">
                <h2 class="text-lg font-bold text-[#1B4332] mb-3">{{ __("pages.terms.section7_title") }}</h2>
                <p class="text-sm text-[#6B7280] leading-relaxed">{{ __("pages.terms.section7_body") }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
