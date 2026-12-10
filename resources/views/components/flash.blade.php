@php
    $flash = array_filter([
        'success' => session('success'),
        'error' => session('error'),
        'warning' => session('warning'),
    ]);
    if (session('status') && ! str_contains(session('status'), '-')) { $flash['success'] = $flash['success'] ?? session('status'); }
@endphp
@if ($flash)
    <div class="page pt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)" x-transition.opacity.duration.300ms role="status" aria-live="polite">
        @foreach ($flash as $type => $text)
            <div @class([
                'mb-2 flex items-start gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-sm',
                'border-emerald-200 bg-emerald-50 text-emerald-800' => $type === 'success',
                'border-rose-200 bg-rose-50 text-rose-800' => $type === 'error',
                'border-amber-200 bg-amber-50 text-amber-800' => $type === 'warning',
            ])>
                <span class="mt-0.5">{{ $type === 'success' ? '✅' : ($type === 'error' ? '⚠️' : 'ℹ️') }}</span>
                <p class="flex-1">{{ $text }}</p>
                <button type="button" @click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="Dismiss">✕</button>
            </div>
        @endforeach
    </div>
@endif
