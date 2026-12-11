<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_can_register_and_receives_default_categories(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Trần Thị Hoa',
            'email' => 'hoa@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'hoa@example.com']);
        $this->assertDatabaseHas('categories', ['name' => 'Ăn uống', 'type' => 'expense']);
        $this->assertDatabaseHas('categories', ['name' => 'Tiền lương', 'type' => 'income']);
    }

    public function test_user_can_login_with_valid_credentials_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'minh@example.com',
            'password' => 'password123',
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'minh@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'minh@example.com',
            'password' => 'password123',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'minh@example.com',
            'password' => 'wrong-pass',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ]);
        $this->assertGuest();
    }
}
