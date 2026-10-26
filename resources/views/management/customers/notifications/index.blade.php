@extends('management.layouts.app')

@section('title', 'Customer Notifications')
@section('page_title', 'Customer Notifications')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Customer Notifications</h1>
                <p class="mt-1 text-sm text-gray-500">Track every notification sent to customers across all channels.</p>
            </div>
            <a href="{{ route('management.customers.notifications.export', request()->query()) }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Export CSV
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        {{-- Channel chips --}}
        <div class="mb-4 flex flex-wrap gap-2">
            <a href="{{ route('management.customers.notifications') }}"
               class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 shadow-sm transition {{ $filters['channel'] === '' ? 'border-brand-700 bg-brand-700 text-white' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                <span class="text-xs font-semibold uppercase tracking-wider opacity-80">All</span>
                <span class="text-sm font-bold">{{ $totalNotifications }}</span>
            </a>
            @foreach ($channelLabels as $code => $label)
                @php
                    $count = $channelCounts[$code] ?? 0;
                @endphp
                <a href="{{ route('management.customers.notifications', array_merge(request()->except(['channel', 'page']), ['channel' => $code])) }}"
                   class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 shadow-sm transition {{ $filters['channel'] === $code ? 'border-brand-700 bg-brand-700 text-white' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                    <span class="text-xs font-semibold uppercase tracking-wider opacity-80">{{ $label }}</span>
                    <span class="text-sm font-bold">{{ $count }}</span>
                </a>
            @endforeach
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('management.customers.notifications') }}" class="mb-4 flex flex-wrap items-end gap-2 rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
            <div class="min-w-[200px] flex-1">
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Search</label>
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Customer, email, message, type..."
                       class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Type</label>
                <select name="type" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    <option value="">All types</option>
                    @foreach ($typeLabels as $code => $label)
                        <option value="{{ $code }}" @selected($filters['type'] === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Channel</label>
                <select name="channel" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    <option value="">All channels</option>
                    @foreach ($channelLabels as $code => $label)
                        <option value="{{ $code }}" @selected($filters['channel'] === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Status</label>
                <select name="status" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    <option value="">All statuses</option>
                    @foreach ($statusLabels as $code => $label)
                        <option value="{{ $code }}" @selected($filters['status'] === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">From</label>
                <input type="date" name="from" value="{{ $filters['from'] }}" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">To</label>
                <input type="date" name="to" value="{{ $filters['to'] }}" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
            </div>
            <div class="flex items-center gap-2 pb-0.5">
                <button type="submit" class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800">Apply</button>
                <a href="{{ route('management.customers.notifications') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            @if ($notifications->total() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                        <tr class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Channel</th>
                            <th class="px-4 py-3">Message</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Sent At</th>
                            <th class="px-4 py-3">Read At</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50" data-notifications-tbody>
                        @include('management.customers.notifications-rows', ['notifications' => $notifications])
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
                    <div class="text-xs text-gray-400">{{ $notifications->total() }} notification(s)</div>
                    <div class="text-xs text-gray-400" data-load-status>{{ $notifications->hasMorePages() ? '' : ($notifications->total() ? 'All notifications loaded' : '') }}</div>
                </div>
                @if ($notifications->hasMorePages())
                    <div data-load-more data-has-more="1"></div>
                @endif
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-600">No notifications found</p>
                    <p class="mt-1 text-xs text-gray-400">Try adjusting the filters above.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sentinel = document.querySelector('[data-load-more]');
            const tbody = document.querySelector('[data-notifications-tbody]');
            if (!sentinel || !tbody) return;

            const statusEl = document.querySelector('[data-load-status]');
            let page = {{ $notifications->currentPage() }};
            let loading = false;
            let hasMore = sentinel.dataset.hasMore === '1';

            const buildUrl = () => {
                const params = new URLSearchParams(window.location.search);
                params.set('page', page + 1);
                return '{{ route('management.customers.notifications.load') }}?' + params.toString();
            };

            const loadNext = async () => {
                if (loading || !hasMore) return;
                loading = true;
                if (statusEl) statusEl.textContent = 'Loading more notifications...';
                try {
                    const res = await fetch(buildUrl(), {
                        headers: {'X-Requested-With': 'XMLHttpRequest'},
                    });
                    if (!res.ok) {
                        hasMore = false;
                        return;
                    }
                    const json = await res.json();
                    if (json.html) tbody.insertAdjacentHTML('beforeend', json.html);
                    page = json.nextPage;
                    hasMore = json.hasMore;
                    if (statusEl) statusEl.textContent = hasMore ? '' : 'All notifications loaded';
                } catch (e) {
                    hasMore = false;
                    if (statusEl) statusEl.textContent = 'Failed to load more notifications';
                } finally {
                    loading = false;
                }
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) loadNext();
                });
            }, {rootMargin: '400px'});
            observer.observe(sentinel);
        });
    </script>
@endpush
