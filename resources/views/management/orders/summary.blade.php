@extends('management.layouts.app')

@section('title', 'Order Insights')
@section('page_title', 'Order Insights')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Order Insights</h1>
                <p class="mt-1 text-sm text-gray-500">KPIs and breakdowns on the Orders Analysis tab; each chart on the Charts & Presentation tab has its own filters.</p>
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

        {{-- Tabs --}}
        <div class="mb-4 inline-flex rounded-xl border border-gray-200 bg-white p-1 shadow-sm">
            @foreach (['summary' => 'Orders Analysis', 'charts' => 'Charts & Presentation'] as $value => $label)
                <a href="{{ route('management.orders.summary', array_merge(request()->query(), ['view' => $value])) }}"
                   class="rounded-lg px-5 py-2 text-sm font-semibold transition {{ $tab === $value ? 'bg-brand-700 text-white shadow' : 'text-gray-500 hover:text-gray-800' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($tab === 'summary')
            {{-- Filters (summary tab only) --}}
            <form method="GET" action="{{ route('management.orders.summary') }}" class="mb-4 flex flex-wrap items-end gap-2 rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
                <input type="hidden" name="view" value="summary">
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
                        @foreach ($deliveryLabels as $value => $label)
                            <option value="{{ $value }}" @selected($filters['delivery'] === $value)>{{ $label }}</option>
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
                    <a href="{{ route('management.orders.summary', ['view' => 'summary']) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Reset</a>
                </div>
            </form>

            {{-- KPI cards --}}
            @php
                $avgItemsPerOrder = $kpis->total_orders > 0 ? round($itemsSold / $kpis->total_orders, 2) : 0;
                $kpiCards = [
                    ['label' => 'Total Orders', 'value' => number_format($kpis->total_orders), 'sub' => 'orders in current scope', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['label' => 'Total Revenue', 'value' => number_format((float) $kpis->revenue, 2) . ' SAR', 'sub' => 'grand total (incl. shipping)', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Average Order Value', 'value' => number_format((float) $aov, 2) . ' SAR', 'sub' => 'revenue / orders', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['label' => 'Items Sold', 'value' => number_format((int) $itemsSold), 'sub' => 'total line-item quantity', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                    ['label' => 'Avg Items / Order', 'value' => number_format((float) $avgItemsPerOrder, 2), 'sub' => 'items sold / orders', 'icon' => 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2'],
                    ['label' => 'Discounts Given', 'value' => number_format((float) $kpis->discount, 2) . ' SAR', 'sub' => 'total discounts applied', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                ];
            @endphp
            <div class="mb-4 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
                @foreach ($kpiCards as $card)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">{{ $card['label'] }}</p>
                            <svg class="h-4 w-4 shrink-0 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                        </div>
                        <p class="mt-1 text-xl font-bold text-gray-800 xl:text-2xl" dir="ltr">{{ $card['value'] }}</p>
                        <p class="mt-0.5 text-xs text-gray-400">{{ $card['sub'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Breakdown cards --}}
            <div class="mb-4 grid gap-4 lg:grid-cols-3">
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Orders by Status</p>
                    <div class="mt-3 space-y-3">
                        @forelse ($statusDist as $s)
                            @php
                                $max = $statusDist->max(fn ($x) => (int) $x->cnt);
                                $pct = $max > 0 ? round(((int) $s->cnt / $max) * 100) : 0;
                            @endphp
                            <div>
                                <div class="mb-1 flex items-center justify-between text-sm">
                                    <span class="font-medium text-gray-700">{{ \App\Models\OrderStatus::labelFor($s->status_code) }}</span>
                                    <span class="text-xs text-gray-400">{{ $s->cnt }} · {{ number_format((float) $s->revenue, 2) }} SAR</span>
                                </div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full bg-brand-600" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-gray-400">No data in current scope.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Payment Method</p>
                    <div class="mt-3 space-y-3">
                        @forelse ($paymentDist as $s)
                            @php
                                $max = $paymentDist->max(fn ($x) => (int) $x->cnt);
                                $pct = $max > 0 ? round(((int) $s->cnt / $max) * 100) : 0;
                            @endphp
                            <div>
                                <div class="mb-1 flex items-center justify-between text-sm">
                                    <span class="font-medium text-gray-700">{{ $paymentLabels[$s->payment_method] ?? ucfirst($s->payment_method) }}</span>
                                    <span class="text-xs text-gray-400">{{ $s->cnt }}</span>
                                </div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full bg-amber-500" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-gray-400">No data in current scope.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Delivery Type</p>
                    <div class="mt-3 space-y-3">
                        @forelse ($deliveryDist as $s)
                            @php
                                $max = $deliveryDist->max(fn ($x) => (int) $x->cnt);
                                $pct = $max > 0 ? round(((int) $s->cnt / $max) * 100) : 0;
                            @endphp
                            <div>
                                <div class="mb-1 flex items-center justify-between text-sm">
                                    <span class="font-medium text-gray-700">{{ $deliveryLabels[$s->delivery_type] ?? ucfirst($s->delivery_type) }}</span>
                                    <span class="text-xs text-gray-400">{{ $s->cnt }}</span>
                                </div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full bg-sky-500" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-gray-400">No data in current scope.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Orders list --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                    <h2 class="text-sm font-bold text-gray-800">Orders List</h2>
                    <span class="text-xs text-gray-400">{{ $orders->total() }} order(s) in current scope</span>
                </div>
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
                            <tbody class="divide-y divide-gray-50">
                            @foreach ($orders as $order)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('management.orders.show', $order->id) }}" class="font-semibold text-brand-700 hover:underline" dir="ltr">{{ $order->order_number }}</a>
                                        <p class="text-xs text-gray-400">Placed: {{ $order->created_at?->format('M d, Y H:i') }}</p>
                                        <p class="text-xs text-gray-400">Updated: {{ $order->updated_at?->format('M d, Y H:i') }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-gray-800">{{ $order->user?->name ?? $order->recipient_name ?? '—' }}</p>
                                        <p class="max-w-[200px] truncate text-xs text-gray-400">{{ $order->user?->email ?? '' }}</p>
                                        <p class="max-w-[200px] truncate text-xs text-gray-400" dir="ltr">{{ $order->recipient_phone ?? '' }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-600">{{ $order->items_count }} item(s)</td>
                                    <td class="px-4 py-3 font-semibold text-gray-800">{{ number_format((float) $order->total, 2) }} <span class="text-xs font-normal text-gray-400">SAR</span></td>
                                    <td class="px-4 py-3 text-xs text-gray-600">{{ $paymentLabels[$order->payment_method] ?? ucfirst($order->payment_method) }}</td>
                                    <td class="px-4 py-3 text-xs text-gray-600">{{ $deliveryLabels[$order->delivery_type] ?? ucfirst($order->delivery_type) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ \App\Models\OrderStatus::badgeFor($order->status_code) }}">
                                            {{ \App\Models\OrderStatus::labelFor($order->status_code) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end">
                                            <a href="{{ route('management.orders.show', $order->id) }}"
                                               class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-brand-700 transition hover:bg-brand-50 hover:text-brand-800">View</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
                        <div class="text-xs text-gray-400">{{ $orders->total() }} order(s)</div>
                        <div class="flex items-center gap-1">
                            @if ($orders->onFirstPage())
                                <span class="rounded-lg border border-gray-100 px-2.5 py-1.5 text-xs text-gray-300">Prev</span>
                            @else
                                <a href="{{ $orders->previousPageUrl() }}" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs text-gray-600 transition hover:bg-gray-50">Prev</a>
                            @endif
                            <span class="px-2 text-xs text-gray-500">Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
                            @if ($orders->hasMorePages())
                                <a href="{{ $orders->nextPageUrl() }}" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs text-gray-600 transition hover:bg-gray-50">Next</a>
                            @else
                                <span class="rounded-lg border border-gray-100 px-2.5 py-1.5 text-xs text-gray-300">Next</span>
                            @endif
                        </div>
                    </div>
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
        @endif

        @if ($tab === 'charts')
            @include('management.partials.charts-grid', [
                'charts' => $charts,
                'chartFilters' => $chartFilters,
                'filterOptions' => $filterOptions,
                'chartEndpoint' => route('management.orders.summary.chart'),
            ])
            @include('management.partials.charts-script', [
                'chartEndpoint' => route('management.orders.summary.chart'),
            ])
        @endif
    </div>
@endsection
