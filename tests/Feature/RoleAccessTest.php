<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_customer_by_default(): void
    {
        $this->post('/register', ['name' => 'Cus Tomer', 'email' => 'c@example.com', 'password' => 'password123', 'password_confirmation' => 'password123'])
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertSame('customer', User::where('email', 'c@example.com')->value('role'));
        $this->assertAuthenticated();
    }

    public function test_register_can_choose_owner_role(): void
    {
        $this->post('/register', ['name' => 'Own Er', 'email' => 'o@example.com', 'role' => 'owner', 'password' => 'password123', 'password_confirmation' => 'password123']);

        $this->assertSame('owner', User::where('email', 'o@example.com')->value('role'));
    }

    public function test_register_cannot_self_assign_admin(): void
    {
        $this->post('/register', ['name' => 'Evil', 'email' => 'e@example.com', 'role' => 'admin', 'password' => 'password123', 'password_confirmation' => 'password123'])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'e@example.com']);
    }

    public function test_register_validates_input(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', ['name' => '', 'email' => 'taken@example.com', 'password' => 'short', 'password_confirmation' => 'nope'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_deactivated_user_cannot_log_in(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_deactivated_mid_session_is_logged_out(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/orders')->assertOk();

        $user->forceFill(['is_active' => false])->save();

        $this->get('/orders')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs(User::factory()->owner()->create())->get('/dashboard')->assertRedirect(route('owner.dashboard'));
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertRedirect(route('restaurants.index'));
    }

    public function test_guests_are_sent_to_login_for_protected_areas(): void
    {
        foreach (['/orders', '/checkout', '/owner', '/admin', '/profile'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_role_areas_are_forbidden_to_other_roles(): void
    {
        $customer = User::factory()->create();
        $owner = User::factory()->owner()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($customer)->get('/owner')->assertForbidden();
        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/admin/users')->assertForbidden();
        $this->actingAs($owner)->get('/admin')->assertForbidden();
        $this->actingAs($owner)->get('/orders')->assertForbidden();
        $this->actingAs($admin)->get('/owner')->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($owner)->get('/owner')->assertOk();
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/restaurants')->assertOk();
        $this->get('/login')->assertOk()->assertSee('Demo logins');
        $this->get('/nope')->assertNotFound();
    }
}
