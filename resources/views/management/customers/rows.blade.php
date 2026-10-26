@php
    $statusBadges = [
        'active' => 'bg-green-100 text-green-700',
        'inactive' => 'bg-gray-100 text-gray-600',
        'suspended' => 'bg-amber-100 text-amber-700',
        'banned' => 'bg-red-100 text-red-700',
    ];
    $verifiedBadge = fn ($v) => $v ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500';
@endphp
@foreach ($customers as $customer)
    <tr class="transition hover:bg-gray-50">
        <td class="px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">
                    {{ strtoupper(substr($customer->name ?? $customer->username ?? '?', 0, 1)) }}
                </div>
                <div>
                    <p class="font-medium text-gray-800">{{ $customer->name ?? '—' }}</p>
                    <p class="max-w-[220px] truncate text-xs text-gray-400" dir="ltr">{{ $customer->email ?? '' }}</p>
                    @if ($customer->phone)
                        <p class="max-w-[220px] truncate text-xs text-gray-400" dir="ltr">{{ $customer->phone }}</p>
                    @endif
                </div>
            </div>
        </td>
        <td class="px-4 py-3 text-xs text-gray-600" dir="ltr">{{ $customer->username ?? '—' }}</td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $verifiedBadge($customer->email_verified_at) }}">
                {{ $customer->email_verified_at ? 'Verified' : 'Unverified' }}
            </span>
        </td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $verifiedBadge($customer->phone_verified_at) }}">
                {{ $customer->phone_verified_at ? 'Verified' : 'Unverified' }}
            </span>
        </td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusBadges[$customer->status] ?? 'bg-gray-100 text-gray-600' }}">
                {{ ucfirst($customer->status) }}
            </span>
        </td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $customer->last_login_at?->format('M d, Y H:i') ?? '—' }}</td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $customer->created_at?->format('M d, Y') ?? '—' }}</td>
    </tr>
@endforeach
