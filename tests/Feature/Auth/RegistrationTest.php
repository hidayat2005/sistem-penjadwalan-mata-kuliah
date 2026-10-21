<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_route_is_closed(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_post_registration_is_rejected(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
        $this->assertSame(0, User::count());
    }

    public function test_login_page_does_not_offer_registration(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertDontSee('register', false);
    }
}
