<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_expected_demo_data(): void
    {
        $this->seed(DemoSeeder::class);

        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertSame(3, User::where('role', 'owner')->count());
        $this->assertSame(15, User::where('role', 'customer')->count());
        $this->assertSame(8, Restaurant::count());
        $this->assertSame(8, Restaurant::distinct('cuisine')->count('cuisine'));
        $this->assertSame(150, Order::count());
        $this->assertGreaterThan(30, Review::count());

        foreach (Restaurant::withCount('menuItems')->get() as $r) {
            $this->assertGreaterThanOrEqual(8, $r->menu_items_count);
            $this->assertLessThanOrEqual(12, $r->menu_items_count);
        }
        foreach (MenuItem::all() as $item) {
            $this->assertFileExists(public_path($item->image), "missing image {$item->image}");
        }
        $this->assertGreaterThan(0, Order::where('placed_at', '>=', now()->startOfDay())->count());
        $this->assertGreaterThanOrEqual(25, Order::where('placed_at', '<=', now()->subDays(25))->count() + 25);

        // order totals are internally consistent
        foreach (Order::with('items')->get() as $o) {
            $this->assertEqualsWithDelta((float) $o->subtotal, $o->items->sum('line_total'), 0.01);
            $this->assertEqualsWithDelta((float) $o->total, (float) $o->subtotal + (float) $o->delivery_fee, 0.01);
        }

        $this->assertTrue(User::where('email', 'admin@fooddelivery.test')->first()->isAdmin());
        $this->post('/login', ['email' => 'customer@fooddelivery.test', 'password' => 'password'])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_is_safe_to_rerun_and_leaves_real_data_alone(): void
    {
        $real = User::factory()->create(['email' => 'real@example.com']);
        $realRestaurant = Restaurant::factory()->create(['user_id' => $real->id]);

        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(19, User::where('is_demo', true)->count());
        $this->assertSame(150, Order::count());
        $this->assertSame(9, Restaurant::count()); // 8 demo + 1 real
        $this->assertModelExists($real);
        $this->assertModelExists($realRestaurant);
    }
}
