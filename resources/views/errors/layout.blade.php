<x-app-layout :title="$code">
    <div class="page flex min-h-[60vh] flex-col items-center justify-center py-16 text-center">
        <p class="text-7xl">{{ $emoji }}</p>
        <p class="mt-4 text-sm font-bold uppercase tracking-widest text-brand-600">Error {{ $code }}</p>
        <h1 class="mt-2 text-3xl font-extrabold">{{ $heading }}</h1>
        <p class="mt-2 max-w-md text-stone-500">{{ $message }}</p>
        <div class="mt-6 flex gap-2">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-secondary">← Go back</a>
            <a href="{{ route('home') }}" class="btn btn-primary">Home</a>
        </div>
    </div>
</x-app-layout>
