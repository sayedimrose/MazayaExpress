@foreach ($rows as $row)
    @php
        $userTypeBadge = 'bg-teal-100 text-teal-700';
    @endphp
    <tr class="transition hover:bg-gray-50/70">
        <td class="px-4 py-3"><input type="checkbox" name="ids[]" value="{{ $row->user_type }}:{{ $row->id }}" class="h-4 w-4 rounded border-gray-300 text-brand-700 focus:ring-brand-500"></td>
        <td class="px-4 py-3">
            <span class="block font-medium text-gray-800">{{ $row->user_name ?? '—' }}</span>
            <span class="block text-[11px] text-gray-400">{{ $row->user_email ?? '' }}</span>
            <span class="mt-0.5 inline-block rounded-full px-1.5 py-0.5 text-[10px] font-semibold {{ $userTypeBadge }}">Management</span>
        </td>

        @if ($tab === 'login_attempts')
            <td class="px-4 py-3 font-medium text-gray-700">{{ $row->identifier }}</td>
            <td class="px-4 py-3">
                @if ($row->status === 'success')
                    <span class="inline-block rounded-full bg-green-100 px-2.5 py-0.5 text-[11px] font-semibold text-green-700">Success</span>
                @else
                    <span class="inline-block rounded-full bg-red-100 px-2.5 py-0.5 text-[11px] font-semibold text-red-700">Failure</span>
                @endif
            </td>
            <td class="max-w-[220px] truncate px-4 py-3 text-gray-600" title="{{ $row->failure_reason }}">{{ $row->failure_reason ?? '—' }}</td>
        @else
            <td class="px-4 py-3">
                <span class="rounded-md bg-gray-100 px-2 py-1 text-[11px] font-semibold text-gray-600">{{ $row->event_type }}</span>
            </td>
            <td class="px-4 py-3">
                @php
                    $sev = match ($row->severity) {
                        'high', 'critical' => 'bg-red-100 text-red-700',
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
        @endif

        <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $row->ip_address ?? '—' }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $row->created_at?->format('M d, Y H:i') }}</td>
        <td class="px-4 py-3 text-right">
            <div class="flex items-center justify-end gap-1">
                @if ($tab === 'security_events' && !$row->is_resolved)
                    <form method="POST" action="{{ route('management.users.security-logs.resolve', [$row->user_type, $row->id]) }}">
                        @csrf @method('PATCH')
                        <button type="submit" title="Mark as resolved" class="rounded-md p-1.5 text-green-600 transition hover:bg-green-50">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('management.users.security-logs.destroy', [$tab, $row->user_type, $row->id]) }}"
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
