<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guestIsRedirectedToLoginFromAdmin(): void
    {
        $this->get('/admin')
            ->assertRedirect('/admin/login');
    }

    #[Test]
    public function usernameAndPasswordAreRequired(): void
    {
        $response = $this
            ->from('/admin/login')
            ->post('/admin/login', []);

        $response
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['username', 'password']);

        $this->assertGuest();
    }

    #[Test]
    public function credentialsMustBeStrings(): void
    {
        $response = $this
            ->from('/admin/login')
            ->post('/admin/login', [
                'username' => 127,
                'password' => false,
            ]);

        $response
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['username', 'password']);

        $this->assertGuest();
    }

    #[Test]
    public function validCredentialsAuthenticateAndRedirectToAdminArea(): void
    {
        $user = User::factory()->create([
            'username' => 'captain',
            'password' => Hash::make('correct-password'),
        ]);

        $response = $this
            ->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'captain',
                'password' => 'correct-password',
            ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertOk();
    }

    #[Test]
    public function invalidCredentialsAreRejected(): void
    {
        User::factory()->create([
            'username' => 'captain',
            'password' => Hash::make('correct-password'),
        ]);

        $response = $this
            ->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'captain',
                'password' => 'incorrect-password',
            ]);

        $response
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['credentials']);

        $this->assertGuest();

        $this->get('/admin')->assertRedirect('/admin/login');
    }

    #[Test]
    public function logoutRevokesAccessToAdminArea(): void
    {
        $user = User::factory()->create([
            'username' => 'captain',
            'password' => Hash::make('correct-password'),
        ]);

        $response = $this
            ->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'captain',
                'password' => 'correct-password',
            ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertOk();

        $response = $this->from('/admin')->delete('/admin/logout');
        $response->assertRedirect('/admin/login');
        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/admin/login');
    }
}
