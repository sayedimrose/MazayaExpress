@extends('layouts.app')

@php $hideHeader = true; $hideTopbar = true; $whiteHeader = true; @endphp

@section('title', __("auth.register_title") . ' — Hyper Mazaya')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-br from-[#F5F5F4] via-white to-[#D4EDDA]/30">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg p-8 shadow-md border border-[#E8E6E1]" x-data="registerFlow()">
            <div class="text-center mb-8">
                <a href="{{ locale_url('') }}">
                    <img src="/images/Horizontal-Logo-Dark.png" alt="Hyper Mazaya" class="h-10 mx-auto mb-4">
                </a>
                <h1 class="text-xl font-bold text-[#1B4332]" x-text="step === 1 ? '{{ __("auth.register_title") }}' : step === 2 ? '{{ __("auth.profile_title") }}' : '{{ __("auth.verify_title") }}'"></h1>
                <p class="text-sm text-[#6B7280] mt-1" x-text="step === 1 ? '{{ __("auth.register_subtitle") }}' : step === 2 ? '{{ __("auth.profile_subtitle") }}' : '{{ __("auth.verify_subtitle") }}'"></p>
            </div>

            {{-- Step 1: Account Details --}}
            <div x-show="step === 1" x-cloak>
                <form @submit.prevent="goToProfile()">
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.phone") }}</label>
                            <div class="flex border-2 border-[#E8E6E1] rounded-lg overflow-hidden focus-within:border-[#1B4332] transition">
                                <span class="flex items-center px-3 text-sm text-[#1B4332] font-semibold bg-[#F5F5F4] border-r-2 border-[#E8E6E1] select-none">+966</span>
                                <input type="tel" x-model="form.phone" @input="form.phone = form.phone.replace(/[^0-9]/g, '')" class="w-full px-4 py-2.5 text-sm text-[#1A1A1A] outline-none placeholder-[#9CA3AF]" placeholder="5xxxxxxxx">
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.password") }}</label>
                            <input type="password" x-model="form.password" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.confirm_password") }}</label>
                            <input type="password" x-model="form.confirmPassword" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                        </div>
                        <p x-show="error" class="text-xs text-red-500" x-text="error"></p>
                        <button type="submit" class="w-full py-3 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition">{{ __("auth.continue") }}</button>
                    </div>
                    <p class="mt-6 text-center text-xs text-[#6B7280]">{{ __("auth.has_account") }} <a href="{{ locale_url('login') }}" class="text-[#1B4332] font-semibold hover:underline">{{ __("auth.login_btn") }}</a></p>
                </form>
            </div>

            {{-- Step 2: Profile Details --}}
            <div x-show="step === 2" x-cloak>
                <form @submit.prevent="createAccount()">
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.full_name") }}</label>
                            <input type="text" x-model="profile.name" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.email") }}</label>
                            <input type="email" x-model="profile.email" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.age") }}</label>
                            <input type="number" x-model="profile.age" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.gender") }}</label>
                            <select x-model="profile.gender" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition bg-white">
                                <option value="">{{ __("auth.select_gender") }}</option>
                                <option value="male">{{ __("auth.male") }}</option>
                                <option value="female">{{ __("auth.female") }}</option>
                            </select>
                        </div>
                        <p x-show="apiError" class="text-xs text-red-500" x-text="apiError"></p>
                        <div class="flex items-center gap-3">
                            <button type="submit" :disabled="loading" class="flex-1 py-3 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50">
                                <span x-show="!loading">{{ __("auth.create_account") }}</span>
                                <span x-show="loading">{{ __("auth.creating") }}</span>
                            </button>
                            <button type="button" @click="skipProfile()" class="py-3 px-6 text-sm font-medium text-[#6B7280] border border-[#E8E6E1] rounded-lg hover:bg-[#F5F5F4] transition">{{ __("auth.skip") }}</button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Step 3: Success / Verification --}}
            <div x-show="step === 3" x-cloak>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 mx-auto bg-[#D4EDDA] rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="text-lg font-bold text-[#1B4332]">{{ __("auth.verify_title") }}</h2>
                    <p class="text-sm text-[#6B7280]">{{ __("auth.register_success") }}</p>
                    <p class="text-xs text-[#6B7280]">{{ __("auth.redirecting") }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function registerFlow() {
    return {
        step: 1,
        form: { phone: '', password: '', confirmPassword: '' },
        profile: { name: '', email: '', age: '', gender: '' },
        loading: false,
        error: '',
        apiError: '',
        goToProfile() {
            this.error = '';
            if (!this.form.phone.trim()) { this.error = '{{ __("auth.err_phone_required") }}'; return; }
            if (this.form.phone.length < 9) { this.error = '{{ __("auth.err_phone_invalid") }}'; return; }
            if (this.form.password.length < 6) { this.error = '{{ __("auth.err_password_min") }}'; return; }
            if (this.form.password !== this.form.confirmPassword) { this.error = '{{ __("auth.err_password_mismatch") }}'; return; }
            this.step = 2;
        },
        skipProfile() {
            this.createAccount();
        },
        createAccount() {
            this.apiError = '';
            this.loading = true;

            fetch('{{ route("register.post") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    name: this.profile.name || null,
                    email: this.profile.email || null,
                    phone: '+966' + this.form.phone.replace(/^0+/, ''),
                    password: this.form.password,
                    password_confirmation: this.form.password,
                })
            })
            .then(r => r.json())
            .then(data => {
                this.loading = false;
                if (data.success) {
                    this.step = 3;
                    sessionStorage.setItem('_loggedIn', '1');
                    setTimeout(() => { window.location.href = data.redirect || '{{ locale_url("") }}'; }, 1500);
                } else {
                    this.apiError = data.message || Object.values(data.errors || {}).flat().join(', ');
                }
            })
            .catch(err => {
                this.loading = false;
                this.apiError = '{{ __("auth.err_network") }}';
            });
        }
    };
}
</script>
@endsection
