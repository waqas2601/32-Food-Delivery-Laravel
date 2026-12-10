@props(['src' => null, 'alt' => '', 'emoji' => '🍽️', 'seed' => 0])
@php
    $gradients = ['from-orange-300 to-rose-400', 'from-amber-300 to-orange-400', 'from-emerald-300 to-teal-400', 'from-sky-300 to-indigo-400', 'from-fuchsia-300 to-rose-400', 'from-lime-300 to-emerald-400'];
    $g = $gradients[abs(crc32((string) $seed)) % count($gradients)];
@endphp
<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-stone-100']) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" class="h-full w-full object-cover">
    @else
        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br {{ $g }}" role="img" aria-label="{{ $alt }}">
            <span class="text-4xl drop-shadow">{{ $emoji }}</span>
        </div>
    @endif
</div>
