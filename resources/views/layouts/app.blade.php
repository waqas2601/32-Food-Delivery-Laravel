<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ request()->hasSession() ? csrf_token() : "" }}">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2724%22 fill=%22%23fb5f12%22/><text x=%2250%22 y=%2268%22 font-size=%2258%22 text-anchor=%22middle%22>🍴</text></svg>">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col font-sans">
@php
    // error pages (404 for unmatched routes) are rendered without a session
    $user = request()->hasSession() ? auth()->user() : null;
    $links = match (true) {
        $user?->isAdmin() => [
            ['Dashboard', route('admin.dashboard'), 'admin.dashboard'],
            ['Restaurants', route('admin.restaurants.index'), 'admin.restaurants.*'],
            ['Users', route('admin.users.index'), 'admin.users.*'],
            ['Orders', route('admin.orders.index'), 'admin.orders.*'],
        ],
        $user?->isOwner() => [
            ['Dashboard', route('owner.dashboard'), 'owner.dashboard'],
            ['Orders', route('owner.orders.index'), 'owner.orders.*'],
            ['My restaurants', route('owner.restaurants.index'), 'owner.restaurants.*|owner.menu.*'],
        ],
        default => array_filter([
            ['Restaurants', route('restaurants.index'), 'restaurants.*'],
            $user ? ['My orders', route('orders.index'), 'orders.*'] : null,
        ]),
    };
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200/70 bg-white/85 backdrop-blur">
    <div class="page flex h-16 items-center justify-between gap-4">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="{{ config('app.name') }} home">
                <x-logo />
            </a>
            <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
                @foreach ($links as [$label, $href, $pattern])
                    @php $active = collect(explode('|', $pattern))->contains(fn ($p) => request()->routeIs($p)); @endphp
                    <a href="{{ $href }}" @class(['rounded-lg px-3 py-2 text-sm font-semibold transition', 'bg-brand-50 text-brand-700' => $active, 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' => ! $active])>{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-2">
            @if (! $user || $user->isCustomer())
                <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm font-semibold text-stone-700 transition hover:border-stone-300" aria-label="Cart, {{ $cartCount }} items">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 001 .8h8.4a1 1 0 001-.76L19.5 8H6.2M9 20.5a.5.5 0 100-1 .5.5 0 000 1zm8 0a.5.5 0 100-1 .5.5 0 000 1z"/></svg>
                    <span class="hidden sm:inline">Cart</span>
                    @if ($cartCount > 0)
                        <span class="absolute -right-1.5 -top-1.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-500 px-1 text-[11px] font-bold text-white">{{ $cartCount }}</span>
                    @endif
                </a>
            @endif

            @if ($user)
                <div class="relative hidden md:block" x-data="{ menu: false }" @keydown.escape.window="menu = false">
                    <button @click="menu = !menu" class="flex items-center gap-2 rounded-xl py-1 pl-1 pr-2 hover:bg-stone-100" aria-haspopup="true" :aria-expanded="menu">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-brand-400 to-brand-600 text-xs font-bold text-white">{{ $user->initials() }}</span>
                        <span class="max-w-[8rem] truncate text-sm font-semibold text-stone-700">{{ $user->name }}</span>
                        <svg class="h-4 w-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="menu" x-cloak @click.outside="menu = false" x-transition.origin.top.right class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-stone-100 bg-white p-1.5 shadow-lift">
                        <div class="px-3 py-2">
                            <p class="truncate text-sm font-semibold text-stone-900">{{ $user->name }}</p>
                            <p class="truncate text-xs text-stone-500">{{ $user->email }}</p>
                            <span class="badge badge-gray mt-1.5 capitalize">{{ $user->role }}</span>
                        </div>
                        <div class="my-1 border-t border-stone-100"></div>
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-stone-700 hover:bg-stone-50">Profile settings</a>
                        <form method="POST" action="{{ route('logout') }}" data-no-loading>
                            @csrf
                            <button class="block w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">Log out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost hidden sm:inline-flex">Log in</a>
                <a href="{{ route('register') }}" class="btn btn-primary hidden sm:inline-flex">Sign up</a>
            @endif

            <button @click="open = !open" class="rounded-lg p-2 text-stone-600 hover:bg-stone-100 md:hidden" aria-label="Toggle menu" :aria-expanded="open">
                <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition class="border-t border-stone-100 bg-white md:hidden">
        <div class="page space-y-1 py-3">
            @foreach ($links as [$label, $href, $pattern])
                <a href="{{ $href }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">{{ $label }}</a>
            @endforeach
            @if ($user)
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">Profile ({{ $user->name }})</a>
                <form method="POST" action="{{ route('logout') }}" data-no-loading>@csrf
                    <button class="block w-full rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-rose-600 hover:bg-rose-50">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">Log in</a>
                <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-brand-600 hover:bg-brand-50">Sign up</a>
            @endif
        </div>
    </div>
</header>

<x-flash />

@isset($header)
    <div class="border-b border-stone-100 bg-white">
        <div class="page py-5">{{ $header }}</div>
    </div>
@endisset

<main class="flex-1">
    {{ $slot }}
</main>

<footer class="mt-16 border-t border-stone-200/70 bg-white">
    <div class="page flex flex-col items-center justify-between gap-3 py-8 text-sm text-stone-500 sm:flex-row">
        <x-logo small />
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Demo project — no real orders are placed or delivered.</p>
    </div>
</footer>
</body>
</html>
