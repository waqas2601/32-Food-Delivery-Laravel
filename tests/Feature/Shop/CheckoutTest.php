<?php

namespace Tests\Feature\Shop;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use App\Services\Cart;
use App\Services\OrderService;
use Illuminate\Validation\ValidationException;

class CheckoutTest extends ShopTestCase
{
    private function fillCart(Restaurant $r, int $qty = 2): void
    {
        foreach ($r->menuItems as $item) {
            $this->post('/cart/items', ['menu_item_id' => $item->id, 'quantity' => $qty]);
        }
    }

    public function test_checkout_requires_login_as_customer(): void
    {
        $this->get('/checkout')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->owner()->create())->get('/checkout')->assertForbidden();
    }

    public function test_empty_cart_redirects_to_cart(): void
    {
        $this->actingAs(User::factory()->create())->get('/checkout')->assertRedirect(route('cart.index'));
    }

    public function test_customer_places_order_with_server_side_totals(): void
    {
        $customer = User::factory()->create();
        $r = $this->restaurantWithItems(2); // 2 items @ 12.00, fee 2.50
        $this->actingAs($customer);
        $this->fillCart($r, 2); // 4 units = 48.00

        $this->get('/checkout')->assertOk()->assertSee('Cash on delivery');

        // client tries to smuggle in its own totals/status: ignored
        $response = $this->post('/checkout', $this->checkoutData(['total' => 0.01, 'subtotal' => 0.01, 'status' => 'delivered']));

        $order = Order::with('items')->firstOrFail();
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame($customer->id, $order->user_id);
        $this->assertSame($r->id, $order->restaurant_id);
        $this->assertSame('placed', $order->status);
        $this->assertSame('48.00', $order->subtotal);
        $this->assertSame('2.50', $order->delivery_fee);
        $this->assertSame('50.50', $order->total);
        $this->assertSame('cod', $order->payment_method);
        $this->assertSame('Ring twice', $order->notes);
        $this->assertCount(2, $order->items);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertNotNull($order->placed_at);
        $this->assertMatchesRegularExpression('/^FD-\d{6}$/', $order->number);

        // cart is emptied
        $this->assertNull(session('cart'));
    }

    public function test_order_keeps_a_snapshot_of_item_names_and_prices(): void
    {
        $this->actingAs(User::factory()->create());
        $r = $this->restaurantWithItems(1);
        $item = $r->menuItems->first();
        $this->fillCart($r, 1);
        $this->post('/checkout', $this->checkoutData());

        $item->update(['price' => 99.99, 'name' => 'Renamed']);

        $line = Order::first()->items->first();
        $this->assertSame('12.00', $line->price);
        $this->assertNotSame('Renamed', $line->name);
    }

    public function test_validation_rules(): void
    {
        $this->actingAs(User::factory()->create());
        $this->fillCart($this->restaurantWithItems(1), 1);

        $this->post('/checkout', [])->assertSessionHasErrors(['delivery_address', 'phone', 'payment_method']);
        $this->post('/checkout', $this->checkoutData(['payment_method' => 'card']))->assertSessionHasErrors('payment_method');
        $this->post('/checkout', $this->checkoutData(['phone' => 'abc']))->assertSessionHasErrors('phone');
        $this->post('/checkout', $this->checkoutData(['delivery_address' => 'x']))->assertSessionHasErrors('delivery_address');
        $this->post('/checkout', $this->checkoutData(['notes' => str_repeat('a', 501)]))->assertSessionHasErrors('notes');

        $this->assertSame(0, Order::count());
        $this->assertNotNull(session('cart'), 'cart must be kept when validation fails');
    }

    public function test_cannot_checkout_with_empty_cart(): void
    {
        $this->actingAs(User::factory()->create())->post('/checkout', $this->checkoutData())->assertRedirect(route('cart.index'))->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_closed_restaurant_rejects_order(): void
    {
        $this->actingAs(User::factory()->create());
        $r = $this->restaurantWithItems(1, ['opens_at' => '00:00:00', 'closes_at' => '00:00:00']);
        $this->fillCart($r, 1);
        $r->update(['opens_at' => now()->addHours(3)->format('H:i:s'), 'closes_at' => now()->addHours(4)->format('H:i:s')]);

        $this->post('/checkout', $this->checkoutData())->assertRedirect(route('cart.index'))->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_item_that_became_unavailable_rejects_order(): void
    {
        $this->actingAs(User::factory()->create());
        $r = $this->restaurantWithItems(2);
        $this->fillCart($r, 1);
        $r->menuItems->first()->update(['is_available' => false]);

        $this->post('/checkout', $this->checkoutData())->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_minimum_order_is_enforced(): void
    {
        $this->actingAs(User::factory()->create());
        $r = $this->restaurantWithItems(1, ['min_order' => 50]);
        $this->fillCart($r, 1); // 12.00 < 50

        $this->post('/checkout', $this->checkoutData())->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_order_placement_is_atomic(): void
    {
        $customer = User::factory()->create();
        $r = $this->restaurantWithItems(2);
        $this->actingAs($customer);
        $this->fillCart($r, 1);

        // Break the second insert (order_items) to prove the order row is rolled back too.
        \App\Models\OrderItem::creating(function () {
            static $calls = 0;
            if (++$calls === 2) {
                throw new \RuntimeException('boom');
            }
        });

        try {
            app(OrderService::class)->place($customer, app(Cart::class), $this->checkoutData());
            $this->fail('expected exception');
        } catch (\RuntimeException $e) {
            $this->assertSame('boom', $e->getMessage());
        }

        $this->assertSame(0, Order::count());
        $this->assertSame(0, \App\Models\OrderItem::count());
    }

    public function test_service_throws_validation_exception_for_empty_cart(): void
    {
        $this->expectException(ValidationException::class);
        app(OrderService::class)->place(User::factory()->create(), app(Cart::class), $this->checkoutData());
    }
}
