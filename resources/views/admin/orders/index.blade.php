@php $tabs = ['' => 'All', 'placed' => 'Placed', 'preparing' => 'Preparing', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled']; @endphp
<x-app-layout title="All orders">
    <div class="page py-8">
        <x-page-header title="All orders" subtitle="Every order placed on the platform." />

        <form method="GET" class="mt-5 flex max-w-md gap-2" role="search" data-no-loading>
            @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <label for="q" class="sr-only">Search</label>
            <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Order #, customer or restaurant…" class="input">
            <button class="btn btn-dark">Search</button>
        </form>
        <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => $q])) }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ ($status ?? '') === (string) $key ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 ring-1 ring-stone-200 hover:bg-stone-50' }}">{{ $label }}</a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <x-empty-state class="mt-6" icon="🧾" title="No orders found" text="Nothing matches your filters." />
        @else
            <div class="table-wrap mt-5">
                <table class="table">
                    <thead><tr><th>Order</th><th class="hidden md:table-cell">Customer</th><th class="hidden sm:table-cell">Restaurant</th><th class="hidden lg:table-cell">Placed</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($orders as $o)
                            <tr>
                                <td><a href="{{ route('orders.show', $o) }}" class="font-bold hover:text-brand-600">#{{ $o->number }}</a><p class="text-xs text-stone-500">{{ $o->items_count }} {{ Str::plural('item', $o->items_count) }}</p></td>
                                <td class="hidden md:table-cell">{{ $o->customer->name }}</td>
                                <td class="hidden sm:table-cell">{{ $o->restaurant->name }}</td>
                                <td class="hidden text-stone-500 lg:table-cell">{{ $o->placed_at->format('M j, Y g:i A') }}</td>
                                <td class="font-semibold">{{ money($o->total) }}</td>
                                <td><x-status-badge :status="$o->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @endif
    </div>
</x-app-layout>
