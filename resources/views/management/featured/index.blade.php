@extends('management.layouts.app')

@section('title', 'Finest Products')
@section('page_title', 'Finest Products')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Finest Products</h1>
                <p class="mt-1 text-sm text-gray-500">Search any item by name, item no or barcode and pin it to the home page section.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-600 shadow-sm">
                <span class="font-bold text-gray-800">{{ $total }}</span> pinned
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mb-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm" x-data="featuredPicker()">
            <h2 class="mb-1 text-sm font-semibold text-gray-800">Add item to Finest Products</h2>
            <p class="mb-3 text-xs text-gray-500">Type at least 2 characters — matches name, Arabic name, item no and barcode.</p>
            <div class="relative">
                <input type="text" x-model="q" @input.debounce.300ms="search()" placeholder="Search name, item no or barcode..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none focus:ring-1 focus:ring-brand-600">
                <div x-show="loading" class="absolute right-3 top-2.5 text-xs text-gray-400">Searching...</div>
                <div x-show="results.length > 0" x-cloak class="absolute z-20 mt-1 max-h-72 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                    <template x-for="r in results" :key="r.item_no + '|' + r.barcode + '|' + r.uom">
                        <button type="button" @click="pick(r)" class="flex w-full items-center justify-between gap-3 px-3 py-2 text-left hover:bg-gray-50">
                            <span>
                                <span class="block text-sm font-medium text-gray-800" x-text="r.description || r.item_no"></span>
                                <span class="block text-xs text-gray-400"><span x-text="r.item_no"></span> · <span x-text="r.uom"></span> · <span dir="ltr" x-text="r.barcode"></span></span>
                            </span>
                            <span class="shrink-0 text-xs font-semibold text-gray-600" dir="ltr"><span x-text="Number(r.sales_price).toFixed(2)"></span> SAR</span>
                        </button>
                    </template>
                </div>
            </div>
            <form method="POST" action="{{ route('management.featured.store') }}" class="mt-3 grid grid-cols-2 gap-2 md:grid-cols-5">
                @csrf
                <input type="text" name="item_no" x-model="form.item_no" required readonly placeholder="Item No" class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm">
                <input type="text" name="barcode_no" x-model="form.barcode" readonly placeholder="Barcode" class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm">
                <input type="text" name="unit_of_measure_code" x-model="form.uom" readonly placeholder="UOM" class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm">
                <input type="number" name="sort_order" x-model="form.sort_order" min="0" placeholder="Order (optional)" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <button type="submit" :disabled="!form.item_no" class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-800 disabled:opacity-40">Pin Item</button>
            </form>
            <p x-show="pickedLabel" x-cloak class="mt-2 text-xs text-brand-700">Selected: <span x-text="pickedLabel"></span></p>
        </div>

        <form method="POST" action="{{ route('management.featured.order') }}">
            @csrf
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Order</th>
                                <th class="px-4 py-3">Item</th>
                                <th class="px-4 py-3">Barcode</th>
                                <th class="px-4 py-3">Price</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($rows as $row)
                                @php $f = $row['featured']; $it = $row['item']; @endphp
                                <tr>
                                    <td class="px-4 py-3">
                                        <input type="hidden" name="orders[{{ $loop->index }}][id]" value="{{ $f->id }}">
                                        <input type="number" name="orders[{{ $loop->index }}][sort_order]" value="{{ $f->sort_order }}" min="0" class="w-20 rounded-lg border border-gray-300 px-2 py-1 text-sm">
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-gray-800">{{ $it->item_description ?? $f->item_no }}</p>
                                        <p class="text-xs text-gray-400">{{ $f->item_no }} · {{ $f->unit_of_measure_code }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-600" dir="ltr">{{ $f->barcode_no }}</td>
                                    <td class="px-4 py-3 text-xs text-gray-600" dir="ltr">{{ $it ? number_format((float) $it->sales_price, 2) . ' SAR' : '—' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $f->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $f->status }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="submit" formaction="{{ route('management.featured.toggle', $f->id) }}" formmethod="POST" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">{{ $f->status === 'active' ? 'Hide' : 'Show' }}</button>
                                            <button type="submit" formaction="{{ route('management.featured.destroy', $f->id) }}" formmethod="POST" onclick="return confirm('Remove this item from Finest Products?')" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">Remove</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-gray-500">Nothing pinned yet — search above and pin your first item.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if (count($rows))
                    <div class="flex items-center justify-between border-t border-gray-100 px-4 py-3">
                        <span class="text-xs text-gray-400">{{ $featured->total() }} item(s) — lower order shows first on home.</span>
                        <button class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">Save Order</button>
                    </div>
                @endif
            </div>
        </form>
        <div class="mt-3">{{ $featured->links() }}</div>
    </div>
@endsection

@push('scripts')
<script>
function featuredPicker() {
    return {
        q: '', results: [], loading: false,
        form: { item_no: '', barcode: '', uom: '', sort_order: '' },
        pickedLabel: '',
        async search() {
            const q = this.q.trim();
            if (q.length < 2) { this.results = []; return; }
            this.loading = true;
            try {
                const res = await fetch('{{ route('management.featured.items.search') }}?q=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const json = await res.json();
                this.results = json.rows || [];
            } catch (e) { this.results = []; }
            this.loading = false;
        },
        pick(r) {
            this.form.item_no = r.item_no;
            this.form.barcode = r.barcode;
            this.form.uom = r.uom;
            this.pickedLabel = (r.description || r.item_no) + ' (' + r.barcode + ')';
            this.results = [];
        }
    };
}
</script>
@endpush

