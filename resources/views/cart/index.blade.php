<x-app-layout title="Your cart">
    <div class="page max-w-5xl py-8">
        <x-page-header title="Your cart" :subtitle="$restaurant ? 'Ordering from '.$restaurant->name : null" />

        @if ($lines->isEmpty())
            <x-empty-state class="mt-8" icon="🛒" title="Your cart is empty" text="Browse restaurants and add your favourite dishes.">
                <a href="{{ route('restaurants.index') }}" class="btn btn-primary">Browse restaurants</a>
            </x-empty-state>
        @else
            @php
                $fee = (float) $restaurant->delivery_fee;
                $belowMin = $subtotal < (float) $restaurant->min_order;
                $open = $restaurant->isOpenNow();
                $unavailable = $lines->contains(fn ($l) => ! $l['item']->is_available);
            @endphp
            <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem]">
                <div class="card divide-y divide-stone-100">
                    @foreach ($lines as $line)
                        @php $item = $line['item']; @endphp
                        <div class="flex gap-4 p-4">
                            <x-food-image :src="$item->image_url" :alt="$item->name" :seed="$item->id" class="h-20 w-20 shrink-0 rounded-xl" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="font-bold">{{ $item->name }}</h3>
                                        <p class="text-sm text-stone-500">{{ money($item->price) }} each</p>
                                        @unless ($item->is_available)<span class="badge badge-red mt-1">No longer available — remove it to continue</span>@endunless
                                    </div>
                                    <p class="font-extrabold">{{ money($line['line_total']) }}</p>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="inline-flex items-center rounded-xl border border-stone-200">
                                        <form method="POST" action="{{ route('cart.update', $item) }}" data-no-loading>@csrf @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $line['quantity'] - 1 }}">
                                            <button class="h-9 w-9 text-lg font-bold text-stone-600 hover:text-brand-600" aria-label="Decrease quantity of {{ $item->name }}">−</button>
                                        </form>
                                        <span class="w-8 text-center text-sm font-bold" aria-live="polite">{{ $line['quantity'] }}</span>
                                        <form method="POST" action="{{ route('cart.update', $item) }}" data-no-loading>@csrf @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $line['quantity'] + 1 }}">
                                            <button class="h-9 w-9 text-lg font-bold text-stone-600 hover:text-brand-600 disabled:opacity-30" @disabled($line['quantity'] >= \App\Services\Cart::MAX_QTY) aria-label="Increase quantity of {{ $item->name }}">+</button>
                                        </form>
                                    </div>
                                    <form method="POST" action="{{ route('cart.destroy', $item) }}">@csrf @method('DELETE')
                                        <button class="btn btn-ghost btn-sm text-rose-600 hover:bg-rose-50">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between p-4">
                        <a href="{{ route('restaurants.show', $restaurant) }}" class="text-sm font-semibold text-brand-600 hover:underline">← Add more from {{ $restaurant->name }}</a>
                        <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Remove everything from your cart?')">@csrf @method('DELETE')
                            <button class="btn btn-ghost btn-sm">Clear cart</button>
                        </form>
                    </div>
                </div>

                <aside class="card card-pad h-fit lg:sticky lg:top-24">
                    <h2 class="text-lg font-extrabold">Order summary</h2>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-stone-500">Subtotal</dt><dd class="font-semibold">{{ money($subtotal) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-stone-500">Delivery fee</dt><dd class="font-semibold">{{ $fee > 0 ? money($fee) : 'Free' }}</dd></div>
                        <div class="flex justify-between border-t border-stone-100 pt-3 text-base"><dt class="font-bold">Total</dt><dd class="font-extrabold">{{ money($subtotal + $fee) }}</dd></div>
                    </dl>
                    <p class="mt-2 text-xs text-stone-500">💵 Pay with cash when your order arrives.</p>

                    @if (! $open)
                        <p class="mt-4 rounded-xl bg-amber-50 px-3 py-2 text-sm font-medium text-amber-800">{{ $restaurant->name }} is closed ({{ $restaurant->hoursLabel() }}).</p>
                    @elseif ($belowMin)
                        <p class="mt-4 rounded-xl bg-amber-50 px-3 py-2 text-sm font-medium text-amber-800">Add {{ money($restaurant->min_order - $subtotal) }} more to reach the {{ money($restaurant->min_order) }} minimum.</p>
                    @endif

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg mt-5 w-full">Log in to checkout</a>
                        <p class="mt-2 text-center text-xs text-stone-500">Your cart will be waiting for you.</p>
                    @else
                        @if ($open && ! $belowMin && ! $unavailable)
                            <a href="{{ route('checkout.create') }}" class="btn btn-primary btn-lg mt-5 w-full">Go to checkout</a>
                        @else
                            <button class="btn btn-primary btn-lg mt-5 w-full" disabled>Go to checkout</button>
                        @endif
                    @endguest
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>
