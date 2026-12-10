@php
    $open = $restaurant->isOpenNow();
    $rating = $restaurant->rating();
    $conflict = session('cart_conflict');
    $isShopper = ! auth()->check() || auth()->user()->isCustomer();
@endphp
<x-app-layout :title="$restaurant->name">
    {{-- Cover --}}
    <section class="relative bg-stone-900">
        <x-food-image :src="$restaurant->image_url" :alt="$restaurant->name" :emoji="cuisine_emoji($restaurant->cuisine)" :seed="$restaurant->id" class="h-56 w-full opacity-90 sm:h-72" />
        <div class="absolute inset-0 bg-gradient-to-t from-stone-900/70 via-transparent"></div>
    </section>

    <div class="page -mt-16 relative">
        <div class="card card-pad">
            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="badge {{ $open ? 'badge-green' : 'badge-red' }}"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $open ? 'Open now' : 'Closed' }}</span>
                        <span class="badge badge-gray">{{ cuisine_emoji($restaurant->cuisine) }} {{ $restaurant->cuisine }}</span>
                    </div>
                    <h1 class="mt-3 text-3xl font-extrabold">{{ $restaurant->name }}</h1>
                    @if ($restaurant->description)<p class="mt-2 max-w-2xl text-stone-600">{{ $restaurant->description }}</p>@endif
                    <p class="mt-3 text-sm text-stone-500">📍 {{ $restaurant->address }} · 🕒 {{ $restaurant->hoursLabel() }}</p>
                </div>
                <div class="grid shrink-0 grid-cols-3 gap-3 text-center">
                    <div class="rounded-xl bg-stone-50 px-4 py-3"><p class="text-lg font-extrabold">{{ $rating ? '★ '.number_format($rating, 1) : '—' }}</p><p class="text-xs text-stone-500">{{ $restaurant->reviews_count }} reviews</p></div>
                    <div class="rounded-xl bg-stone-50 px-4 py-3"><p class="text-lg font-extrabold">{{ $restaurant->delivery_time }}<span class="text-xs font-semibold"> min</span></p><p class="text-xs text-stone-500">Delivery</p></div>
                    <div class="rounded-xl bg-stone-50 px-4 py-3"><p class="text-lg font-extrabold">{{ (float) $restaurant->delivery_fee > 0 ? money($restaurant->delivery_fee) : 'Free' }}</p><p class="text-xs text-stone-500">Min {{ money($restaurant->min_order) }}</p></div>
                </div>
            </div>
            @unless ($open)
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">This restaurant is closed right now. It opens daily {{ $restaurant->hoursLabel() }} — you can browse the menu but can't order yet.</div>
            @endunless
        </div>

        @if ($conflict)
            <div class="mt-4 rounded-2xl border border-amber-300 bg-amber-50 p-5" role="alertdialog" aria-labelledby="conflict-title">
                <h2 id="conflict-title" class="font-bold text-amber-900">Start a new cart?</h2>
                <p class="mt-1 text-sm text-amber-800">Your cart has items from <strong>{{ $conflict['current'] }}</strong>. You can only order from one restaurant at a time. Clear it and add <strong>{{ $conflict['name'] }}</strong> from {{ $conflict['new'] }}?</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('cart.store') }}">@csrf
                        <input type="hidden" name="menu_item_id" value="{{ $conflict['menu_item_id'] }}">
                        <input type="hidden" name="quantity" value="{{ $conflict['quantity'] }}">
                        <input type="hidden" name="replace" value="1">
                        <button class="btn btn-primary btn-sm">Yes, start new cart</button>
                    </form>
                    <a href="{{ route('cart.index') }}" class="btn btn-secondary btn-sm">Keep my current cart</a>
                </div>
            </div>
        @endif

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_20rem]">
            {{-- Menu --}}
            <div>
                @if ($categories->isEmpty())
                    <x-empty-state icon="📋" title="The menu is empty" text="This restaurant hasn't added any dishes yet." />
                @else
                    {{-- category jump links --}}
                    <nav class="sticky top-16 z-30 -mx-4 mb-6 flex gap-2 overflow-x-auto border-b border-stone-200/70 bg-cream/95 px-4 py-3 backdrop-blur sm:mx-0 sm:rounded-xl sm:border" aria-label="Menu categories">
                        @foreach ($categories as $category)
                            <a href="#cat-{{ $category->id }}" class="shrink-0 rounded-full bg-white px-3.5 py-1.5 text-sm font-semibold text-stone-600 shadow-sm ring-1 ring-stone-200 transition hover:text-brand-600 hover:ring-brand-300">{{ $category->name }}</a>
                        @endforeach
                    </nav>

                    @foreach ($categories as $category)
                        <section id="cat-{{ $category->id }}" class="mb-10">
                            <h2 class="mb-4 text-xl font-extrabold">{{ $category->name }}</h2>
                            <div class="grid gap-4 md:grid-cols-2">
                                @foreach ($category->menuItems as $item)
                                    @php $inCart = $cart->quantityOf($item); @endphp
                                    <article id="item-{{ $item->id }}" class="card flex gap-4 p-3 transition {{ $item->is_available ? 'hover:shadow-lift' : 'opacity-70' }}">
                                        <x-food-image :src="$item->image_url" :alt="$item->name" emoji="🍽️" :seed="$item->id" class="h-28 w-28 shrink-0 rounded-xl" />
                                        <div class="flex min-w-0 flex-1 flex-col">
                                            <div class="flex items-start justify-between gap-2">
                                                <h3 class="font-bold leading-snug">{{ $item->name }}</h3>
                                                @if ($inCart)<span class="badge badge-green shrink-0">{{ $inCart }} in cart</span>@endif
                                            </div>
                                            <p class="mt-1 line-clamp-2 text-sm text-stone-500">{{ $item->description }}</p>
                                            <div class="mt-auto flex items-center justify-between pt-3">
                                                <span class="text-lg font-extrabold text-stone-900">{{ money($item->price) }}</span>
                                                @if (! $item->is_available)
                                                    <span class="badge badge-gray">Sold out</span>
                                                @elseif ($isShopper && $open)
                                                    <form method="POST" action="{{ route('cart.store') }}">@csrf
                                                        <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                                                        <button class="btn btn-primary btn-sm" aria-label="Add {{ $item->name }} to cart">+ Add</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                @endif
            </div>

            {{-- Sidebar: cart summary + reviews --}}
            <aside class="space-y-6 lg:sticky lg:top-24 lg:self-start">
                @if ($isShopper)
                    <div class="card card-pad">
                        <h2 class="font-extrabold">Your cart</h2>
                        @if ($cart->isEmpty())
                            <p class="mt-2 text-sm text-stone-500">Nothing here yet. Add dishes from the menu to get started.</p>
                        @else
                            <p class="mt-2 text-sm text-stone-600">{{ $cart->count() }} item(s) · {{ money($cart->subtotal()) }}</p>
                            <a href="{{ route('cart.index') }}" class="btn btn-primary mt-4 w-full">View cart & checkout</a>
                        @endif
                    </div>
                @endif

                <div class="card card-pad">
                    <h2 class="font-extrabold">Reviews</h2>
                    @if ($reviews->isEmpty())
                        <p class="mt-2 text-sm text-stone-500">No reviews yet. Be the first to order and review!</p>
                    @else
                        <div class="mt-3 flex items-center gap-3">
                            <span class="text-4xl font-extrabold">{{ number_format($rating, 1) }}</span>
                            <div><x-stars :rating="$rating" /><p class="text-xs text-stone-500">{{ $restaurant->reviews_count }} reviews</p></div>
                        </div>
                        <div class="mt-3 space-y-1">
                            @foreach ([5, 4, 3, 2, 1] as $star)
                                @php $pct = $restaurant->reviews_count ? round(($distribution[$star] ?? 0) / $restaurant->reviews_count * 100) : 0; @endphp
                                <div class="flex items-center gap-2 text-xs text-stone-500"><span class="w-3">{{ $star }}</span><div class="h-1.5 flex-1 rounded-full bg-stone-100"><div class="h-1.5 rounded-full bg-amber-400" style="width: {{ $pct }}%"></div></div></div>
                            @endforeach
                        </div>
                        <ul class="mt-4 divide-y divide-stone-100">
                            @foreach ($reviews as $review)
                                <li class="py-3">
                                    <div class="flex items-center justify-between"><span class="text-sm font-semibold">{{ $review->author->name }}</span><span class="text-xs text-stone-400">{{ $review->created_at->diffForHumans() }}</span></div>
                                    <x-stars :rating="$review->rating" size="h-3.5 w-3.5" />
                                    @if ($review->comment)<p class="mt-1 text-sm text-stone-600">{{ $review->comment }}</p>@endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
