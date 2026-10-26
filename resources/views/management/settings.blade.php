@extends('management.layouts.app')

@section('title', 'Settings')
@section('page_title', 'Settings')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Settings</h1>
                <p class="mt-1 text-sm text-gray-500">Manage your account security and password.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid items-start gap-4 lg:grid-cols-[320px_1fr]">
            {{-- Summary card --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col items-center text-center">
                    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-brand-700 text-2xl font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <p class="mt-4 text-lg font-semibold text-gray-800">{{ $user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $user->roleLabel() }}</p>
                </div>

                <dl class="mt-6 space-y-4 border-t border-gray-100 pt-6 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Username</dt>
                        <dd class="font-medium text-gray-800">{{ $user->username }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Password</dt>
                        <dd class="flex items-center gap-2 font-medium text-gray-800">
                            <span class="tracking-widest">••••••••</span>
                        </dd>
                    </div>
                    @if ($user->last_login_at)
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-gray-500">Last login</dt>
                            <dd class="font-medium text-gray-800">{{ $user->last_login_at->format('M d, Y H:i') }}</dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Last IP</dt>
                        <dd class="font-medium text-gray-800" dir="ltr">{{ $user->last_login_ip ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Change password --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Change password</h2>
                    <p class="mt-0.5 text-sm text-gray-500">Choose a strong password you don't use elsewhere.</p>
                </div>

                <form method="POST" action="{{ route('management.settings.update') }}" class="space-y-5 p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Current password</label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                        >
                        @error('current_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">New password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                            >
                            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Confirm new password</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                            >
                        </div>
                    </div>

                    <div class="flex flex-col-reverse items-center justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                        <a href="{{ route('management.dashboard') }}" class="w-full rounded-lg px-4 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-700 sm:w-auto">Cancel</a>
                        <button type="submit" class="w-full rounded-lg bg-brand-700 px-5 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800 sm:w-auto">
                            Update password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
