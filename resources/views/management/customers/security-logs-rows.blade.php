@foreach ($rows as $row)
    @php
        $customer = $row->user ? $row->user->name . ' (' . $row->user->email . ')' : ($row->email ?? '—');
    @endphp
    <tr class="transition hover:bg-gray-50/70">
        <td class="px-4 py-3"><input type="checkbox" name="ids[]" value="{{ $row->id }}" class="h-4 w-4 rounded border-gray-300 text-brand-700 focus:ring-brand-500"></td>
        <td class="px-4 py-3 font-medium text-gray-800">{{ $customer }}</td>

        @if ($tab === 'security_events')
            <td class="px-4 py-3">
                <span class="rounded-md bg-gray-100 px-2 py-1 text-[11px] font-semibold text-gray-600">{{ $row->event_type }}</span>
            </td>
            <td class="px-4 py-3">
                @php
                    $sev = match ($row->severity) {
                        'high' => 'bg-red-100 text-red-700',
                        'low' => 'bg-blue-100 text-blue-700',
                        default => 'bg-amber-100 text-amber-700',
                    };
                @endphp
                <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold uppercase {{ $sev }}">{{ $row->severity }}</span>
            </td>
            <td class="max-w-[280px] truncate px-4 py-3 text-gray-600" title="{{ $row->description }}">{{ $row->description }}</td>
            <td class="px-4 py-3">
                @if ($row->is_resolved)
                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-[11px] font-semibold text-green-700">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        Resolved
                    </span>
                @else
                    <span class="inline-block rounded-full bg-red-100 px-2.5 py-0.5 text-[11px] font-semibold text-red-700">Open</span>
                @endif
            </td>
            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $row->ip_address ?? '—' }}</td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $row->created_at?->format('M d, Y H:i') }}</td>
        @elseif ($tab === 'login_attempts')
            <td class="px-4 py-3 text-gray-600">{{ $row->email }}</td>
            <td class="px-4 py-3">
                <span class="rounded-md bg-gray-100 px-2 py-1 text-[11px] font-semibold text-gray-600">{{ $row->attempt_type }}</span>
            </td>
            <td class="px-4 py-3">
                @if ($row->status === 'success')
                    <span class="inline-block rounded-full bg-green-100 px-2.5 py-0.5 text-[11px] font-semibold text-green-700">Success</span>
                @else
                    <span class="inline-block rounded-full bg-red-100 px-2.5 py-0.5 text-[11px] font-semibold text-red-700">Failure</span>
                @endif
            </td>
            <td class="max-w-[220px] truncate px-4 py-3 text-gray-600" title="{{ $row->failure_reason }}">{{ $row->failure_reason ?? '—' }}</td>
            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $row->ip_address ?? '—' }}</td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $row->created_at?->format('M d, Y H:i') }}</td>
        @elseif ($tab === 'account_changes')
            <td class="px-4 py-3">
                <span class="rounded-md bg-gray-100 px-2 py-1 text-[11px] font-semibold text-gray-600">{{ $row->event_type }}</span>
            </td>
            <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $row->table_name }}.{{ $row->field_name }}</td>
            <td class="max-w-[160px] truncate px-4 py-3 font-mono text-xs text-gray-500" title="{{ $row->old_value }}">{{ $row->old_value ?? '—' }}</td>
            <td class="max-w-[160px] truncate px-4 py-3 font-mono text-xs text-gray-700" title="{{ $row->new_value }}">{{ $row->new_value ?? '—' }}</td>
            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $row->ip_address ?? '—' }}</td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $row->created_at?->format('M d, Y H:i') }}</td>
        @elseif ($tab === 'sessions')
            <td class="px-4 py-3 text-gray-600">
                <span class="block font-medium text-gray-800">{{ $row->device?->device_name ?? 'Unknown Device' }}</span>
                @if ($row->device)
                    <span class="text-[11px] text-gray-400">{{ $row->device->device_os }} · {{ $row->device->browser }}</span>
                @endif
            </td>
            <td class="px-4 py-3">
                @if ($row->is_active)
                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-[11px] font-semibold text-green-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Active
                    </span>
                @else
                    <span class="inline-block rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-semibold text-gray-500">Ended</span>
                @endif
            </td>
            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $row->ip_address ?? '—' }}</td>
            <td class="px-4 py-3 text-gray-600">{{ $row->login_at?->format('M d, Y H:i') }}</td>
            <td class="px-4 py-3 text-gray-600">{{ $row->last_activity_at?->format('M d, Y H:i') }}</td>
            <td class="px-4 py-3 text-gray-400">{{ $row->logout_at?->format('M d, Y H:i') ?? '—' }}</td>
        @elseif ($tab === 'devices')
            <td class="px-4 py-3 text-gray-600">
                <span class="block font-medium text-gray-800">{{ $row->device_name }}</span>
            </td>
            <td class="px-4 py-3 text-gray-600">{{ $row->device_type }}</td>
            <td class="px-4 py-3 text-gray-600">{{ $row->device_os }}</td>
            <td class="px-4 py-3 text-gray-600">{{ $row->browser }}</td>
            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $row->ip_address ?? '—' }}</td>
            <td class="px-4 py-3">
                @if ($row->is_trusted)
                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-[11px] font-semibold text-green-700">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        Trusted
                    </span>
                @else
                    <span class="inline-block rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-semibold text-gray-500">Standard</span>
                @endif
            </td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $row->last_used_at?->format('M d, Y H:i') }}</td>
        @endif

        <td class="px-4 py-3 text-right">
            <div class="flex items-center justify-end gap-1">
                @if ($tab === 'security_events' && !$row->is_resolved)
                    <form method="POST" action="{{ route('management.customers.security-logs.resolve', $row->id) }}">
                        @csrf @method('PATCH')
                        <button type="submit" title="Mark as resolved" class="rounded-md p-1.5 text-green-600 transition hover:bg-green-50">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('management.customers.security-logs.destroy', [$tab, $row->id]) }}"
                      onsubmit="return confirm('Delete this log entry?')">
                    @csrf
                    <button type="submit" title="Delete" class="rounded-md p-1.5 text-red-600 transition hover:bg-red-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@endforeach
