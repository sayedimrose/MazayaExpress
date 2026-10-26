@php
    $filterPlaceholders = [
        'period' => 'All time',
        'category' => 'All categories',
    ];
    $typeLabels = [
        'line' => 'Line',
        'vbar' => 'Bar',
        'hbar' => 'Horizontal Bar',
        'doughnut' => 'Doughnut',
    ];
@endphp
<div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
    @foreach ($charts as $id => $chart)
        <div class="flex flex-col rounded-xl border border-gray-200 bg-white p-4 shadow-sm" data-chart-card="{{ $id }}">
            <div class="mb-2 flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-gray-800">{{ $chart['title'] }}</h2>
                    <p class="text-xs text-gray-400">{{ $chart['subtitle'] }}</p>
                </div>
                <select data-chart-type="{{ $id }}"
                        class="shrink-0 rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-xs font-medium text-gray-700 outline-none transition focus:border-brand-500"
                        title="Chart type">
                    @foreach ($chart['types'] as $type)
                        <option value="{{ $type }}" @selected($chart['kind'] === $type)>{{ $typeLabels[$type] }}</option>
                    @endforeach
                </select>
            </div>

            @if (count($chart['filters']))
                <form data-chart-form class="mb-3 grid grid-cols-2 gap-1.5 sm:grid-cols-3">
                    @foreach ($chart['filters'] as $field)
                        <select name="{{ $id }}_{{ $field }}"
                                class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-xs text-gray-700 outline-none transition focus:border-brand-500">
                            <option value="">{{ $filterPlaceholders[$field] }}</option>
                            @foreach ($filterOptions[$field] as $value => $label)
                                <option value="{{ $value }}" @selected(($chartFilters[$id][$field] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    @endforeach
                </form>
            @endif

            <div class="relative h-64" data-chart-holder>
                @if ($chart['has_data'])
                    <canvas data-chart="{{ $id }}"></canvas>
                @else
                    <div class="flex h-full items-center justify-center text-sm text-gray-400">No data in scope.</div>
                @endif
            </div>
        </div>
    @endforeach
</div>
