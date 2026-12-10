@props(['restaurant'])
@php $open = $restaurant->isOpenNow(); $rating = $restaurant->rating(); @endphp
<a href="{{ route('restaurants.show', $restaurant) }}" class="group card overflow-hidden transition duration-200 hover:-translate-y-1 hover:shadow-lift focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
    <div class="relative">
        <x-food-image :src="$restaurant->image_url" :alt="$restaurant->name" :emoji="cuisine_emoji($restaurant->cuisine)" :seed="$restaurant->id" :class="$open ? 'h-44 w-full' : 'h-44 w-full grayscale'" />
        <span class="absolute left-3 top-3 badge {{ $open ? 'badge-green' : 'badge-red' }} bg-white shadow-sm">
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $open ? 'Open' : 'Closed' }}
        </span>
        <span class="absolute bottom-3 right-3 rounded-lg bg-white/95 px-2 py-1 text-xs font-bold text-stone-700 shadow-sm">🕒 {{ $restaurant->delivery_time }} min</span>
    </div>
    <div class="p-4">
        <div class="flex items-start justify-between gap-3">
            <h3 class="truncate text-lg font-bold text-stone-900 group-hover:text-brand-600">{{ $restaurant->name }}</h3>
            @if ($rating)
                <span class="flex shrink-0 items-center gap-1 rounded-lg bg-amber-50 px-2 py-0.5 text-sm font-bold text-amber-700">★ {{ number_format($rating, 1) }}</span>
            @else
                <span class="badge badge-gray shrink-0">New</span>
            @endif
        </div>
        <p class="mt-0.5 text-sm text-stone-500">{{ $restaurant->cuisine }} · {{ $restaurant->reviews_count ?? 0 }} reviews</p>
        <div class="mt-3 flex items-center gap-3 text-xs font-medium text-stone-500">
            <span>🛵 {{ (float) $restaurant->delivery_fee > 0 ? money($restaurant->delivery_fee) : 'Free delivery' }}</span>
            <span>·</span>
            <span>Min {{ money($restaurant->min_order) }}</span>
        </div>
    </div>
</a>
