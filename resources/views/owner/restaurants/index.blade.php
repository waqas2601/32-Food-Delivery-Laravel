<x-app-layout title="My restaurants">
    <div class="page py-8">
        <x-page-header title="My restaurants" subtitle="Edit your restaurant details and manage menus.">
            <a href="{{ route('owner.restaurants.create') }}" class="btn btn-primary">+ New restaurant</a>
        </x-page-header>

        @if ($restaurants->isEmpty())
            <x-empty-state class="mt-8" icon="🏪" title="No restaurants yet" text="Create your first restaurant to start taking orders.">
                <a href="{{ route('owner.restaurants.create') }}" class="btn btn-primary">Create restaurant</a>
            </x-empty-state>
        @else
            <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($restaurants as $r)
                    <article class="card overflow-hidden">
                        <x-food-image :src="$r->image_url" :alt="$r->name" :emoji="cuisine_emoji($r->cuisine)" :seed="$r->id" class="h-36 w-full" />
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-lg font-extrabold">{{ $r->name }}</h2>
                                <div class="flex shrink-0 flex-col items-end gap-1">
                                    <span class="badge {{ $r->isOpenNow() ? 'badge-green' : 'badge-red' }}">{{ $r->isOpenNow() ? 'Open' : 'Closed' }}</span>
                                    @unless ($r->is_active)<span class="badge badge-gray">Hidden by admin</span>@endunless
                                </div>
                            </div>
                            <p class="text-sm text-stone-500">{{ $r->cuisine }} · {{ $r->hoursLabel() }}</p>
                            <p class="mt-2 text-sm text-stone-600">{{ $r->menu_items_count }} menu items · {{ $r->orders_count }} orders</p>
                            <div class="mt-4 flex gap-2">
                                <a href="{{ route('owner.menu.index', $r) }}" class="btn btn-primary btn-sm flex-1">Manage menu</a>
                                <a href="{{ route('owner.restaurants.edit', $r) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <a href="{{ route('restaurants.show', $r) }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener">View ↗</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
