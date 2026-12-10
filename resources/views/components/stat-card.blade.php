@props(['label', 'value', 'icon' => '📈', 'hint' => null, 'tone' => 'brand'])
@php
    $tones = ['brand' => 'bg-brand-50 text-brand-600', 'green' => 'bg-emerald-50 text-emerald-600', 'blue' => 'bg-sky-50 text-sky-600', 'violet' => 'bg-violet-50 text-violet-600'];
@endphp
<div {{ $attributes->merge(['class' => 'card card-pad']) }}>
    <div class="flex items-center justify-between">
        <p class="text-sm font-semibold text-stone-500">{{ $label }}</p>
        <span class="flex h-10 w-10 items-center justify-center rounded-xl text-lg {{ $tones[$tone] ?? $tones['brand'] }}">{{ $icon }}</span>
    </div>
    <p class="mt-3 text-3xl font-extrabold tracking-tight text-stone-900">{{ $value }}</p>
    @if ($hint)<p class="mt-1 text-xs text-stone-500">{{ $hint }}</p>@endif
</div>
