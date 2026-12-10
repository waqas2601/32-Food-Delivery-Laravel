<x-app-layout title="My orders">
    <div class="page max-w-4xl py-8">
        <x-page-header title="My orders" subtitle="Track current orders and reorder your favourites." />

        @if ($orders->isEmpty())
            <x-empty-state class="mt-8" icon="🧾" title="No orders yet" text="When you place an order, it will show up here.">
                <a href="{{ route('restaurants.index') }}" class="btn btn-primary">Find something to eat</a>
            </x-empty-state>
        @else
            <div class="mt-6 space-y-4">
                @foreach ($orders as $order)
                    <article class="card card-pad">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                            <x-food-image :src="$order->restaurant->image_url" :alt="$order->restaurant->name" :emoji="cuisine_emoji($order->restaurant->cuisine)" :seed="$order->restaurant->id" class="h-16 w-16 shrink-0 rounded-xl" />
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-bold">{{ $order->restaurant->name }}</h3>
                                    <x-status-badge :status="$order->status" />
                                </div>
                                <p class="mt-0.5 text-sm text-stone-500">#{{ $order->number }} · {{ $order->placed_at->format('M j, Y · g:i A') }} · {{ $order->items_count }} {{ Str::plural('item', $order->items_count) }}</p>
                            </div>
                            <p class="text-lg font-extrabold">{{ money($order->total) }}</p>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2 border-t border-stone-100 pt-4">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">{{ $order->isFinal() ? 'View details' : '📍 Track order' }}</a>
                            <form method="POST" action="{{ route('orders.reorder', $order) }}">@csrf
                                <button class="btn btn-secondary btn-sm">🔁 Reorder</button>
                            </form>
                            @if ($order->status === 'delivered')
                                <a href="{{ route('orders.show', $order) }}#review" class="btn btn-ghost btn-sm">⭐ Rate</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $orders->links() }}
        @endif
    </div>
</x-app-layout>
