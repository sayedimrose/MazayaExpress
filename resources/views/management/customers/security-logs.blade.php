@extends('management.layouts.app')

@section('title', 'Customer Security Logs')
@section('page_title', 'Customer Security Logs')

@section('content')
    <div class="w-full">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Customer Security Logs</h1>
                <p class="mt-1 text-sm text-gray-500">Login attempts, security events, account changes, sessions, and registered devices of storefront customers.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('management.customers.security-logs.export', request()->query()) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Export CSV
                </a>
                <form method="POST" action="{{ route('management.customers.security-logs.retention') }}"
                      onsubmit="return confirm('Delete log entries older than the selected age? This cannot be undone.')"
                      class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-1.5 shadow-sm">
                    @csrf
                    <select name="tab" class="rounded-md border border-gray-200 bg-white px-2 py-1 text-xs text-gray-600 outline-none focus:border-brand-500">
                        <option value="all">All log types</option>
                        <option value="security_events" @selected($tab === 'security_events')>Security events</option>
                        <option value="login_attempts" @selected($tab === 'login_attempts')>Login attempts</option>
                        <option value="account_changes" @selected($tab === 'account_changes')>Account changes</option>
                        <option value="sessions" @selected($tab === 'sessions')>Sessions</option>
                        <option value="devices" @selected($tab === 'devices')>Registered devices</option>
                    </select>
                    <input type="number" name="days" min="1" max="3650" value="90" required
                           class="w-16 rounded-md border border-gray-200 bg-white px-2 py-1 text-xs text-gray-600 outline-none focus:border-brand-500" title="Retain last N days">
                    <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">Retention cleanup</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        {{-- Tabs --}}
        <div class="mb-4 flex flex-wrap items-center gap-1 border-b border-gray-200">
            @php
                $tabs = [
                    'security_events' => 'Security Events',
                    'login_attempts' => 'Login Attempts',
                    'account_changes' => 'Account Changes',
                    'sessions' => 'Sessions',
                    'devices' => 'Registered Devices',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('management.customers.security-logs', array_merge(request()->except(['tab', 'page']), ['tab' => $key])) }}"
                   class="rounded-t-lg border-b-2 px-4 py-2 text-sm font-medium transition {{ $tab === $key ? 'border-brand-700 bg-white text-brand-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    {{ $label }}
                    <span class="ml-1 rounded-full bg-gray-100 px-1.5 py-0.5 text-[10px] font-semibold text-gray-500">{{ $totals[$key] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('management.customers.security-logs') }}" class="mb-4 flex flex-wrap items-end gap-2 rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="min-w-[200px] flex-1">
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Email, IP, device, description..."
                       class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            @if ($tab === 'security_events')
                <div>
                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Severity</label>
                    <select name="severity" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                        <option value="">All severities</option>
                        @foreach (['high', 'medium', 'low'] as $s)
                            <option value="{{ $s }}" @selected(request('severity') === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if (in_array($tab, ['security_events', 'login_attempts']))
                <div>
                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">Status</label>
                    <select name="status" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                        <option value="">All statuses</option>
                        @if ($tab === 'security_events')
                            <option value="open" @selected(request('status') === 'open')>Open</option>
                            <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
                        @else
                            <option value="success" @selected(request('status') === 'success')>Success</option>
                            <option value="failure" @selected(request('status') === 'failure')>Failure</option>
                        @endif
                    </select>
                </div>
            @endif
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
            </div>
            <div>
                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-gray-400">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-brand-500">
            </div>
            <div class="flex items-center gap-2 pb-0.5">
                <button type="submit" class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-800">Apply</button>
                <a href="{{ route('management.customers.security-logs', ['tab' => $tab]) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            @if ($paginator->total() > 0)
                <form method="POST" action="{{ route('management.customers.security-logs.bulk-delete') }}"
                      onsubmit="return confirm('Delete the selected entries? This cannot be undone.')">
                    @csrf
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                            <tr class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
                                <th class="px-4 py-3"><input type="checkbox" onclick="document.querySelectorAll('input[name^=ids]').forEach(c => c.checked = this.checked)" class="h-4 w-4 rounded border-gray-300 text-brand-700 focus:ring-brand-500"></th>
                                @if ($tab === 'security_events')
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3">Event</th>
                                    <th class="px-4 py-3">Severity</th>
                                    <th class="px-4 py-3">Description</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">IP Address</th>
                                    <th class="px-4 py-3">When</th>
                                @elseif ($tab === 'login_attempts')
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Type</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Failure reason</th>
                                    <th class="px-4 py-3">IP Address</th>
                                    <th class="px-4 py-3">When</th>
                                @elseif ($tab === 'account_changes')
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3">Event</th>
                                    <th class="px-4 py-3">Field</th>
                                    <th class="px-4 py-3">Old value</th>
                                    <th class="px-4 py-3">New value</th>
                                    <th class="px-4 py-3">IP Address</th>
                                    <th class="px-4 py-3">When</th>
                                @elseif ($tab === 'sessions')
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3">Device</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">IP Address</th>
                                    <th class="px-4 py-3">Login at</th>
                                    <th class="px-4 py-3">Last activity</th>
                                    <th class="px-4 py-3">Logged out</th>
                                @else
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3">Device</th>
                                    <th class="px-4 py-3">Type</th>
                                    <th class="px-4 py-3">OS</th>
                                    <th class="px-4 py-3">Browser</th>
                                    <th class="px-4 py-3">IP Address</th>
                                    <th class="px-4 py-3">Trusted</th>
                                    <th class="px-4 py-3">Last used</th>
                                @endif
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                            </thead>
                            <tbody id="sl-tbody" class="divide-y divide-gray-50">
                            @include('management.customers.security-logs-rows', ['rows' => $paginator->items()])
                            </tbody>
                        </table>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
                        <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">Delete selected</button>
                        <div class="text-xs text-gray-400">{{ $paginator->total() }} entries</div>
                    </div>
                </form>
                <div id="sl-sentinel"
                     data-url="{{ route('management.customers.security-logs.load-more', array_merge(request()->except(['page']), ['tab' => $tab])) }}"
                     data-has-more="{{ $paginator->hasMorePages() ? '1' : '0' }}"
                     data-next-page="{{ $paginator->currentPage() + 1 }}"
                     class="border-t border-gray-100 px-4 py-3 text-center text-xs text-gray-400">
                    {{ $paginator->hasMorePages() ? 'Scroll to load more…' : 'End of results.' }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-600">No records found</p>
                    <p class="mt-1 text-xs text-gray-400">Try adjusting the filters above.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sentinel = document.getElementById('sl-sentinel');
            if (!sentinel) return;

            if (sentinel.dataset.hasMore !== '1') return;

            let loading = false;
            const tbody = document.getElementById('sl-tbody');

            const io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting || loading) return;
                    loading = true;
                    sentinel.textContent = 'Loading more…';

                    const url = sentinel.dataset.url + '&page=' + sentinel.dataset.nextPage;
                    fetch(url, {headers: {'Accept': 'application/json'}})
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            if (!data.html) {
                                sentinel.dataset.hasMore = '0';
                                sentinel.textContent = 'End of results.';
                                io.unobserve(sentinel);
                                return;
                            }
                            const tmp = document.createElement('tbody');
                            tmp.innerHTML = data.html;
                            while (tmp.firstChild) tbody.appendChild(tmp.firstChild);

                            sentinel.dataset.nextPage = data.nextPage;
                            if (data.hasMore) {
                                sentinel.textContent = 'Scroll to load more…';
                            } else {
                                sentinel.dataset.hasMore = '0';
                                sentinel.textContent = 'End of results.';
                                io.unobserve(sentinel);
                            }
                            loading = false;
                        })
                        .catch(function () {
                            sentinel.textContent = 'Failed to load more. Scroll to retry.';
                            loading = false;
                        });
                });
            }, {rootMargin: '300px'});

            io.observe(sentinel);
        });
    </script>
@endpush
