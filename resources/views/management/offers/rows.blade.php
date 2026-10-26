@foreach ($offers as $offer)
    <tr class="transition hover:bg-gray-50">
        <td class="px-4 py-3">
            <span class="font-semibold text-brand-700">#{{ $offer->id }}</span>
            <p class="text-xs text-gray-400">{{ $offer->created_at?->format('M d, Y H:i') }}</p>
        </td>
        <td class="px-4 py-3">
            <p class="font-medium text-gray-800">{{ $offer->name }}</p>
            @if($offer->description)
                <p class="max-w-[200px] truncate text-xs text-gray-400">{{ Str::limit($offer->description, 50) }}</p>
            @endif
        </td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $offer->offer_type === 'bundle' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                {{ ucfirst($offer->offer_type) }}
            </span>
        </td>
        <td class="px-4 py-3 text-xs text-gray-600">
            @php
                $min = $offer->lines->min(fn($l) => (int) ($l->min_order_qty ?? 1));
                $max = $offer->lines->max(fn($l) => isset($l->max_order_qty) ? (int) $l->max_order_qty : 999);
            @endphp
            {{ $min }}–{{ $max >= 999 ? '∞' : $max }} pcs
        </td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $offer->lines->count() }} line(s)</td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $offer->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                {{ ucfirst($offer->status) }}
            </span>
        </td>
        <td class="px-4 py-3 text-xs text-gray-500">
            @if($offer->ends_at)
                {{ $offer->ends_at->format('M d, Y') }}
            @else
                <span class="text-gray-300">—</span>
            @endif
        </td>
        <td class="px-4 py-3">
            <div class="flex items-center justify-end gap-1">
                <a href="{{ route('management.offers.edit', $offer->id) }}"
                   class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-brand-700 transition hover:bg-brand-50 hover:text-brand-800">Edit</a>
                <form method="POST" action="{{ route('management.offers.toggle', $offer->id) }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium {{ $offer->status === 'active' ? 'text-orange-600 hover:bg-orange-50' : 'text-green-600 hover:bg-green-50' }} transition">
                        {{ $offer->status === 'active' ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('management.offers.destroy', $offer->id) }}" class="inline"
                      onsubmit="return confirm('Delete this offer? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">Delete</button>
                </form>
            </div>
        </td>
    </tr>
@endforeach