@extends('management.layouts.app')

@section('title', 'Edit User')
@section('page_title', 'Edit User')

@section('content')
    @php
        $isSelf = $user->id === auth('management')->id();
    @endphp
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-gray-500">Update the management staff account.</p>
            </div>
            <a href="{{ route('management.users', ['tab' => $type]) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Back to users</a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="mb-1 font-semibold">Please fix the following errors:</p>
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="text-base font-semibold text-gray-800">Account details</h2>
                <p class="mt-0.5 text-sm text-gray-500">Fields marked * are required.</p>
            </div>

            <form method="POST" action="{{ route('management.users.update', ['type' => $type, 'id' => $user->id]) }}" class="space-y-5 p-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Full name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="username" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Username *</label>
                            <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required
                                   class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                            @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Phone <span class="normal-case text-gray-400">(optional)</span></label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" dir="ltr"
                                   class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                            @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                <div>
                    <label for="email" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="role" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Role *</label>
                    <select id="role" name="role" required
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        @foreach (\App\Models\Management\ManagementUser::ROLES as $role)
                                <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>
                                    {{ match ($role) {
                                        \App\Models\Management\ManagementUser::ROLE_ADMINISTRATOR => 'Administrator',
                                        \App\Models\Management\ManagementUser::ROLE_MANAGER => 'Manager',
                                        default => 'Staff',
                                    } }}
                                </option>
                            @endforeach
                    </select>
                    @error('role') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                @if ($type === 'management' && $user->is_active && $user->isAdministrator() && \App\Models\Management\ManagementUser::where('role', \App\Models\Management\ManagementUser::ROLE_ADMINISTRATOR)->where('is_active', true)->count() <= 1)
                    <p class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-700">This is the last active administrator. You cannot change its role to a lower level.</p>
                @endif

                <div class="flex flex-col-reverse items-center justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                    <a href="{{ route('management.users', ['tab' => $type]) }}" class="w-full rounded-lg px-4 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-700 sm:w-auto">Cancel</a>
                    <button type="submit" class="w-full rounded-lg bg-brand-700 px-5 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800 sm:w-auto">
                        Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
