<?php

namespace Tests\Feature\Shop;

use App\Models\User;
use App\Services\Cart;

class CartTest extends ShopTestCase
{
    public function test_guest_can_add_to_cart_and_see_it(): void
    {
        $r = $this->restaurantWithItems(2);
        $item = $r->menuItems->first();

        $this->post('/cart/items', ['menu_item_id' => $item->id, 'quantity' => 2])->assertRedirect();

        $this->get('/cart')->assertOk()->assertSee($item->name)->assertSee('Log in to checkout');
    }

    public function test_adding_same_item_twice_increments_quantity(): void
    {
        $item = $this->restaurantWithItems(1)->menuItems->first();

        $this->post('/cart/items', ['menu_item_id' => $item->id]);
        $this->post('/cart/items', ['menu_item_id' => $item->id, 'quantity' => 2]);

        $this->assertSame(3, session('cart.items.'.$item->id));
    }

    public function test_quantity_can_be_updated_and_removed(): void
    {
        $item = $this->restaurantWithItems(1)->menuItems->first();
        $this->actingAs(User::factory()->create());
        $this->post('/cart/items', ['menu_item_id' => $item->id]);

        $this->patch("/cart/items/{$item->id}", ['quantity' => 5])->assertRedirect(route('cart.index'));
        $this->assertSame(5, session('cart.items.'.$item->id));

        $this->patch("/cart/items/{$item->id}", ['quantity' => 0]);
        $this->assertNull(session('cart.items.'.$item->id));
        $this->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_remove_and_clear(): void
    {
        [$a, $b] = $this->restaurantWithItems(2)->menuItems;
        $this->post('/cart/items', ['menu_item_id' => $a->id]);
        $this->post('/cart/items', ['menu_item_id' => $b->id]);

        $this->delete("/cart/items/{$a->id}")->assertRedirect(route('cart.index'));
        $this->assertNull(session('cart.items.'.$a->id));
        $this->assertNotNull(session('cart.items.'.$b->id));

        $this->delete('/cart');
        $this->assertNull(session('cart'));
    }

    public function test_quantity_validation(): void
    {
        $item = $this->restaurantWithItems(1)->menuItems->first();

        $this->post('/cart/items', ['menu_item_id' => $item->id, 'quantity' => 0])->assertSessionHasErrors('quantity');
        $this->post('/cart/items', ['menu_item_id' => $item->id, 'quantity' => 999])->assertSessionHasErrors('quantity');
        $this->post('/cart/items', ['menu_item_id' => 99999])->assertSessionHasErrors('menu_item_id');
        $this->assertNull(session('cart'));
    }

    public function test_quantity_is_capped_at_the_maximum(): void
    {
        $item = $this->restaurantWithItems(1)->menuItems->first();
        $this->post('/cart/items', ['menu_item_id' => $item->id, 'quantity' => 20]);
        $this->post('/cart/items', ['menu_item_id' => $item->id, 'quantity' => 5]);

        $this->assertSame(Cart::MAX_QTY, session('cart.items.'.$item->id));
    }

    public function test_cart_holds_one_restaurant_only_and_asks_before_replacing(): void
    {
        $itemA = $this->restaurantWithItems(1)->menuItems->first();
        $itemB = $this->restaurantWithItems(1)->menuItems->first();

        $this->post('/cart/items', ['menu_item_id' => $itemA->id]);
        $this->post('/cart/items', ['menu_item_id' => $itemB->id])->assertSessionHas('cart_conflict');

        // still only the first restaurant's item
        $this->assertNotNull(session('cart.items.'.$itemA->id));
        $this->assertNull(session('cart.items.'.$itemB->id));

        // confirming replaces the cart
        $this->post('/cart/items', ['menu_item_id' => $itemB->id, 'replace' => 1])->assertSessionHas('success');
        $this->assertNull(session('cart.items.'.$itemA->id));
        $this->assertSame(1, session('cart.items.'.$itemB->id));
        $this->assertSame($itemB->restaurant_id, session('cart.restaurant_id'));
    }

    public function test_unavailable_item_cannot_be_added(): void
    {
        $item = $this->restaurantWithItems(1)->menuItems->first();
        $item->update(['is_available' => false]);

        $this->post('/cart/items', ['menu_item_id' => $item->id])->assertSessionHas('error');
        $this->assertNull(session('cart'));
    }

    public function test_owner_and_admin_cannot_use_the_cart(): void
    {
        $this->actingAs(User::factory()->owner()->create())->get('/cart')->assertRedirect(route('dashboard'));
        $this->actingAs(User::factory()->admin()->create())->post('/cart/items', ['menu_item_id' => 1])->assertRedirect(route('dashboard'));
    }

    public function test_cart_survives_login(): void
    {
        $item = $this->restaurantWithItems(1)->menuItems->first();
        $user = User::factory()->create();
        $this->post('/cart/items', ['menu_item_id' => $item->id]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertSame(1, session('cart.items.'.$item->id));
    }
}
