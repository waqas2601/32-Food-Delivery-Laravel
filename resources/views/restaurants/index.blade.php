<x-app-layout title="Restaurants">
    <div class="page py-8">
        <x-page-header title="Restaurants" :subtitle="$restaurants->total().' places deliver to you'" />

        <form method="GET" action="{{ route('restaurants.index') }}" class="mt-6 card card-pad" role="search" data-no-loading>
            <div class="grid gap-3 md:grid-cols-[1fr_auto_auto_auto]">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/></svg>
                    <label for="q" class="sr-only">Search</label>
                    <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search by name or cuisine…" class="input pl-11">
                </div>
                <div>
                    <label for="cuisine" class="sr-only">Cuisine</label>
                    <select id="cuisine" name="cuisine" class="input" onchange="this.form.submit()">
                        <option value="">All cuisines</option>
                        @foreach ($cuisines as $c)
                            <option value="{{ $c }}" @selected(($filters['cuisine'] ?? '') === $c)>{{ cuisine_emoji($c) }} {{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sort" class="sr-only">Sort</label>
                    <select id="sort" name="sort" class="input" onchange="this.form.submit()">
                        <option value="rating" @selected(($filters['sort'] ?? 'rating') === 'rating')>Top rated</option>
                        <option value="fastest" @selected(($filters['sort'] ?? '') === 'fastest')>Fastest delivery</option>
                        <option value="fee" @selected(($filters['sort'] ?? '') === 'fee')>Lowest delivery fee</option>
                    </select>
                </div>
                <button class="btn btn-primary">Search</button>
            </div>

            <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('restaurants.index', array_filter(['q' => $filters['q'] ?? null, 'sort' => $filters['sort'] ?? null])) }}"
                   class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ empty($filters['cuisine']) ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">All</a>
                @foreach ($cuisines as $c)
                    <a href="{{ route('restaurants.index', array_filter(['q' => $filters['q'] ?? null, 'sort' => $filters['sort'] ?? null, 'cuisine' => $c])) }}"
                       class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ ($filters['cuisine'] ?? '') === $c ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">{{ cuisine_emoji($c) }} {{ $c }}</a>
                @endforeach
            </div>
        </form>

        @if ($restaurants->isEmpty())
            <x-empty-state class="mt-8" icon="🔍" title="No restaurants found" text="We couldn't find anything matching your search. Try a different keyword or clear the filters.">
                <a href="{{ route('restaurants.index') }}" class="btn btn-primary">Clear filters</a>
            </x-empty-state>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($restaurants as $restaurant)
                    <x-restaurant-card :restaurant="$restaurant" />
                @endforeach
            </div>
            {{ $restaurants->links() }}
        @endif
    </div>
</x-app-layout>
