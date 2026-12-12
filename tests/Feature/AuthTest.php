<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('tanaman.index'))->assertRedirect(route('login'));
        $this->get(route('tanaman.pdf'))->assertRedirect(route('login'));
    }

    public function test_login_page_renders(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Username');
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        $user = User::factory()->create(['username' => 'admin', 'password' => 'admin123']);

        $this->post(route('login.proses'), ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['username' => 'admin', 'password' => 'admin123']);

        $this->from(route('login'))
            ->post(route('login.proses'), ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['username' => 'Username atau password salah.']);

        $this->assertGuest();
    }

    public function test_login_requires_username_and_password(): void
    {
        $this->post(route('login.proses'), [])
            ->assertSessionHasErrors(['username', 'password']);
    }

    public function test_logged_in_user_is_redirected_away_from_login_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
