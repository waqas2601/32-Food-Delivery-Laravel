<?php

namespace Tests\Feature\Shop;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class ShopTestCase extends TestCase
{
    use RefreshDatabase;

    protected function restaurantWithItems(int $items = 2, array $restaurant = [], ?User $owner = null): Restaurant
    {
        $r = Restaurant::factory()->create(array_merge($owner ? ['user_id' => $owner->id] : [], $restaurant));
        MenuItem::factory()->count($items)->create(['restaurant_id' => $r->id, 'price' => 12.00]);

        return $r->load('menuItems');
    }

    protected function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'delivery_address' => '221B Baker Street, London',
            'phone' => '+44 20 7946 0958',
            'payment_method' => 'cod',
            'notes' => 'Ring twice',
        ], $overrides);
    }

    protected function placedOrder(User $customer, ?Restaurant $restaurant = null, string $status = Order::PLACED): Order
    {
        $restaurant ??= $this->restaurantWithItems();

        return Order::factory()->create(['user_id' => $customer->id, 'restaurant_id' => $restaurant->id, 'status' => $status]);
    }
}
