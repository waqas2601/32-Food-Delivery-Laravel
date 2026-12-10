{{-- Alpine-driven stepper, expects to live inside x-data="orderTracker(...)" --}}
@php
    $steps = [
        ['placed', 'Order placed', 'We sent it to the restaurant', '📝'],
        ['preparing', 'Preparing', 'The kitchen is cooking your food', '👨‍🍳'],
        ['out_for_delivery', 'Out for delivery', 'Your rider is on the way', '🛵'],
        ['delivered', 'Delivered', 'Enjoy your meal!', '🎉'],
    ];
@endphp
<ol class="relative space-y-0" aria-label="Order progress">
    @foreach ($steps as $i => [$key, $title, $desc, $icon])
        <li class="relative flex gap-4 pb-8 last:pb-0">
            @if (! $loop->last)
                <span class="absolute left-5 top-10 h-[calc(100%-2.5rem)] w-0.5 rounded transition-colors duration-500"
                      :class="done('{{ $steps[$i + 1][0] }}') && state.status !== 'cancelled' ? 'bg-emerald-500' : 'bg-stone-200'"></span>
            @endif
            <span class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 text-lg transition-all duration-500"
                  :class="{
                      'border-emerald-500 bg-emerald-500 text-white': done('{{ $key }}') && !current('{{ $key }}'),
                      'border-brand-500 bg-white animate-pulse-ring': current('{{ $key }}'),
                      'border-stone-200 bg-white grayscale opacity-60': !done('{{ $key }}'),
                  }">
                <span x-show="!(done('{{ $key }}') && !current('{{ $key }}'))">{{ $icon }}</span>
                <svg x-show="done('{{ $key }}') && !current('{{ $key }}')" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            <div class="min-w-0 flex-1 pt-1.5">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-bold" :class="done('{{ $key }}') ? 'text-stone-900' : 'text-stone-400'">{{ $title }}</p>
                    <span class="text-xs font-semibold text-stone-500" x-text="state.times['{{ $key }}'] || ''"></span>
                </div>
                <p class="text-sm" :class="current('{{ $key }}') ? 'text-brand-600 font-medium' : 'text-stone-500'">{{ $desc }}</p>
            </div>
        </li>
    @endforeach
</ol>
