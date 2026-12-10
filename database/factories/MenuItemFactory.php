<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MenuItem> */
class MenuItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'restaurant_id' => Restaurant::factory(),
            'category_id' => fn (array $attrs) => Category::factory()->create(['restaurant_id' => $attrs['restaurant_id']])->id,
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 5, 20),
            'is_available' => true,
        ];
    }

    public function soldOut(): static
    {
        return $this->state(['is_available' => false]);
    }
}
