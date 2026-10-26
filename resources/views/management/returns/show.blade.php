@extends('management.layouts.app')

@section('title', 'Return Request #' . $returnRequest->id)
@section('page_title', 'Return Request Details')

@section('content')
    @php
        $mgmtUser = Auth::guard('management')->user();
        $isAdmin = $mgmtUser?->isAdministrator();
        $order = $returnRequest->order;
        $items = $returnRequest->items ?? [];
        $paymentLabels = ['cod' => 'Cash on Delivery', 'card' => 'Card', 'apple' => 'Apple Pay'];
    @endphp

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Return #{{ $returnRequest->id }}</h1>
            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ \App\Models\ReturnRequest::statusBadge($returnRequest->status) }}">
                {{ \App\Models\ReturnRequest::statusLabel($returnRequest->status) }}
            </span>
        </div>
        <a href="{{ route('management.returns') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to returns
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif
    @if (session('info'))
        <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">{{ session('info') }}</div>
    @endif
    @if (session('otp_sent'))
        <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">{{ session('otp_sent') }}</div>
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
            {{-- Return details --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Return details</h2>
                </div>
                <dl class="grid gap-x-6 gap-y-4 p-6 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500">Type</dt>
                        <dd class="font-medium text-gray-800">{{ ucfirst($returnRequest->type) }} return</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Refund amount</dt>
                        <dd class="font-bold text-brand-700">{{ number_format((float) $returnRequest->refund_amount, 2) }} <span class="text-xs font-normal text-gray-400">SAR</span></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Requested at</dt>
                        <dd class="text-gray-800">{{ $returnRequest->created_at?->format('M d, Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Refund method</dt>
                        <dd class="text-gray-800">{{ $returnRequest->refund_method ? ($returnRequest->refund_method === 'moyasar' ? 'Moyasar (automatic)' : 'Offline / Store credit') : '—' }}</dd>
                    </div>
                    @if ($returnRequest->refunded_at)
                        <div>
                            <dt class="text-gray-500">Refunded at</dt>
                            <dd class="text-gray-800">{{ $returnRequest->refunded_at?->format('M d, Y H:i') }}</dd>
                        </div>
                    @endif
                    @if ($returnRequest->moyasar_refund_id)
                        <div>
                            <dt class="text-gray-500">Moyasar refund id</dt>
                            <dd class="text-gray-800" dir="ltr">{{ $returnRequest->moyasar_refund_id }}</dd>
                        </div>
                    @endif
                    @if ($returnRequest->refund_error)
                        <div class="sm:col-span-2">
                            <dt class="text-gray-500">Refund error</dt>
                            <dd class="text-red-600">{{ $returnRequest->refund_error }}</dd>
                        </div>
                    @endif
                    @if ($returnRequest->reject_reason)
                        <div class="sm:col-span-2">
                            <dt class="text-gray-500">Reject reason</dt>
                            <dd class="text-red-600">{{ $returnRequest->reject_reason }}</dd>
                        </div>
                    @endif
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Customer reason</dt>
                        <dd class="text-gray-800">{{ $returnRequest->reason ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Items --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Items to return</h2>
                </div>
                <div class="p-6">
                    @if (empty($items))
                        <p class="text-sm text-gray-500">No item details stored.</p>
                    @else
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-xs uppercase tracking-wide text-gray-500">
                                <tr>
                                    <th class="py-2 pr-4">Item</th>
                                    <th class="py-2 pr-4">Qty</th>
                                    <th class="py-2 pr-4">Price</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($items as $item)
                                    <tr>
                                        <td class="py-2 pr-4 text-gray-800">{{ $item['name'] ?? $item['item_no'] ?? '' }}</td>
                                        <td class="py-2 pr-4 text-gray-600">{{ $item['qty'] ?? 1 }}</td>
                                        <td class="py-2 pr-4 text-gray-600">{{ number_format((float) ($item['price'] ?? 0), 2) }}</td>
                                        <td class="py-2 text-right font-medium text-gray-800">{{ number_format((float) ($item['price'] ?? 0) * (int) ($item['qty'] ?? 1), 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-4">
            {{-- Actions --}}
            @if ($returnRequest->status === \App\Models\ReturnRequest::STATUS_PENDING_REVIEW)
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-800">Process return</h2>
                    </div>
                    <div class="space-y-4 p-5">
                        <form method="POST" action="{{ route('management.returns.process', $returnRequest->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="w-full rounded-lg bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                                Approve return
                            </button>
                        </form>
                        <form method="POST" action="{{ route('management.returns.process', $returnRequest->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="reject">
                            <label class="text-xs font-medium text-gray-600">Reject reason (optional)</label>
                            <textarea name="reject_reason" rows="2" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm outline-none focus:border-brand-700"></textarea>
                            <button type="submit" class="mt-2 w-full rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                Reject return
                            </button>
                        </form>
                    </div>
                </div>
            @elseif ($returnRequest->status === \App\Models\ReturnRequest::STATUS_APPROVED_PENDING_ADMIN)
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-800">Admin confirmation</h2>
                    </div>
                    <div class="space-y-4 p-5">
                        @if ($isAdmin)
                            <form method="POST" action="{{ route('management.returns.otp', $returnRequest->id) }}">
                                @csrf
                                <button type="submit" class="w-full rounded-lg border border-brand-700 bg-white px-4 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">
                                    Send confirmation code to my email
                                </button>
                            </form>
                            <form method="POST" action="{{ route('management.returns.confirm', $returnRequest->id) }}">
                                @csrf
                                <label class="text-xs font-medium text-gray-600">Enter confirmation code</label>
                                <input type="text" name="otp" inputmode="numeric" maxlength="6" placeholder="000000"
                                       class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2.5 text-center text-lg tracking-widest outline-none focus:border-brand-700">
                                <button type="submit" class="mt-3 w-full rounded-lg bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                                    Confirm & Refund {{ number_format((float) $returnRequest->refund_amount, 2) }} SAR
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-gray-500">This return is approved and waiting for an administrator to confirm and process the refund.</p>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Order info --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Order</h2>
                </div>
                <div class="p-5 text-sm">
                    @if ($order)
                        <p class="font-medium text-gray-800" dir="ltr">
                            <a href="{{ route('management.orders.show', $order->id) }}" class="text-brand-700 hover:underline">{{ $order->order_number }}</a>
                        </p>
                        <p class="mt-2 text-gray-600">Payment: {{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}</p>
                        <p class="mt-1 text-gray-600">Payment status: {{ ucfirst($order->payment_status) }}</p>
                        <p class="mt-1 text-gray-600">Total: {{ number_format((float) $order->total, 2) }} SAR</p>
                    @else
                        <p class="text-gray-500">Order unavailable.</p>
                    @endif
                </div>
            </div>

            {{-- Customer --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Customer</h2>
                </div>
                <div class="p-5 text-sm">
                    @if ($returnRequest->user)
                        <p class="font-medium text-gray-800">{{ $returnRequest->user->name }}</p>
                        <p class="text-xs text-gray-400" dir="ltr">{{ $returnRequest->user->email }}</p>
                    @else
                        <p class="text-gray-500">Customer unavailable.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
