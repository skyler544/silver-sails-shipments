<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    #[Test]
    public function guestIsRedirectedToLoginFromAdmin(): void
    {
        $this->get('/admin')
            ->assertRedirect('/login');
    }
}
