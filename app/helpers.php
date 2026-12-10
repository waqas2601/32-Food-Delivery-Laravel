<?php

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        return '$'.number_format((float) $amount, 2);
    }
}

if (! function_exists('cuisine_emoji')) {
    function cuisine_emoji(?string $cuisine): string
    {
        return match (strtolower((string) $cuisine)) {
            'italian', 'pizza' => '🍕',
            'burgers', 'american' => '🍔',
            'japanese', 'sushi' => '🍣',
            'indian' => '🍛',
            'mexican' => '🌮',
            'chinese' => '🥡',
            'healthy', 'salads' => '🥗',
            'desserts', 'bakery' => '🧁',
            default => '🍽️',
        };
    }
}
