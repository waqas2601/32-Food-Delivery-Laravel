@props(['title', 'subtitle' => null])
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-extrabold sm:text-3xl">{{ $title }}</h1>
        @if ($subtitle)<p class="mt-1 text-stone-500">{{ $subtitle }}</p>@endif
    </div>
    @if (! $slot->isEmpty())<div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>@endif
</div>
