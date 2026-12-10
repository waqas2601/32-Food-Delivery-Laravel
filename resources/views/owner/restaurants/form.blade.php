@php $editing = $restaurant->exists; @endphp
<x-app-layout :title="$editing ? 'Edit restaurant' : 'New restaurant'">
    <div class="page max-w-3xl py-8">
        <a href="{{ route('owner.restaurants.index') }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800">← My restaurants</a>
        <div class="mt-3"><x-page-header :title="$editing ? 'Edit '.$restaurant->name : 'New restaurant'" subtitle="This is what customers see on your page." /></div>

        <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('owner.restaurants.update', $restaurant) : route('owner.restaurants.store') }}" class="card card-pad mt-6 space-y-5">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="name">Restaurant name</label>
                    <input id="name" name="name" value="{{ old('name', $restaurant->name) }}" required maxlength="120" class="input @error('name') input-error @enderror">
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div>
                    <label class="label" for="cuisine">Cuisine</label>
                    <input id="cuisine" name="cuisine" list="cuisines" value="{{ old('cuisine', $restaurant->cuisine) }}" required maxlength="60" placeholder="e.g. Italian" class="input @error('cuisine') input-error @enderror">
                    <datalist id="cuisines">@foreach (['Italian','Burgers','Japanese','Indian','Mexican','Chinese','Healthy','Desserts','Thai','Mediterranean','BBQ','Seafood'] as $c)<option value="{{ $c }}">@endforeach</datalist>
                    <x-input-error :messages="$errors->get('cuisine')" />
                </div>
            </div>
            <div>
                <label class="label" for="description">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="1000" class="input">{{ old('description', $restaurant->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" />
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="address">Address</label>
                    <input id="address" name="address" value="{{ old('address', $restaurant->address) }}" required maxlength="255" class="input @error('address') input-error @enderror">
                    <x-input-error :messages="$errors->get('address')" />
                </div>
                <div>
                    <label class="label" for="phone">Phone</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $restaurant->phone) }}" class="input @error('phone') input-error @enderror">
                    <x-input-error :messages="$errors->get('phone')" />
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label class="label" for="delivery_fee">Delivery fee ($)</label>
                    <input id="delivery_fee" name="delivery_fee" type="number" step="0.01" min="0" value="{{ old('delivery_fee', $restaurant->delivery_fee) }}" required class="input @error('delivery_fee') input-error @enderror">
                    <x-input-error :messages="$errors->get('delivery_fee')" />
                </div>
                <div>
                    <label class="label" for="min_order">Minimum order ($)</label>
                    <input id="min_order" name="min_order" type="number" step="0.01" min="0" value="{{ old('min_order', $restaurant->min_order) }}" required class="input @error('min_order') input-error @enderror">
                    <x-input-error :messages="$errors->get('min_order')" />
                </div>
                <div>
                    <label class="label" for="delivery_time">Delivery time (min)</label>
                    <input id="delivery_time" name="delivery_time" type="number" min="5" max="180" value="{{ old('delivery_time', $restaurant->delivery_time) }}" required class="input @error('delivery_time') input-error @enderror">
                    <x-input-error :messages="$errors->get('delivery_time')" />
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="opens_at">Opens at</label>
                    <input id="opens_at" name="opens_at" type="time" value="{{ old('opens_at', substr((string) $restaurant->opens_at, 0, 5)) }}" required class="input @error('opens_at') input-error @enderror">
                    <x-input-error :messages="$errors->get('opens_at')" />
                </div>
                <div>
                    <label class="label" for="closes_at">Closes at</label>
                    <input id="closes_at" name="closes_at" type="time" value="{{ old('closes_at', substr((string) $restaurant->closes_at, 0, 5)) }}" required class="input @error('closes_at') input-error @enderror">
                    <p class="hint">For overnight hours, set a closing time earlier than the opening time.</p>
                    <x-input-error :messages="$errors->get('closes_at')" />
                </div>
            </div>
            <div x-data="{ preview: @js($restaurant->image_url) }">
                <label class="label" for="image">Cover image</label>
                <div class="flex items-center gap-4">
                    <div class="h-20 w-32 shrink-0 overflow-hidden rounded-xl bg-stone-100">
                        <img x-show="preview" :src="preview" alt="" class="h-full w-full object-cover">
                        <div x-show="!preview" class="flex h-full items-center justify-center text-3xl">🏪</div>
                    </div>
                    <div class="flex-1">
                        <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview" class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                        <p class="hint">JPG, PNG or WebP up to 2 MB.</p>
                        <x-input-error :messages="$errors->get('image')" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-stone-100 pt-5">
                <a href="{{ route('owner.restaurants.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create restaurant' }}</button>
            </div>
        </form>
    </div>
</x-app-layout>
