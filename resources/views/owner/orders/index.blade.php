@php $tabs = ['' => 'All', 'active' => 'Active', 'placed' => 'Placed', 'preparing' => 'Preparing', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled']; @endphp
<x-app-layout title="Orders">
    <div class="page py-8">
        <x-page-header title="Orders" subtitle="Everything customers ordered from your restaurants." />

        <div class="mt-5 flex gap-2 overflow-x-auto pb-1">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('owner.orders.index', $key ? ['status' => $key] : []) }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ ($status ?? '') === (string) $key ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 ring-1 ring-stone-200 hover:bg-stone-50' }}">{{ $label }}</a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <x-empty-state class="mt-6" icon="🧾" title="No orders here" text="Nothing matches this filter right now." />
        @else
            <div class="table-wrap mt-5">
                <table class="table">
                    <thead><tr><th>Order</th><th class="hidden md:table-cell">Customer</th><th class="hidden lg:table-cell">Placed</th><th>Total</th><th>Status</th><th class="text-right">Action</th></tr></thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td><a href="{{ route('orders.show', $order) }}" class="font-bold hover:text-brand-600">#{{ $order->number }}</a><p class="text-xs text-stone-500">{{ $order->restaurant->name }} · {{ $order->items_count }} {{ Str::plural('item', $order->items_count) }}</p></td>
                                <td class="hidden md:table-cell">{{ $order->customer->name }}</td>
                                <td class="hidden text-stone-500 lg:table-cell">{{ $order->placed_at->format('M j, g:i A') }}</td>
                                <td class="font-semibold">{{ money($order->total) }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1.5">
                                    @if ($order->nextStatus())
                                        <form method="POST" action="{{ route('owner.orders.status', $order) }}">@csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $order->nextStatus() }}">
                                            <button class="btn btn-primary btn-sm whitespace-nowrap">→ {{ \App\Models\Order::LABELS[$order->nextStatus()] }}</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost btn-sm">View</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @endif
    </div>
</x-app-layout>
