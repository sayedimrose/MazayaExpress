@extends('layouts.app')

@php $hideHeader = true; $hideTopbar = true; $whiteHeader = true; @endphp

@section('title', __("auth.forgot_title") . ' — Hyper Mazaya')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-br from-[#F5F5F4] via-white to-[#D4EDDA]/30">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg p-8 shadow-md border border-[#E8E6E1]" x-data="forgotFlow()">
            <div class="text-center mb-8">
                <a href="{{ locale_url('') }}">
                    <img src="/images/Horizontal-Logo-Dark.png" alt="Hyper Mazaya" class="h-10 mx-auto mb-4">
                </a>
                <h1 class="text-xl font-bold text-[#1B4332]" x-text="sent ? '{{ __("auth.forgot_sent_title") }}' : '{{ __("auth.forgot_title") }}'"></h1>
                <p class="text-sm text-[#6B7280] mt-1" x-text="sent ? '{{ __("auth.forgot_sent_subtitle") }}' : '{{ __("auth.forgot_subtitle") }}'"></p>
            </div>

            <div x-show="!sent" x-cloak>
                <form @submit.prevent="doForgot()">
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.email") }}</label>
                            <input type="email" x-model="email" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]" placeholder="{{ __("auth.email_placeholder") }}">
                        </div>
                        <p x-show="error" class="text-xs text-red-500" x-text="error"></p>
                        <p x-show="success" class="text-xs text-green-600" x-text="success"></p>
                        <button type="submit" :disabled="loading" class="w-full py-3 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50">
                            <span x-show="!loading">{{ __("auth.forgot_btn") }}</span>
                            <span x-show="loading">{{ __("auth.sending") }}</span>
                        </button>
                    </div>
                </form>
            </div>

            <div x-show="sent" x-cloak>
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 mx-auto bg-[#D4EDDA] rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="text-lg font-bold text-[#1B4332]">{{ __("auth.forgot_sent_title") }}</h2>
                    <p class="text-xs text-[#6B7280]">{{ __("auth.forgot_sent_msg") }}</p>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-[#6B7280]">
                {{ __("auth.remember_password") }} <a href="{{ route('login') }}" class="text-[#1B4332] font-semibold hover:underline">{{ __("auth.sign_in") }}</a>
            </p>
        </div>
    </div>
</div>

<script>
function forgotFlow() {
    return {
        email: '',
        loading: false,
        error: '',
        success: '',
        sent: false,
        doForgot() {
            this.error = '';
            this.success = '';
            if (!this.email.trim()) { this.error = '{{ __("auth.err_email_required") }}'; return; }
            this.loading = true;
            fetch('{{ route("password.email") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ email: this.email })
            })
            .then(r => r.json())
            .then(data => {
                this.loading = false;
                if (data.success) {
                    this.sent = true;
                } else {
                    this.error = data.message || '{{ __("auth.err_sending_email") }}';
                }
            })
            .catch(() => {
                this.loading = false;
                this.error = '{{ __("auth.err_network") }}';
            });
        }
    };
}
</script>
@endsection
