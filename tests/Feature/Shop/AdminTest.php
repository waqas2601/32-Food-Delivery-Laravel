<?php

namespace Tests\Feature\Shop;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;

class AdminTest extends ShopTestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_dashboard_totals(): void
    {
        $customer = User::factory()->create();
        $r = $this->restaurantWithItems(1);
        $this->placedOrder($customer, $r, Order::DELIVERED)->forceFill(['total' => 30])->save();
        $this->placedOrder($customer, $r, Order::PLACED)->forceFill(['total' => 20])->save();
        $this->placedOrder($customer, $r, Order::CANCELLED)->forceFill(['total' => 999])->save();

        $this->actingAs($this->admin)->get('/admin')->assertOk()->assertViewHas('stats', function ($s) {
            return $s['orders'] === 3 && (float) $s['income'] === 50.0 && $s['restaurants'] === 1 && $s['users'] === 3; // admin + customer + owner
        });
    }

    public function test_admin_lists_all_orders_with_search_and_filter(): void
    {
        $r = $this->restaurantWithItems(1);
        $a = $this->placedOrder(User::factory()->create(['name' => 'Alice Alpha']), $r);
        $b = $this->placedOrder(User::factory()->create(['name' => 'Bob Beta']), $r, Order::DELIVERED);

        $this->actingAs($this->admin)->get('/admin/orders')->assertSee($a->number)->assertSee($b->number);
        $this->get('/admin/orders?status=delivered')->assertSee($b->number)->assertDontSee($a->number);
        $this->get('/admin/orders?q=Alice')->assertSee($a->number)->assertDontSee($b->number);
    }

    public function test_admin_can_hide_and_delete_restaurants(): void
    {
        $r = $this->restaurantWithItems(1);
        $this->actingAs($this->admin);

        $this->patch("/admin/restaurants/{$r->slug}/toggle");
        $this->assertFalse($r->fresh()->is_active);
        $this->get('/restaurants')->assertDontSee(route('restaurants.show', $r));
        $this->patch("/admin/restaurants/{$r->slug}/toggle");
        $this->assertTrue($r->fresh()->is_active);

        $this->delete("/admin/restaurants/{$r->slug}");
        $this->assertModelMissing($r);
        $this->assertSame(0, \App\Models\MenuItem::count());
    }

    public function test_admin_manages_users(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->admin);

        $this->get('/admin/users')->assertOk()->assertSee($user->email);

        $this->patch("/admin/users/{$user->id}/toggle");
        $this->assertFalse($user->fresh()->is_active);
        $this->patch("/admin/users/{$user->id}/role", ['role' => 'owner']);
        $this->assertSame('owner', $user->fresh()->role);
        $this->patch("/admin/users/{$user->id}/role", ['role' => 'superuser'])->assertSessionHasErrors('role');

        $this->delete("/admin/users/{$user->id}");
        $this->assertModelMissing($user);
    }

    public function test_admin_cannot_lock_themselves_out(): void
    {
        $this->actingAs($this->admin);

        $this->patch("/admin/users/{$this->admin->id}/toggle")->assertSessionHas('error');
        $this->patch("/admin/users/{$this->admin->id}/role", ['role' => 'customer'])->assertSessionHas('error');
        $this->delete("/admin/users/{$this->admin->id}")->assertSessionHas('error');

        $fresh = $this->admin->fresh();
        $this->assertTrue($fresh->is_active);
        $this->assertSame('admin', $fresh->role);
    }

    public function test_non_admins_cannot_manage(): void
    {
        $victim = User::factory()->create();
        $r = $this->restaurantWithItems(1);

        foreach ([User::factory()->create(), User::factory()->owner()->create()] as $actor) {
            $this->actingAs($actor);
            $this->patch("/admin/users/{$victim->id}/toggle")->assertForbidden();
            $this->delete("/admin/users/{$victim->id}")->assertForbidden();
            $this->patch("/admin/restaurants/{$r->slug}/toggle")->assertForbidden();
            $this->delete("/admin/restaurants/{$r->slug}")->assertForbidden();
        }
        $this->assertTrue($victim->fresh()->is_active);
        $this->assertModelExists($r);
    }
}
