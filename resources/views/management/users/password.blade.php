@extends('management.layouts.app')

@section('title', 'Reset Password')
@section('page_title', 'Reset Password')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Reset password</h1>
                <p class="mt-1 text-sm text-gray-500">Set a new password for staff user <span class="font-medium text-gray-700">{{ $user->name }}</span> ({{ $user->email }}).</p>
            </div>
            <a href="{{ route('management.users', ['tab' => $type]) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Back to users</a>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="text-base font-semibold text-gray-800">New password</h2>
                <p class="mt-0.5 text-sm text-gray-500">The user will be asked to sign in with this new password. A high-severity security event is recorded.</p>
            </div>

            <form method="POST" action="{{ route('management.users.password.reset', ['type' => $type, 'id' => $user->id]) }}" class="space-y-5 p-6">
                @csrf

                <div>
                    <label for="password" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">New password *</label>
                    <input type="password" id="password" name="password" required minlength="8" autofocus
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    <p class="mt-1 text-xs text-gray-400">Minimum 8 characters.</p>
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Confirm new password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                </div>

                <div class="flex flex-col-reverse items-center justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                    <a href="{{ route('management.users', ['tab' => $type]) }}" class="w-full rounded-lg px-4 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-700 sm:w-auto">Cancel</a>
                    <button type="submit" class="w-full rounded-lg bg-brand-700 px-5 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800 sm:w-auto">
                        Reset password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
