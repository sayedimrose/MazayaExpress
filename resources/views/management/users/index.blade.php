@extends('management.layouts.app')

@section('title', 'Manage Users')
@section('page_title', 'Manage Users')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manage Users</h1>
                <p class="mt-1 text-sm text-gray-500">Manage management staff accounts: create, edit, reset passwords, activate/deactivate, delete.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('management.users.create', ['type' => $tab]) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Add staff user
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        {{-- Tabs --}}
        <div class="mb-4 flex flex-wrap items-center gap-1 border-b border-gray-200">
            <a href="{{ route('management.users', ['tab' => 'management']) }}"
               class="rounded-t-lg border-b-2 border-brand-700 bg-white px-4 py-2 text-sm font-medium text-brand-700">
                Management staff
                <span class="ml-1 rounded-full bg-gray-100 px-1.5 py-0.5 text-[10px] font-semibold text-gray-500">{{ $managementCount }}</span>
            </a>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('management.users') }}" class="mb-4 flex flex-wrap items-end gap-2 rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="min-w-[220px] flex-1">
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Search</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Name, username, email, phone…"
                       class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div class="flex items-center gap-2 pb-0.5">
                <button type="submit" class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800">Search</button>
                <a href="{{ route('management.users', ['tab' => $tab]) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            @if ($users->total() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                        <tr class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Contact</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Joined</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                        @foreach ($users as $user)
                            @php
                                $isSelf = $user->id === $currentUserId;
                                $isLastAdmin = $user->is_active && $user->isAdministrator() && $activeAdminCount <= 1;
                                $badge = match ($user->role) {
                                    \App\Models\Management\ManagementUser::ROLE_ADMINISTRATOR => 'bg-brand-700 text-white',
                                    \App\Models\Management\ManagementUser::ROLE_MANAGER => 'bg-blue-100 text-blue-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                {{ $user->name }}
                                                @if ($isSelf) <span class="ml-1 rounded bg-brand-50 px-1.5 py-0.5 text-[10px] font-semibold text-brand-700">You</span> @endif
                                            </p>
                                            <p class="text-xs text-gray-400">{{ $user->username }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $user->roleLabel() }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="max-w-[220px] truncate text-xs text-gray-600" dir="ltr">{{ $user->email }}</p>
                                    @if ($user->phone)
                                        <p class="text-xs text-gray-400" dir="ltr">{{ $user->phone }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span> Deactivated
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $user->created_at?->format('M d, Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('management.users.edit', ['type' => $tab, 'id' => $user->id]) }}"
                                           class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100 hover:text-gray-800">
                                            Edit
                                        </a>
                                        <a href="{{ route('management.users.password.show', ['type' => $tab, 'id' => $user->id]) }}"
                                           class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100 hover:text-gray-800">
                                            Reset password
                                        </a>
                                        @if (! $isSelf && ! $isLastAdmin)
                                            <form method="POST" action="{{ route('management.users.toggle', ['type' => $tab, 'id' => $user->id]) }}">
                                                @csrf
                                                <button type="submit"
                                                        title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}"
                                                        class="rounded-lg px-2.5 py-1.5 text-xs font-medium {{ $user->is_active ? 'text-amber-600 transition hover:bg-amber-50 hover:text-amber-700' : 'text-green-600 transition hover:bg-green-50 hover:text-green-700' }}">
                                                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('management.users.destroy', ['type' => $tab, 'id' => $user->id]) }}"
                                                  onsubmit="return confirm('Delete user "{{ $user->name }}" permanently? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50 hover:text-red-700">Delete</button>
                                            </form>
                                        @else
                                            @if ($isLastAdmin)
                                                <span class="px-2.5 py-1.5 text-[11px] text-gray-400" title="Last active administrator">Protected</span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
                    <div class="text-xs text-gray-400">{{ $users->total() }} user(s)</div>
                    <div class="flex items-center gap-1">
                        @if ($users->onFirstPage())
                            <span class="rounded-lg border border-gray-100 px-2.5 py-1.5 text-xs text-gray-300">Prev</span>
                        @else
                            <a href="{{ $users->previousPageUrl() }}" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs text-gray-600 transition hover:bg-gray-50">Prev</a>
                        @endif
                        <span class="px-2 text-xs text-gray-500">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
                        @if ($users->hasMorePages())
                            <a href="{{ $users->nextPageUrl() }}" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs text-gray-600 transition hover:bg-gray-50">Next</a>
                        @else
                            <span class="rounded-lg border border-gray-100 px-2.5 py-1.5 text-xs text-gray-300">Next</span>
                        @endif
                    </div>
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-600">No users found</p>
                    <p class="mt-1 text-xs text-gray-400">Try adjusting the search, or add a new user.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
