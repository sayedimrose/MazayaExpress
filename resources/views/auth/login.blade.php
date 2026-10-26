@extends('layouts.app')

@php $hideHeader = true; $hideTopbar = true; $whiteHeader = true; @endphp

@section('title', __("auth.login_title") . ' — Hyper Mazaya')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-br from-[#F5F5F4] via-white to-[#D4EDDA]/30">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg p-8 shadow-md border border-[#E8E6E1]" x-data="loginFlow()">
            <div class="text-center mb-8">
                <a href="{{ locale_url('') }}">
                    <img src="/images/Horizontal-Logo-Dark.png" alt="Hyper Mazaya" class="h-10 mx-auto mb-4">
                </a>
                <h1 class="text-xl font-bold text-[#1B4332]" x-text="step === 2 ? '{{ __("auth.verify_title") }}' : '{{ __("auth.login_title") }}'"></h1>
                <p class="text-sm text-[#6B7280] mt-1" x-text="step === 2 ? '{{ __("auth.verify_subtitle") }}' : '{{ __("auth.login_subtitle") }}'"></p>
            </div>

            {{-- Step 1: Credentials --}}
            <div x-show="step === 1" x-cloak>
                <form @submit.prevent="doLogin()">
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.email_or_phone") }}</label>
                            <input type="text" x-model="credential" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]" placeholder="5xxxxxxxxx OR someone@example.com">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.password") }}</label>
                            <input type="password" x-model="password" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                        </div>
                        <div class="text-right">
                            <a href="{{ route('password.request') }}" class="text-xs text-[#1B4332] font-semibold hover:underline">{{ __("auth.forgot_password") }}</a>
                        </div>
                        <p x-show="error" class="text-xs text-red-500" x-text="error"></p>
                        <button type="submit" :disabled="loading" class="w-full py-3 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50">
                            <span x-show="!loading">{{ __("auth.login_btn") }}</span>
                            <span x-show="loading">{{ __("auth.logging_in") }}</span>
                        </button>
                    </div>
                    <p class="mt-6 text-center text-xs text-[#6B7280]">{{ __("auth.no_account") }} <a href="{{ locale_url('register') }}" class="text-[#1B4332] font-semibold hover:underline">{{ __("auth.sign_up") }}</a></p>
                </form>
            </div>

            {{-- Step 2: 2FA OTP --}}
            <div x-show="step === 2" x-cloak>
                <form @submit.prevent="doVerify()">
                    <div class="space-y-4">
                        <p x-show="otpSentTo" class="text-xs text-[#6B7280] text-center leading-relaxed">{{ __("auth.otp_sent") }} <span class="font-semibold text-[#1B4332]" x-text="otpSentTo"></span></p>
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.otp_code") }}</label>
                            <input type="text" x-model="otp" maxlength="6" inputmode="numeric" autocomplete="one-time-code" class="w-full text-center text-lg font-mono font-bold tracking-[8px] border-2 border-[#E8E6E1] rounded-lg px-4 py-3 text-[#1A1A1A] outline-none focus:border-[#1B4332] transition" placeholder="{{ __("auth.otp_placeholder") }}">
                        </div>
                        <p x-show="error" class="text-xs text-red-500" x-text="error"></p>
                        <p x-show="notice && !error" class="text-xs text-[#1B4332]" x-text="notice"></p>
                        <button type="submit" :disabled="loading" class="w-full py-3 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50">
                            <span x-show="!loading">{{ __("auth.verify_btn") }}</span>
                            <span x-show="loading">{{ __("auth.verifying") }}</span>
                        </button>
                        <div class="flex items-center justify-between text-xs">
                            <button type="button" @click="backToLogin()" class="text-[#6B7280] hover:text-[#1A1A1A] transition">{{ __("auth.back_to_login") }}</button>
                            <button type="button" @click="resendOtp()" :disabled="resending" class="text-[#1B4332] font-semibold hover:underline disabled:opacity-50">
                                <span x-show="!resending">{{ __("auth.resend_code") }}</span>
                                <span x-show="resending">{{ __("auth.resending") }}</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Step 3: Success --}}
            <div x-show="step === 3" x-cloak>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 mx-auto bg-[#D4EDDA] rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="text-lg font-bold text-[#1B4332]">{{ __("auth.login_success") }}</h2>
                    <p class="text-xs text-[#6B7280]">{{ __("auth.redirecting") }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loginFlow() {
    return {
        step: 1,
        credential: '',
        password: '',
        otp: '',
        otpSentTo: '',
        loading: false,
        resending: false,
        error: '',
        notice: '',
        doLogin() {
            this.error = '';
            this.notice = '';
            if (!this.credential.trim()) { this.error = '{{ __("auth.err_email_required") }}'; return; }
            if (!this.password) { this.error = '{{ __("auth.err_password_required") }}'; return; }
            this.loading = true;

            fetch('{{ route("login.post") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    credential: this.credential,
                    password: this.password,
                })
            })
            .then(r => r.json())
            .then(data => {
                this.loading = false;
                if (data.success && data.two_factor_required) {
                    this.otp = '';
                    this.otpSentTo = data.sent_to || '';
                    this.step = 2;
                } else if (data.success) {
                    this.step = 3;
                    sessionStorage.setItem('_loggedIn', '1');
                    setTimeout(() => { window.location.href = data.redirect || '{{ locale_url("") }}'; }, 1000);
                } else {
                    this.error = data.message || '{{ __("auth.err_invalid_credentials") }}';
                }
            })
            .catch(err => {
                this.loading = false;
                this.error = '{{ __("auth.err_network") }}';
            });
        },
        doVerify() {
            this.error = '';
            this.notice = '';
            if (!this.otp.trim()) { this.error = '{{ __("auth.err_otp_required") }}'; return; }
            this.loading = true;

            fetch('{{ route("login.2fa") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ otp: this.otp })
            })
            .then(r => r.json())
            .then(data => {
                this.loading = false;
                if (data.success) {
                    this.step = 3;
                    sessionStorage.setItem('_loggedIn', '1');
                    setTimeout(() => { window.location.href = data.redirect || '{{ locale_url("") }}'; }, 1000);
                } else {
                    this.error = data.message || '{{ __("auth.err_invalid_otp") }}';
                    this.otp = '';
                }
            })
            .catch(err => {
                this.loading = false;
                this.error = '{{ __("auth.err_network") }}';
            });
        },
        resendOtp() {
            this.resending = true;
            fetch('{{ route("login.2fa.resend") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({})
            })
            .then(r => r.json())
            .then(data => {
                this.resending = false;
                if (data.success) {
                    this.error = '';
                    this.notice = data.message || '{{ __("auth.2fa_otp_sent") }}';
                } else {
                    this.notice = '';
                    this.error = data.message || '{{ __("auth.err_network") }}';
                }
            })
            .catch(err => {
                this.resending = false;
                this.notice = '';
                this.error = '{{ __("auth.err_network") }}';
            });
        },
        backToLogin() {
            this.step = 1;
            this.otp = '';
            this.error = '';
            this.notice = '';
        }
    };
}
</script>
@endsection
