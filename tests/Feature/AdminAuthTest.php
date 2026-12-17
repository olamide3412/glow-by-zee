<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private string $testPassword = 'admin123';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
    }

    public function test_admin_can_login_with_username_and_password(): void
    {
        $response = $this->post(route('login'), [
            'login' => 'admin',
            'password' => $this->testPassword,
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_admin_can_login_with_email_and_password(): void
    {
        $response = $this->post(route('login'), [
            'login' => 'glowbyzeeglitz@gmail.com',
            'password' => $this->testPassword,
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_invalid_login_credentials_fail(): void
    {
        $response = $this->post(route('login'), [
            'login' => 'admin',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_admin_can_login_with_remember_me(): void
    {
        $response = $this->post(route('login'), [
            'login' => 'admin',
            'password' => $this->testPassword,
            'remember' => true,
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('username', 'admin')->first();
        $this->assertNotNull($user->remember_token);
        $response->assertCookie(Auth::guard()->getRecallerName());
    }
}
