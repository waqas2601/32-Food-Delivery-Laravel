<x-app-layout title="Admin dashboard">
    <div class="page py-8">
        <x-page-header title="Admin dashboard" subtitle="A bird's-eye view of the whole platform." />

        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Total orders" :value="number_format($stats['orders'])" icon="🧾" tone="blue" :hint="$stats['orders_today'].' today · '.$stats['active_orders'].' in progress'" />
            <x-stat-card label="Total income" :value="money($stats['income'])" icon="💰" tone="green" :hint="money($stats['income_today']).' today (excl. cancelled)'" />
            <x-stat-card label="Users" :value="number_format($stats['users'])" icon="👥" tone="violet" :hint="$stats['customers'].' customers'" />
            <x-stat-card label="Restaurants" :value="number_format($stats['restaurants'])" icon="🏪" tone="brand" hint="Across all owners" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_24rem]">
            <section class="card card-pad min-w-0">
                <div class="flex items-center justify-between"><h2 class="font-extrabold">Income — last 14 days</h2><span class="text-xs text-stone-400">Excludes cancelled orders</span></div>
                @php $max = max($chart->max('value'), 1); @endphp
                <div class="mt-5 flex h-52 items-end gap-1.5 sm:gap-2" role="img" aria-label="Bar chart of income over the last 14 days">
                    @foreach ($chart as $bar)
                        <div class="group relative flex flex-1 flex-col items-center justify-end gap-1" style="height: 100%">
                            <div class="pointer-events-none absolute -top-9 z-10 hidden whitespace-nowrap rounded-lg bg-stone-900 px-2 py-1 text-xs font-semibold text-white group-hover:block">{{ $bar['label'] }}: {{ money($bar['value']) }} · {{ $bar['orders'] }} orders</div>
                            <div class="w-full rounded-t-md bg-gradient-to-t from-brand-500 to-brand-300 transition group-hover:from-brand-600" style="height: {{ max(($bar['value'] / $max) * 88, $bar['value'] > 0 ? 3 : 0.5) }}%"></div>
                            <span class="hidden text-[10px] text-stone-500 sm:block">{{ explode(' ', $bar['label'])[0] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card card-pad">
                <h2 class="font-extrabold">Orders by status</h2>
                @php $totalOrders = max($statusCounts->sum(), 1); @endphp
                <ul class="mt-4 space-y-3">
                    @foreach (\App\Models\Order::LABELS as $key => $label)
                        @php $c = $statusCounts[$key] ?? 0; @endphp
                        <li>
                            <div class="flex items-center justify-between text-sm"><x-status-badge :status="$key" /><span class="font-bold">{{ $c }}</span></div>
                            <div class="mt-1.5 h-1.5 rounded-full bg-stone-100"><div class="h-1.5 rounded-full {{ ['placed' => 'bg-sky-400', 'preparing' => 'bg-amber-400', 'out_for_delivery' => 'bg-violet-400', 'delivered' => 'bg-emerald-500', 'cancelled' => 'bg-rose-400'][$key] }}" style="width: {{ round($c / $totalOrders * 100) }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="min-w-0">
                <h2 class="mb-3 text-lg font-extrabold">Top restaurants by income</h2>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Restaurant</th><th>Orders</th><th class="text-right">Income</th></tr></thead>
                        <tbody>
                            @foreach ($topRestaurants as $r)
                                <tr><td class="font-semibold">{{ $r->name }}<p class="text-xs font-normal text-stone-500">{{ $r->cuisine }}</p></td><td>{{ $r->orders_count }}</td><td class="text-right font-bold">{{ money($r->revenue) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="min-w-0">
                <div class="mb-3 flex items-center justify-between"><h2 class="text-lg font-extrabold">Recent orders</h2><a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">View all →</a></div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Order</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach ($recent as $o)
                                <tr><td><a href="{{ route('orders.show', $o) }}" class="font-bold hover:text-brand-600">#{{ $o->number }}</a><p class="text-xs text-stone-500">{{ $o->customer->name }} → {{ $o->restaurant->name }}</p></td><td class="font-semibold">{{ money($o->total) }}</td><td><x-status-badge :status="$o->status" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
