<x-guest-layout>
    <h1 class="text-3xl font-extrabold">Create your account</h1>
    <p class="mt-1 text-stone-500">It takes less than a minute.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4" x-data="{ role: @js(old('role', request('role') === 'owner' ? 'owner' : 'customer')) }">
        @csrf
        <fieldset>
            <legend class="label">I want to…</legend>
            <div class="grid grid-cols-2 gap-3">
                @foreach (['customer' => ['🍔', 'Order food'], 'owner' => ['🏪', 'Sell food']] as $value => [$icon, $label])
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border-2 px-4 py-3 transition" :class="role === '{{ $value }}' ? 'border-brand-500 bg-brand-50' : 'border-stone-200 hover:border-stone-300'">
                        <input type="radio" name="role" value="{{ $value }}" x-model="role" class="sr-only">
                        <span class="text-2xl">{{ $icon }}</span><span class="text-sm font-bold">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('role')" />
        </fieldset>
        <div>
            <x-input-label for="name" value="Full name" />
            <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" name="password" type="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Confirm password" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" />
            </div>
        </div>
        <p class="hint">At least 8 characters.</p>
        <button class="btn btn-primary btn-lg w-full">Create account</button>
    </form>

    <p class="mt-6 text-center text-sm text-stone-500">Already have an account? <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:underline">Log in</a></p>
</x-guest-layout>
