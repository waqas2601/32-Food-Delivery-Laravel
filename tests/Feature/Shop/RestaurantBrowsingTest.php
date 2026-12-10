<?php

namespace Tests\Feature\Shop;

use App\Models\Restaurant;

class RestaurantBrowsingTest extends ShopTestCase
{
    public function test_lists_active_restaurants_only_with_search_and_cuisine_filter(): void
    {
        Restaurant::factory()->create(['name' => 'Pasta Palace', 'cuisine' => 'Italian']);
        Restaurant::factory()->create(['name' => 'Burger Barn', 'cuisine' => 'Burgers']);
        Restaurant::factory()->inactive()->create(['name' => 'Hidden Gem', 'cuisine' => 'Italian']);

        $this->get('/restaurants')->assertSee('Pasta Palace')->assertSee('Burger Barn')->assertDontSee('Hidden Gem');
        $this->get('/restaurants?q=pasta')->assertSee('Pasta Palace')->assertDontSee('Burger Barn');
        $this->get('/restaurants?cuisine=Burgers')->assertSee('Burger Barn')->assertDontSee('Pasta Palace');
        $this->get('/restaurants?q=zzzz')->assertSee('No restaurants found');
    }

    public function test_open_and_closed_badges(): void
    {
        Restaurant::factory()->create(['name' => 'Always Open']);
        Restaurant::factory()->closed()->create(['name' => 'Shut Shop']);

        $this->assertTrue(Restaurant::where('name', 'Always Open')->first()->isOpenNow());
        $this->assertFalse(Restaurant::where('name', 'Shut Shop')->first()->isOpenNow());
        $this->get('/restaurants')->assertSee('Open')->assertSee('Closed');
    }

    public function test_overnight_hours(): void
    {
        $r = Restaurant::factory()->make(['opens_at' => '18:00:00', 'closes_at' => '02:00:00']);

        $this->assertTrue($r->isOpenNow(now()->setTime(23, 0)));
        $this->assertTrue($r->isOpenNow(now()->setTime(1, 0)));
        $this->assertFalse($r->isOpenNow(now()->setTime(12, 0)));
    }

    public function test_restaurant_page_shows_categorised_menu_and_hides_inactive(): void
    {
        $r = $this->restaurantWithItems(2);
        $r->menuItems->last()->update(['is_available' => false]);

        $this->get("/restaurants/{$r->slug}")->assertOk()
            ->assertSee($r->menuItems->first()->name)->assertSee('Sold out');

        $r->forceFill(['is_active' => false])->save();
        $this->get("/restaurants/{$r->slug}")->assertNotFound();
    }
}
