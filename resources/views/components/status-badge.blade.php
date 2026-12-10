@props(['status'])
@php
    $map = [
        'placed' => ['badge-blue', 'Placed'],
        'preparing' => ['badge-amber', 'Preparing'],
        'out_for_delivery' => ['badge-violet', 'Out for delivery'],
        'delivered' => ['badge-green', 'Delivered'],
        'cancelled' => ['badge-red', 'Cancelled'],
    ];
    [$class, $label] = $map[$status] ?? ['badge-gray', ucfirst($status)];
@endphp
<span {{ $attributes->merge(['class' => "badge $class"]) }}><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $label }}</span>
