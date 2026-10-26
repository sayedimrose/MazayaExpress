@extends('management.layouts.app')

@section('title', 'Orders Management')
@section('page_title', 'Orders Management')

@section('content')
    @php
        $paymentLabels = ['cod' => 'Cash on Delivery', 'card' => 'Card', 'apple' => 'Apple Pay'];
    @endphp
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Orders Management</h1>
                <p class="mt-1 text-sm text-gray-500">Browse, filter, and update customer orders across all statuses.</p>
            </div>
            <a href="{{ route('management.orders.export', request()->query()) }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Export CSV
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">{{ session('info') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        {{-- Stat chips --}}
        <div class="mb-4 flex flex-wrap gap-2">
            <a href="{{ route('management.orders') }}"
               class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 shadow-sm transition {{ $filters['status'] === '' ? 'border-brand-700 bg-brand-700 text-white' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                <span class="text-xs font-semibold uppercase tracking-wider opacity-80">All</span>
                <span class="text-sm font-bold">{{ $totalOrders }}</span>
            </a>
            @foreach ($statuses as $status)
                @php
                    $count = $statusCounts[$status->code] ?? 0;
                @endphp
                <a href="{{ route('management.orders', array_merge(request()->except(['status', 'page']), ['status' => $status->code])) }}"
                   class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 shadow-sm transition {{ $filters['status'] === $status->code ? 'border-brand-700 bg-brand-700 text-white' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                    <span class="text-xs font-semibold uppercase tracking-wider opacity-80">{{ $status->label_en }}</span>
                    <span class="text-sm font-bold">{{ $count }}</span>
                </a>
            @endforeach
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('management.orders') }}" class="mb-4 flex flex-wrap items-end gap-2 rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
            <div class="min-w-[200px] flex-1">
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Search</label>
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Order number, customer, phone..."
                       class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Status</label>
                <select name="status" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->code }}" @selected($filters['status'] === $status->code)>{{ $status->label_en }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Payment</label>
                <select name="payment" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    <option value="">All methods</option>
                    @foreach ($paymentLabels as $value => $label)
                        <option value="{{ $value }}" @selected($filters['payment'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Delivery</label>
                <select name="delivery" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    <option value="">All types</option>
                    <option value="delivery" @selected($filters['delivery'] === 'delivery')>Delivery</option>
                    <option value="pickup" @selected($filters['delivery'] === 'pickup')>Pickup</option>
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
                <a href="{{ route('management.orders') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            @if ($orders->total() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                        <tr class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Items</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Payment</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50" data-orders-tbody>
                        @include('management.orders.rows', ['orders' => $orders])
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
                    <div class="text-xs text-gray-400">{{ $orders->total() }} order(s)</div>
                    <div class="text-xs text-gray-400" data-load-status>{{ $orders->hasMorePages() ? '' : ($orders->total() ? 'All orders loaded' : '') }}</div>
                </div>
                @if ($orders->hasMorePages())
                    <div data-load-more data-has-more="1"></div>
                @endif
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-600">No orders found</p>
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
            const tbody = document.querySelector('[data-orders-tbody]');
            if (!sentinel || !tbody) return;

            const statusEl = document.querySelector('[data-load-status]');
            let page = {{ $orders->currentPage() }};
            let loading = false;
            let hasMore = sentinel.dataset.hasMore === '1';

            const buildUrl = () => {
                const params = new URLSearchParams(window.location.search);
                params.set('page', page + 1);
                return '{{ route('management.orders.load') }}?' + params.toString();
            };

            const loadNext = async () => {
                if (loading || !hasMore) return;
                loading = true;
                if (statusEl) statusEl.textContent = 'Loading more orders...';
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
                    if (statusEl) statusEl.textContent = hasMore ? '' : 'All orders loaded';
                } catch (e) {
                    hasMore = false;
                    if (statusEl) statusEl.textContent = 'Failed to load more orders';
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
