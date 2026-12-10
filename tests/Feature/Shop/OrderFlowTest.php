<?php

namespace Tests\Feature\Shop;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;

class OrderFlowTest extends ShopTestCase
{
    private User $customer;
    private User $owner;
    private $restaurant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->customer = User::factory()->create();
        $this->owner = User::factory()->owner()->create();
        $this->restaurant = $this->restaurantWithItems(2, [], $this->owner);
    }

    private function advance(Order $order, string $status, ?User $as = null)
    {
        return $this->actingAs($as ?? $this->owner)->patch("/owner/orders/{$order->number}/status", ['status' => $status]);
    }

    /* ---------- Status flow ---------- */

    public function test_owner_moves_order_through_every_step_with_timestamps(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant);

        foreach ([Order::PREPARING, Order::OUT_FOR_DELIVERY, Order::DELIVERED] as $status) {
            $this->advance($order, $status)->assertSessionHas('success');
            $order->refresh();
            $this->assertSame($status, $order->status);
            $this->assertNotNull($order->{$status.'_at'}, "$status timestamp");
        }
    }

    public function test_steps_cannot_be_skipped_or_reversed(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant);

        $this->advance($order, Order::DELIVERED)->assertSessionHas('error');
        $this->assertSame('placed', $order->fresh()->status);

        $order->update(['status' => Order::OUT_FOR_DELIVERY]);
        $this->advance($order, Order::PREPARING)->assertSessionHas('error');
        $this->assertSame('out_for_delivery', $order->fresh()->status);
    }

    public function test_final_orders_cannot_be_changed(): void
    {
        $delivered = $this->placedOrder($this->customer, $this->restaurant, Order::DELIVERED);
        $cancelled = $this->placedOrder($this->customer, $this->restaurant, Order::CANCELLED);

        $this->advance($delivered, Order::CANCELLED)->assertForbidden();
        $this->advance($cancelled, Order::PREPARING)->assertForbidden();
    }

    public function test_status_input_is_validated(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant);

        $this->advance($order, 'teleported')->assertSessionHasErrors('status');
        $this->advance($order, 'placed')->assertSessionHasErrors('status');
    }

    public function test_owner_can_cancel_before_delivery_starts_but_not_after(): void
    {
        $a = $this->placedOrder($this->customer, $this->restaurant, Order::PREPARING);
        $this->advance($a, Order::CANCELLED)->assertSessionHas('success');
        $this->assertSame('cancelled', $a->fresh()->status);
        $this->assertNotNull($a->fresh()->cancelled_at);

        $b = $this->placedOrder($this->customer, $this->restaurant, Order::OUT_FOR_DELIVERY);
        $this->advance($b, Order::CANCELLED)->assertForbidden();
    }

    public function test_other_owner_cannot_update_status(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant);
        $stranger = User::factory()->owner()->create();

        $this->advance($order, Order::PREPARING, $stranger)->assertForbidden();
        $this->assertSame('placed', $order->fresh()->status);
    }

    public function test_customer_and_admin_cannot_use_owner_status_endpoint(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant);

        $this->advance($order, Order::PREPARING, $this->customer)->assertForbidden();
        $this->advance($order, Order::PREPARING, User::factory()->admin()->create())->assertForbidden();
        $this->assertSame('placed', $order->fresh()->status);
    }

    public function test_customer_can_cancel_only_while_placed(): void
    {
        $placed = $this->placedOrder($this->customer, $this->restaurant);
        $this->actingAs($this->customer)->post("/orders/{$placed->number}/cancel")->assertSessionHas('success');
        $this->assertSame('cancelled', $placed->fresh()->status);

        $preparing = $this->placedOrder($this->customer, $this->restaurant, Order::PREPARING);
        $this->actingAs($this->customer)->post("/orders/{$preparing->number}/cancel")->assertForbidden();
        $this->assertSame('preparing', $preparing->fresh()->status);
    }

    /* ---------- Privacy ---------- */

    public function test_customers_cannot_see_other_customers_orders(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant);
        $other = User::factory()->create();

        $this->actingAs($other)->get("/orders/{$order->number}")->assertForbidden();
        $this->actingAs($other)->get("/orders/{$order->number}/status")->assertForbidden();
        $this->actingAs($other)->post("/orders/{$order->number}/cancel")->assertForbidden();
        $this->actingAs($other)->post("/orders/{$order->number}/reorder")->assertForbidden();

        $this->actingAs($this->customer)->get("/orders/{$order->number}")->assertOk()->assertSee($order->number);
    }

    public function test_order_history_lists_only_own_orders(): void
    {
        $mine = $this->placedOrder($this->customer, $this->restaurant);
        $theirs = $this->placedOrder(User::factory()->create(), $this->restaurant);

        $this->actingAs($this->customer)->get('/orders')->assertOk()->assertSee($mine->number)->assertDontSee($theirs->number);
    }

    public function test_owner_and_admin_can_view_orders_but_unrelated_owner_cannot(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant);

        $this->actingAs($this->owner)->get("/orders/{$order->number}")->assertOk()->assertSee('Update status');
        $this->actingAs(User::factory()->admin()->create())->get("/orders/{$order->number}")->assertOk();
        $this->actingAs(User::factory()->owner()->create())->get("/orders/{$order->number}")->assertForbidden();
    }

    public function test_owner_order_list_is_scoped_to_their_restaurants(): void
    {
        $mine = $this->placedOrder($this->customer, $this->restaurant);
        $theirs = $this->placedOrder($this->customer, $this->restaurantWithItems());

        $this->actingAs($this->owner)->get('/owner/orders')->assertOk()->assertSee($mine->number)->assertDontSee($theirs->number);
        $this->actingAs($this->owner)->get('/owner')->assertOk()->assertSee($mine->number)->assertDontSee($theirs->number);
    }

    /* ---------- Tracking JSON ---------- */

    public function test_status_endpoint_returns_live_state(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant, Order::PREPARING);

        $this->actingAs($this->customer)->getJson("/orders/{$order->number}/status")
            ->assertOk()->assertJson(['status' => 'preparing', 'label' => 'Preparing', 'final' => false]);

        $order->update(['status' => Order::DELIVERED]);
        $this->getJson("/orders/{$order->number}/status")->assertJson(['status' => 'delivered', 'final' => true]);
    }

    /* ---------- Reorder ---------- */

    public function test_reorder_refills_cart_and_skips_unavailable_items(): void
    {
        [$a, $b] = $this->restaurant->menuItems;
        $order = $this->placedOrder($this->customer, $this->restaurant, Order::DELIVERED);
        $order->items()->createMany([
            ['menu_item_id' => $a->id, 'name' => $a->name, 'price' => 12, 'quantity' => 2, 'line_total' => 24],
            ['menu_item_id' => $b->id, 'name' => $b->name, 'price' => 12, 'quantity' => 1, 'line_total' => 12],
        ]);
        $b->update(['is_available' => false]);

        $this->actingAs($this->customer)->post("/orders/{$order->number}/reorder")
            ->assertRedirect(route('cart.index'))->assertSessionHas('error');

        $this->assertSame(2, session('cart.items.'.$a->id));
        $this->assertNull(session('cart.items.'.$b->id));
    }

    public function test_reorder_replaces_an_existing_cart_from_another_restaurant(): void
    {
        $other = $this->restaurantWithItems(1)->menuItems->first();
        $item = $this->restaurant->menuItems->first();
        $order = $this->placedOrder($this->customer, $this->restaurant, Order::DELIVERED);
        $order->items()->create(['menu_item_id' => $item->id, 'name' => $item->name, 'price' => 12, 'quantity' => 1, 'line_total' => 12]);

        $this->actingAs($this->customer)->post('/cart/items', ['menu_item_id' => $other->id]);
        $this->post("/orders/{$order->number}/reorder")->assertRedirect(route('cart.index'));

        $this->assertNull(session('cart.items.'.$other->id));
        $this->assertSame(1, session('cart.items.'.$item->id));
    }

    public function test_reorder_with_nothing_available_shows_error(): void
    {
        $item = MenuItem::factory()->soldOut()->create(['restaurant_id' => $this->restaurant->id]);
        $order = $this->placedOrder($this->customer, $this->restaurant, Order::DELIVERED);
        $order->items()->create(['menu_item_id' => $item->id, 'name' => $item->name, 'price' => 12, 'quantity' => 1, 'line_total' => 12]);

        $this->actingAs($this->customer)->post("/orders/{$order->number}/reorder")->assertSessionHas('error');
        $this->assertNull(session('cart'));
    }

    /* ---------- Reviews ---------- */

    public function test_customer_can_review_a_delivered_order_once(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant, Order::DELIVERED);

        $this->actingAs($this->customer)->post("/orders/{$order->number}/review", ['rating' => 5, 'comment' => 'Great!'])->assertSessionHas('success');
        $this->assertDatabaseHas('reviews', ['order_id' => $order->id, 'user_id' => $this->customer->id, 'restaurant_id' => $this->restaurant->id, 'rating' => 5]);

        $this->post("/orders/{$order->number}/review", ['rating' => 1])->assertForbidden();
        $this->assertSame(1, Review::count());
    }

    public function test_review_requires_delivered_status_and_ownership(): void
    {
        $placed = $this->placedOrder($this->customer, $this->restaurant);
        $delivered = $this->placedOrder($this->customer, $this->restaurant, Order::DELIVERED);

        $this->actingAs($this->customer)->post("/orders/{$placed->number}/review", ['rating' => 5])->assertForbidden();
        $this->actingAs(User::factory()->create())->post("/orders/{$delivered->number}/review", ['rating' => 5])->assertForbidden();
        $this->assertSame(0, Review::count());
    }

    public function test_review_validation(): void
    {
        $order = $this->placedOrder($this->customer, $this->restaurant, Order::DELIVERED);
        $this->actingAs($this->customer);

        $this->post("/orders/{$order->number}/review", [])->assertSessionHasErrors('rating');
        $this->post("/orders/{$order->number}/review", ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post("/orders/{$order->number}/review", ['rating' => 3, 'comment' => str_repeat('x', 1001)])->assertSessionHasErrors('comment');
    }

    public function test_ratings_show_on_restaurant_page_and_listing(): void
    {
        foreach ([5, 4] as $i => $rating) {
            $order = $this->placedOrder(User::factory()->create(), $this->restaurant, Order::DELIVERED);
            Review::factory()->create(['order_id' => $order->id, 'user_id' => $order->user_id, 'restaurant_id' => $this->restaurant->id, 'rating' => $rating, 'comment' => "Comment $i"]);
        }

        $this->get("/restaurants/{$this->restaurant->slug}")->assertSee('4.5')->assertSee('Comment 0');
        $this->get('/restaurants')->assertSee('4.5');
    }
}
