@foreach ($orders as $order)
    <tr class="transition hover:bg-gray-50">
        <td class="px-4 py-3">
            <a href="{{ route('management.orders.show', $order->id) }}" class="font-semibold text-brand-700 hover:underline" dir="ltr">{{ $order->order_number }}</a>
            <p class="text-xs text-gray-400">{{ $order->created_at?->format('M d, Y H:i') }}</p>
        </td>
        <td class="px-4 py-3">
            <p class="font-medium text-gray-800">{{ $order->user?->name ?? $order->recipient_name ?? '—' }}</p>
            <p class="max-w-[200px] truncate text-xs text-gray-400">{{ $order->user?->email ?? '' }}</p>
        </td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $order->items_count }} item(s)</td>
        <td class="px-4 py-3 font-semibold text-gray-800">{{ number_format((float) $order->total, 2) }} <span class="text-xs font-normal text-gray-400">SAR</span></td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $paymentLabels[$order->payment_method] ?? ucfirst($order->payment_method) }}</td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $order->delivery_type === 'pickup' ? 'Pickup' : 'Delivery' }}</td>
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
