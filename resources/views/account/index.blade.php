@extends('layouts.app')

@section('title', __("account.title") . ' — Hyper Mazaya')

@section('head_extra')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@section('content')
{{-- Breadcrumb --}}
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("account.title") }}</span>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8" x-data="accountPage()">

    <div x-show="toastMsg" x-cloak x-transition class="fixed top-4 right-4 z-[9999]">
        <div class="bg-[#172B4D] text-white px-5 py-3 rounded-lg text-sm shadow-lg flex items-center gap-3">
            <span x-text="toastMsg"></span>
            <button @click="toastMsg = ''" class="text-white/60 hover:text-white text-lg leading-none">&times;</button>
        </div>
    </div>

    <div x-show="showSuccessModal" x-cloak x-transition class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/40" @click="showSuccessModal = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6 text-center">
            <div class="w-16 h-16 mx-auto bg-[#D4EDDA] rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-lg font-bold text-[#1B4332] mb-2">{{ __("account.profile_updated_title") }}</h3>
            <p class="text-sm text-[#6B7280] mb-6">{{ __("account.profile_updated_msg") }}</p>
            <button @click="showSuccessModal = false" class="px-6 py-2.5 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition">{{ __("account.ok") }}</button>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
        <aside class="w-full md:w-64 shrink-0">
            {{-- Mobile toggle bar --}}
            <div class="md:hidden mb-4">
                <button @click="mobSidebar = !mobSidebar" class="w-full flex items-center justify-between px-4 py-3 bg-white border border-[#E8E6E1] rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#1B4332] to-[#40916C] flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-[#1A1A1A]">{{ __("header.account") }}</p>
                            <p class="text-xs text-[#6B7280]" x-text="tabLabel(tab)"></p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-[#6B7280] transition" :class="mobSidebar && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="mobSidebar" x-cloak class="mt-2 bg-white border border-[#E8E6E1] rounded-lg overflow-hidden">
                    <nav class="p-2 space-y-0.5">
                        <button @click="switchTab('profile'); mobSidebar = false" :class="tab === 'profile' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ __("account.profile") }}
                        </button>
                        <button @click="switchTab('security'); mobSidebar = false" :class="tab === 'security' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            {{ __("account.login_security") }}
                        </button>
                        <button @click="switchTab('addresses'); mobSidebar = false" :class="tab === 'addresses' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ __("account.addresses") }}
                        </button>
                        <button @click="switchTab('orders'); mobSidebar = false" :class="tab === 'orders' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            {{ __("account.orders") }}
                        </button>
                        <button @click="switchTab('payments'); mobSidebar = false" :class="tab === 'payments' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            {{ __("account.payment_methods") }}
                        </button>
                        <button @click="switchTab('settings'); mobSidebar = false" :class="tab === 'settings' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ __("account.settings") }}
                        </button>
                    </nav>
                </div>
            </div>

            {{-- Desktop sidebar --}}
            <div class="hidden md:block md:sticky md:top-24 bg-white border border-[#E8E6E1] rounded-lg overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-[#1B4332] to-[#40916C] text-white text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-white/20 flex items-center justify-center mb-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-sm font-semibold" x-text="user?.name || '{{ __("account.guest") }}'"></h3>
                    <p class="text-xs text-white/70" x-text="user?.email || ''"></p>
                </div>

                {{-- Complete Profile --}}
                <div class="px-4 py-3 border-b border-[#E8E6E1]">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-[#1A1A1A]">{{ __("account.complete_profile") }}</span>
                        <span class="text-xs font-semibold text-[#1B4332]" x-text="profilePct + '%'">60%</span>
                    </div>
                    <div class="w-full h-2 bg-[#E8E6E1] rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-[#1B4332] to-[#40916C] rounded-full" :style="'width: ' + profilePct + '%'"></div>
                    </div>
                </div>

                <nav class="p-2 space-y-0.5">
                    <button @click="switchTab('profile')" :class="tab === 'profile' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ __("account.profile") }}
                    </button>
                    <button @click="switchTab('security')" :class="tab === 'security' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        {{ __("account.login_security") }}
                    </button>
                    <button @click="switchTab('addresses')" :class="tab === 'addresses' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ __("account.addresses") }}
                    </button>
                    <button @click="switchTab('orders')" :class="tab === 'orders' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        {{ __("account.orders") }}
                    </button>
                    <button @click="switchTab('payments')" :class="tab === 'payments' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        {{ __("account.payment_methods") }}
                    </button>
                    <button @click="switchTab('settings')" :class="tab === 'settings' ? 'bg-[#D4EDDA] text-[#1B4332] font-medium' : 'text-[#6B7280] hover:bg-[#F5F5F4]'" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition text-left">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ __("account.settings") }}
                    </button>
                </nav>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            {{-- Profile --}}
            <div x-show="tab === 'profile'" x-cloak>
                <div class="bg-white border border-[#E8E6E1] rounded-lg p-6">
                    <h2 class="text-lg font-bold text-[#1B4332] mb-6">{{ __("account.profile") }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.full_name") }}</label>
                            <input type="text" x-model="user.name" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5 flex flex-wrap items-center gap-2">
                                <span>{{ __("auth.phone") }}</span>
                                <span x-show="user.phone_verified_at" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#D4EDDA] text-[#1B4332]">{{ __("account.verified") }}</span>
                                <span x-show="!user.phone_verified_at" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FFF3CD] text-[#8A6D1F]">{{ __("account.not_verified") }}</span>
                            </label>
                            <input type="tel" x-model="user.phone" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" dir="ltr">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5 flex flex-wrap items-center gap-2">
                                <span>{{ __("auth.email") }}</span>
                                <span x-show="user.email_verified_at" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#D4EDDA] text-[#1B4332]">{{ __("account.verified") }}</span>
                                <span x-show="!user.email_verified_at" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FFF3CD] text-[#8A6D1F]">{{ __("account.not_verified") }}</span>
                            </label>
                            <input type="email" x-model="user.email" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.gender") }}</label>
                            <select x-model="user.gender" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition bg-white">
                                <option value="">{{ __("auth.select_gender") }}</option>
                                <option value="male">{{ __("auth.male") }}</option>
                                <option value="female">{{ __("auth.female") }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.age") }}</label>
                            <input type="number" x-model="user.age" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition">
                        </div>
                    </div>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <button @click="saveProfile()" :disabled="loading" class="px-6 py-2.5 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                            <svg x-show="loading" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="loading ? '{{ __("account.saving") }}' : '{{ __("account.save_changes") }}'"></span>
                        </button>
                        <button x-show="!user.phone_verified_at" @click="openPhoneVerify()" class="px-4 py-2.5 text-xs font-semibold text-[#8A6D1F] bg-[#FFF3CD] border border-[#E0C15A]/50 rounded-lg hover:bg-[#FCEFB8] transition">{{ __("account.verify_phone") }}</button>
                        <button x-show="!user.email_verified_at" @click="verifyEmailNow()" class="px-4 py-2.5 text-xs font-semibold text-[#8A6D1F] bg-[#FFF3CD] border border-[#E0C15A]/50 rounded-lg hover:bg-[#FCEFB8] transition">{{ __("account.verify_email") }}</button>
                    </div>
                </div>
            </div>

            {{-- Login & Security --}}
            <div x-show="tab === 'security'" x-cloak>
                <div class="bg-white border border-[#E8E6E1] rounded-lg p-6 space-y-6">
                    <h2 class="text-lg font-bold text-[#1B4332] mb-6">{{ __("account.login_security") }}</h2>

                    {{-- Change Password --}}
                    <div class="pb-6 border-b border-[#E8E6E1]">
                        <h3 class="text-sm font-semibold text-[#1A1A1A] mb-1">{{ __("account.password") }}</h3>
                        <p class="text-xs text-[#6B7280] mb-3">{{ __("account.password_desc") }}</p>
                        <button @click="openPasswordModal()" class="px-4 py-2 text-xs font-medium text-[#1B4332] border border-[#1B4332] rounded-lg hover:bg-[#1B4332] hover:text-white transition">{{ __("account.change_password") }}</button>
                    </div>

                    {{-- Two-Factor Authentication --}}
                    <div class="pb-6 border-b border-[#E8E6E1]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-[#1A1A1A] mb-1">{{ __("account.two_factor") }}</h3>
                                <p class="text-xs text-[#6B7280]">{{ __("account.two_factor_desc") }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer" :checked="sec.twoFactorEnabled" @click.prevent="handle2faToggle()">
                                <div class="w-9 h-5 bg-[#E8E6E1] rounded-full peer peer-checked:bg-[#1B4332] transition after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:after:translate-x-4"></div>
                            </label>
                        </div>
                    </div>

                    {{-- 2FA OTP Verification Modal --}}
                    <div x-show="sec.otpModal.open" x-cloak x-transition class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
                        <div class="fixed inset-0 bg-black/40" @click="sec.otpModal.open = false; sec.otpModal.action = 'enable'"></div>
                        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm popup-content p-6 text-center">
                            <div class="w-14 h-14 mx-auto bg-[#D4EDDA] rounded-full flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-[#1A1A1A] mb-2" x-text="sec.otpModal.action === 'disable' ? '{{ __("account.2fa_disable_title") }}' : '{{ __("account.2fa_setup_title") }}'"></h3>
                            <p class="text-xs text-[#6B7280] mb-5" x-text="sec.otpModal.action === 'disable' ? '{{ __("account.2fa_disable_otp_msg") }}' : '{{ __("account.2fa_enter_otp") }}'"></p>
                            <input type="text" x-model="sec.otpModal.otp" maxlength="6" class="w-full text-center text-lg font-mono font-bold tracking-[8px] border border-[#E8E6E1] rounded-lg px-4 py-3 text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="000000">
                            <p x-show="sec.otpModal.error" class="text-[10px] text-red-500 mt-2" x-text="sec.otpModal.error"></p>
                            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-[#E8E6E1]">
                                <button @click="sec.otpModal.open = false; sec.otpModal.otp = ''; sec.otpModal.error = ''; sec.otpModal.action = 'enable'" class="px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F4F5F7] transition">{{ __("account.cancel") }}</button>
                                <button @click="confirm2fa()" :disabled="sec.otpModal.loading || sec.otpModal.otp.length !== 6" class="px-5 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50 flex items-center gap-2">
                                    <svg x-show="sec.otpModal.loading" class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    <span>{{ __("account.2fa_verify") }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- 2FA Result Dialog --}}
                    <div x-show="sec.resultDialog.open" x-cloak x-transition class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
                        <div class="fixed inset-0 bg-black/40" @click="sec.resultDialog.open = false"></div>
                        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm popup-content p-6 text-center">
                            <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4" :class="sec.resultDialog.type === 'success' ? 'bg-[#D4EDDA]' : 'bg-[#FFE0B2]'">
                                <svg x-show="sec.resultDialog.type === 'success'" class="w-8 h-8 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <svg x-show="sec.resultDialog.type !== 'success'" class="w-8 h-8 text-[#E08520]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-[#1A1A1A] mb-2" x-text="sec.resultDialog.title"></h3>
                            <p class="text-xs text-[#6B7280] mb-6" x-text="sec.resultDialog.message"></p>
                            <button @click="sec.resultDialog.open = false" class="px-6 py-2.5 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition">{{ __("account.ok") }}</button>
                        </div>
                    </div>

                    {{-- Active Sessions --}}
                    <div>
                        <h3 class="text-sm font-semibold text-[#1A1A1A] mb-1">{{ __("account.sessions") }}</h3>
                        <p class="text-xs text-[#6B7280] mb-3">{{ __("account.sessions_desc") }}</p>
                        <div x-show="sec.sessionsLoading" class="text-xs text-[#6B7280] mb-3">{{ __("account.loading_sessions") }}</div>
                        <template x-if="sec.sessions.length">
                            <div class="space-y-2 mb-4">
                                <template x-for="s in sec.sessions" :key="s.id">
                                    <div class="flex items-center gap-3 p-3 border border-[#E8E6E1] rounded-lg">
                                        <div class="w-7 h-7 rounded-full bg-[#F4F5F7] flex items-center justify-center shrink-0 text-xs" x-text="s.device_type === 'mobile' ? '📱' : s.device_type === 'tablet' ? '📟' : '💻'"></div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-semibold text-[#1A1A1A]" x-text="s.device_name"></span>
                                                <span x-show="s.is_current" class="text-[10px] px-1.5 py-0.5 bg-[#D4EDDA] text-[#1B4332] rounded font-medium">{{ __("account.current_session") }}</span>
                                            </div>
                                            <p class="text-[10px] text-[#6B7280] truncate" x-text="s.browser + ' on ' + s.os + (s.city ? ' &middot; ' + s.city : '')"></p>
                                            <p class="text-[10px] text-[#A5ADBA]" x-text="s.last_active ? '{{ __("account.last_active") }}: ' + s.last_active : ''"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <button @click="logoutAllSessions()" class="px-4 py-2 text-xs font-medium text-red-500 border border-red-200 rounded-lg hover:bg-red-50 transition">{{ __("account.logout_all") }}</button>
                    </div>
                </div>

                {{-- Change Password Modal --}}
                <div x-show="sec.passwordModal.open" x-cloak x-transition class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
                    <div class="fixed inset-0 bg-black/40" @click="sec.passwordModal.open = false"></div>
                    <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md popup-content">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-[#E8E6E1]">
                            <h3 class="text-sm font-semibold text-[#1B4332]">{{ __("account.change_password") }}</h3>
                            <button @click="sec.passwordModal.open = false" class="text-[#6B7280] hover:text-[#1A1A1A] text-lg leading-none">&times;</button>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.current_password") }}</label>
                                <input type="password" x-model="sec.passwordModal.data.current_password" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition">
                                <p x-show="sec.passwordModal.errors.current_password" class="text-[10px] text-red-500 mt-1" x-text="sec.passwordModal.errors.current_password"></p>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.new_password") }}</label>
                                <input type="password" x-model="sec.passwordModal.data.password" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition">
                                <p x-show="sec.passwordModal.errors.password" class="text-[10px] text-red-500 mt-1" x-text="sec.passwordModal.errors.password"></p>
                            </div>
                            <div>
                                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.confirm_password") }}</label>
                                <input type="password" x-model="sec.passwordModal.data.password_confirmation" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 px-6 py-4 border-t border-[#E8E6E1]">
                            <button @click="sec.passwordModal.open = false" class="px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F4F5F7] transition">{{ __("account.cancel") }}</button>
                            <button @click="savePassword()" :disabled="sec.passwordModal.loading" class="px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50 flex items-center gap-2">
                                <svg x-show="sec.passwordModal.loading" class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span x-text="sec.passwordModal.loading ? '{{ __("account.saving") }}' : '{{ __("account.save") }}'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Addresses --}}
            <div x-show="tab === 'addresses'" x-cloak>
                <div class="bg-white border border-[#E8E6E1] rounded-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-[#1B4332]">{{ __("account.addresses") }}</h2>
                        <button @click="openAddrModal(-1)" class="px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.add_address") }}</button>
                    </div>
                    <div x-show="addrLoading" class="text-xs text-[#6B7280] text-center py-8">{{ __("account.loading_addresses") }}</div>
                    <template x-if="!addrLoading && !addresses.length">
                        <div class="text-center py-8">
                            <p class="text-sm text-[#6B7280]">{{ __("account.no_addresses") }}</p>
                            <p class="text-xs text-[#A5ADBA] mt-1">{{ __("account.no_addresses_desc") }}</p>
                        </div>
                    </template>
                    <template x-for="(addr, i) in addresses" :key="addr.id">
                        <div class="rounded-lg p-4 flex items-start gap-3 mb-3" :class="addr.is_default ? 'border-2 border-[#1B4332] bg-[#F0F7F4]' : 'border border-[#E8E6E1]'">
                            <div class="w-8 h-8 rounded-full bg-[#D4EDDA] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-sm font-semibold text-[#1A1A1A]" x-text="addr.label"></span>
                                    <span x-show="addr.is_default" class="text-[10px] px-1.5 py-0.5 bg-[#D4EDDA] text-[#1B4332] rounded font-medium">{{ __("account.default") }}</span>
                                </div>
                                <p class="text-xs text-[#6B7280] leading-relaxed">
                                    <span x-text="addr.address_line1"></span><span x-show="addr.house_apt" x-text="', ' + addr.house_apt"></span><span x-show="addr.room_office" x-text="', ' + addr.room_office"></span><br>
                                    <span x-text="addr.city"></span><span x-show="addr.state" x-text="', ' + addr.state"></span><span x-show="addr.postal_code" x-text="' - ' + addr.postal_code"></span><br>
                                    <span x-text="addr.country"></span><span x-show="addr.landmark" x-text="' (' + addr.landmark + ')'"></span>
                                </p>
                                <div class="flex items-center gap-3 mt-2">
                                    <button @click="openAddrModal(i)" class="text-xs text-[#1B4332] hover:underline">{{ __("account.edit") }}</button>
                                    <button @click="removeAddr(i)" class="text-xs text-red-500 hover:underline">{{ __("account.remove") }}</button>
                                    <button x-show="!addr.is_default" @click="setDefault(i)" class="text-xs text-[#6B7280] hover:underline">{{ __("account.set_as_default") }}</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Orders --}}
            <div x-show="tab === 'orders'" x-cloak>
                <div class="bg-white border border-[#E8E6E1] rounded-lg p-6">
                    <h2 class="text-lg font-bold text-[#1B4332] mb-4">{{ __("account.orders") }}</h2>

                    {{-- Empty State --}}
                    <template x-if="!ordersLoading && orders.length === 0">
                        <div class="text-center py-16">
                            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-[#F5F5F4] flex items-center justify-center text-[#40916C]">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-[#1A1A1A] mb-1">{{ __("account.no_orders") }}</h3>
                            <p class="text-sm text-[#6B7280] mb-5">{{ __("account.no_orders_desc") }}</p>
                            <a href="{{ locale_url('listing') }}" class="inline-block px-6 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("checkout.continue_shopping") }}</a>
                        </div>
                    </template>

                    {{-- Upcoming Orders --}}
                    <template x-if="orders.filter(o => o.status === 'out_for_delivery' || o.status === 'ready_for_pickup').length">
                        <div class="mb-6">
                            <h3 class="text-xs font-semibold text-[#6B7280] mb-3">{{ __("account.upcoming_orders") }}</h3>
                            <template x-for="(order, i) in orders.filter(o => o.status === 'out_for_delivery' || o.status === 'ready_for_pickup')" :key="i">
                                <div class="border border-[#E8E6E1] rounded-lg mb-3 overflow-hidden">
                                    <div @click="order.open = !order.open" class="w-full flex items-center gap-3 p-4 text-left cursor-pointer hover:bg-[#F5F5F4] transition">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-0.5">
                                                <span class="text-sm font-semibold text-[#1A1A1A]" x-text="order.id"></span>
                                            </div>
                                            <p class="text-xs text-[#6B7280]" x-text="order.date + ' — ' + order.items + ' {{ __("account.items_label") }} — ' + order.total"></p>
                                        </div>
                                        <template x-if="order.mapsUrl">
                                            <a :href="order.mapsUrl" target="_blank" rel="noopener" @click.stop class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1B4332] text-white text-xs font-medium rounded-lg transition hover:bg-[#143A2A] shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                <span>{{ __("account.locate_store") }}</span>
                                            </a>
                                        </template>
                                        <span class="text-[10px] px-1.5 py-0.5 rounded font-medium shrink-0"
                                            :class="order.status === 'out_for_delivery' || order.status === 'ready_for_pickup' ? 'bg-[#FFE0B2] text-[#E08520]' : ''"
                                            x-text="order.statusLabel"></span>
                                        <svg class="w-4 h-4 text-[#6B7280] transition shrink-0" :class="order.open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                    <div x-show="order.open" x-cloak class="border-t border-[#E8E6E1] p-4 space-y-4">
                                        <div>
                                            <h4 class="text-xs font-semibold text-[#1B4332] mb-3">{{ __("account.tracking") }}</h4>
                                            <div class="space-y-0">
                                                <template x-for="(event, ei) in order.timeline" :key="ei">
                                                    <div class="flex gap-3">
                                                        <div class="flex flex-col items-center">
                                                            <div class="w-2.5 h-2.5 rounded-full shrink-0" :class="event.done ? 'bg-[#1B4332]' : 'bg-[#E8E6E1]'"></div>
                                                            <div x-show="ei < order.timeline.length - 1" class="w-px h-6" :class="event.done ? 'bg-[#1B4332]' : 'bg-[#E8E6E1]'"></div>
                                                        </div>
                                                        <div class="pb-4">
                                                            <p class="text-xs font-medium text-[#1A1A1A]" x-text="event.label"></p>
                                                            <p class="text-[10px] text-[#6B7280]" x-text="event.date"></p>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="text-xs font-semibold text-[#1B4332] mb-2">{{ __("account.items") }}</h4>
                                            <template x-for="(item, li) in order.lineItems" :key="li">
                                                <div class="flex items-center gap-3 py-2 border-b border-[#E8E6E1]/50 last:border-0">
                                                    <div class="w-10 h-10 rounded-lg product-image-bg flex items-center justify-center overflow-hidden shrink-0">
                                                        <template x-if="item.image">
                                                            <img :src="item.image" :alt="item.name" class="w-full h-full object-contain">
                                                        </template>
                                                        <template x-if="!item.image">
                                                            <span class="text-[#40916C]" x-html="item.iconSvg"></span>
                                                        </template>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-[#1A1A1A]" x-text="item.name"></p>
                                                        <p class="text-xs text-[#6B7280]" x-text="'{{ __("account.qty_label") }}' + item.qty + ' × ' + item.price"></p>
                                                    </div>
                                                    <span class="text-sm font-semibold text-[#1A1A1A]" x-text="item.total"></span>
                                                </div>
                                            </template>
                                        </div>
                                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-2">
                                            <div class="text-xs text-[#6B7280] space-y-1">
                                                <p><span class="font-medium text-[#1A1A1A]">{{ __("checkout.payment_method") }}:</span> <span x-text="order.paymentMethod"></span></p>
                                                <p><span class="font-medium text-[#1A1A1A]">{{ __("account.shipping_address") }}:</span> <span x-text="order.shipAddress"></span></p>
                                                <template x-if="order.mapsUrl">
                                                    <a :href="order.mapsUrl" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 mt-2 px-3 py-1.5 bg-[#1B4332] text-white text-xs font-medium rounded-lg transition hover:bg-[#143A2A]">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                        <span>{{ __("account.locate_store") }}</span>
                                                    </a>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Past Orders --}}
                    <div>
                        <h3 class="text-xs font-semibold text-[#6B7280] mb-3">{{ __("account.past_orders") }}</h3>
                        <template x-for="(order, i) in orders.filter(o => o.status !== 'out_for_delivery' && o.status !== 'ready_for_pickup')" :key="i">
                            <div class="border border-[#E8E6E1] rounded-lg mb-3 overflow-hidden">
                                <div @click="order.open = !order.open" class="w-full flex items-center gap-3 p-4 text-left cursor-pointer hover:bg-[#F5F5F4] transition">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <span class="text-sm font-semibold text-[#1A1A1A]" x-text="order.id"></span>
                                        </div>
                                        <p class="text-xs text-[#6B7280]" x-text="order.date + ' — ' + order.items + ' {{ __("account.items_label") }} — ' + order.total"></p>
                                    </div>
                                    <template x-if="order.mapsUrl">
                                        <a :href="order.mapsUrl" target="_blank" rel="noopener" @click.stop class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1B4332] text-white text-xs font-medium rounded-lg transition hover:bg-[#143A2A] shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            <span>{{ __("account.locate_store") }}</span>
                                        </a>
                                    </template>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-medium shrink-0"
                                        :class="order.status === 'delivered' ? 'bg-[#D4EDDA] text-[#1B4332]' : (order.status === 'cancelled' || order.status === 'returned') ? 'bg-red-100 text-red-500' : 'bg-[#E8E6E1] text-[#6B7280]'"
                                        x-text="order.statusLabel"></span>
                                    <svg class="w-4 h-4 text-[#6B7280] transition shrink-0" :class="order.open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                                <div x-show="order.open" x-cloak class="border-t border-[#E8E6E1] p-4 space-y-4">
                                    <div>
                                        <h4 class="text-xs font-semibold text-[#1B4332] mb-3">{{ __("account.tracking") }}</h4>
                                        <div class="space-y-0">
                                            <template x-for="(event, ei) in order.timeline" :key="ei">
                                                <div class="flex gap-3">
                                                    <div class="flex flex-col items-center">
                                                        <div class="w-2.5 h-2.5 rounded-full shrink-0" :class="event.done ? 'bg-[#1B4332]' : 'bg-[#E8E6E1]'"></div>
                                                        <div x-show="ei < order.timeline.length - 1" class="w-px h-6" :class="event.done ? 'bg-[#1B4332]' : 'bg-[#E8E6E1]'"></div>
                                                    </div>
                                                    <div class="pb-4">
                                                        <p class="text-xs font-medium text-[#1A1A1A]" x-text="event.label"></p>
                                                        <p class="text-[10px] text-[#6B7280]" x-text="event.date"></p>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-semibold text-[#1B4332] mb-2">{{ __("account.items") }}</h4>
                                        <template x-for="(item, li) in order.lineItems" :key="li">
                                            <div class="flex items-center gap-3 py-2 border-b border-[#E8E6E1]/50 last:border-0">
                                                <div class="w-10 h-10 rounded-lg bg-[#F5F5F4] flex items-center justify-center text-lg shrink-0" x-text="item.emoji"></div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-[#1A1A1A]" x-text="item.name"></p>
                                                    <p class="text-xs text-[#6B7280]" x-text="'{{ __("account.qty_label") }}' + item.qty + ' × ' + item.price"></p>
                                                </div>
                                                <span class="text-sm font-semibold text-[#1A1A1A]" x-text="item.total"></span>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pt-2">
                                        <div class="text-xs text-[#6B7280] space-y-1">
                                            <p><span class="font-medium text-[#1A1A1A]">{{ __("checkout.payment_method") }}:</span> <span x-text="order.paymentMethod"></span></p>
                                            <p><span class="font-medium text-[#1A1A1A]">{{ __("account.shipping_address") }}:</span> <span x-text="order.shipAddress"></span></p>
                                            <template x-if="order.mapsUrl">
                                                <a :href="order.mapsUrl" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 mt-2 px-3 py-1.5 bg-[#1B4332] text-white text-xs font-medium rounded-lg transition hover:bg-[#143A2A]">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                    <span>{{ __("account.locate_store") }}</span>
                                                </a>
                                            </template>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button @click="reorder(order)" class="px-3 py-1.5 text-xs font-medium text-[#1B4332] border border-[#1B4332] rounded-lg hover:bg-[#1B4332] hover:text-white transition">{{ __("account.reorder") }}</button>
                                            <button x-show="order.canReturn" @click="openReturn(order)" class="px-3 py-1.5 text-xs font-medium text-[#E08520] border border-[#E08520] rounded-lg hover:bg-[#E08520] hover:text-white transition">{{ __("account.return_request") }}</button>
                                            <span x-show="order.returnStatus" class="px-2 py-1 text-[10px] font-medium rounded bg-[#F5F5F4] text-[#6B7280]" x-text="returnStatusLabel(order.returnStatus)"></span>
                                            <button x-show="order.status === 'delivered'" class="px-3 py-1.5 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.rate_products") }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Loyalty --}}
            <div x-show="tab === 'loyalty'" x-cloak>
                <div class="space-y-6">
                    {{-- Member Card --}}
                    <div class="bg-gradient-to-br from-[#1B4332] to-[#40916C] rounded-xl p-6 md:p-8 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                        <div class="relative">
                            <div class="flex items-center gap-2 mb-6">
                                <svg class="w-5 h-5 text-[#E08520]" fill="currentColor" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                <span class="text-sm font-bold uppercase tracking-wider">{{ __("account.loyalty_title") }}</span>
                            </div>
                            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                                <div>
                                    <p class="text-2xl font-bold" x-text="loyalty.points + ' ' + window.CURRENCY"></p>
                                    <p class="text-xs text-white/70">{{ __("account.points_balance") }}</p>
                                    <p class="text-sm font-medium mt-3" x-text="loyalty.name"></p>
                                    <p class="text-xs text-white/70" x-text="loyalty.phone"></p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#E08520] text-white" x-text="loyalty.tierLabel"></span>
                                    <p class="text-xs text-white/70 mt-2" x-text="loyalty.pointsToNext + ' {{ __("account.points_to_next") }} ' + loyalty.nextTierLabel"></p>
                                    <p class="text-xs text-white/50 mt-1" x-text="'{{ __("account.member_since") }} ' + loyalty.memberSince"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Points History --}}
                        <div class="bg-white border border-[#E8E6E1] rounded-lg p-5">
                            <h3 class="text-sm font-bold text-[#1B4332] mb-4">{{ __("account.points_history") }}</h3>
                            <template x-if="loyalty.history.length">
                                <div class="space-y-3">
                                    <template x-for="(h, i) in loyalty.history" :key="i">
                                        <div class="flex items-center justify-between py-2 border-b border-[#E8E6E1]/50 last:border-0">
                                            <div>
                                                <p class="text-sm font-medium text-[#1A1A1A]" x-text="h.label"></p>
                                                <p class="text-xs text-[#6B7280]" x-text="h.date"></p>
                                            </div>
                                            <span class="text-sm font-semibold text-[#40916C]" x-text="'+' + h.points"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="!loyalty.history.length">
                                <p class="text-sm text-[#6B7280]">{{ __("account.no_history") }}</p>
                            </template>
                        </div>

                        {{-- Redemption History --}}
                        <div class="bg-white border border-[#E8E6E1] rounded-lg p-5">
                            <h3 class="text-sm font-bold text-[#1B4332] mb-4">{{ __("account.redemption_history") }}</h3>
                            <template x-if="loyalty.redemptions.length">
                                <div class="space-y-3">
                                    <template x-for="(r, i) in loyalty.redemptions" :key="i">
                                        <div class="flex items-center justify-between py-2 border-b border-[#E8E6E1]/50 last:border-0">
                                            <div>
                                                <p class="text-sm font-medium text-[#1A1A1A]" x-text="r.label"></p>
                                                <p class="text-xs text-[#6B7280]" x-text="r.date"></p>
                                            </div>
                                            <span class="text-sm font-semibold text-[#E08520]" x-text="'-' + r.points"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="!loyalty.redemptions.length">
                                <p class="text-sm text-[#6B7280]">{{ __("account.no_redemptions") }}</p>
                            </template>
                        </div>
                    </div>

                    {{-- Available Rewards --}}
                    <div class="bg-white border border-[#E8E6E1] rounded-lg p-5">
                        <h3 class="text-sm font-bold text-[#1B4332] mb-4">{{ __("account.available_rewards") }}</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            <template x-for="(reward, i) in loyalty.rewards" :key="i">
                                <div class="border border-[#E8E6E1] rounded-lg p-4 flex flex-col items-center text-center hover:border-[#1B4332] transition cursor-pointer">
                                    <span class="text-2xl mb-2" x-text="reward.icon"></span>
                                    <p class="text-sm font-semibold text-[#1A1A1A]" x-text="reward.label"></p>
                                    <p class="text-xs text-[#6B7280] mt-1" x-text="reward.points + ' {{ __("account.points_balance") }}'"></p>
                                    <button class="mt-3 px-3 py-1.5 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.redeem_points") }}</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Methods --}}
            <div x-show="tab === 'payments'" x-cloak>
                <div class="bg-white border border-[#E8E6E1] rounded-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-[#1B4332]">{{ __("account.payment_methods") }}</h2>
                        <button @click="openPayModal(-1)" class="px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.add_new") }}</button>
                    </div>
                    <div x-show="payLoading" class="text-xs text-[#6B7280] text-center py-8">{{ __("account.loading_payments") }}</div>
                    <template x-if="!payLoading && !payCards.length">
                        <div class="py-8 text-center">
                            <p class="text-sm text-[#6B7280]">{{ __("account.no_payments") }}</p>
                            <p class="text-xs text-[#A5ADBA] mt-1">{{ __("account.no_payments_desc") }}</p>
                        </div>
                    </template>
                    <template x-for="(card, i) in payCards" :key="card.id">
                        <div class="border border-[#E8E6E1] rounded-lg p-4 flex items-center gap-4 mb-3" :class="card.is_default ? 'border-2 border-[#1B4332] bg-[#F0F7F4]' : ''">
                            <div class="w-12 h-8 bg-[#1B4332]/10 rounded flex items-center justify-center text-xs font-bold text-[#1B4332] shrink-0" x-text="card.brand"></div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-[#1A1A1A]" x-text="card.masked"></span>
                                    <span x-show="card.is_default" class="text-[10px] px-1.5 py-0.5 bg-[#D4EDDA] text-[#1B4332] rounded font-medium">{{ __("account.default") }}</span>
                                </div>
                                <p class="text-xs text-[#6B7280]" x-text="'{{ __("account.card_expires") }}' + card.expiry"></p>
                            </div>
                            <button x-show="!card.is_default" @click="setDefaultPay(i)" class="text-xs text-[#1B4332] hover:underline">{{ __("account.set_default") }}</button>
                            <button @click="openPayModal(i)" class="text-xs text-[#1B4332] hover:underline">{{ __("account.edit") }}</button>
                            <button @click="confirmRemovePay(i)" class="text-xs text-red-500 hover:underline">{{ __("account.remove") }}</button>
                        </div>
                    </template>
                    <div class="border border-[#E8E6E1] rounded-lg p-4 flex items-center gap-4">
                        <div class="w-12 h-8 bg-[#1B4332]/10 rounded flex items-center justify-center text-xs font-bold text-[#1B4332] shrink-0">COD</div>
                        <div class="flex-1">
                            <span class="text-sm font-semibold text-[#1A1A1A]">{{ __("checkout.payment_cod") }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Settings --}}
            <div x-show="tab === 'settings'" x-cloak>
                <div class="bg-white border border-[#E8E6E1] rounded-lg p-6 space-y-6">
                    <h2 class="text-lg font-bold text-[#1B4332] mb-6">{{ __("account.settings") }}</h2>

                    <div class="pb-6 border-b border-[#E8E6E1]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-[#1A1A1A] mb-1">{{ __("account.notifications") }}</h3>
                                <p class="text-xs text-[#6B7280]">{{ __("account.notifications_desc") }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer" x-model="emailNotifications" @change="confirmToggle('email')">
                                <div class="w-9 h-5 bg-[#E8E6E1] rounded-full peer peer-checked:bg-[#1B4332] transition after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:after:translate-x-4"></div>
                            </label>
                        </div>
                    </div>

                    <div class="pb-6 border-b border-[#E8E6E1]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold text-[#1A1A1A] mb-1">{{ __("account.sms_updates") }}</h3>
                                <p class="text-xs text-[#6B7280]">{{ __("account.sms_updates_desc") }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer" x-model="smsNotifications" @change="confirmToggle('sms')">
                                <div class="w-9 h-5 bg-[#E8E6E1] rounded-full peer peer-checked:bg-[#1B4332] transition after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition peer-checked:after:translate-x-4"></div>
                            </label>
                        </div>
                    </div>

                    <div class="opacity-50 pointer-events-none select-none">
                        <h3 class="text-sm font-semibold text-[#1A1A1A] mb-1">{{ __("account.delete_account") }}</h3>
                        <p class="text-xs text-[#6B7280] mb-1">{{ __("account.delete_account_desc") }}</p>
                        <p class="text-[10px] text-[#A5ADBA] mb-3 italic">{{ __("account.settings_delete_disabled") }}</p>
                        <button disabled class="px-4 py-2 text-xs font-medium text-red-300 border border-red-100 rounded-lg cursor-not-allowed">{{ __("account.delete_btn") }}</button>
        </div>
    </div>
</div>

{{-- Email Change Confirmation --}}
<div x-show="emailChangeModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
    <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="cancelEmailChange()">
        <div class="mx-auto w-14 h-14 rounded-full bg-[#FFF3E0] flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.email_change_title") }}</h3>
        <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.email_change_msg") }}</p>
        <div class="flex gap-3">
            <button @click="cancelEmailChange()" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
            <button @click="confirmEmailChangeDisable2fa()" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">{{ __("account.email_change_disable_2fa") }}</button>
            <button @click="confirmEmailChangeVerify()" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.email_change_verify") }}</button>
        </div>
    </div>
</div>

{{-- Email Verify OTP Modal --}}
<div x-show="emailVerifyModal.open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
    <div class="bg-white rounded-lg w-full max-w-sm shadow-xl p-6" @click.outside="cancelEmailVerify()">
        <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.email_verify_otp_title") }}</h3>
        <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.email_verify_otp_msg") }}</p>
        <div x-show="emailVerifyModal.loading" class="flex justify-center mb-4">
            <svg class="animate-spin h-6 w-6 text-[#1B4332]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        </div>
        <div x-show="!emailVerifyModal.loading" class="mb-4">
            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.2fa_otp_label") }}</label>
            <input type="text" x-model="emailVerifyModal.otp" maxlength="6" class="w-full text-center text-lg tracking-widest border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="000000">
            <p x-show="emailVerifyModal.error" class="text-[10px] text-red-500 mt-1" x-text="emailVerifyModal.error"></p>
        </div>
        <div x-show="!emailVerifyModal.loading" class="flex gap-3">
            <button @click="cancelEmailVerify()" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
            <button @click="confirmEmailVerify()" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.email_verify_confirm") }}</button>
        </div>
    </div>
    </div>
</div>

{{-- Phone Verify Modal --}}
<div x-show="phoneVerify.open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4" @keydown.escape.window="closePhoneVerify()">
    <div class="bg-white rounded-lg w-full max-w-sm shadow-xl p-6" @click.outside="closePhoneVerify()">
        <div class="flex items-center gap-3 mb-1">
            <div class="w-10 h-10 rounded-full bg-[#E08520]/15 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#E08520]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-[#1B4332]">{{ __("checkout.phone_verify_title") }}</h3>
        </div>
        <div x-show="phoneVerify.stage === 'confirm'">
            <p class="text-xs text-[#6B7280] mt-2">{{ __("checkout.phone_verify_desc") }}</p>
            <p class="text-sm font-semibold text-[#1A1A1A] mt-3" x-text="'{{ __("checkout.phone_is_correct") }}' + ' ' + (user.phone || '')"></p>
            <div class="flex flex-wrap items-center gap-3 mt-4">
                <button @click="sendPhoneOtp()" :disabled="phoneVerify.busy || phoneVerify.blocked" class="px-5 py-2 bg-[#1B4332] text-white text-xs font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-60">
                    <span x-text="phoneVerify.busy ? '{{ __("checkout.phone_sending") }}' : '{{ __("checkout.phone_send_otp") }}'"></span>
                </button>
                <button @click="closePhoneVerify()" class="text-xs font-medium text-[#6B7280] hover:underline">{{ __("account.cancel") }}</button>
            </div>
        </div>
        <div x-show="phoneVerify.stage === 'otp'" x-cloak>
            <p class="text-xs text-[#6B7280] mt-2" x-text="'{{ __("checkout.phone_otp_sent_to") }}' + (phoneVerify.masked || '')"></p>
            <div class="flex flex-wrap items-center gap-3 mt-4">
                <input type="text" inputmode="numeric" maxlength="6" x-model="phoneVerify.otp" placeholder="000000" class="w-36 px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white rounded-lg text-center tracking-widest outline-none focus:border-[#1B4332] transition">
                <button @click="confirmPhoneOtp()" :disabled="phoneVerify.busy || !phoneVerify.otp" class="px-5 py-2 bg-[#1B4332] text-white text-xs font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-60">
                    <span x-text="phoneVerify.busy ? '{{ __("checkout.phone_verifying") }}' : '{{ __("checkout.phone_verify_btn") }}'"></span>
                </button>
                <button @click="sendPhoneOtp()" :disabled="phoneVerify.busy || phoneVerify.cooldown > 0 || phoneVerify.blocked" class="text-xs font-medium text-[#1B4332] hover:underline disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="phoneVerify.cooldown > 0" x-text="'{{ __("checkout.phone_resend_in") }}' + phoneVerify.cooldown + 's'"></span>
                    <span x-show="phoneVerify.cooldown <= 0">{{ __("checkout.phone_resend") }}</span>
                </button>
            </div>
        </div>
        <div x-show="phoneVerify.stage === 'done'" x-cloak class="flex items-center gap-2 text-sm font-semibold text-[#40916C] mt-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ __("checkout.phone_verified_short") }}</span>
        </div>
        <p x-show="phoneVerify.error" x-cloak class="text-xs text-red-600 mt-3" x-text="phoneVerify.error"></p>
        <p x-show="phoneVerify.info" x-cloak class="text-xs text-[#6B7280] mt-2" x-text="phoneVerify.info"></p>
    </div>
</div>

{{-- Cant Remove Email Modal --}}
<div x-show="cantRemoveEmailModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
    <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="cantRemoveEmailModal = false">
        <div class="mx-auto w-14 h-14 rounded-full bg-[#FFF3E0] flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.cant_remove_email_title") }}</h3>
        <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.cant_remove_email_msg") }}</p>
        <button @click="cantRemoveEmailModal = false; user.email = originalEmail" class="px-6 py-2.5 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.ok") }}</button>
    </div>
</div>

    {{-- Address Modal --}}
    <div x-show="addrModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @keydown.escape.window="cancelAddr()">
        <div class="bg-white rounded-lg w-full max-w-lg shadow-xl" @click.outside="!locateDeniedModal && cancelAddr()">
            <div class="flex items-center justify-between p-4 border-b border-[#E8E6E1]">
                <h3 class="text-sm font-bold text-[#1B4332]" x-text="addrEditIndex === -1 ? '{{ __("account.add_address") }}' : '{{ __("account.edit_address") }}'"></h3>
                <button @click="cancelAddr()" class="text-[#6B7280] hover:text-[#1A1A1A]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-4 space-y-4">
                <div>
                    <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.address_label") }}</label>
                    <select x-model="addrForm.label" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition bg-white">
                        <option value="Home">{{ __("account.address_home") }}</option>
                        <option value="Work">{{ __("account.address_work") }}</option>
                        <option value="Office">{{ __("account.address_office") }}</option>
                        <option value="Other">{{ __("account.address_other") }}</option>
                    </select>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-xs text-[#6B7280]">{{ __("address_modal.map_hint") }}</p>
                    <button @click="locateMe()" :disabled="addrLocating" class="flex items-center gap-1 text-xs font-medium text-[#1B4332] hover:text-[#143A2A] transition disabled:opacity-50">
                        <svg x-show="!addrLocating" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/></svg>
                        <svg x-show="addrLocating" class="animate-spin h-3.5 w-3.5 text-[#1B4332]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="addrLocating ? '{{ __("address_modal.locating") }}' : '{{ __("address_modal.locate_me") }}'"></span>
                    </button>
                </div>
                <div id="addr-map-modal" class="h-48 rounded-lg border border-[#E8E6E1] z-0"></div>
                <div>
                    <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("address_modal.detected_address") }}</label>
                    <input type="text" x-model="addrForm.full" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition bg-[#F5F5F4]" readonly>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.house_apt") }}</label>
                        <input type="text" x-model="addrForm.house_apt" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="e.g. Apt 4B">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.room_office") }}</label>
                        <input type="text" x-model="addrForm.room_office" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="e.g. Suite 201">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.landmark") }}</label>
                        <input type="text" x-model="addrForm.landmark" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="e.g. Near Park">
                    </div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="addrForm.is_default" class="w-4 h-4 text-[#1B4332] border-[#E8E6E1] rounded focus:ring-[#1B4332]">
                    <span class="text-xs text-[#1A1A1A]">{{ __("account.set_as_default") }}</span>
                </label>
                <p x-show="addrErrors._" class="text-[10px] text-red-500" x-text="addrErrors._"></p>
            </div>
            <div class="flex items-center justify-end gap-3 p-4 border-t border-[#E8E6E1]">
                <button @click="cancelAddr()" class="px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("address_modal.cancel") }}</button>
                <button @click="saveAddr()" :disabled="!addrGeoReady || addrSaving" class="px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50 flex items-center gap-2">
                    <svg x-show="addrSaving" class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="addrSaving ? '{{ __("address_modal.saving") }}' : '{{ __("address_modal.save") }}'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- Location Denied Modal --}}
    <div x-show="locateDeniedModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="locateDeniedModal = false">
            <div class="mx-auto w-14 h-14 rounded-full bg-[#FFF3E0] flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("address_modal.locate_title") }}</h3>
            <p x-show="locateDeniedType === 'denied'" class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("address_modal.locate_denied") }}</p>
            <p x-show="locateDeniedType === 'unavailable'" class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("address_modal.locate_unavailable") }}</p>
            <p x-show="locateDeniedType === 'timeout'" class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("address_modal.locate_timeout") }}</p>
            <p x-show="locateDeniedType === 'unsupported'" class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("address_modal.locate_unsupported") }}</p>
            <p x-show="locateDeniedType === 'https'" class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("address_modal.locate_https") }}</p>
            <div class="flex gap-3">
                <button @click="locateDeniedModal = false" class="w-full px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("address_modal.locate_ok") }}</button>
            </div>
        </div>
    </div>

    {{-- Delete Address Confirmation --}}
    <div x-show="addrDeleteModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="addrDeleteModal = false">
            <div class="mx-auto w-14 h-14 rounded-full bg-[#FFE0B2] flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.addr_delete_title") }}</h3>
            <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.addr_confirm_delete") }}</p>
            <div class="flex gap-3">
                <button @click="addrDeleteModal = false" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
                <button @click="confirmDeleteAddr()" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">{{ __("account.addr_delete_confirm") }}</button>
            </div>
        </div>
    </div>

    {{-- Payment Modal --}}
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @keydown.escape.window="cancelPay()">
        <div class="bg-white rounded-lg w-full max-w-md shadow-xl" @click.outside="cancelPay()">
            <div class="flex items-center justify-between p-4 border-b border-[#E8E6E1]">
                <h3 class="text-sm font-bold text-[#1B4332]" x-text="payEditIndex === -1 ? '{{ __("account.add_payment") }}' : '{{ __("account.edit_payment") }}'"></h3>
                <button @click="cancelPay()" class="text-[#6B7280] hover:text-[#1A1A1A]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-4 space-y-4">
                <div>
                    <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.card_brand") }}</label>
                    <select x-model="payForm.brand" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition bg-white">
                        <option value="VISA">VISA</option>
                        <option value="MC">Mastercard</option>
                        <option value="MADA">MADA</option>
                        <option value="AMEX">American Express</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.card_number") }}</label>
                    <input type="text" x-model="payForm.number" maxlength="19" autocomplete="off" @input="payForm.number = $event.target.value.replace(/\D/g,'').replace(/(.{4})/g,'$1 ').trim()" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="xxxx xxxx xxxx xxxx">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.expiry") }}</label>
                        <input type="text" x-ref="expiry" :value="payForm.expiry" maxlength="5" autocomplete="off" @keydown.backspace.prevent="const r=(payForm.expiry||'').replace(/\D/g,''); payForm.expiry=r.slice(0,-1)" @input="const d=$event.target.value.replace(/\D/g,'').slice(0,4); payForm.expiry=d.length>=2?d.slice(0,2)+'/'+d.slice(2):d" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="MM/YY">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.cvv") }}</label>
                        <input type="text" x-model="payForm.cvv" maxlength="4" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="***">
                    </div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer" x-show="payEditIndex === -1">
                    <input type="checkbox" x-model="payForm.is_default" class="w-4 h-4 text-[#1B4332] border-[#E8E6E1] rounded focus:ring-[#1B4332]">
                    <span class="text-xs text-[#1A1A1A]">{{ __("account.set_as_default") }}</span>
                </label>
                <p x-show="payErrors._" class="text-[10px] text-red-500" x-text="payErrors._"></p>
            </div>
            <div class="flex items-center justify-end gap-3 p-4 border-t border-[#E8E6E1]">
                <button @click="cancelPay()" class="px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("address_modal.cancel") }}</button>
                <button @click="savePay()" :disabled="paySaving" class="px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50 flex items-center gap-2">
                    <svg x-show="paySaving" class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="paySaving ? '{{ __("address_modal.saving") }}' : '{{ __("account.save") }}'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- Delete Payment Confirmation --}}
    <div x-show="payDeleteModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="payDeleteModal = false">
            <div class="mx-auto w-14 h-14 rounded-full bg-[#FFE0B2] flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.pay_delete_title") }}</h3>
            <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.pay_delete_confirm") }}</p>
            <div class="flex gap-3">
                <button @click="payDeleteModal = false" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
                <button @click="confirmDeletePay()" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">{{ __("account.pay_delete_remove") }}</button>
            </div>
        </div>
    </div>

    {{-- Delete Account Confirmation --}}
    <div x-show="deleteAccountModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="deleteAccountModal = false">
            <div class="mx-auto w-14 h-14 rounded-full bg-[#FFE0B2] flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.settings_delete_title") }}</h3>
            <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.settings_delete_msg") }}</p>
            <div class="mb-4 text-left">
                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("account.settings_delete_password") }}</label>
                <input type="password" x-model="deleteAccountPassword" class="w-full border border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="••••••••">
                <p x-show="deleteAccountError" class="text-[10px] text-red-500 mt-1" x-text="deleteAccountError"></p>
            </div>
            <div class="flex gap-3">
                <button @click="deleteAccountModal = false; deleteAccountPassword = ''; deleteAccountError = ''" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
                <button @click="confirmDeleteAccount()" :disabled="deleteAccountSaving" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition disabled:opacity-50 flex items-center justify-center gap-2">
                    <svg x-show="deleteAccountSaving" class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="deleteAccountSaving ? '{{ __("account.settings_deleting") }}' : '{{ __("account.settings_delete_confirm_btn") }}'"></span>
                </button>
            </div>
        </div>
    </div>

{{-- Notification Toggle Confirmation --}}
<div x-show="settingsToggleModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
    <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="cancelSettingsToggle()">
        <div class="mx-auto w-14 h-14 rounded-full bg-[#FFF3E0] flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-sm font-bold text-[#1B4332] mb-2" x-text="(settingsToggleNewValue ? '{{ __("account.settings_toggle_enable") }}' : '{{ __("account.settings_toggle_disable") }}') + ' ' + (settingsToggleType === 'email' ? '{{ __("account.notifications") }}' : '{{ __("account.sms_updates") }}') + '?'"></h3>
        <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.settings_toggle_desc") }}</p>
        <div class="flex gap-3">
            <button @click="cancelSettingsToggle()" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
            <button @click="confirmSettingsToggle()" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition" x-text="settingsToggleNewValue ? '{{ __("account.settings_toggle_enable") }}' : '{{ __("account.settings_toggle_disable") }}'"></button>
        </div>
    </div>
</div>

{{-- No Email for 2FA --}}
<div x-show="noEmailModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
    <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="noEmailModal = false">
        <div class="mx-auto w-14 h-14 rounded-full bg-[#FFF3E0] flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.2fa_no_email_title") }}</h3>
        <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.2fa_no_email_msg") }}</p>
        <div class="flex gap-3">
            <button @click="noEmailModal = false" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
            <button @click="noEmailModal = false; switchTab('profile')" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-[#1B4332] rounded-lg hover:bg-[#143A2A] transition">{{ __("account.2fa_update_profile") }}</button>
        </div>
    </div>
</div>

{{-- Disable 2FA Confirmation --}}
<div x-show="disable2faModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
    <div class="bg-white rounded-lg w-full max-w-sm shadow-xl text-center p-6" @click.outside="disable2faModal = false">
        <div class="mx-auto w-14 h-14 rounded-full bg-[#FFE0B2] flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-[#E65100]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-sm font-bold text-[#1B4332] mb-2">{{ __("account.2fa_disable_confirm_title") }}</h3>
        <p class="text-xs text-[#6B7280] mb-5 leading-relaxed">{{ __("account.2fa_disable_confirm_msg") }}</p>
        <div class="flex gap-3">
            <button @click="disable2faModal = false" class="flex-1 px-4 py-2 text-xs font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("account.cancel") }}</button>
            <button @click="confirmDisable2fa()" class="flex-1 px-4 py-2 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">{{ __("account.2fa_disable_btn") }}</button>
        </div>
    </div>
</div>
    {{-- Return Request Modal --}}
    <div x-show="returnForm.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" @click="returnForm.open = false"></div>
        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-5 border-b border-[#E8E6E1]">
                <h3 class="text-base font-bold text-[#1A1A1A]">{{ __("account.return_title") }}</h3>
                <button @click="returnForm.open = false" class="w-8 h-8 flex items-center justify-center rounded-full text-[#9CA3AF] hover:bg-[#F5F5F4]">✕</button>
            </div>
            <div class="p-5 space-y-4">
                <div>
                    <p class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider mb-2">{{ __("account.items") }}</p>
                    <div class="space-y-2">
                        <template x-for="(item, i) in returnForm.items" :key="i">
                            <label class="flex items-center gap-3 p-3 border border-[#E8E6E1] rounded-lg cursor-pointer hover:bg-[#F5F5F4]">
                                <input type="checkbox" x-model="item.selected" class="accent-[#1B4332]">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-[#1A1A1A]" x-text="item.name"></p>
                                    <p class="text-xs text-[#6B7280]" x-text="'{{ __("account.qty_label") }}' + item.qty"></p>
                                </div>
                                <span class="text-xs font-semibold text-[#1A1A1A]" x-text="item.price"></span>
                            </label>
                        </template>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold text-[#6B7280] uppercase tracking-wider block mb-2">{{ __("account.return_reason_label") }}</label>
                    <textarea x-model="returnForm.reason" rows="3" placeholder="{{ __("account.return_reason_placeholder") }}" class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] rounded-lg outline-none focus:border-[#1B4332]"></textarea>
                </div>
                <p x-show="returnForm.error" x-cloak class="text-xs text-red-600" x-text="returnForm.error"></p>
                <div class="flex items-center gap-3 pt-1">
                    <button @click="returnForm.open = false" class="flex-1 px-4 py-2.5 border border-[#E8E6E1] text-sm text-[#6B7280] rounded-lg hover:bg-[#F5F5F4]">{{ __("account.cancel") }}</button>
                    <button @click="submitReturn()" :disabled="returnForm.busy" class="flex-1 px-4 py-2.5 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] disabled:opacity-60">
                        <span x-text="returnForm.busy ? '...' : '{{ __("account.return_submit") }}'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function accountPage() {
    return {
        tab: 'profile',
        mobSidebar: false,
        user: {},
        originalEmail: null,
        profilePct: 0,
        loading: false,
        toastMsg: '',
        showSuccessModal: false,
        emailChangeModal: false,
        emailChangeNewEmail: '',
        emailVerifyModal: { open: false, loading: false, otp: '', error: '' },
        phoneVerify: { open: false, stage: 'confirm', otp: '', busy: false, error: '', info: '', masked: '', cooldown: 0, blocked: false, timer: null },
        returnForm: { open: false, order: null, reason: '', items: [], busy: false, error: '' },
        cantRemoveEmailModal: false,
        loaded: {},
        sec: {
            twoFactorEnabled: false,
            sessions: [],
            sessionsLoading: false,
            passwordModal: {
                open: false,
                loading: false,
                data: { current_password: '', password: '', password_confirmation: '' },
                errors: {},
            },
            otpModal: {
                action: 'enable',
                open: false,
                loading: false,
                otp: '',
                error: '',
            },
            resultDialog: {
                open: false,
                type: 'success',
                title: '',
                message: '',
            },
        },

        init() {
            const params = new URLSearchParams(window.location.search);
            const hash = window.location.hash.replace('#', '');
            const initialTab = params.get('tab') === 'loyalty' ? 'profile' : (params.get('tab') || hash || 'profile');
            this.tab = initialTab;
            this.switchTab(initialTab);
        },

        fetchProfile() {
            if (this.loaded.profile) return;
            this.loaded.profile = true;
            fetch('{{ route("auth.check") }}')
                .then(r => r.json())
                .then(d => {
                    if (d.authenticated) {
                        this.user = d.user;
                        this.originalEmail = d.user.email;
                        if (this.user.date_of_birth) {
                            const bd = new Date(this.user.date_of_birth);
                            this.user.age = new Date().getFullYear() - bd.getFullYear();
                        }
                        if (d.user.two_factor_enabled !== undefined) {
                            this.sec.twoFactorEnabled = d.user.two_factor_enabled;
                        }
                        const meta = d.user.metadata || {};
                        if (meta.email_notifications !== undefined) this.emailNotifications = meta.email_notifications;
                        if (meta.sms_notifications !== undefined) this.smsNotifications = meta.sms_notifications;
                        this.calcProfilePct();
                    }
                });
        },

        fetchOrders() {
            if (this.loaded.orders) return;
            this.loaded.orders = true;
            this.ordersLoading = true;
            fetch('{{ route("orders.index") }}')
                .then(r => r.json())
                .then(d => {
                    if (d.orders) {
                        this.orders = d.orders.map(o => ({
                            dbId: o.id,
                            id: o.order_number,
                            status: o.status,
                            statusLabel: o.status_label || this.statusLabel(o.status),
                            date: new Date(o.created_at).toLocaleDateString(),
                            items: o.items.length,
                            total: o.total.toFixed(2) + window.CURRENCY,
                            paymentMethod: this.paymentLabel(o.payment_method),
                            shipAddress: o.delivery_type === 'pickup' ? (o.branch_name || '{{ __("checkout.store_pickup") }}') : (o.address_label ? o.address_label + ' — ' + (o.address || '') : (o.address || '{{ __("checkout.delivery") }}')),
                            mapsUrl: o.branch_maps_url || '',
                            timeline: this.buildTimeline(o),
                            lineItems: o.items.map(i => ({
                                itemNo: i.item_no,
                                uom: i.uom,
                                barcode: i.barcode,
                                name: i.product_name,
                                image: i.product_image,
                                iconSvg: i.product_icon_svg,
                                qty: i.quantity,
                                price: i.price.toFixed(2) + window.CURRENCY,
                                total: i.subtotal.toFixed(2) + window.CURRENCY,
                            })),
                            canReturn: o.can_return,
                            returnStatus: o.return_status,
                            open: false,
                        }));
                    }
                })
                .catch(() => { this.orders = []; })
                .finally(() => { this.ordersLoading = false; });
        },

        buildTimeline(o) {
            const d = new Date(o.created_at).toLocaleDateString();
            const s = o.status;
            const isPickup = o.delivery_type === 'pickup';

            if (s === 'cancelled') {
                return [
                    { label: '{{ __("account.timeline_placed") }}', date: d, done: true },
                    { label: '{{ __("account.timeline_cancelled") }}', date: '', done: true },
                ];
            }
            if (s === 'returned') {
                return [
                    { label: '{{ __("account.timeline_placed") }}', date: d, done: true },
                    { label: '{{ __("account.timeline_delivered") }}', date: '', done: true },
                    { label: '{{ __("account.timeline_return_requested") }}', date: '', done: true },
                    { label: '{{ __("account.timeline_return_approved") }}', date: '', done: true },
                    { label: '{{ __("account.timeline_refund_completed") }}', date: '', done: true },
                ];
            }

            const after = ['confirmed', 'preparing', 'out_for_delivery', 'ready_for_pickup', 'delivered'];
            const steps = [
                { key: 'placed', done: true },
                { key: 'confirmed', done: after.includes(s) || s === 'cancelled' || s === 'returned' },
                { key: 'preparing', done: ['preparing', 'out_for_delivery', 'ready_for_pickup', 'delivered'].includes(s) },
                { key: isPickup ? 'ready_pickup' : 'out_for_delivery', done: ['out_for_delivery', 'ready_for_pickup', 'delivered'].includes(s) },
                { key: isPickup ? 'picked_up' : 'delivered', done: s === 'delivered' },
            ];

            const labels = {
                placed: '{{ __("account.timeline_placed") }}',
                confirmed: '{{ __("account.timeline_confirmed") }}',
                preparing: '{{ __("account.timeline_preparing") }}',
                ready_pickup: '{{ __("checkout.status_ready_pickup") }}',
                out_for_delivery: '{{ __("account.timeline_out_for_delivery") }}',
                picked_up: '{{ __("checkout.status_picked_up") }}',
                delivered: '{{ __("account.timeline_delivered") }}',
            };

            return steps.map((st, idx) => ({
                label: labels[st.key] || st.key,
                date: st.done ? (idx === 0 ? d : '') : '',
                done: st.done,
            }));
        },

        paymentLabel(m) {
            const map = {
                cod: '{{ __("checkout.payment_cod") }}',
                card: '{{ __("checkout.payment_card") }}',
                apple: '{{ __("checkout.payment_apple") }}',
            };
            return map[m] || String(m || '').toUpperCase();
        },

        reorder(order) {
            if (!order.dbId) return;
            fetch('{{ route("orders.reorder", "__ID__") }}'.replace('__ID__', order.dbId), {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    document.dispatchEvent(new CustomEvent('cart:update', { detail: d.count, bubbles: true }));
                    this.toastMsg = '{{ __("account.reorder_added") }}';
                    setTimeout(() => { this.toastMsg = ''; }, 3000);
                }
            })
            .catch(() => {});
        },

        returnStatusLabel(status) {
            const map = {
                pending_review: '{{ __("account.return_status_pending_review") }}',
                approved_pending_admin: '{{ __("account.return_status_approved_pending_admin") }}',
                refunded: '{{ __("account.return_status_refunded") }}',
                rejected: '{{ __("account.return_status_rejected") }}',
            };
            return map[status] || status;
        },

        openReturn(order) {
            this.returnForm = {
                open: true,
                order: order,
                reason: '',
                items: order.lineItems.map(li => ({ itemNo: li.itemNo, uom: li.uom, barcode: li.barcode, name: li.name, qty: li.qty, price: li.price, selected: true })),
                busy: false,
                error: '',
            };
        },

        submitReturn() {
            const rf = this.returnForm;
            if (!rf.order) return;
            const selected = rf.items.filter(i => i.selected);
            if (!selected.length) { rf.error = '{{ __("account.return_no_items") }}'; return; }
            if (!rf.reason.trim()) { rf.error = '{{ __("account.return_reason_required") }}'; return; }
            rf.busy = true;
            rf.error = '';
            fetch('{{ route("returns.store") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ order_id: rf.order.dbId, reason: rf.reason, items: selected.map(i => ({ item_no: i.itemNo, qty: i.qty })) }),
            })
            .then(r => r.json())
            .then(d => {
                rf.busy = false;
                if (d.success) {
                    rf.open = false;
                    rf.order.canReturn = false;
                    rf.order.returnStatus = d.return_request ? d.return_request.status : 'pending_review';
                    this.toastMsg = d.message || '{{ __("account.return_success") }}';
                    setTimeout(() => { this.toastMsg = ''; }, 3000);
                } else {
                    rf.error = d.message || '{{ __("account.return_success") }}';
                }
            })
            .catch(() => {
                rf.busy = false;
                rf.error = '{{ __("account.return_login_required") }}';
            });
        },

        switchTab(name) {
            if (name === 'loyalty') name = 'profile';
            this.tab = name;
            const url = new URL(window.location);
            url.searchParams.set('tab', name);
            window.history.replaceState({}, '', url);
            if (name === 'profile') this.fetchProfile();
            else if (name === 'orders') this.fetchOrders();
            else if (name === 'security') { this.fetchSessions(); this.fetchProfile(); }
            else if (name === 'addresses') this.fetchAddresses();
            else if (name === 'payments') this.fetchPayments();
        },

        statusLabel(status) {
            const labels = {
                pending: '{{ __("account.status_pending") }}',
                confirmed: '{{ __("account.status_confirmed") }}',
                preparing: '{{ __("account.status_preparing") }}',
                out_for_delivery: '{{ __("account.status_out_for_delivery") }}',
                ready_for_pickup: '{{ __("checkout.status_ready_pickup") }}',
                delivered: '{{ __("account.status_delivered") }}',
                cancelled: '{{ __("account.status_cancelled") }}',
                returned: '{{ __("account.status_returned") }}',
            };
            return labels[status] || status;
        },

        calcProfilePct() {
            const u = this.user;
            if (!u) { this.profilePct = 0; return; }
            const fields = [u.name, u.email, u.gender, u.age];
            const filled = fields.filter(f => f !== null && f !== undefined && f !== '').length;
            this.profilePct = Math.round((filled / fields.length) * 100);
        },

        saveProfile() {
            const u = this.user;
            if (!u || this.loading) return;

            if (!u.email && this.originalEmail) {
                this.cantRemoveEmailModal = true;
                return;
            }

            const oldPhone = u.phone;

            // If email changed and 2FA is enabled, show dialog
            if (u.email !== this.originalEmail && this.sec.twoFactorEnabled) {
                this.emailChangeNewEmail = u.email;
                this.emailChangeModal = true;
                return;
            }

            this.loading = true;
            this.toastMsg = '';
            fetch('{{ route("profile.update") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ name: u.name, email: u.email, phone: u.phone, gender: u.gender, age: u.age })
            })
            .then(r => r.json().then(d => ({ ok: r.ok, d })))
            .then(({ ok, d }) => {
                this.loading = false;
                if (ok && d.success) {
                    if (d.phone !== undefined && d.phone !== oldPhone) {
                        this.user.phone = d.phone;
                        this.user.phone_verified_at = d.phone_verified ? new Date().toISOString() : null;
                    }
                    this.calcProfilePct();
                    localStorage.setItem('_profDismissed', Date.now() + 86400000);
                    window.dispatchEvent(new CustomEvent('profile-updated'));
                    if (d.phone !== undefined && d.phone !== oldPhone && !d.phone_verified) {
                        this.toastMsg = '{{ __("account.phone_change_verify_hint") }}';
                        this.showSuccessModal = false;
                        setTimeout(() => { this.toastMsg = ''; }, 5000);
                        return;
                    }
                    this.showSuccessModal = true;
                } else {
                    this.toastMsg = (d.errors && Object.values(d.errors)[0]?.[0]) || d.message || '{{ __("account.err_save_failed") }}';
                    setTimeout(() => { this.toastMsg = ''; }, 3000);
                }
            })
            .catch(() => {
                this.loading = false;
                this.toastMsg = '{{ __("account.err_network") }}';
                setTimeout(() => { this.toastMsg = ''; }, 3000);
            });
        },

        // ── Security ──

        openPasswordModal() {
            this.sec.passwordModal.open = true;
            this.sec.passwordModal.data = { current_password: '', password: '', password_confirmation: '' };
            this.sec.passwordModal.errors = {};
            this.sec.passwordModal.loading = false;
        },

        savePassword() {
            const d = this.sec.passwordModal.data;
            if (!d.current_password || !d.password || !d.password_confirmation) return;
            if (d.password !== d.password_confirmation) {
                this.sec.passwordModal.errors = { password_confirmation: '{{ __("account.err_passwords_mismatch") }}' };
                return;
            }
            this.sec.passwordModal.errors = {};
            this.sec.passwordModal.loading = true;
            fetch('{{ route("password.change") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify(d)
            })
            .then(r => r.json().then(rd => ({ ok: r.ok, rd })))
            .then(({ ok, rd }) => {
                this.sec.passwordModal.loading = false;
                if (ok && rd.success) {
                    this.sec.passwordModal.open = false;
                    this.showSuccessModal = true;
                } else {
                    if (rd.errors) {
                        this.sec.passwordModal.errors = Object.fromEntries(Object.entries(rd.errors).map(([k, v]) => [k, v[0]]));
                    } else {
                        this.toastMsg = rd.message || '{{ __("account.err_save_failed") }}';
                        setTimeout(() => { this.toastMsg = ''; }, 3000);
                    }
                }
            })
            .catch(() => {
                this.sec.passwordModal.loading = false;
                this.toastMsg = '{{ __("account.err_network") }}';
                setTimeout(() => { this.toastMsg = ''; }, 3000);
            });
        },

        handle2faToggle() {
            if (this.sec.twoFactorEnabled) {
                // disabling — show confirmation first
                this.disable2faModal = true;
            } else {
                // enabling — check email first
                if (!this.user.email) {
                    this.noEmailModal = true;
                    return;
                }
                this.sec.otpModal.action = 'enable';
                this.send2faOtp();
            }
        },
        confirmDisable2fa() {
            this.disable2faModal = false;
            this.sec.otpModal.action = 'disable';
            this.send2faOtp();
        },

        send2faOtp() {
            this.sec.otpModal.otp = '';
            this.sec.otpModal.error = '';
            this.sec.otpModal.loading = true;
            this.sec.otpModal.open = true;
            fetch('{{ route("auth.2fa.send-otp") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                this.sec.otpModal.loading = false;
                if (!d.success) {
                    this.sec.otpModal.error = d.message || '{{ __("account.err_save_failed") }}';
                }
            })
            .catch(() => {
                this.sec.otpModal.loading = false;
                this.sec.otpModal.error = '{{ __("account.err_network") }}';
            });
        },

        confirm2fa() {
            const otp = this.sec.otpModal.otp;
            const action = this.sec.otpModal.action;
            if (otp.length !== 6) return;
            this.sec.otpModal.loading = true;
            this.sec.otpModal.error = '';
            fetch('{{ route("auth.2fa.confirm") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ otp, mode: action })
            })
            .then(r => r.json().then(rd => ({ ok: r.ok, rd })))
            .then(({ ok, rd }) => {
                this.sec.otpModal.loading = false;
                if (ok && rd.success) {
                    this.sec.twoFactorEnabled = action === 'enable';
                    this.sec.otpModal.open = false;
                    this.sec.otpModal.otp = '';
                    if (action === 'enable') {
                        this.showResultDialog('success', '{!! __("account.2fa_success_title") !!}', '{!! __("account.2fa_success_msg") !!}');
                    } else {
                        this.showResultDialog('info', '{!! __("account.2fa_disabled_title") !!}', '{!! __("account.2fa_disabled_msg") !!}');
                    }
                } else {
                    this.sec.otpModal.error = rd.message || '{{ __("account.2fa_wrong_otp") }}';
                }
            })
            .catch(() => {
                this.sec.otpModal.loading = false;
                this.sec.otpModal.error = '{{ __("account.err_network") }}';
            });
        },

        showResultDialog(type, title, message) {
            this.sec.resultDialog.type = type;
            this.sec.resultDialog.title = title;
            this.sec.resultDialog.message = message;
            this.sec.resultDialog.open = true;
        },

        fetchSessions() {
            if (this.sec.sessionsLoading) return;
            this.sec.sessionsLoading = true;
            fetch('{{ route("auth.sessions") }}', {
                headers: { 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.sec.sessions = d.sessions;
                }
            })
            .catch(() => {})
            .finally(() => { this.sec.sessionsLoading = false; });
        },

        logoutAllSessions() {
            if (this.sec.sessionsLoading) return;
            this.sec.sessionsLoading = true;
            fetch('{{ route("auth.sessions.logout-all") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.toastMsg = d.message;
                    setTimeout(() => { this.toastMsg = ''; }, 3000);
                    this.sec.sessions = this.sec.sessions.filter(s => s.is_current);
                }
            })
            .catch(() => {})
            .finally(() => { this.sec.sessionsLoading = false; });
        },

        tabLabel(t) {
            const labels = {
                profile: '{{ __("account.profile") }}',
                security: '{{ __("account.login_security") }}',
                addresses: '{{ __("account.addresses") }}',
                orders: '{{ __("account.orders") }}',
                loyalty: '{{ __("account.loyalty") }}',
                payments: '{{ __("account.payment_methods") }}',
                settings: '{{ __("account.settings") }}'
            };
            return labels[t] || t;
        },

        // Loyalty
        loyalty: {
            name: 'Ahmed Ali',
            phone: '+966 50 123 4567',
            points: 2450,
            tierLabel: '{{ __("account.tier_gold") }}',
            nextTierLabel: '{{ __("account.tier_platinum") }}',
            pointsToNext: 550,
            memberSince: 'Jan 2025',
            history: [
                { label: '{{ __("account.order_prefix") }}HM-26-07-2600004', date: '15 Jul 2026', points: 312 },
                { label: '{{ __("account.order_prefix") }}HM-26-07-2600003', date: '08 Jul 2026', points: 175 },
                { label: '{{ __("account.order_prefix") }}HM-26-06-2600002', date: '28 Jun 2026', points: 220 },
                { label: '{{ __("account.order_prefix") }}HM-26-06-2600001', date: '20 Jun 2026', points: 102 },
                { label: '{{ __("account.loyalty_signup_bonus") }}', date: '05 Jan 2025', points: 500 }
            ],
            redemptions: [
                { label: '{{ __("account.loyalty_voucher_50sar") }}', date: '10 Mar 2026', points: 500 },
                { label: '{{ __("account.loyalty_free_delivery_coupon") }}', date: '22 Feb 2026', points: 200 }
            ],
            rewards: [
                { icon: '🎫', label: '{{ __("account.loyalty_reward_50sar") }}', points: 500 },
                { icon: '🚚', label: '{{ __("account.loyalty_reward_free_delivery") }}', points: 200 },
                { icon: '🎁', label: '{{ __("account.loyalty_reward_free_product") }}', points: 800 },
                { icon: '🏷️', label: '{{ __("account.loyalty_reward_15pct") }}', points: 350 },
                { icon: '⭐', label: '{{ __("account.loyalty_reward_exclusive") }}', points: 1000 }
            ]
        },

        // Address
        addrModal: false,
        addrEditIndex: -1,
        addrLoading: false,
        addrSaving: false,
        addrGeoReady: false,
        addrForm: { label: 'Home', type: 'both', address_line1: '', city: '', state: '', postal_code: '', country: 'Saudi Arabia', latitude: null, longitude: null, full: '', house_apt: '', room_office: '', landmark: '', is_default: false },
        addrErrors: {},
        addrLocating: false,
        locateDeniedModal: false,
        locateDeniedType: '',
        addrDeleteModal: false,
        addrDeleteIndex: -1,
        addrMap: null,
        addrMarker: null,
        addresses: [],

        // Payment
        payModal: false,
        payEditIndex: -1,
        paySaving: false,
        payLoading: false,
        payForm: { brand: 'VISA', number: '', expiry: '', cvv: '', is_default: false },
        payCards: [],
        payErrors: {},
        payDeleteModal: false,
        payDeleteIndex: -1,

        // Settings
        emailNotifications: true,
        smsNotifications: true,
        deleteAccountModal: false,
        deleteAccountPassword: '',
        deleteAccountError: '',
        deleteAccountSaving: false,
        settingsToggleModal: false,
        settingsToggleType: 'email',
        settingsToggleNewValue: false,
        noEmailModal: false,
        disable2faModal: false,

        // Orders
        orders: [],
        ordersLoading: false,

        // --- Address functions ---
        fetchAddresses() {
            if (this.loaded.addresses) return;
            this.addrLoading = true;
            fetch('{{ route("addresses.index") }}', {
                headers: { 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.addresses = d.addresses;
                    this.loaded.addresses = true;
                }
            })
            .catch(() => {})
            .finally(() => { this.addrLoading = false; });
        },
        openAddrModal(i) {
            this.addrEditIndex = i;
            this.addrErrors = {};
            if (i === -1) {
                this.addrForm = { label: 'Home', type: 'both', address_line1: '', city: '', state: '', postal_code: '', country: 'Saudi Arabia', latitude: null, longitude: null, full: '', house_apt: '', room_office: '', landmark: '', is_default: false };
                this.addrGeoReady = false;
            } else {
                const a = this.addresses[i];
                this.addrForm = {
                    label: a.label || 'Home',
                    type: a.type || 'both',
                    address_line1: a.address_line1 || '',
                    city: a.city || '',
                    state: a.state || '',
                    postal_code: a.postal_code || '',
                    country: a.country || 'Saudi Arabia',
                    latitude: a.latitude,
                    longitude: a.longitude,
                    full: [a.address_line1, a.city, a.state, a.country].filter(Boolean).join(', '),
                    house_apt: a.house_apt || '',
                    room_office: a.room_office || '',
                    landmark: a.landmark || '',
                    is_default: a.is_default || false,
                };
                if (a.latitude && a.longitude) {
                    this.addrForm.full = '';
                }
                this.addrGeoReady = true;
            }
            this.addrModal = true;
            this.$nextTick(() => {
                this.initAddrMap();
                if (i === -1) setTimeout(() => this.locateMe(), 100);
            });
        },
        initAddrMap() {
            const el = document.getElementById('addr-map-modal');
            if (!el) return;
            if (this.addrMap) { this.addrMap.remove(); this.addrMap = null; }
            const lat = this.addrForm.latitude || 24.7136;
            const lng = this.addrForm.longitude || 46.6753;
            this.addrMap = L.map(el, { zoomControl: true }).setView([lat, lng], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(this.addrMap);
            this.addrMarker = L.marker([lat, lng], { draggable: true }).addTo(this.addrMap);
            this.addrMarker.on('dragend', e => {
                const p = e.target.getLatLng();
                this._applyCoords(p.lat, p.lng);
            });
            this.addrMap.on('click', e => {
                this.addrMarker.setLatLng(e.latlng);
                this._applyCoords(e.latlng.lat, e.latlng.lng);
            });
            setTimeout(() => this.addrMap.invalidateSize(), 300);
        },
        reverseAddr(lat, lng) {
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`)
                .then(r => r.json())
                .then(d => {
                    if (d?.display_name) {
                        const parts = d.display_name.split(',').map(s => s.trim());
                        this.addrForm.full = parts.slice(0, 4).join(', ');
                        this.addrForm.address_line1 = d.address?.road || parts[0] || '';
                        if (d.address?.house_number) {
                            this.addrForm.address_line1 = d.address.house_number + ' ' + this.addrForm.address_line1;
                        }
                        this.addrForm.city = d.address?.city || d.address?.town || d.address?.village || d.address?.county || parts[1] || '';
                        this.addrForm.state = d.address?.state || parts[2] || '';
                        this.addrForm.postal_code = d.address?.postcode || '';
                    }
                    if (this.addrForm.address_line1 && this.addrForm.city) {
                        this.addrGeoReady = true;
                    }
                })
                .catch(() => {
                    this.addrErrors._ = '{{ __("address_modal.reverse_failed") }}';
                });
        },
        locateMe(showDenyModal = true) {
            this.addrLocating = true;
            this.addrErrors = {};
            if (!navigator.geolocation) {
                this.addrErrors._ = '{{ __("address_modal.locate_unsupported") }}';
                if (showDenyModal) { this.locateDeniedType = 'unsupported'; this.locateDeniedModal = true; }
                this.addrLocating = false;
                return;
            }
            if (window.location.protocol !== 'https:' && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
                this.addrErrors._ = '{{ __("address_modal.locate_https") }}';
                if (showDenyModal) { this.locateDeniedType = 'https'; this.locateDeniedModal = true; }
                this.addrLocating = false;
                return;
            }
            navigator.geolocation.getCurrentPosition(pos => {
                this._applyCoords(pos.coords.latitude, pos.coords.longitude);
                this.addrLocating = false;
            }, err => {
                if (showDenyModal) {
                    if (err.code === 1) this.locateDeniedType = 'denied';
                    else if (err.code === 2) this.locateDeniedType = 'unavailable';
                    else this.locateDeniedType = 'timeout';
                    this.locateDeniedModal = true;
                } else {
                    this.addrErrors._ = err.code === 1
                        ? '{{ __("address_modal.locate_denied") }}'
                        : '{{ __("address_modal.locate_failed") }}';
                }
                this.addrLocating = false;
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
        },
        _applyCoords(lat, lng) {
            this.addrForm.latitude = lat;
            this.addrForm.longitude = lng;
            this.addrForm.address_line1 = '';
            this.addrForm.city = '';
            this.addrForm.full = '';
            this.addrGeoReady = false;
            if (this.addrMap) this.addrMap.setView([lat, lng], 15);
            if (this.addrMarker) this.addrMarker.setLatLng([lat, lng]);
            this.reverseAddr(lat, lng);
        },
        saveAddr() {
            this.addrSaving = true;
            this.addrErrors = {};
            const isNew = this.addrEditIndex === -1;
            const url = isNew ? '{{ route("addresses.store") }}' : '{{ route("addresses.update", ["id" => "__ID__"]) }}'.replace('__ID__', this.addresses[this.addrEditIndex].id);
            const method = isNew ? 'POST' : 'PUT';
            const body = {
                label: this.addrForm.label,
                type: 'both',
                address_line1: this.addrForm.address_line1,
                address_line2: null,
                city: this.addrForm.city,
                state: this.addrForm.state || null,
                postal_code: this.addrForm.postal_code || null,
                country: 'Saudi Arabia',
                latitude: this.addrForm.latitude,
                longitude: this.addrForm.longitude,
                is_default: this.addrForm.is_default ? 1 : 0,
                house_apt: this.addrForm.house_apt || null,
                room_office: this.addrForm.room_office || null,
                landmark: this.addrForm.landmark || null,
            };
            fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify(body),
            })
            .then(r => r.json().then(d => ({ ok: r.ok, d })))
            .then(({ ok, d }) => {
                this.addrSaving = false;
                if (ok && d.success) {
                    this.loaded.addresses = false;
                    this.cancelAddr();
                    this.fetchAddresses();
                    window.dispatchEvent(new CustomEvent('address-updated'));
                } else if (d.errors) {
                    const errs = {};
                    for (const k in d.errors) {
                        errs[k] = d.errors[k][0];
                    }
                    if (!errs._) errs._ = '';
                    this.addrErrors = errs;
                } else {
                    this.addrErrors._ = d.message || '{{ __("account.err_save_failed") }}';
                }
            })
            .catch(() => {
                this.addrSaving = false;
                this.addrErrors._ = '{{ __("account.err_network") }}';
            });
        },
        removeAddr(i) {
            this.addrDeleteIndex = i;
            this.addrDeleteModal = true;
        },
        confirmDeleteAddr() {
            const addr = this.addresses[this.addrDeleteIndex];
            if (!addr) return;
            this.addrDeleteModal = false;
            fetch('{{ route("addresses.destroy", ["id" => "__ID__"]) }}'.replace('__ID__', addr.id), {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.loaded.addresses = false;
                    this.fetchAddresses();
                    window.dispatchEvent(new CustomEvent('address-updated'));
                }
            })
            .catch(() => {});
        },
        setDefault(i) {
            const addr = this.addresses[i];
            this.addrSaving = true;
            fetch('{{ route("addresses.update", ["id" => "__ID__"]) }}'.replace('__ID__', addr.id), {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ is_default: 1 }),
            })
            .then(r => r.json())
            .then(d => {
                this.addrSaving = false;
                if (d.success) {
                    this.loaded.addresses = false;
                    this.fetchAddresses();
                    window.dispatchEvent(new CustomEvent('address-updated'));
                }
            })
            .catch(() => { this.addrSaving = false; });
        },
        cancelAddr() {
            this.addrModal = false;
            this.addrErrors = {};
            this.addrGeoReady = false;
            if (this.addrMap) { this.addrMap.remove(); this.addrMap = null; }
        },

        // --- Payment functions ---
        fetchPayments() {
            if (this.loaded.payments) return;
            this.payLoading = true;
            fetch('{{ route("payment-methods.index") }}', {
                headers: { 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.payCards = d.methods;
                    this.loaded.payments = true;
                }
            })
            .catch(() => {})
            .finally(() => { this.payLoading = false; });
        },
        openPayModal(i) {
            this.payEditIndex = i;
            this.payErrors = {};
            if (i === -1) {
                this.payForm = { brand: 'VISA', number: '', expiry: '', cvv: '', is_default: false };
            } else {
                const c = this.payCards[i];
                this.payForm = { brand: c.brand, number: '', expiry: c.expiry, cvv: '', is_default: false };
            }
            this.payModal = true;
        },
        savePay() {
            if (!this.payForm.number || !this.payForm.expiry) { this.payErrors._ = '{{ __("account.pay_fields_required") }}'; return; }
            this.paySaving = true;
            this.payErrors = {};
            const isNew = this.payEditIndex === -1;
            const url = isNew ? '{{ route("payment-methods.store") }}' : '{{ route("payment-methods.update", ["id" => "__ID__"]) }}'.replace('__ID__', this.payCards[this.payEditIndex].id);
            const method = isNew ? 'POST' : 'PUT';
            fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({
                    brand: this.payForm.brand,
                    number: this.payForm.number,
                    expiry: this.payForm.expiry,
                    is_default: this.payForm.is_default ? 1 : 0,
                }),
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.loaded.payments = false;
                    this.cancelPay();
                    this.fetchPayments();
                } else {
                    this.payErrors._ = d.message || '{{ __("account.pay_save_failed") }}';
                }
            })
            .catch(() => { this.payErrors._ = '{{ __("account.pay_save_failed") }}'; })
            .finally(() => { this.paySaving = false; });
        },
        confirmRemovePay(i) {
            this.payDeleteIndex = i;
            this.payDeleteModal = true;
        },
        confirmDeletePay() {
            const card = this.payCards[this.payDeleteIndex];
            if (!card) { this.payDeleteModal = false; return; }
            fetch('{{ route("payment-methods.destroy", ["id" => "__ID__"]) }}'.replace('__ID__', card.id), {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.loaded.payments = false;
                    this.payDeleteModal = false;
                    this.fetchPayments();
                }
            })
            .catch(() => { this.payDeleteModal = false; });
        },
        setDefaultPay(i) {
            const card = this.payCards[i];
            if (!card || card.is_default) return;
            fetch('{{ route("payment-methods.update", ["id" => "__ID__"]) }}'.replace('__ID__', card.id), {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ is_default: 1 }),
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    this.loaded.payments = false;
                    this.fetchPayments();
                }
            })
            .catch(() => {});
        },
        cancelPay() {
            this.payModal = false;
            this.payErrors = {};
        },

        // --- Settings functions ---
        confirmToggle(type) {
            const newVal = type === 'email' ? this.emailNotifications : this.smsNotifications;
            if (newVal) {
                // turning on — save immediately, no dialog
                fetch('{{ route("profile.update") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ [type === 'email' ? 'email_notifications' : 'sms_notifications']: 1 }),
                }).catch(() => {});
            } else {
                // turning off — show confirmation dialog
                this.settingsToggleType = type;
                this.settingsToggleNewValue = false;
                this.settingsToggleModal = true;
            }
        },
        cancelSettingsToggle() {
            // revert x-model to previous value
            if (this.settingsToggleType === 'email') this.emailNotifications = !this.settingsToggleNewValue;
            else this.smsNotifications = !this.settingsToggleNewValue;
            this.settingsToggleModal = false;
        },
        confirmSettingsToggle() {
            const type = this.settingsToggleType;
            const val = type === 'email' ? this.emailNotifications : this.smsNotifications;
            fetch('{{ route("profile.update") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({
                    [type === 'email' ? 'email_notifications' : 'sms_notifications']: val ? 1 : 0,
                }),
            }).catch(() => {}).finally(() => { this.settingsToggleModal = false; });
        },
        openDeleteAccountModal() {
            this.deleteAccountPassword = '';
            this.deleteAccountError = '';
            this.deleteAccountModal = true;
        },
        confirmDeleteAccount() {
            if (!this.deleteAccountPassword) { this.deleteAccountError = '{{ __("account.settings_delete_password_required") }}'; return; }
            this.deleteAccountSaving = true;
            this.deleteAccountError = '';
            fetch('{{ route("profile.delete") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ password: this.deleteAccountPassword }),
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    window.location.href = '{{ locale_url("") }}';
                } else {
                    this.deleteAccountError = d.message || '{{ __("account.settings_delete_failed") }}';
                }
            })
            .catch(() => { this.deleteAccountError = '{{ __("account.settings_delete_failed") }}'; })
            .finally(() => { this.deleteAccountSaving = false; });
        },

        // --- Email change with 2FA ---
        cancelEmailChange() {
            this.user.email = this.originalEmail;
            this.emailChangeModal = false;
        },
        confirmEmailChangeDisable2fa() {
            this.emailChangeModal = false;
            const u = this.user;
            this.loading = true;
            fetch('{{ route("profile.update") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ name: u.name, email: u.email, gender: u.gender, age: u.age, disable_2fa: true })
            })
            .then(r => r.json().then(d => ({ ok: r.ok, d })))
            .then(({ ok, d }) => {
                this.loading = false;
                if (ok && d.success) {
                    this.sec.twoFactorEnabled = false;
                    this.originalEmail = u.email;
                    this.calcProfilePct();
                    localStorage.setItem('_profDismissed', Date.now() + 86400000);
                    window.dispatchEvent(new CustomEvent('profile-updated'));
                    this.showSuccessModal = true;
                } else {
                    this.toastMsg = (d.errors && Object.values(d.errors)[0]?.[0]) || d.message || '{{ __("account.err_save_failed") }}';
                    setTimeout(() => { this.toastMsg = ''; }, 3000);
                }
            })
            .catch(() => {
                this.loading = false;
                this.toastMsg = '{{ __("account.err_network") }}';
                setTimeout(() => { this.toastMsg = ''; }, 3000);
            });
        },
        confirmEmailChangeVerify() {
            this.emailChangeModal = false;
            this.sendEmailVerifyOtp();
        },
        sendEmailVerifyOtp() {
            this.emailVerifyModal = { open: true, loading: true, otp: '', error: '' };
            fetch('{{ route("auth.verify-email.send") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ email: this.emailChangeNewEmail })
            })
            .then(r => r.json())
            .then(d => {
                this.emailVerifyModal.loading = false;
                if (!d.success) {
                    this.emailVerifyModal.error = d.message || '{{ __("account.err_save_failed") }}';
                }
            })
            .catch(() => {
                this.emailVerifyModal.loading = false;
                this.emailVerifyModal.error = '{{ __("account.err_network") }}';
            });
        },
        confirmEmailVerify() {
            const otp = this.emailVerifyModal.otp;
            if (!otp) return;
            this.emailVerifyModal.loading = true;
            this.emailVerifyModal.error = '';
            fetch('{{ route("auth.verify-email.confirm") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ otp })
            })
            .then(r => r.json().then(d => ({ ok: r.ok, d })))
            .then(({ ok, d }) => {
                this.emailVerifyModal.loading = false;
                if (ok && d.success) {
                    this.emailVerifyModal.open = false;
                    this.originalEmail = this.emailChangeNewEmail;
                    this.user.email = this.emailChangeNewEmail;
                    this.user.email_verified_at = new Date().toISOString();
                    this.calcProfilePct();
                    localStorage.setItem('_profDismissed', Date.now() + 86400000);
                    window.dispatchEvent(new CustomEvent('profile-updated'));
                    this.showSuccessModal = true;
                } else {
                    this.emailVerifyModal.error = d.message || '{{ __("account.email_verify_wrong_otp") }}';
                }
            })
            .catch(() => {
                this.emailVerifyModal.loading = false;
                this.emailVerifyModal.error = '{{ __("account.err_network") }}';
            });
        },
        cancelEmailVerify() {
            this.emailVerifyModal = { open: false, loading: false, otp: '', error: '' };
            this.user.email = this.originalEmail;
        },

        // --- Verify existing email from profile ---
        verifyEmailNow() {
            this.emailChangeNewEmail = this.user.email;
            this.sendEmailVerifyOtp();
        },

        // --- Phone verification from profile ---
        openPhoneVerify() {
            this.phoneVerify = { open: true, stage: 'confirm', otp: '', busy: false, error: '', info: '', masked: '', cooldown: 0, blocked: false, timer: null };
        },
        closePhoneVerify() {
            if (this.phoneVerify.timer) clearInterval(this.phoneVerify.timer);
            this.phoneVerify.open = false;
        },
        startPhoneCooldown(seconds) {
            if (this.phoneVerify.timer) clearInterval(this.phoneVerify.timer);
            this.phoneVerify.cooldown = Math.max(1, Math.floor(seconds));
            this.phoneVerify.timer = setInterval(() => {
                this.phoneVerify.cooldown--;
                if (this.phoneVerify.cooldown <= 0) {
                    clearInterval(this.phoneVerify.timer);
                    this.phoneVerify.timer = null;
                    this.phoneVerify.blocked = false;
                }
            }, 1000);
        },
        sendPhoneOtp() {
            if (this.phoneVerify.busy || this.phoneVerify.blocked) return;
            this.phoneVerify.busy = true;
            this.phoneVerify.error = '';
            this.phoneVerify.info = '';
            fetch('{{ route("auth.verify-phone.send") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({}),
            })
            .then(r => r.json().then(d => ({ ok: r.ok, d })))
            .then(({ ok, d }) => {
                if (ok && d.success) {
                    this.phoneVerify.masked = d.phone || this.user.phone;
                    this.phoneVerify.stage = 'otp';
                    if (d.dev_otp) this.phoneVerify.info = '{{ __("checkout.phone_dev_hint") }}' + ' ' + d.dev_otp;
                    this.startPhoneCooldown(d.resend_after || 120);
                } else {
                    this.phoneVerify.error = d.message || '{{ __("checkout.phone_verify_failed") }}';
                    if (d.blocked_for) {
                        this.phoneVerify.blocked = true;
                        this.startPhoneCooldown(d.blocked_for);
                    } else if (d.resend_after) {
                        this.startPhoneCooldown(d.resend_after);
                    }
                }
            })
            .catch(() => { this.phoneVerify.error = '{{ __("account.err_network") }}'; })
            .finally(() => { this.phoneVerify.busy = false; });
        },
        confirmPhoneOtp() {
            if (this.phoneVerify.busy || !this.phoneVerify.otp) return;
            this.phoneVerify.busy = true;
            this.phoneVerify.error = '';
            fetch('{{ route("auth.verify-phone.confirm") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ otp: this.phoneVerify.otp }),
            })
            .then(r => r.json().then(d => ({ ok: r.ok, d })))
            .then(({ ok, d }) => {
                if (ok && d.success) {
                    this.user.phone_verified_at = new Date().toISOString();
                    this.phoneVerify.stage = 'done';
                    setTimeout(() => { this.closePhoneVerify(); }, 900);
                } else {
                    this.phoneVerify.error = d.message || '{{ __("checkout.phone_verify_wrong_otp") }}';
                }
            })
            .catch(() => { this.phoneVerify.error = '{{ __("account.err_network") }}'; })
            .finally(() => { this.phoneVerify.busy = false; });
        },

        // --- Order functions ---
        toggleOrder(i) {
            this.orders[i].open = !this.orders[i].open;
        }
    };
}
</script>
@endsection