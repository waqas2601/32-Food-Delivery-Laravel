<x-app-layout title="Food delivery from local favourites">
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-50 via-cream to-amber-50">
        <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="page relative grid items-center gap-10 py-14 lg:grid-cols-2 lg:py-20">
            <div class="animate-fade-up">
                <span class="badge badge-amber">🔥 Free delivery on selected restaurants</span>
                <h1 class="mt-4 text-4xl font-extrabold leading-[1.1] sm:text-5xl lg:text-6xl">
                    Hungry? We'll bring it <span class="text-brand-500">to your door.</span>
                </h1>
                <p class="mt-5 max-w-xl text-lg text-stone-600">Pizza, sushi, burgers, curries and more from the restaurants you love. Pay cash when it arrives and track your order live.</p>

                <form action="{{ route('restaurants.index') }}" method="GET" class="mt-8 flex max-w-xl flex-col gap-2 rounded-2xl bg-white p-2 shadow-lift sm:flex-row" role="search">
                    <label for="home-q" class="sr-only">Search restaurants or cuisines</label>
                    <input id="home-q" name="q" type="search" placeholder="Search restaurants or cuisines…" class="flex-1 rounded-xl border-0 px-4 py-3 text-base focus:ring-2 focus:ring-brand-500">
                    <button class="btn btn-primary btn-lg">Find food</button>
                </form>

                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($cuisines as $cuisine)
                        <a href="{{ route('restaurants.index', ['cuisine' => $cuisine]) }}" class="rounded-full border border-stone-200 bg-white px-3.5 py-1.5 text-sm font-semibold text-stone-700 transition hover:border-brand-300 hover:text-brand-600">{{ cuisine_emoji($cuisine) }} {{ $cuisine }}</a>
                    @endforeach
                </div>
            </div>

            <div class="relative mx-auto hidden w-full max-w-md lg:block">
                <div class="grid grid-cols-2 gap-4">
                    @foreach ($featured->take(4) as $i => $r)
                        <a href="{{ route('restaurants.show', $r) }}" class="card overflow-hidden transition hover:-translate-y-1 hover:shadow-lift {{ $i % 2 ? 'translate-y-6' : '' }}">
                            <x-food-image :src="$r->image_url" :alt="$r->name" :emoji="cuisine_emoji($r->cuisine)" :seed="$r->id" class="h-32 w-full" />
                            <div class="p-3"><p class="truncate text-sm font-bold">{{ $r->name }}</p><p class="text-xs text-stone-500">{{ $r->cuisine }} · {{ $r->delivery_time }} min</p></div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Featured --}}
    <section class="page py-14">
        <x-page-header title="Top-rated near you" subtitle="Loved by customers, delivered fast.">
            <a href="{{ route('restaurants.index') }}" class="btn btn-secondary">See all restaurants →</a>
        </x-page-header>
        @if ($featured->isEmpty())
            <x-empty-state class="mt-6" icon="🏪" title="No restaurants yet" text="Check back soon — new places are joining every day." />
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $restaurant)
                    <x-restaurant-card :restaurant="$restaurant" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- How it works --}}
    <section class="bg-white py-14">
        <div class="page">
            <h2 class="text-center text-3xl font-extrabold">How it works</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ([['🔎', 'Pick a restaurant', 'Browse menus, filter by cuisine and see who is open right now.'], ['🛒', 'Place your order', 'Add dishes to your cart and checkout in seconds with cash on delivery.'], ['🛵', 'Track it live', 'Follow your order from the kitchen all the way to your door.']] as $n => [$icon, $title, $text])
                    <div class="card card-pad text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-2xl">{{ $icon }}</div>
                        <p class="mt-4 text-xs font-bold uppercase tracking-wider text-brand-600">Step {{ $n + 1 }}</p>
                        <h3 class="mt-1 text-lg font-bold">{{ $title }}</h3>
                        <p class="mt-1 text-sm text-stone-500">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @guest
    <section class="page py-14">
        <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-stone-900 to-stone-800 p-8 text-white sm:p-12">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div>
                    <h2 class="text-3xl font-extrabold !text-white">Own a restaurant?</h2>
                    <p class="mt-2 max-w-lg text-stone-300">Reach new customers, manage your menu and orders from one simple dashboard.</p>
                </div>
                <a href="{{ route('register', ['role' => 'owner']) }}" class="btn btn-primary btn-lg">Partner with us</a>
            </div>
        </div>
    </section>
    @endguest
</x-app-layout>
