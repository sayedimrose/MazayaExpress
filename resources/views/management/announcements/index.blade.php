@extends('management.layouts.app')

@section('title', 'Announcements')
@section('page_title', 'Announcements (Popups)')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Announcements &amp; Promotions</h1>
                <p class="mt-1 text-sm text-gray-500">Create launch popups (National Day, Summer Sales, events) shown in the mobile app on open.</p>
            </div>
            <a href="{{ route('management.announcements.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                New Announcement
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        {{-- Status chips --}}
        <div class="mb-4 flex flex-wrap gap-2">
            <a href="{{ route('management.announcements') }}"
               class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 shadow-sm transition {{ $status === '' ? 'border-brand-700 bg-brand-700 text-white' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                <span class="text-xs font-semibold uppercase tracking-wider opacity-80">All</span>
                <span class="text-sm font-bold">{{ $total }}</span>
            </a>
            @foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $code => $label)
                <a href="{{ route('management.announcements', array_merge(request()->except(['status', 'page']), ['status' => $code])) }}"
                   class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 shadow-sm transition {{ $status === $code ? 'border-brand-700 bg-brand-700 text-white' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                    <span class="text-xs font-semibold uppercase tracking-wider opacity-80">{{ $label }}</span>
                    <span class="text-sm font-bold">{{ $statusCounts[$code] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            @if ($announcements->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                                <th class="px-4 py-3">Announcement</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Image</th>
                                <th class="px-4 py-3">Display</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Schedule</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($announcements as $a)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <span class="font-semibold text-brand-700">#{{ $a->id }}</span>
                                        <p class="font-medium text-gray-800">{{ $a->title_en }}</p>
                                        @if($a->title_ar)
                                            <p class="text-xs text-gray-400" dir="rtl">{{ $a->title_ar }}</p>
                                        @endif
                                        @if($a->action_url)
                                            <p class="max-w-[220px] truncate text-xs text-blue-500">{{ $a->action_url }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $a->type === 'ad' ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ $a->type === 'ad' ? 'Ad' : 'Post' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($a->image)
                                            <img src="{{ url('announcements/' . $a->image) }}" class="h-10 w-14 rounded-md object-cover ring-1 ring-gray-200" alt="">
                                        @else
                                            <span class="text-gray-300">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $a->display_mode === 'every_time' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">
                                            {{ $a->display_mode === 'every_time' ? 'Every time' : 'Once' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $a->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                            {{ ucfirst($a->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-500">
                                        @if($a->starts_at || $a->ends_at)
                                            <p>{{ $a->starts_at?->format('M d, Y') ?? 'now' }} → {{ $a->ends_at?->format('M d, Y') ?? '∞' }}</p>
                                        @else
                                            <span class="text-gray-300">Always</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('management.announcements.edit', $a->id) }}"
                                               class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-brand-700 transition hover:bg-brand-50 hover:text-brand-800">Edit</a>
                                            <form method="POST" action="{{ route('management.announcements.toggle', $a->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium {{ $a->status === 'active' ? 'text-orange-600 hover:bg-orange-50' : 'text-green-600 hover:bg-green-50' }} transition">
                                                    {{ $a->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('management.announcements.destroy', $a->id) }}" class="inline"
                                                  onsubmit="return confirm('Delete this announcement? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
                    <div class="text-xs text-gray-400">{{ $announcements->total() }} announcement(s)</div>
                    {{ $announcements->links() }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-600">No announcements yet</p>
                    <p class="mt-1 text-xs text-gray-400">Create your first launch popup to promote an event or product.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
