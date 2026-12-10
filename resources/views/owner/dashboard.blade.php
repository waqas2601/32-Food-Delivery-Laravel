<x-app-layout title="Restaurant dashboard">
    <div class="page py-8">
        <x-page-header title="Dashboard" :subtitle="'Welcome back, '.auth()->user()->name.' — here is how today is going.'">
            <a href="{{ route('owner.restaurants.create') }}" class="btn btn-secondary">+ New restaurant</a>
            <a href="{{ route('owner.orders.index', ['status' => 'active']) }}" class="btn btn-primary">Manage live orders</a>
        </x-page-header>

        @if ($restaurants->isEmpty())
            <x-empty-state class="mt-8" icon="🏪" title="Set up your first restaurant" text="Create your restaurant profile, add your menu, and start receiving orders.">
                <a href="{{ route('owner.restaurants.create') }}" class="btn btn-primary">Create restaurant</a>
            </x-empty-state>
        @else
            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-stat-card label="Today's orders" :value="$stats['orders_today']" icon="🧾" tone="blue" hint="Since midnight" />
                <x-stat-card label="Today's income" :value="money($stats['income_today'])" icon="💰" tone="green" hint="Excludes cancelled orders" />
                <x-stat-card label="Active orders" :value="$stats['active']" icon="🔥" tone="brand" hint="Need your attention" />
                <x-stat-card label="Last 30 days" :value="money($stats['income_month'])" icon="📈" tone="violet" hint="Income, excl. cancelled" />
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_24rem]">
                <section class="min-w-0">
                    <h2 class="mb-3 text-xl font-extrabold">Today's orders</h2>
                    @if ($todayOrders->isEmpty())
                        <x-empty-state icon="☕" title="No orders yet today" text="New orders will appear here as soon as customers place them." />
                    @else
                        <div class="table-wrap">
                            <table class="table">
                                <thead><tr><th>Order</th><th class="hidden sm:table-cell">Customer</th><th>Total</th><th>Status</th><th class="text-right">Action</th></tr></thead>
                                <tbody>
                                    @foreach ($todayOrders as $order)
                                        <tr>
                                            <td>
                                                <a href="{{ route('orders.show', $order) }}" class="font-bold text-stone-900 hover:text-brand-600">#{{ $order->number }}</a>
                                                <p class="text-xs text-stone-500">{{ $order->placed_at->format('g:i A') }} · {{ $order->restaurant->name }}</p>
                                            </td>
                                            <td class="hidden sm:table-cell">{{ $order->customer->name }}<p class="text-xs text-stone-500">{{ $order->items_count }} {{ Str::plural('item', $order->items_count) }}</p></td>
                                            <td class="font-semibold">{{ money($order->total) }}</td>
                                            <td><x-status-badge :status="$order->status" /></td>
                                            <td class="text-right">
                                                @if ($order->nextStatus())
                                                    <form method="POST" action="{{ route('owner.orders.status', $order) }}" class="inline">@csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="{{ $order->nextStatus() }}">
                                                        <button class="btn btn-primary btn-sm whitespace-nowrap">→ {{ \App\Models\Order::LABELS[$order->nextStatus()] }}</button>
                                                    </form>
                                                @else
                                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost btn-sm">View</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <div class="min-w-0 space-y-6">
                    <section class="card card-pad">
                        <h2 class="font-extrabold">Income — last 7 days</h2>
                        @php $max = max($chart->max('value'), 1); @endphp
                        <div class="mt-4 flex h-40 items-end gap-2" role="img" aria-label="Bar chart of income over the last 7 days">
                            @foreach ($chart as $bar)
                                <div class="flex h-full flex-1 flex-col items-center justify-end gap-1" title="{{ $bar['label'] }}: {{ money($bar['value']) }}">
                                    <span class="text-[10px] font-semibold text-stone-500">{{ $bar['value'] > 0 ? '$'.round($bar['value']) : '' }}</span>
                                    <div class="w-full rounded-t-lg bg-gradient-to-t from-brand-500 to-brand-300" style="height: {{ max(($bar['value'] / $max) * 78, $bar['value'] > 0 ? 4 : 1) }}%"></div>
                                    <span class="text-xs text-stone-500">{{ $bar['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="card card-pad">
                        <h2 class="font-extrabold">Your restaurants</h2>
                        <ul class="mt-3 divide-y divide-stone-100">
                            @foreach ($restaurants as $r)
                                <li class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold">{{ $r->name }}</p>
                                        <p class="text-xs text-stone-500">{{ $r->rating() ? '★ '.number_format($r->rating(), 1).' · ' : '' }}{{ $r->reviews_count }} reviews · {{ $r->isOpenNow() ? 'Open' : 'Closed' }}</p>
                                    </div>
                                    <a href="{{ route('owner.menu.index', $r) }}" class="btn btn-secondary btn-sm">Menu</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
