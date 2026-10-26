<aside
    class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-brand-800 text-brand-100 shadow-xl transition-transform duration-200"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    {{-- Logo --}}
    <a href="{{ url('/management') }}" class="flex items-center gap-3 border-b border-brand-700/60 px-5 py-4">
        <img src="/images/Icon.png" alt="Hyper Mazaya" class="h-9 w-9 rounded-lg bg-white/10 object-contain p-1">
        <div class="leading-tight">
            <p class="text-sm font-bold tracking-wide text-white">Hyper Mazaya</p>
            <p class="text-xs text-brand-200/80">Management Panel</p>
        </div>
    </a>

    @php
        $nav = [
            'customers' => [
                'label' => 'Customers',
                'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
                'items' => [
                    ['label' => 'Customers List', 'href' => route('management.customers'), 'route' => 'management.customers'],
                    ['label' => 'Customer Notifications', 'href' => route('management.customers.notifications'), 'route' => 'management.customers.notifications'],
                    ['label' => 'Customer Memberships', 'href' => '#'],
                    ['label' => 'Customer Activities', 'href' => route('management.customers.activities'), 'route' => 'management.customers.activities'],
                    ['label' => 'Customer Security Logs', 'href' => route('management.customers.security-logs'), 'route' => 'management.customers.security-logs'],
                ],
            ],
            'orders' => [
                'label' => 'Orders',
                'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                'items' => [
                    ['label' => 'Orders Management', 'href' => route('management.orders'), 'route' => 'management.orders'],
                    ['label' => 'Order Insights', 'href' => route('management.orders.summary'), 'route' => 'management.orders.summary'],
                ],
            ],
            'returns' => [
                'label' => 'Returns & Refunds',
                'icon' => 'M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3',
                'items' => [
                    ['label' => 'Returns Management', 'href' => route('management.returns'), 'route' => 'management.returns'],
                ],
            ],
            'catalog' => [
                'label' => 'Catalog',
                'icon' => 'M4 7v10c0 1.657 1.343 3 3 3h10c1.657 0 3-1.343 3-3V7c0-1.657-1.343-3-3-3H7c-1.657 0-3 1.343-3 3zm3 3h10M7 13h10M7 16h6',
                'items' => [
                    ['label' => 'Validate Items Images', 'href' => route('management.items.images'), 'route' => 'management.items.images'],
                    ['label' => 'Offers', 'href' => route('management.offers'), 'route' => 'management.offers'],
                    ['label' => 'Finest Products', 'href' => route('management.featured'), 'route' => 'management.featured'],
                    ['label' => 'Announcements (Popups)', 'href' => route('management.announcements'), 'route' => 'management.announcements'],
                ],
            ],
            'access' => [
                'label' => 'Access & Controls',
                'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'items' => [
                    ['label' => 'Manage Users', 'href' => route('management.users'), 'route' => 'management.users'],
                    ['label' => 'Users Activities', 'href' => route('management.users.activities'), 'route' => 'management.users.activities'],
                    ['label' => 'User Security Logs', 'href' => route('management.users.security-logs'), 'route' => 'management.users.security-logs'],
                ],
            ],
        ];
        $activeRoute = request()->route()?->getName() ?? '';
    @endphp

    {{-- Nav --}}
    <nav class="scrollbar-hide flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
        <a href="{{ url('/management') }}" class="flex items-center gap-3 rounded-lg bg-brand-700 px-3 py-2 font-medium text-white shadow">
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4h6v4a1 1 0 001 1h3a1 1 0 001-1V10" /></svg>
            Dashboard
        </a>

        @foreach ($nav as $key => $group)
            @php
                $groupActive = collect($group['items'])->contains(fn ($item) => isset($item['route']) && str_starts_with($activeRoute, $item['route']));
            @endphp
            <div x-data="{ open: {{ $groupActive ? 'true' : 'false' }} }">
                <button
                    type="button"
                    @click="open = !open"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left {{ $groupActive ? 'bg-brand-700/60 text-white' : 'text-brand-100/85' }} transition hover:bg-brand-700/50 hover:text-white"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $group['icon'] }}" /></svg>
                    <span class="flex-1">{{ $group['label'] }}</span>
                    <svg :class="open ? 'rotate-180' : ''" class="h-3.5 w-3.5 shrink-0 text-brand-300/60 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                </button>

                <div x-show="open" x-cloak x-transition>
                    @php
                        $activeItemHref = null;
                        $bestLen = -1;
                        foreach ($group['items'] as $g) {
                            if (isset($g['route']) && $g['route'] !== '' && str_starts_with($activeRoute, $g['route']) && strlen($g['route']) > $bestLen) {
                                $bestLen = strlen($g['route']);
                                $activeItemHref = $g['href'];
                            }
                        }
                    @endphp
                    <div class="ml-4 mt-1 space-y-0.5 border-l border-brand-700/60 pl-3">
                        @foreach ($group['items'] as $item)
                            @php
                                $itemActive = ($item['href'] === $activeItemHref);
                            @endphp
                            <a href="{{ $item['href'] }}" class="block rounded-md px-2 py-1.5 text-[13px] {{ $itemActive ? 'bg-brand-700/60 font-medium text-white' : 'text-brand-100/70' }} transition hover:bg-brand-700/50 hover:text-white">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </nav>

    {{-- Footer links --}}
    <div class="border-t border-brand-700/60 p-3 text-sm">
        <a href="{{ url('/') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-brand-100/80 transition hover:bg-brand-700/50 hover:text-white">
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
            Back to Store
        </a>
    </div>
</aside>
