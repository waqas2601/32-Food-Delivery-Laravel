<x-app-layout :title="$restaurant->name.' menu'">
    <div class="page py-8">
        <a href="{{ route('owner.restaurants.index') }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800">← My restaurants</a>
        <div class="mt-3">
            <x-page-header :title="$restaurant->name.' — Menu'" subtitle="Add dishes, set prices and toggle availability when you run out.">
                <a href="{{ route('owner.restaurants.edit', $restaurant) }}" class="btn btn-secondary">Edit restaurant</a>
                <a href="{{ route('owner.menu.create', $restaurant) }}" class="btn btn-primary">+ Add item</a>
            </x-page-header>
        </div>

        @if ($categories->isEmpty())
            <x-empty-state class="mt-8" icon="📋" title="Your menu is empty" text="Add your first dish so customers can start ordering.">
                <a href="{{ route('owner.menu.create', $restaurant) }}" class="btn btn-primary">Add first item</a>
            </x-empty-state>
        @else
            @foreach ($categories as $category)
                @continue($category->menuItems->isEmpty())
                <section class="mt-8">
                    <h2 class="mb-3 text-lg font-extrabold">{{ $category->name }} <span class="text-sm font-semibold text-stone-400">({{ $category->menuItems->count() }})</span></h2>
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>Item</th><th>Price</th><th>Availability</th><th class="text-right">Actions</th></tr></thead>
                            <tbody>
                                @foreach ($category->menuItems as $item)
                                    <tr id="item-{{ $item->id }}">
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <x-food-image :src="$item->image_url" :alt="$item->name" :seed="$item->id" class="h-12 w-12 shrink-0 rounded-lg" />
                                                <div class="min-w-0"><p class="font-bold">{{ $item->name }}</p><p class="line-clamp-1 max-w-xs text-xs text-stone-500">{{ $item->description }}</p></div>
                                            </div>
                                        </td>
                                        <td class="font-semibold">{{ money($item->price) }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('owner.menu.toggle', $item) }}" data-no-loading>@csrf @method('PATCH')
                                                <button type="submit" role="switch" aria-checked="{{ $item->is_available ? 'true' : 'false' }}" aria-label="Toggle availability of {{ $item->name }}" class="group inline-flex items-center gap-2">
                                                    <span class="relative inline-flex h-6 w-11 items-center rounded-full transition {{ $item->is_available ? 'bg-emerald-500' : 'bg-stone-300' }}"><span class="inline-block h-5 w-5 rounded-full bg-white shadow transition {{ $item->is_available ? 'translate-x-5' : 'translate-x-0.5' }}"></span></span>
                                                    <span class="text-xs font-semibold {{ $item->is_available ? 'text-emerald-700' : 'text-stone-500' }}">{{ $item->is_available ? 'Available' : 'Sold out' }}</span>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-right">
                                            <div class="flex justify-end gap-1.5">
                                                <a href="{{ route('owner.menu.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                                <form method="POST" action="{{ route('owner.menu.destroy', $item) }}" onsubmit="return confirm('Delete {{ addslashes($item->name) }}? This cannot be undone.')">@csrf @method('DELETE')
                                                    <button class="btn btn-danger-soft btn-sm">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach
        @endif
    </div>
</x-app-layout>
