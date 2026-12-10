@props(['light' => false, 'small' => false])
<span class="inline-flex items-center gap-2">
    <span @class(['flex items-center justify-center rounded-xl text-white shadow-sm', 'h-9 w-9 text-lg' => ! $small, 'h-7 w-7 text-sm' => $small, 'bg-white/20' => $light, 'bg-gradient-to-br from-brand-400 to-brand-600' => ! $light])>🍴</span>
    <span @class(['font-extrabold tracking-tight', 'text-xl' => ! $small, 'text-base' => $small, 'text-white' => $light, 'text-stone-900' => ! $light])>{{ config('app.name') }}</span>
</span>
