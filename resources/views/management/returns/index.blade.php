@extends('management.layouts.app')

@section('title', 'Returns & Refunds')
@section('page_title', 'Returns & Refunds')

@section('content')
    @php
        $mgmtUser = Auth::guard('management')->user();
        $statusFilters = [
            '' => 'All',
            \App\Models\ReturnRequest::STATUS_PENDING_REVIEW => 'Pending Review',
            \App\Models\ReturnRequest::STATUS_APPROVED_PENDING_ADMIN => 'Awaiting Admin',
            \App\Models\ReturnRequest::STATUS_REFUNDED => 'Refunded',
            \App\Models\ReturnRequest::STATUS_REJECTED => 'Rejected',
        ];
    @endphp

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif
    @if (session('info'))
        <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">{{ session('info') }}</div>
    @endif

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Returns & Refunds</h1>
            <p class="mt-1 text-sm text-gray-500">Track customer return requests. All staff can view — only administrators can confirm and refund.</p>
        </div>
    </div>

    <div class="mb-4 flex flex-wrap gap-2">
        @foreach ($statusFilters as $value => $label)
            <a href="{{ route('management.returns', ['status' => $value]) }}"
               class="rounded-full px-3 py-1.5 text-xs font-medium {{ $status === $value ? 'bg-brand-700 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Refund</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Requested</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($returns as $rr)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400">{{ $rr->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800" dir="ltr">{{ $rr->order?->order_number ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $rr->user?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $rr->type === 'full' ? 'bg-purple-100 text-purple-700' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ ucfirst($rr->type) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ number_format((float) $rr->refund_amount, 2) }} <span class="text-xs text-gray-400">SAR</span></td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ \App\Models\ReturnRequest::statusBadge($rr->status) }}">
                                {{ \App\Models\ReturnRequest::statusLabel($rr->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $rr->created_at?->format('M d, Y H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('management.returns.show', $rr->id) }}" class="font-medium text-brand-700 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400">No return requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $returns->links() }}
    </div>
@endsection
