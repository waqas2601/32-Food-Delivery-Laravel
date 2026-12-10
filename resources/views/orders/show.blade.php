@php
    $viewer = auth()->user();
    $isCustomer = $order->user_id === $viewer->id;
    $initial = [
        'status' => $order->status,
        'label' => $order->statusLabel(),
        'final' => $order->isFinal(),
        'times' => collect($order->stepTimes())->map(fn ($t) => $t?->format('g:i A')),
        'eta' => $order->estimatedArrival()?->format('g:i A'),
        'cancelled_at' => $order->cancelled_at?->format('g:i A'),
    ];
@endphp
<x-app-layout :title="'Order '.$order->number">
    <div class="page max-w-5xl py-8">
        <a href="{{ $isCustomer ? route('orders.index') : ($viewer->isAdmin() ? route('admin.orders.index') : route('owner.orders.index')) }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800">← Back to orders</a>

        <div class="mt-3">
            <x-page-header :title="'Order #'.$order->number" :subtitle="$order->restaurant->name.' · placed '.$order->placed_at->format('M j, Y \a\t g:i A')">
                <x-status-badge :status="$order->status" />
            </x-page-header>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem]">
            <div class="space-y-6">
                {{-- Tracker --}}
                <section class="card card-pad" x-data="orderTracker(@js($initial), '{{ route('orders.status', $order) }}')">
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-extrabold">Order status</h2>
                        <template x-if="!state.final">
                            <span class="badge badge-green"><span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-500 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span></span>Live</span>
                        </template>
                    </div>

                    <div x-show="state.status === 'cancelled'" x-cloak class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                        This order was cancelled<span x-show="state.cancelled_at"> at <span x-text="state.cancelled_at"></span></span>.
                    </div>

                    <div x-show="!state.final && state.eta" x-cloak class="mb-5 rounded-xl bg-brand-50 px-4 py-3 text-sm text-brand-800">
                        ⏱ Estimated arrival around <strong x-text="state.eta"></strong>
                    </div>
                    <div x-show="state.status === 'delivered'" x-cloak class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">🎉 Delivered<span x-show="state.times.delivered"> at <span x-text="state.times.delivered"></span></span>. Enjoy your meal!</div>

                    <x-order-tracker />

                    <p x-show="!state.final" x-cloak class="mt-5 text-xs text-stone-400">Updates automatically. <span x-show="lastChecked">Last checked <span x-text="lastChecked"></span>.</span></p>
                </section>

                {{-- Items --}}
                <section class="card card-pad">
                    <h2 class="text-lg font-extrabold">Items</h2>
                    <ul class="mt-4 divide-y divide-stone-100">
                        @foreach ($order->items as $item)
                            <li class="flex items-center justify-between gap-3 py-3 text-sm">
                                <span><span class="font-bold">{{ $item->quantity }}×</span> {{ $item->name }} <span class="text-stone-400">({{ money($item->price) }})</span></span>
                                <span class="font-semibold">{{ money($item->line_total) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="mt-2 space-y-2 border-t border-stone-100 pt-4 text-sm">
                        <div class="flex justify-between"><dt class="text-stone-500">Subtotal</dt><dd class="font-semibold">{{ money($order->subtotal) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-stone-500">Delivery fee</dt><dd class="font-semibold">{{ (float) $order->delivery_fee > 0 ? money($order->delivery_fee) : 'Free' }}</dd></div>
                        <div class="flex justify-between text-base"><dt class="font-bold">Total (cash on delivery)</dt><dd class="font-extrabold">{{ money($order->total) }}</dd></div>
                    </dl>
                </section>

                {{-- Review --}}
                @if ($isCustomer && $order->status === 'delivered')
                    <section id="review" class="card card-pad" x-data="{ rating: {{ (int) old('rating', 0) }}, hover: 0 }">
                        <h2 class="text-lg font-extrabold">⭐ Rate your order</h2>
                        @if ($order->review)
                            <div class="mt-3">
                                <x-stars :rating="$order->review->rating" size="h-6 w-6" />
                                @if ($order->review->comment)<p class="mt-2 text-stone-600">“{{ $order->review->comment }}”</p>@endif
                                <p class="mt-1 text-xs text-stone-400">Reviewed {{ $order->review->created_at->diffForHumans() }}</p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('orders.review', $order) }}" class="mt-3 space-y-4">
                                @csrf
                                <div>
                                    <p class="label">How was it?</p>
                                    <div class="flex gap-1" @mouseleave="hover = 0" role="radiogroup" aria-label="Rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button" @click="rating = {{ $i }}" @mouseenter="hover = {{ $i }}" class="transition hover:scale-110" role="radio" :aria-checked="rating === {{ $i }}" aria-label="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                                                <svg class="h-9 w-9" :class="(hover || rating) >= {{ $i }} ? 'text-amber-400' : 'text-stone-200'" viewBox="0 0 20 20" fill="currentColor"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.17 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z"/></svg>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" :value="rating">
                                    <x-input-error :messages="$errors->get('rating')" />
                                </div>
                                <div>
                                    <label class="label" for="comment">Comment <span class="font-normal text-stone-400">(optional)</span></label>
                                    <textarea id="comment" name="comment" rows="3" maxlength="1000" class="input" placeholder="Tell others what you thought…">{{ old('comment') }}</textarea>
                                    <x-input-error :messages="$errors->get('comment')" />
                                </div>
                                <button class="btn btn-primary" :disabled="rating === 0">Submit review</button>
                            </form>
                        @endif
                    </section>
                @elseif (! $isCustomer && $order->review)
                    <section class="card card-pad">
                        <h2 class="text-lg font-extrabold">Customer review</h2>
                        <x-stars :rating="$order->review->rating" size="h-5 w-5" class="mt-2" />
                        @if ($order->review->comment)<p class="mt-2 text-stone-600">“{{ $order->review->comment }}”</p>@endif
                    </section>
                @endif
            </div>

            <aside class="space-y-6">
                <section class="card card-pad">
                    <h2 class="font-extrabold">Delivery</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        @unless ($isCustomer)
                            <div><dt class="text-stone-500">Customer</dt><dd class="font-semibold">{{ $order->customer->name }}</dd></div>
                        @endunless
                        <div><dt class="text-stone-500">Address</dt><dd class="font-semibold">{{ $order->delivery_address }}</dd></div>
                        <div><dt class="text-stone-500">Phone</dt><dd class="font-semibold">{{ $order->phone }}</dd></div>
                        <div><dt class="text-stone-500">Payment</dt><dd class="font-semibold">💵 Cash on delivery</dd></div>
                        @if ($order->notes)<div><dt class="text-stone-500">Notes</dt><dd class="rounded-lg bg-amber-50 px-3 py-2 font-medium text-amber-900">{{ $order->notes }}</dd></div>@endif
                    </dl>
                </section>

                @can('updateStatus', $order)
                    <section class="card card-pad">
                        <h2 class="font-extrabold">Update status</h2>
                        <div class="mt-3 space-y-2">
                            @if ($order->nextStatus())
                                <form method="POST" action="{{ route('owner.orders.status', $order) }}">@csrf @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $order->nextStatus() }}">
                                    <button class="btn btn-primary w-full">Mark as {{ \App\Models\Order::LABELS[$order->nextStatus()] }}</button>
                                </form>
                            @endif
                            @can('cancel', $order)
                                <form method="POST" action="{{ route('owner.orders.status', $order) }}" onsubmit="return confirm('Cancel this order?')">@csrf @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button class="btn btn-danger-soft w-full">Cancel order</button>
                                </form>
                            @endcan
                        </div>
                    </section>
                @elsecan('cancel', $order)
                    <section class="card card-pad">
                        <h2 class="font-extrabold">Need to cancel?</h2>
                        <p class="mt-1 text-sm text-stone-500">You can cancel until the restaurant starts preparing.</p>
                        <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-3" onsubmit="return confirm('Cancel this order?')">@csrf
                            <button class="btn btn-danger-soft w-full">Cancel order</button>
                        </form>
                    </section>
                @endcan

                @if ($isCustomer)
                    <form method="POST" action="{{ route('orders.reorder', $order) }}">@csrf
                        <button class="btn btn-secondary w-full">🔁 Reorder these items</button>
                    </form>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
