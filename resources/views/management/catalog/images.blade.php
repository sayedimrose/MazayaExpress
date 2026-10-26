@extends('management.layouts.app')

@section('title', 'Validate Items Images')
@section('page_title', 'Validate Items Images')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Validate Items Images</h1>
                <p class="mt-1 text-sm text-gray-500">Scan the products image folder and mark each item as having an image or not.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        {{-- Stats --}}
        @php
            $statCards = [
                ['label' => 'Total Items', 'value' => number_format($total_items), 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                ['label' => 'Items With Image', 'value' => number_format($with_image), 'icon' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm6 3a3 3 0 116 0 3 3 0 01-6 0z'],
                ['label' => 'Items Without Image', 'value' => number_format($without_image), 'icon' => 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z'],
                ['label' => 'Image Files Found', 'value' => number_format($image_files), 'sub' => number_format($barcode_files) . ' barcode-named', 'icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
            ];
        @endphp
        <div class="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($statCards as $card)
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">{{ $card['label'] }}</p>
                        <svg class="h-4 w-4 shrink-0 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                    </div>
                    <p class="mt-1 text-xl font-bold text-gray-800 xl:text-2xl" dir="ltr">{{ $card['value'] }}</p>
                    @isset($card['sub'])
                        <p class="mt-0.5 text-xs text-gray-400">{{ $card['sub'] }}</p>
                    @endisset
                </div>
            @endforeach
        </div>

        {{-- How it works --}}
        <div class="mb-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <h2 class="mb-2 text-sm font-semibold text-gray-800">How this works</h2>
            <ul class="list-inside list-disc space-y-1 text-sm text-gray-600">
                <li>Scans <code class="rounded bg-gray-100 px-1 py-0.5 text-xs" dir="ltr">{{ $directory }}</code> for image files (<code class="rounded bg-gray-100 px-1 py-0.5 text-xs">.jpg</code>, <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">.jpeg</code>, <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">.png</code>, <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">.webp</code>).</li>
                <li>Only files whose name is a <strong>numeric barcode</strong> (e.g. <code class="rounded bg-gray-100 px-1 py-0.5 text-xs" dir="ltr">6281007888002.jpg</code>) are matched; named files such as <code class="rounded bg-gray-100 px-1 py-0.5 text-xs" dir="ltr">chocolate.png</code> are ignored.</li>
                <li>Items whose <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">barcode_no</code> matches a file are marked <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">has_image = 1</code>; every other item is marked <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">has_image = 0</code>.</li>
                <li><strong>Storefront visibility:</strong> only items with <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">has_image = 1</code> are shown to customers (home, categories, search, listing, related). As your team adds images and runs this validation, newly covered items become visible automatically.</li>
                <li>The storefront still works when a picture is missing — it simply shows a placeholder.</li>
            </ul>
        </div>

        {{-- Run button --}}
        <form method="POST" action="{{ route('management.items.images.validate') }}"
              onsubmit="return confirm('Scan ' + {{ json_encode($directory) }} + ' and update has_image on all {{ number_format($total_items) }} items?')"
              class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            @csrf
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">Re-scan the image folder and update every item's <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">has_image</code> flag.</p>
                <button type="submit"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                    Run Validation
                </button>
            </div>
        </form>
    </div>
@endsection
