@extends('management.layouts.app')

@section('title', 'Edit Offer: ' . $offer->name)
@section('page_title', 'Edit Offer')

@section('content')
    <div class="mx-auto w-full max-w-4xl">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Offer</h1>
                <p class="mt-1 text-sm text-gray-500">Update offer details and lines.</p>
            </div>
            <a href="{{ route('management.offers') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Back to offers</a>
        </div>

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
                <h2 class="text-base font-semibold text-gray-800">Offer details</h2>
                <p class="mt-0.5 text-sm text-gray-500">All fields marked * are required.</p>
            </div>

            <form method="POST" action="{{ route('management.offers.update', $offer->id) }}" class="space-y-5 p-6" id="offer-form">
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="name" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Offer Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $offer->name) }}" required
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="description" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Description</label>
                        <textarea id="description" name="description" rows="2"
                                  class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('description', $offer->description) }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="offer_type" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Offer Type *</label>
                        <select id="offer_type" name="offer_type" required
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('offer_type', $offer->offer_type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('offer_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Status *</label>
                        <select id="status" name="status" required
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                            <option value="active" @selected(old('status', $offer->status) === 'active')>Active</option>
                            <option value="inactive" @selected(old('status', $offer->status) === 'inactive')>Inactive</option>
                        </select>
                        @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="starts_at" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Starts At</label>
                        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $offer->starts_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        @error('starts_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ends_at" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Ends At</label>
                        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $offer->ends_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        @error('ends_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Offer Lines --}}
                <div class="border-t border-gray-100 pt-5">
                    <div class="mb-3 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800">Offer Lines</h3>
                            <p class="text-xs text-gray-400">Add at least one item to this offer.</p>
                        </div>
                        <button type="button" id="add-line-btn"
                                class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                            Add Line
                        </button>
                    </div>

                    <div class="mb-3">
                        <input type="text" id="item-search" placeholder="Search by barcode, item #, or description..."
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                               autocomplete="off">
                        <div id="item-results" class="hidden mt-1 max-h-48 overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-sm"></div>
                    </div>

                    <div id="lines-container" class="space-y-3">
                        @foreach ($offer->lines as $i => $line)
                            <div class="flex items-start gap-2 rounded-lg border border-gray-200 bg-gray-50 p-3">
                                <input type="hidden" name="lines[{{ $i }}][barcode_no]" value="{{ $line->barcode }}">
                                <input type="hidden" name="lines[{{ $i }}][item_no]" value="{{ $line->item_no }}">
                                <input type="hidden" name="lines[{{ $i }}][uom]" value="{{ $line->uom }}">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">{{ $line->item_no }}</p>
                                    <p class="text-xs text-gray-400">Barcode: {{ $line->barcode }} | Item: {{ $line->item_no }} | UOM: {{ $line->uom }}</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <div>
                                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Min Qty</label>
                                        <input type="number" name="lines[{{ $i }}][min_order_qty]" value="{{ $line->min_order_qty ?? 1 }}" min="1" required
                                               class="w-14 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Max Qty</label>
                                        <input type="number" name="lines[{{ $i }}][max_order_qty]" value="{{ $line->max_order_qty ?? '' }}" min="1" step="1"
                                               class="w-14 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Qty</label>
                                        <input type="number" name="lines[{{ $i }}][qty]" value="{{ $line->qty }}" min="1" required
                                               class="w-16 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Price</label>
                                        <input type="number" name="lines[{{ $i }}][offer_price]" value="{{ $line->offer_price }}" min="0" step="0.01" required
                                               class="w-20 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                                    </div>
                                    <button type="button" onclick="this.closest('div[class*=items-start]').remove()"
                                            class="mt-4 rounded p-1 text-red-400 transition hover:bg-red-50 hover:text-red-600">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('lines') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('lines.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col-reverse items-center justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                    <a href="{{ route('management.offers') }}" class="w-full rounded-lg px-4 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-700 sm:w-auto">Cancel</a>
                    <button type="submit" class="w-full rounded-lg bg-brand-700 px-5 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800 sm:w-auto">
                        Update Offer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
    (function() {
        const container = document.getElementById('lines-container');
        const addBtn = document.getElementById('add-line-btn');
        const searchInput = document.getElementById('item-search');
        const resultsDiv = document.getElementById('item-results');
        let searchTimeout = null;

        function addLine(barcode, itemNo, uom, description, salesPrice, qty, offerPrice) {
            const idx = container.children.length;
            const row = document.createElement('div');
            row.className = 'flex items-start gap-2 rounded-lg border border-gray-200 bg-gray-50 p-3';
            row.innerHTML = `
                <input type="hidden" name="lines[${idx}][barcode_no]" value="${barcode}">
                <input type="hidden" name="lines[${idx}][item_no]" value="${itemNo}">
                <input type="hidden" name="lines[${idx}][uom]" value="${uom}">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">${description}</p>
                    <p class="text-xs text-gray-400">Barcode: ${barcode} | Item: ${itemNo} | UOM: ${uom}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Min Qty</label>
                        <input type="number" name="lines[${idx}][min_order_qty]" value="1" min="1" required
                               class="w-14 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Max Qty</label>
                        <input type="number" name="lines[${idx}][max_order_qty]" value="" min="1" step="1"
                               class="w-14 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Qty</label>
                        <input type="number" name="lines[${idx}][qty]" value="${qty || 1}" min="1" required
                               class="w-16 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Price</label>
                        <input type="number" name="lines[${idx}][offer_price]" value="${offerPrice || salesPrice || ''}" min="0" step="0.01" required
                               class="w-20 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <button type="button" onclick="this.closest('div[class*=items-start]').remove()"
                            class="mt-4 rounded p-1 text-red-400 transition hover:bg-red-50 hover:text-red-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            `;
            container.appendChild(row);
        }

        addBtn.addEventListener('click', () => addLine('', '', '', '', '', 1, ''));

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const q = this.value.trim();
            if (q.length < 2) { resultsDiv.classList.add('hidden'); return; }
            searchTimeout = setTimeout(async () => {
                try {
                    const res = await fetch('{{ route("management.offers.items.search") }}?q=' + encodeURIComponent(q), {
                        headers: {'X-Requested-With': 'XMLHttpRequest'},
                    });
                    const data = await res.json();
                    if (!data.rows.length) { resultsDiv.innerHTML = '<p class="px-3 py-2 text-xs text-gray-400">No items found</p>'; resultsDiv.classList.remove('hidden'); return; }
                    resultsDiv.innerHTML = data.rows.map(r => `
                        <div class="cursor-pointer border-b border-gray-50 px-3 py-2 transition hover:bg-brand-50 last:border-b-0"
                             data-barcode="${r.barcode}" data-item-no="${r.item_no}" data-uom="${r.uom}" data-desc="${r.description}" data-price="${r.sales_price}">
                            <p class="text-sm font-medium text-gray-800">${r.description}</p>
                            <p class="text-xs text-gray-400">Barcode: ${r.barcode} | Item: ${r.item_no} | UOM: ${r.uom} | Price: ${Number(r.sales_price).toFixed(2)}</p>
                        </div>
                    `).join('');
                    resultsDiv.classList.remove('hidden');
                } catch (e) { resultsDiv.classList.add('hidden'); }
            }, 300);
        });

        resultsDiv.addEventListener('click', function(e) {
            const item = e.target.closest('[data-barcode]');
            if (!item) return;
            addLine(item.dataset.barcode, item.dataset.itemNo, item.dataset.uom, item.dataset.desc, item.dataset.price, 1, item.dataset.price);
            searchInput.value = '';
            resultsDiv.classList.add('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!resultsDiv.contains(e.target) && e.target !== searchInput) resultsDiv.classList.add('hidden');
        });
    })();
    </script>
@endpush