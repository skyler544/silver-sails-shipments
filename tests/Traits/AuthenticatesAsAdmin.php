<?php

declare(strict_types=1);

namespace Tests\Traits;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;

trait AuthenticatesAsAdmin
{
    private User $user;

    /** @var TestResponse<RedirectResponse> */
    private TestResponse $authResponse;

    private function authenticate(): void
    {
        $this->user = User::factory()->create([
            'username' => 'captain',
            'password' => Hash::make('correct-password'),
        ]);

        $this->authResponse = $this
            ->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'captain',
                'password' => 'correct-password',
            ]);
    }
}
