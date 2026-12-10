<?php

namespace Tests\Feature\Shop;

use App\Models\MenuItem;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class OwnerManagementTest extends ShopTestCase
{
    private User $owner;
    private Restaurant $restaurant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->owner()->create();
        $this->restaurant = $this->restaurantWithItems(2, [], $this->owner);
        $this->actingAs($this->owner);
    }

    /** A real 1x1 PNG (GD isn't required to run the suite). */
    private function png(string $name): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    private function itemData(array $o = []): array
    {
        return array_merge(['name' => 'Spicy Ramen', 'category' => 'Noodles', 'description' => 'Hot', 'price' => '9.50', 'is_available' => '1'], $o);
    }

    public function test_dashboard_shows_todays_orders_and_income(): void
    {
        $customer = User::factory()->create();
        $today = $this->placedOrder($customer, $this->restaurant);
        $today->forceFill(['total' => 40, 'placed_at' => now()])->save();
        $cancelled = $this->placedOrder($customer, $this->restaurant, 'cancelled');
        $cancelled->forceFill(['total' => 1000, 'placed_at' => now()])->save();
        $old = $this->placedOrder($customer, $this->restaurant, 'delivered');
        $old->forceFill(['total' => 500, 'placed_at' => now()->subDays(3)])->save();

        $this->get('/owner')->assertOk()
            ->assertViewHas('stats', fn ($s) => $s['orders_today'] === 2 && (float) $s['income_today'] === 40.0);
    }

    public function test_owner_creates_menu_item_with_image_and_new_category(): void
    {
        Storage::fake('public');

        $this->post("/owner/restaurants/{$this->restaurant->slug}/menu", $this->itemData(['image' => $this->png('ramen.png')]))
            ->assertRedirect(route('owner.menu.index', $this->restaurant));

        $item = MenuItem::where('name', 'Spicy Ramen')->firstOrFail();
        $this->assertSame($this->restaurant->id, $item->restaurant_id);
        $this->assertSame('Noodles', $item->category->name);
        $this->assertSame('9.50', $item->price);
        $this->assertTrue($item->is_available);
        Storage::disk('public')->assertExists($item->image);
    }

    public function test_menu_item_validation(): void
    {
        $this->post("/owner/restaurants/{$this->restaurant->slug}/menu", [])->assertSessionHasErrors(['name', 'category', 'price']);
        $this->post("/owner/restaurants/{$this->restaurant->slug}/menu", $this->itemData(['price' => '-1']))->assertSessionHasErrors('price');
        $this->post("/owner/restaurants/{$this->restaurant->slug}/menu", $this->itemData(['image' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]))->assertSessionHasErrors('image');
        $this->post("/owner/restaurants/{$this->restaurant->slug}/menu", $this->itemData(['image' => UploadedFile::fake()->create('big.png', 5000, 'image/png')]))->assertSessionHasErrors('image');
    }

    public function test_owner_edits_toggles_and_deletes_item(): void
    {
        $item = $this->restaurant->menuItems->first();

        $this->put("/owner/menu-items/{$item->id}", $this->itemData(['name' => 'New Name', 'price' => '15.00', 'is_available' => null]))
            ->assertRedirect(route('owner.menu.index', $this->restaurant));
        $item->refresh();
        $this->assertSame('New Name', $item->name);
        $this->assertSame('15.00', $item->price);
        $this->assertFalse($item->is_available);

        $this->patch("/owner/menu-items/{$item->id}/toggle");
        $this->assertTrue($item->fresh()->is_available);
        $this->patch("/owner/menu-items/{$item->id}/toggle");
        $this->assertFalse($item->fresh()->is_available);

        $this->delete("/owner/menu-items/{$item->id}");
        $this->assertModelMissing($item);
    }

    public function test_owner_cannot_touch_another_owners_restaurant_or_items(): void
    {
        $other = $this->restaurantWithItems(1);
        $item = $other->menuItems->first();

        $this->get("/owner/restaurants/{$other->slug}/menu")->assertForbidden();
        $this->get("/owner/restaurants/{$other->slug}/edit")->assertForbidden();
        $this->post("/owner/restaurants/{$other->slug}/menu", $this->itemData())->assertForbidden();
        $this->put("/owner/restaurants/{$other->slug}", ['name' => 'Hacked'])->assertForbidden();
        $this->get("/owner/menu-items/{$item->id}/edit")->assertForbidden();
        $this->put("/owner/menu-items/{$item->id}", $this->itemData())->assertForbidden();
        $this->patch("/owner/menu-items/{$item->id}/toggle")->assertForbidden();
        $this->delete("/owner/menu-items/{$item->id}")->assertForbidden();

        $this->assertModelExists($item);
        $this->assertNotSame('Hacked', $other->fresh()->name);
    }

    public function test_owner_creates_and_updates_restaurant(): void
    {
        $data = ['name' => 'Noodle Bar', 'cuisine' => 'Japanese', 'address' => '1 Ramen Rd', 'delivery_fee' => '2', 'min_order' => '8', 'delivery_time' => '25', 'opens_at' => '10:00', 'closes_at' => '22:00'];

        $this->post('/owner/restaurants', $data)->assertRedirect();
        $r = Restaurant::where('name', 'Noodle Bar')->firstOrFail();
        $this->assertSame($this->owner->id, $r->user_id);
        $this->assertTrue($r->is_active);
        $this->assertSame('noodle-bar', $r->slug);

        // is_active and ownership can't be mass-assigned via the form
        $this->put("/owner/restaurants/{$r->slug}", array_merge($data, ['name' => 'Noodle Bar 2', 'is_active' => 0, 'user_id' => 999]))->assertRedirect();
        $r->refresh();
        $this->assertSame('Noodle Bar 2', $r->name);
        $this->assertTrue($r->is_active);
        $this->assertSame($this->owner->id, $r->user_id);

        $this->post('/owner/restaurants', array_merge($data, ['delivery_time' => 'soon', 'opens_at' => '25:99']))->assertSessionHasErrors(['delivery_time', 'opens_at']);
    }

    public function test_customer_cannot_reach_owner_menu_endpoints(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post("/owner/restaurants/{$this->restaurant->slug}/menu", $this->itemData())->assertForbidden();
    }
}
