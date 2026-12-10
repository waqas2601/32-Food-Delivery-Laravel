<x-app-layout title="Manage restaurants">
    <div class="page py-8">
        <x-page-header title="Restaurants" :subtitle="$restaurants->total().' restaurants on the platform'" />

        <form method="GET" class="mt-5 flex max-w-md gap-2" role="search" data-no-loading>
            <label for="q" class="sr-only">Search</label>
            <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Search name or cuisine…" class="input">
            <button class="btn btn-dark">Search</button>
        </form>

        @if ($restaurants->isEmpty())
            <x-empty-state class="mt-6" icon="🔍" title="No restaurants found" text="Try a different search." />
        @else
            <div class="table-wrap mt-5">
                <table class="table">
                    <thead><tr><th>Restaurant</th><th class="hidden md:table-cell">Owner</th><th class="hidden sm:table-cell">Orders</th><th class="hidden lg:table-cell">Rating</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($restaurants as $r)
                            <tr>
                                <td><a href="{{ route('restaurants.show', $r) }}" class="font-bold hover:text-brand-600" target="_blank" rel="noopener">{{ $r->name }}</a><p class="text-xs text-stone-500">{{ $r->cuisine }} · {{ $r->menu_items_count }} items</p></td>
                                <td class="hidden md:table-cell">{{ $r->owner->name }}<p class="text-xs text-stone-500">{{ $r->owner->email }}</p></td>
                                <td class="hidden sm:table-cell">{{ $r->orders_count }}</td>
                                <td class="hidden lg:table-cell">{{ $r->reviews_avg_rating ? '★ '.number_format($r->reviews_avg_rating, 1) : '—' }}</td>
                                <td><span class="badge {{ $r->is_active ? 'badge-green' : 'badge-gray' }}">{{ $r->is_active ? 'Active' : 'Hidden' }}</span></td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1.5">
                                        <form method="POST" action="{{ route('admin.restaurants.toggle', $r) }}">@csrf @method('PATCH')
                                            <button class="btn btn-secondary btn-sm">{{ $r->is_active ? 'Hide' : 'Activate' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.restaurants.destroy', $r) }}" onsubmit="return confirm('Delete {{ addslashes($r->name) }} with its menu and all its orders? This cannot be undone.')">@csrf @method('DELETE')
                                            <button class="btn btn-danger-soft btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $restaurants->links() }}
        @endif
    </div>
</x-app-layout>
