<?php

namespace Database\Factories;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Restaurant> */
class RestaurantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->owner(),
            'name' => fake()->unique()->company().' Kitchen',
            'cuisine' => fake()->randomElement(['Italian', 'Burgers', 'Indian', 'Mexican']),
            'description' => fake()->sentence(),
            'address' => fake()->streetAddress(),
            'phone' => '+1 555 0199',
            'delivery_fee' => 2.50,
            'min_order' => 10,
            'delivery_time' => 30,
            'opens_at' => '00:00:00', // always open (opens == closes means 24h) unless a test says otherwise
            'closes_at' => '00:00:00',
            'is_active' => true,
        ];
    }

    public function closed(): static
    {
        // Open for one minute at a time that is never "now"
        return $this->state(function () {
            $start = now()->addHours(3);

            return ['opens_at' => $start->format('H:i:s'), 'closes_at' => $start->copy()->addHour()->format('H:i:s')];
        });
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
