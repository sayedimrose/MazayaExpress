@extends('management.layouts.app')

@section('title', 'Order ' . $order->order_number)
@section('page_title', 'Order Details')

@section('content')
    @php
        $paymentLabels = ['cod' => 'Cash on Delivery', 'card' => 'Card', 'apple' => 'Apple Pay'];
        $paymentStatusLabels = ['pending' => 'Unpaid', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded'];
        $paymentStatusBadges = ['pending' => 'bg-gray-100 text-gray-600', 'paid' => 'bg-green-100 text-green-700', 'failed' => 'bg-red-100 text-red-600', 'refunded' => 'bg-blue-100 text-blue-700'];
        $pickupBranch = $order->delivery_type === 'pickup' ? pickupBranchByName($order->branch_name) : null;
        $mapsUrl = $order->delivery_type === 'pickup' ? pickupBranchLink($order->branch_name) : null;
    @endphp
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-800" dir="ltr">{{ $order->order_number }}</h1>
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ \App\Models\OrderStatus::badgeFor($order->status_code) }}">
                        {{ \App\Models\OrderStatus::labelFor($order->status_code) }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500">Placed {{ $order->created_at?->format('M d, Y \a\t H:i') }} · Updated {{ $order->updated_at?->format('M d, Y H:i') }}</p>
            </div>
            <a href="{{ route('management.orders') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to orders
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

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid items-start gap-4 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                {{-- Order details --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-base font-semibold text-gray-800">Order details</h2>
                    </div>
                    <dl class="grid gap-x-6 gap-y-4 p-6 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-gray-500">Fulfilment</dt>
                            <dd class="mt-0.5 font-medium text-gray-800">
                                {{ $order->delivery_type === 'pickup' ? 'Pickup' : 'Home delivery' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Payment method</dt>
                            <dd class="mt-0.5 font-medium text-gray-800">{{ $paymentLabels[$order->payment_method] ?? ucfirst($order->payment_method) }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Payment status</dt>
                            <dd class="mt-0.5 font-medium text-gray-800">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $paymentStatusBadges[$order->payment_status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst((string) $order->payment_status) }}
                                </span>
                                @if ($order->payment_id)
                                    <span class="ml-2 text-xs text-gray-400" dir="ltr">{{ $order->payment_id }}</span>
                                @endif
                            </dd>
                        </div>
                        @if ($order->delivery_type === 'pickup')
                            <div>
                                <dt class="text-gray-500">Branch</dt>
                                <dd class="mt-0.5 font-medium text-gray-800">{{ $order->branch_name ?? '—' }}</dd>
                                @if ($pickupBranch && $pickupBranch['address'])
                                    <dd class="mt-0.5 text-xs text-gray-400">{{ $pickupBranch['address'] }}</dd>
                                @endif
                                @if ($mapsUrl)
                                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-brand-700 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-800">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                        Locate store
                                    </a>
                                @endif
                            </div>
                            <div>
                                <dt class="text-gray-500">Pickup slot</dt>
                                <dd class="mt-0.5 font-medium text-gray-800">{{ $order->pickup_date ?: '—' }}{{ $order->pickup_time ? ' · ' . $order->pickup_time : '' }}</dd>
                            </div>
                        @else
                            <div class="sm:col-span-2">
                                <dt class="text-gray-500">Delivery address</dt>
                                <dd class="mt-0.5 font-medium text-gray-800">{{ $order->address_label ? $order->address_label . ' — ' : '' }}{{ $order->address_full ?? '—' }}</dd>
                                @if ($order->landmark)
                                    <dd class="mt-0.5 text-xs text-gray-400">Landmark: {{ $order->landmark }}</dd>
                                @endif
                            </div>
                        @endif
                        <div>
                            <dt class="text-gray-500">Recipient</dt>
                            <dd class="mt-0.5 font-medium text-gray-800">{{ $order->recipient_name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Recipient phone</dt>
                            <dd class="mt-0.5 font-medium text-gray-800" dir="ltr">{{ $order->recipient_phone ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Items --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                        <h2 class="text-base font-semibold text-gray-800">Items</h2>
                        <span class="text-xs text-gray-400">{{ $order->items->count() }} item(s)</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                            <tr class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
                                <th class="px-6 py-3">Product</th>
                                <th class="px-4 py-3">Unit</th>
                                <th class="px-4 py-3 text-right">Qty</th>
                                <th class="px-4 py-3 text-right">Price</th>
                                <th class="px-6 py-3 text-right">Subtotal</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-6 py-3">
                                        <p class="font-medium text-gray-800">{{ $item->product_name }}</p>
                                        <p class="text-xs text-gray-400" dir="ltr">{{ $item->item_no }}{{ $item->barcode ? ' · ' . $item->barcode : '' }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-600">{{ $item->uom ?: '—' }}</td>
                                    <td class="px-4 py-3 text-right text-gray-700">{{ $item->qty }}</td>
                                    <td class="px-4 py-3 text-right text-gray-700">{{ number_format((float) $item->price, 2) }}</td>
                                    <td class="px-6 py-3 text-right font-medium text-gray-800">{{ number_format((float) $item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                {{-- Update status --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-800">Update status</h2>
                        <p class="mt-0.5 text-xs text-gray-400">Changes are recorded in the management activity log.</p>
                    </div>
                    <form method="POST" action="{{ route('management.orders.status', $order->id) }}" class="space-y-4 p-5">
                        @csrf
                        <div>
                            <label for="status_code" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Status</label>
                            <select id="status_code" name="status_code" required
                                    class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->code }}" @selected($order->status_code === $status->code)>{{ $status->label_en }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800">
                            Save status
                        </button>
                    </form>
                </div>

                {{-- Totals --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-800">Order totals</h2>
                    </div>
                    <dl class="space-y-3 p-5 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Subtotal</dt>
                            <dd class="font-medium text-gray-800">{{ number_format((float) $order->subtotal, 2) }} <span class="text-xs text-gray-400">SAR</span></dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Shipping</dt>
                            <dd class="font-medium text-gray-800">{{ number_format((float) $order->shipping, 2) }} <span class="text-xs text-gray-400">SAR</span></dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Discount</dt>
                            <dd class="font-medium text-gray-800">-{{ number_format((float) $order->discount, 2) }} <span class="text-xs text-gray-400">SAR</span></dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                            <dt class="font-semibold text-gray-800">Total</dt>
                            <dd class="text-base font-bold text-brand-700">{{ number_format((float) $order->total, 2) }} <span class="text-xs font-normal text-gray-400">SAR</span></dd>
                        </div>
                    </dl>
                </div>

                {{-- Customer --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-800">Customer</h2>
                    </div>
                    <div class="p-5">
                        @if ($order->user)
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-700 text-sm font-bold text-white">
                                    {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                </span>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $order->user->name }}</p>
                                    <p class="text-xs text-gray-400" dir="ltr">{{ $order->user->email }}</p>
                                </div>
                            </div>
                            @if ($order->user->phone)
                                <p class="mt-3 text-sm text-gray-600"><span class="text-gray-400">Phone:</span> <span dir="ltr">{{ $order->user->phone }}</span></p>
                            @endif
                            <p class="mt-1 text-xs text-gray-400">Customer since {{ $order->user->created_at?->format('M d, Y') }}</p>
                        @else
                            <p class="text-sm text-gray-500">Customer account no longer available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
