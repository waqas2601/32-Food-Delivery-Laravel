<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'number' => 'FD-'.fake()->unique()->numberBetween(100000, 999999),
            'user_id' => User::factory(),
            'restaurant_id' => Restaurant::factory(),
            'status' => Order::PLACED,
            'subtotal' => 20,
            'delivery_fee' => 2.5,
            'total' => 22.5,
            'payment_method' => 'cod',
            'delivery_address' => '1 Test Street, Testville',
            'phone' => '+1 555 0100',
            'placed_at' => now(),
        ];
    }

    public function status(string $status): static
    {
        return $this->state(['status' => $status]);
    }
}
