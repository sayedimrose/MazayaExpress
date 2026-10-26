@extends('management.layouts.app')

@section('title', 'Profile')
@section('page_title', 'Profile')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Profile</h1>
                <p class="mt-1 text-sm text-gray-500">Your account details and basic information.</p>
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

                    @php
                        $badge = match ($user->role) {
                            \App\Models\Management\ManagementUser::ROLE_ADMINISTRATOR => 'bg-brand-700 text-white',
                            \App\Models\Management\ManagementUser::ROLE_MANAGER => 'bg-blue-100 text-blue-700',
                            default => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <span class="mt-2 rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">{{ $user->roleLabel() }}</span>
                </div>

                <dl class="mt-6 space-y-4 border-t border-gray-100 pt-6 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Username</dt>
                        <dd class="font-medium text-gray-800">{{ $user->username }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Email</dt>
                        <dd class="max-w-[60%] truncate text-right font-medium text-gray-800">{{ $user->email }}</dd>
                    </div>
                    @if ($user->phone)
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-gray-500">Phone</dt>
                            <dd class="font-medium text-gray-800" dir="ltr">{{ $user->phone }}</dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-gray-500">Joined</dt>
                        <dd class="font-medium text-gray-800">{{ $user->created_at?->format('M d, Y') }}</dd>
                    </div>
                    @if ($user->last_login_at)
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-gray-500">Last login</dt>
                            <dd class="font-medium text-gray-800">{{ $user->last_login_at->format('M d, Y H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Edit form --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Basic information</h2>
                    <p class="mt-0.5 text-sm text-gray-500">Update your name, contact details, and username.</p>
                </div>

                <form method="POST" action="{{ route('management.profile.update') }}" class="space-y-5 p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Full name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                        >
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="username" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Username</label>
                            <div class="relative">
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="{{ $user->username }}"
                                    disabled
                                    class="w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-100 px-3 py-2.5 pr-9 text-sm text-gray-500 outline-none"
                                >
                                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Your username cannot be changed.</p>
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Phone <span class="normal-case text-gray-400">(optional)</span></label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                dir="ltr"
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                            >
                            @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                        >
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col-reverse items-center justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                        <a href="{{ route('management.dashboard') }}" class="w-full rounded-lg px-4 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-700 sm:w-auto">Cancel</a>
                        <button type="submit" class="w-full rounded-lg bg-brand-700 px-5 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800 sm:w-auto">
                            Save changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
