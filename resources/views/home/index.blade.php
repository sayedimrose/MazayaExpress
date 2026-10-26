@extends('layouts.app')

@section('title', 'Hyper Mazaya — Fresh Groceries Delivered')

@section('content')
@php $cur = __('currency.sar'); @endphp
{{-- Hero --}}
<section class="bg-[#F5F5F4]">
        <div class="max-w-7xl mx-auto px-4 py-4 md:py-6">
        <div class="flex gap-4">
            <div class="flex-1 overflow-hidden relative rounded-lg bg-cover bg-center" style="background-image: url('/images/hero-bg.png');" x-data="{ 
                    slide: 0, 
                    anim: 0,
                    toggle: 0,
                    typed: '',
                    typing: true,
                    fullTexts: ['{{ __("home.hero.headline_0") }}', '{{ __("home.hero.headline_1") }}', '{{ __("home.hero.headline_2") }}'],
                    subTexts: ['{{ __("home.hero.subhead_0") }}', '{{ __("home.hero.subhead_1") }}', '{{ __("home.hero.subhead_2") }}'],
                    typeWriter() {
                        this.typed = '';
                        this.typing = true;
                        let i = 0;
                        const txt = this.fullTexts[this.slide];
                        const timer = setInterval(() => {
                            this.typed = txt.substring(0, i + 1);
                            i++;
                            if (i >= txt.length) { clearInterval(timer); this.typing = false; }
                        }, 70);
                    },
                    next() { this.anim = Math.floor(Math.random() * 5); this.slide = this.slide < 2 ? this.slide + 1 : 0; this.toggle++; this.typeWriter(); },
                    prev() { this.anim = Math.floor(Math.random() * 5); this.slide = this.slide > 0 ? this.slide - 1 : 2; this.toggle++; this.typeWriter(); },
                    go(i) { this.anim = Math.floor(Math.random() * 5); this.slide = i; this.toggle++; this.typeWriter(); }
                }" x-init="setTimeout(() => typeWriter(), 300); setInterval(() => { next(); }, 5000)">
                <div class="absolute inset-0" :style="`background: linear-gradient(135deg, ${toggle % 2 === 0 ? 'rgba(27,67,50,0.85) 0%, rgba(64,145,108,0.5) 50%, rgba(224,133,32,0.35)' : 'rgba(224,133,32,0.75) 0%, rgba(199,112,24,0.3) 50%, rgba(27,67,50,0.6)'} 100%)`"></div>
                <div class="relative min-h-[300px] md:min-h-[340px]">
                    {{-- Slide 1 --}}
                    <div x-show="slide === 0" x-cloak :class="'animate__animated hero-anim ' + ['animate__fadeInRight','animate__fadeInLeft','animate__fadeInUp','animate__fadeInDown','animate__zoomIn'][anim]" class="absolute inset-0 px-8 py-10 md:px-12 md:py-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#E08520]/20 text-[#E08520] text-xs font-medium mb-4">
                            <span class="w-1.5 h-1.5 bg-[#E08520]"></span>
                            {{ __("home.hero.weekly_special") }}
                        </span>
                        <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-3">
                            <span x-text="typed"></span><span x-show="typing" class="animate-pulse">|</span><br>
                            <span class="text-white/70" x-text="subTexts[slide]"></span>
                        </h1>
                        <p class="text-white/70 text-base mb-6">{{ __("home.hero.desc_0") }}</p>
                    </div>
                    {{-- Slide 2 --}}
                    <div x-show="slide === 1" x-cloak :class="'animate__animated hero-anim ' + ['animate__fadeInRight','animate__fadeInLeft','animate__fadeInUp','animate__fadeInDown','animate__zoomIn'][anim]" class="absolute inset-0 px-8 py-10 md:px-12 md:py-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#E08520]/20 text-[#E08520] text-xs font-medium mb-4">
                            <span class="w-1.5 h-1.5 bg-[#E08520]"></span>
                            {{ __("home.hero.new_arrivals") }}
                        </span>
                        <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-3">
                            <span x-text="typed"></span><span x-show="typing" class="animate-pulse">|</span><br>
                            <span class="text-white/70" x-text="subTexts[slide]"></span>
                        </h1>
                        <p class="text-white/70 text-base mb-6">{{ __("home.hero.desc_1") }}</p>
                    </div>
                    {{-- Slide 3 --}}
                    <div x-show="slide === 2" x-cloak :class="'animate__animated hero-anim ' + ['animate__fadeInRight','animate__fadeInLeft','animate__fadeInUp','animate__fadeInDown','animate__zoomIn'][anim]" class="absolute inset-0 px-8 py-10 md:px-12 md:py-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#E08520]/20 text-[#E08520] text-xs font-medium mb-4">
                            <span class="w-1.5 h-1.5 bg-[#E08520]"></span>
                            {{ __("home.hero.free_delivery") }}
                        </span>
                        <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-3">
                            <span x-text="typed"></span><span x-show="typing" class="animate-pulse">|</span><br>
                            <span class="text-white/70" x-text="subTexts[slide]"></span>
                        </h1>
                        <p class="text-white/70 text-base mb-6">{{ __("home.hero.desc_2") }}</p>
                    </div>
                </div>
                {{-- Controls --}}
                <button @click="prev()" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-white/15 text-white flex items-center justify-center hover:bg-white/30 transition text-lg leading-none">&lsaquo;</button>
                <button @click="next()" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-white/15 text-white flex items-center justify-center hover:bg-white/30 transition text-lg leading-none">&rsaquo;</button>
                {{-- Dots --}}
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-2">
                    <template x-for="i in 3" :key="i">
                        <button @click="go(i - 1)" :class="slide === i - 1 ? 'bg-white' : 'bg-white/30'" class="w-2 h-2 transition"></button>
                    </template>
                </div>
            </div>
            <div class="hidden md:flex gap-4 shrink-0">
                <a href="#" class="relative overflow-hidden flex items-center justify-center group w-56 rounded-lg">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110" style="background-image: url('/images/bakery-promo-bg.png');"></div>
                    <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(27,67,50,0.95), rgba(64,145,108,0.35));"></div>
                    <div class="absolute inset-0 overflow-hidden rounded-lg">
                        <div class="absolute top-0 left-0 w-1/2 h-full transition-transform duration-700 ease-out -translate-x-full group-hover:translate-x-0" style="background: rgba(18,50,35,0.98);"></div>
                    </div>
                    <div class="absolute inset-0 overflow-hidden rounded-lg">
                        <div class="absolute top-0 right-0 w-1/2 h-full transition-transform duration-700 ease-out translate-x-0 group-hover:translate-x-full" style="background: rgba(18,50,35,0.7);"></div>
                    </div>
                    <div class="relative z-10 px-6 py-5 text-center">
                        <p class="text-[#E08520] font-black text-3xl leading-none">{{ __("home.hero.card_bakery_off") }}</p>
                        <p class="text-white font-bold text-base mt-2">{{ __("home.hero.card_bakery") }}</p>
                        <p class="text-white/60 text-xs mt-0.5">{{ __("home.hero.card_bakery_sub") }}</p>
                    </div>
                </a>
                <a href="#" class="relative overflow-hidden flex items-center justify-center group w-56 rounded-lg">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110" style="background-image: url('/images/Detergents-soaps-promo.png');"></div>
                    <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(199,112,24,0.95), rgba(224,133,32,0.35));"></div>
                    <div class="absolute inset-0 overflow-hidden rounded-lg">
                        <div class="absolute top-0 left-0 w-1/2 h-full transition-transform duration-700 ease-out -translate-x-full group-hover:translate-x-0" style="background: rgba(120,50,5,0.98);"></div>
                    </div>
                    <div class="absolute inset-0 overflow-hidden rounded-lg">
                        <div class="absolute top-0 right-0 w-1/2 h-full transition-transform duration-700 ease-out translate-x-0 group-hover:translate-x-full" style="background: rgba(120,50,5,0.7);"></div>
                    </div>
                    <div class="relative z-10 px-6 py-5 text-center">
                        <p class="text-[#FFE0B2] font-black text-3xl leading-none">{{ __("home.hero.card_detergents_off") }}</p>
                        <p class="text-white font-bold text-base mt-2">{{ __("home.hero.card_detergents") }}</p>
                        <p class="text-white/60 text-xs mt-0.5">{{ __("home.hero.card_detergents_sub") }}</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="py-6">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="relative flex border-2 border-[#1B4332] bg-white rounded-lg overflow-hidden">
                    <div class="absolute inset-0" style="background: linear-gradient(135deg, #1B4332, #52B788);"></div>
                    <div class="relative z-10 flex items-center justify-center px-4 shrink-0">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    </div>
                    <div class="relative z-10 flex items-center px-4 py-4">
                        <div>
                            <p class="text-sm font-semibold text-white">{{ __("home.features.free_delivery") }}</p>
                            <p class="text-xs text-white/70">{{ __("home.features.free_delivery_sub") }}</p>
                        </div>
                    </div>
                </div>
                <div class="relative flex border-2 border-[#1B4332] bg-white rounded-lg overflow-hidden group">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, #1B4332, #95D5B2);"></div>
                    <div class="relative z-10 flex items-center justify-center px-4 shrink-0">
                        <svg class="w-7 h-7 text-[#1B4332] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="relative z-10 flex items-center px-4 py-4">
                        <div>
                            <p class="text-sm font-semibold text-[#1B4332] group-hover:text-white transition">{{ __("home.features.branches") }}</p>
                            <p class="text-xs text-[#40916C] group-hover:text-white/70 transition">{{ __("home.features.branches_sub") }}</p>
                        </div>
                    </div>
                </div>
                <div class="relative flex border-2 border-[#1B4332] bg-white rounded-lg overflow-hidden group">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, #1B4332, #95D5B2);"></div>
                    <div class="relative z-10 flex items-center justify-center px-4 shrink-0">
                        <svg class="w-7 h-7 text-[#1B4332] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="relative z-10 flex items-center px-4 py-4">
                        <div>
                            <p class="text-sm font-semibold text-[#1B4332] group-hover:text-white transition">{{ __("home.features.fresh") }}</p>
                            <p class="text-xs text-[#40916C] group-hover:text-white/70 transition">{{ __("home.features.fresh_sub") }}</p>
                        </div>
                    </div>
                </div>
                <div class="relative flex border-2 border-[#1B4332] bg-white rounded-lg overflow-hidden group">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, #1B4332, #95D5B2);"></div>
                    <div class="relative z-10 flex items-center justify-center px-4 shrink-0">
                        <svg class="w-7 h-7 text-[#1B4332] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="relative z-10 flex items-center px-4 py-4">
                        <div>
                            <p class="text-sm font-semibold text-[#1B4332] group-hover:text-white transition">{{ __("home.features.app_web") }}</p>
                            <p class="text-xs text-[#40916C] group-hover:text-white/70 transition">{{ __("home.features.app_web_sub") }}</p>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</section>

{{-- Finest Products (curated in Management panel) --}}
@if(count($finest ?? []))
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="section-title">{{ __("home.finest_products") }}</h2>
                <p class="text-sm text-[#6B7280] mt-1">{{ __("home.finest_subtitle") }}</p>
            </div>
            <a href="{{ locale_url('listing') }}" class="section-link">{{ __("home.view_all") }} &rarr;</a>
        </div>
        <div x-data="{ s(px) { const d = document.dir === 'rtl' ? -1 : 1; $refs.c.scrollBy({ left: px * d, behavior: 'smooth' }) } }" class="relative">
            <button @click="s(-260)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&lsaquo;</button>
            <div x-ref="c" class="flex gap-5 overflow-x-auto scrollbar-hide pb-2 snap-x snap-mandatory">
            @foreach($finest as $item)
            @include('partials.product-card', ['product' => $item, 'width' => 'w-52 shrink-0 snap-start'])
            @endforeach
            </div>
            <button @click="s(260)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&rsaquo;</button>
        </div>
    </div>
</section>
@endif

{{-- Suggested Products --}}
<section class="py-10 bg-[#F5F5F4]">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h2 class="section-title">{{ __("home.suggested_products") }}</h2>
            <a href="{{ locale_url('listing') }}" class="section-link">{{ __("home.view_all") }} &rarr;</a>
        </div>
        <div x-data="{ s(px) { const d = document.dir === 'rtl' ? -1 : 1; $refs.c.scrollBy({ left: px * d, behavior: 'smooth' }) } }" class="relative">
            <button @click="s(-260)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&lsaquo;</button>
            <div x-ref="c" class="flex gap-5 overflow-x-auto scrollbar-hide pb-2 snap-x snap-mandatory">
            @foreach($suggested as $item)
            @include('partials.product-card', ['product' => $item, 'width' => 'w-52 shrink-0 snap-start'])
            @endforeach
            </div>
            <button @click="s(260)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&rsaquo;</button>
        </div>
    </div>
</section>

{{-- Daily Essentials --}}
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="section-title">{{ __("home.daily_essentials") }}</h2>
                <p class="text-sm text-[#6B7280] mt-1">{{ __("home.daily_essentials_subtitle") }}</p>
            </div>
            <a href="{{ locale_url('listing') }}" class="section-link">{{ __("home.view_all") }} &rarr;</a>
        </div>
        <div x-data="{ s(px) { const d = document.dir === 'rtl' ? -1 : 1; $refs.c.scrollBy({ left: px * d, behavior: 'smooth' }) } }" class="relative">
            <button @click="s(-260)" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&lsaquo;</button>
            <div x-ref="c" class="flex gap-5 overflow-x-auto scrollbar-hide pb-2 snap-x snap-mandatory">
            @foreach($essentials as $item)
            @include('partials.product-card', ['product' => $item, 'width' => 'w-52 shrink-0 snap-start'])
            @endforeach
            </div>
            <button @click="s(260)" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-8 h-8 bg-white border border-[#E8E6E1] shadow-md flex items-center justify-center hover:text-[#1B4332] transition text-lg leading-none flex">&rsaquo;</button>
        </div>
    </div>
</section>

@endsection
