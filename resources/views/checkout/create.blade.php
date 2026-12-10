@php $user = auth()->user(); @endphp
<x-app-layout title="Checkout">
    <div class="page max-w-5xl py-8">
        <x-page-header title="Checkout" :subtitle="'Ordering from '.$restaurant->name" />

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem]" novalidate>
            @csrf
            <div class="space-y-6">
                <section class="card card-pad">
                    <h2 class="text-lg font-extrabold">📍 Delivery details</h2>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="label" for="delivery_address">Delivery address</label>
                            <textarea id="delivery_address" name="delivery_address" rows="2" required maxlength="255" placeholder="Street, building, apartment, area" class="input @error('delivery_address') input-error @enderror">{{ old('delivery_address', $user->address) }}</textarea>
                            <x-input-error :messages="$errors->get('delivery_address')" />
                        </div>
                        <div>
                            <label class="label" for="phone">Phone number</label>
                            <input id="phone" name="phone" type="tel" required value="{{ old('phone', $user->phone) }}" placeholder="+1 555 123 4567" class="input @error('phone') input-error @enderror">
                            <x-input-error :messages="$errors->get('phone')" />
                        </div>
                        <div>
                            <label class="label" for="notes">Order notes <span class="font-normal text-stone-400">(optional)</span></label>
                            <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="Allergies, ring the bell twice, leave at the door…" class="input @error('notes') input-error @enderror">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" />
                        </div>
                    </div>
                </section>

                <section class="card card-pad">
                    <h2 class="text-lg font-extrabold">💳 Payment method</h2>
                    <label class="mt-4 flex cursor-pointer items-center gap-4 rounded-xl border-2 border-brand-500 bg-brand-50/50 p-4">
                        <input type="radio" name="payment_method" value="cod" checked class="h-4 w-4 border-stone-300 text-brand-500 focus:ring-brand-500">
                        <span class="text-2xl">💵</span>
                        <span><span class="block font-bold">Cash on delivery</span><span class="text-sm text-stone-500">Pay the rider in cash when your food arrives.</span></span>
                    </label>
                    <x-input-error :messages="$errors->get('payment_method')" />
                </section>
            </div>

            <aside class="card card-pad h-fit lg:sticky lg:top-24">
                <h2 class="text-lg font-extrabold">Your order</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ($lines as $line)
                        <li class="flex justify-between gap-3"><span><span class="font-bold">{{ $line['quantity'] }}×</span> {{ $line['item']->name }}</span><span class="font-semibold">{{ money($line['line_total']) }}</span></li>
                    @endforeach
                </ul>
                <dl class="mt-4 space-y-2 border-t border-stone-100 pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-stone-500">Subtotal</dt><dd class="font-semibold">{{ money($subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-stone-500">Delivery fee</dt><dd class="font-semibold">{{ (float) $restaurant->delivery_fee > 0 ? money($restaurant->delivery_fee) : 'Free' }}</dd></div>
                    <div class="flex justify-between border-t border-stone-100 pt-3 text-base"><dt class="font-bold">Total to pay</dt><dd class="font-extrabold">{{ money($subtotal + $restaurant->delivery_fee) }}</dd></div>
                </dl>
                <button class="btn btn-primary btn-lg mt-5 w-full">Place order</button>
                <a href="{{ route('cart.index') }}" class="mt-3 block text-center text-sm font-semibold text-stone-500 hover:text-stone-800">← Back to cart</a>
                <p class="mt-3 text-center text-xs text-stone-400">Estimated delivery: {{ $restaurant->delivery_time }} min</p>
            </aside>
        </form>
    </div>
</x-app-layout>
