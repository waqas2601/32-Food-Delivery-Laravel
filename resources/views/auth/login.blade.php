<x-guest-layout>
    <h1 class="text-3xl font-extrabold">Welcome back 👋</h1>
    <p class="mt-1 text-stone-500">Log in to order food or manage your restaurant.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" x-data="{ email: @js(old('email', '')), password: '' }">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" x-model="email" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="mb-1.5 text-sm font-semibold text-brand-600 hover:underline" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" x-model="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <label for="remember_me" class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-stone-300 text-brand-500 focus:ring-brand-500">
            <span class="text-sm text-stone-600">Remember me</span>
        </label>
        <button class="btn btn-primary btn-lg w-full">Log in</button>

        {{-- Demo logins (click to fill) --}}
        <div class="rounded-2xl border border-dashed border-brand-300 bg-brand-50/60 p-4">
            <p class="text-sm font-bold text-brand-800">🎯 Demo logins <span class="font-normal text-brand-700">— click to fill</span></p>
            <div class="mt-3 grid gap-2">
                @foreach ([['Admin', 'admin@fooddelivery.test', '🛡️', 'Platform totals, users, restaurants'], ['Restaurant owner', 'owner@fooddelivery.test', '👨‍🍳', 'Orders, menu & income'], ['Customer', 'customer@fooddelivery.test', '🛵', 'Browse, order, track, review']] as [$role, $mail, $icon, $desc])
                    <button type="button" @click="email = '{{ $mail }}'; password = 'password'" class="flex items-center gap-3 rounded-xl bg-white px-3 py-2.5 text-left shadow-sm ring-1 ring-stone-200 transition hover:ring-brand-400">
                        <span class="text-xl">{{ $icon }}</span>
                        <span class="min-w-0 flex-1"><span class="block text-sm font-bold">{{ $role }}</span><span class="block truncate text-xs text-stone-500">{{ $mail }} · {{ $desc }}</span></span>
                    </button>
                @endforeach
            </div>
            <p class="mt-3 text-xs text-brand-800">Password for all demo accounts: <code class="rounded bg-white px-1.5 py-0.5 font-bold">password</code></p>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-stone-500">New here? <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:underline">Create an account</a></p>
</x-guest-layout>
