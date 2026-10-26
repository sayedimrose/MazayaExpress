@php
    $channelBadges = [
        'email' => 'bg-blue-100 text-blue-700',
        'sms' => 'bg-green-100 text-green-700',
        'whatsapp' => 'bg-emerald-100 text-emerald-700',
        'push' => 'bg-purple-100 text-purple-700',
        'browser' => 'bg-amber-100 text-amber-700',
        'in_app' => 'bg-teal-100 text-teal-700',
    ];
    $statusBadges = [
        'queued' => 'bg-amber-100 text-amber-700',
        'sent' => 'bg-green-100 text-green-700',
        'failed' => 'bg-red-100 text-red-700',
        'skipped' => 'bg-gray-200 text-gray-700',
    ];
@endphp
@foreach ($notifications as $notification)
    <tr class="transition hover:bg-gray-50">
        <td class="px-4 py-3">
            @php
                $customer = $notification->user;
            @endphp
            @if ($customer)
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">
                        {{ strtoupper(substr($customer->name ?? $customer->username ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $customer->name ?? '—' }}</p>
                        <p class="max-w-[200px] truncate text-xs text-gray-400" dir="ltr">{{ $customer->email ?? '' }}</p>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-400">?</div>
                    <div>
                        <p class="font-medium text-gray-500">Guest</p>
                        <p class="max-w-[200px] truncate text-xs text-gray-400" dir="ltr">{{ $notification->metadata['email'] ?? '' }}</p>
                    </div>
                </div>
            @endif
        </td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                {{ $typeLabels[$notification->type] ?? ucwords(str_replace('_', ' ', $notification->type)) }}
            </span>
        </td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ $channelBadges[$notification->channel] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $channelLabels[$notification->channel] ?? $notification->channel }}
            </span>
        </td>
        <td class="px-4 py-3">
            <p class="max-w-[280px] truncate text-xs text-gray-600" title="{{ $notification->message }}">{{ $notification->message }}</p>
            @if ($notification->title)
                <p class="max-w-[280px] truncate text-[11px] text-gray-400" title="{{ $notification->title }}">{{ $notification->title }}</p>
            @endif
        </td>
        <td class="px-4 py-3">
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ $statusBadges[$notification->status] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $notification->status }}
            </span>
        </td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $notification->sent_at?->format('M d, Y H:i') ?? '—' }}</td>
        <td class="px-4 py-3 text-xs text-gray-600">{{ $notification->read_at?->format('M d, Y H:i') ?? '—' }}</td>
    </tr>
@endforeach
