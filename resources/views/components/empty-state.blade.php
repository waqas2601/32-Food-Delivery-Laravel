@props(['icon' => '🍽️', 'title', 'text' => null])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center']) }}>
    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-50 text-3xl">{{ $icon }}</div>
    <h3 class="mt-4 text-lg font-bold">{{ $title }}</h3>
    @if ($text)<p class="mt-1 max-w-sm text-sm text-stone-500">{{ $text }}</p>@endif
    @if (! $slot->isEmpty())<div class="mt-5">{{ $slot }}</div>@endif
</div>
