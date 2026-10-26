@extends('management.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="w-full">
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-500">Store performance at a glance — key metrics and the most important order charts.</p>
        </div>

        {{-- KPI cards --}}
        @php
            $kpiCards = [
                ['label' => 'Total Orders', 'value' => number_format($kpis['total_orders']), 'sub' => 'orders placed', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['label' => 'Total Revenue', 'value' => number_format((float) $kpis['revenue'], 2) . ' SAR', 'sub' => 'grand total (incl. shipping)', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Average Order Value', 'value' => number_format((float) $kpis['aov'], 2) . ' SAR', 'sub' => 'revenue / orders', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['label' => 'Total Customers', 'value' => number_format($kpis['total_customers']), 'sub' => 'registered store customers', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ['label' => 'Daily Average Income', 'value' => number_format((float) $kpis['daily_avg_income'], 2) . ' SAR', 'sub' => 'revenue per day since first order', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ];
        @endphp
        <div class="mb-4 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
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

        {{-- Charts --}}
        @include('management.partials.charts-grid', [
            'charts' => $charts,
            'chartFilters' => $chartFilters,
            'filterOptions' => $filterOptions,
            'chartEndpoint' => route('management.dashboard.chart'),
        ])

        @include('management.partials.charts-script', [
            'chartEndpoint' => route('management.dashboard.chart'),
        ])
    </div>
@endsection
