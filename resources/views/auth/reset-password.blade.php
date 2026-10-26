@extends('layouts.app')

@php $hideHeader = true; $hideTopbar = true; $whiteHeader = true; @endphp

@section('title', $valid ? __("auth.reset_title") . ' — Hyper Mazaya' : __("auth.reset_title") . ' — Hyper Mazaya')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-br from-[#F5F5F4] via-white to-[#D4EDDA]/30">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg p-8 shadow-md border border-[#E8E6E1]" x-data="resetFlow()">

            @if (!$valid)
                <div class="text-center space-y-4">
                    <div class="w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <h1 class="text-xl font-bold text-[#1B4332]">{{ __("auth.reset_invalid_title") }}</h1>
                    <p class="text-sm text-[#6B7280]">{{ $error ?? __("auth.err_invalid_token") }}</p>
                    <a href="{{ route('password.request') }}" class="inline-block mt-2 py-3 px-6 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition">{{ __("auth.reset_request_new") }}</a>
                </div>
            @else
                <div class="text-center mb-8">
                    <a href="{{ locale_url('') }}">
                        <img src="/images/Horizontal-Logo-Dark.png" alt="Hyper Mazaya" class="h-10 mx-auto mb-4">
                    </a>
                    <h1 class="text-xl font-bold text-[#1B4332]">{{ __("auth.reset_title") }}</h1>
                    <p class="text-sm text-[#6B7280] mt-1">{{ __("auth.reset_subtitle") }}</p>
                </div>

                <div x-show="!done" x-cloak>
                    <form @submit.prevent="doReset()">
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.email") }}</label>
                                <input type="email" x-model="email" readonly class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 text-sm text-[#6B7280] bg-gray-50 outline-none cursor-not-allowed">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.new_password") }}</label>
                                <input type="password" x-model="password" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">{{ __("auth.confirm_new_password") }}</label>
                                <input type="password" x-model="password_confirmation" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-[#1B4332] block mb-1.5">OTP Code <span class="text-[#9CA3AF] font-normal">(optional — check your email)</span></label>
                                <input type="text" x-model="otp" maxlength="6" class="w-full border-2 border-[#E8E6E1] rounded-lg px-4 py-2.5 text-sm text-[#1A1A1A] outline-none focus:border-[#1B4332] transition placeholder-[#9CA3AF]" placeholder="000000">
                            </div>
                            <p x-show="error" class="text-xs text-red-500" x-text="error"></p>
                            <button type="submit" :disabled="loading" class="w-full py-3 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-50">
                                <span x-show="!loading">{{ __("auth.reset_btn") }}</span>
                                <span x-show="loading">{{ __("auth.resetting") }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                <div x-show="done" x-cloak>
                    <div class="text-center space-y-4">
                        <div class="w-16 h-16 mx-auto bg-[#D4EDDA] rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-[#1B4332]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h2 class="text-lg font-bold text-[#1B4332]">{{ __("auth.reset_done_title") }}</h2>
                        <p class="text-xs text-[#6B7280]">{{ __("auth.reset_done_msg") }}</p>
                        <a href="{{ route('login') }}" class="inline-block mt-2 py-3 px-6 bg-[#1B4332] text-white text-sm font-semibold rounded-lg hover:bg-[#143A2A] transition">{{ __("auth.sign_in") }}</a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

@if ($valid)
<script>
function resetFlow() {
    return {
        email: '{{ $email }}',
        password: '',
        password_confirmation: '',
        otp: '',
        loading: false,
        error: '',
        done: false,
        doReset() {
            this.error = '';
            if (!this.password) { this.error = '{{ __("auth.err_password_required") }}'; return; }
            if (this.password.length < 6) { this.error = '{{ __("auth.err_password_min") }}'; return; }
            if (this.password !== this.password_confirmation) { this.error = '{{ __("auth.err_password_mismatch") }}'; return; }
            this.loading = true;
            fetch('{{ route("password.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    token: '{{ $token }}',
                    email: this.email,
                    password: this.password,
                    password_confirmation: this.password_confirmation,
                    otp: this.otp,
                })
            })
            .then(r => r.json())
            .then(data => {
                this.loading = false;
                if (data.success) {
                    this.done = true;
                } else {
                    this.error = data.message || '{{ __("auth.err_reset_failed") }}';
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
@endif
@endsection
