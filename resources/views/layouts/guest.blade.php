<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2724%22 fill=%22%23fb5f12%22/><text x=%2250%22 y=%2268%22 font-size=%2258%22 text-anchor=%22middle%22>🍴</text></svg>">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans">
<div class="grid min-h-screen lg:grid-cols-2">
    {{-- Brand panel --}}
    <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand-500 via-brand-600 to-brand-800 p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-black/10"></div>
        <a href="{{ route('home') }}" class="relative"><x-logo light /></a>
        <div class="relative max-w-md">
            <p class="text-6xl">🍜 🍕 🥗</p>
            <h2 class="mt-6 text-4xl font-extrabold leading-tight !text-white">Your favourite food, at your door in minutes.</h2>
            <p class="mt-4 text-lg text-white/80">Order from the best local restaurants and track every step — from the kitchen to your doorstep.</p>
        </div>
        <p class="relative text-sm text-white/60">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </div>

    <div class="flex flex-col justify-center px-5 py-10 sm:px-12">
        <a href="{{ route('home') }}" class="mb-8 block lg:hidden"><x-logo /></a>
        <div class="mx-auto w-full {{ ($wide ?? false) ? 'max-w-lg' : 'max-w-md' }}">
            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>
