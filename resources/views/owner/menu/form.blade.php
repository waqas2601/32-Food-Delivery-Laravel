@php $editing = $item->exists; @endphp
<x-app-layout :title="$editing ? 'Edit '.$item->name : 'Add menu item'">
    <div class="page max-w-3xl py-8">
        <a href="{{ route('owner.menu.index', $restaurant) }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800">← {{ $restaurant->name }} menu</a>
        <div class="mt-3"><x-page-header :title="$editing ? 'Edit '.$item->name : 'Add menu item'" /></div>

        <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('owner.menu.update', $item) : route('owner.menu.store', $restaurant) }}" class="card card-pad mt-6 space-y-5">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="name">Item name</label>
                    <input id="name" name="name" value="{{ old('name', $item->name) }}" required maxlength="120" class="input @error('name') input-error @enderror">
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div>
                    <label class="label" for="category">Category</label>
                    <input id="category" name="category" list="category-list" value="{{ old('category', $item->category?->name) }}" required maxlength="80" placeholder="e.g. Starters" class="input @error('category') input-error @enderror">
                    <datalist id="category-list">@foreach ($categoryNames as $n)<option value="{{ $n }}">@endforeach</datalist>
                    <p class="hint">Pick an existing category or type a new one.</p>
                    <x-input-error :messages="$errors->get('category')" />
                </div>
            </div>
            <div>
                <label class="label" for="description">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="500" class="input">{{ old('description', $item->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" />
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="price">Price ($)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0.01" value="{{ old('price', $item->price) }}" required class="input @error('price') input-error @enderror">
                    <x-input-error :messages="$errors->get('price')" />
                </div>
                <div class="flex items-end">
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-stone-200 px-4 py-2.5">
                        <input type="checkbox" name="is_available" value="1" @checked(session()->hasOldInput() ? old('is_available') : $item->is_available) class="h-4 w-4 rounded border-stone-300 text-brand-500 focus:ring-brand-500">
                        <span class="text-sm font-semibold">Available to order</span>
                    </label>
                </div>
            </div>
            <div x-data="{ preview: @js($item->image_url) }">
                <label class="label" for="image">Photo</label>
                <div class="flex items-center gap-4">
                    <div class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-stone-100">
                        <img x-show="preview" :src="preview" alt="" class="h-full w-full object-cover">
                        <div x-show="!preview" class="flex h-full items-center justify-center text-3xl">🍽️</div>
                    </div>
                    <div class="flex-1">
                        <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview" class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                        <p class="hint">JPG, PNG or WebP up to 2 MB.</p>
                        <x-input-error :messages="$errors->get('image')" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-stone-100 pt-5">
                <a href="{{ route('owner.menu.index', $restaurant) }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary">{{ $editing ? 'Save changes' : 'Add to menu' }}</button>
            </div>
        </form>
    </div>
</x-app-layout>
