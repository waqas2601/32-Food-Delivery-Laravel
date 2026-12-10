<x-app-layout title="Manage users">
    <div class="page py-8">
        <x-page-header title="Users" :subtitle="$users->total().' registered accounts'" />

        <form method="GET" class="mt-5 flex flex-col gap-2 sm:flex-row" role="search" data-no-loading>
            <label for="q" class="sr-only">Search</label>
            <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Search name or email…" class="input sm:max-w-sm">
            <label for="role" class="sr-only">Role</label>
            <select id="role" name="role" class="input sm:w-44" onchange="this.form.submit()">
                <option value="">All roles</option>
                @foreach (['customer', 'owner', 'admin'] as $r)<option value="{{ $r }}" @selected($role === $r)>{{ ucfirst($r) }}</option>@endforeach
            </select>
            <button class="btn btn-dark">Filter</button>
        </form>

        @if ($users->isEmpty())
            <x-empty-state class="mt-6" icon="👥" title="No users found" text="Try a different search or role." />
        @else
            <div class="table-wrap mt-5">
                <table class="table">
                    <thead><tr><th>User</th><th>Role</th><th class="hidden sm:table-cell">Orders</th><th class="hidden md:table-cell">Joined</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($users as $u)
                            @php $self = $u->is(auth()->user()); @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-stone-100 text-xs font-bold text-stone-600">{{ $u->initials() }}</span>
                                        <div class="min-w-0"><p class="font-bold">{{ $u->name }} @if ($self)<span class="text-xs font-normal text-stone-400">(you)</span>@endif</p><p class="truncate text-xs text-stone-500">{{ $u->email }}</p></div>
                                    </div>
                                </td>
                                <td>
                                    @if ($self)
                                        <span class="badge badge-gray capitalize">{{ $u->role }}</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.role', $u) }}" data-no-loading>@csrf @method('PATCH')
                                            <label class="sr-only" for="role-{{ $u->id }}">Role for {{ $u->name }}</label>
                                            <select id="role-{{ $u->id }}" name="role" onchange="this.form.submit()" class="rounded-lg border-stone-200 py-1 pl-2 pr-8 text-xs font-semibold capitalize focus:border-brand-500 focus:ring-brand-500">
                                                @foreach (['customer', 'owner', 'admin'] as $r)<option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>@endforeach
                                            </select>
                                        </form>
                                    @endif
                                </td>
                                <td class="hidden sm:table-cell">{{ $u->orders_count }}</td>
                                <td class="hidden text-stone-500 md:table-cell">{{ $u->created_at->format('M j, Y') }}</td>
                                <td><span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Active' : 'Deactivated' }}</span></td>
                                <td class="text-right">
                                    @unless ($self)
                                        <div class="flex justify-end gap-1.5">
                                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')
                                                <button class="btn btn-secondary btn-sm">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete {{ addslashes($u->name) }}? Their restaurants and orders will be deleted too.')">@csrf @method('DELETE')
                                                <button class="btn btn-danger-soft btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        @endif
    </div>
</x-app-layout>
