<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guestIsUnableToPostCourier(): void
    {
        $response = $this
            ->from('/')
            ->post('/couriers', [
                'name' => 'Blue Spruce Express',
                'code' => 'BSE',
            ]);

        $response->assertRedirect('/admin/login');
        $response->assertFound();

        self::assertDatabaseMissing('couriers', ['code' => 'BSE']);
    }

    #[Test]
    public function adminIsAbleToPostCourier(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this

            ->from('/')
            ->post('/couriers', [
                'name' => 'Blue Spruce Express',
                'code' => 'BSE',
            ]);

        $response->assertCreated();
        self::assertDatabaseHas('couriers', ['code' => 'BSE']);
    }

    #[Test]
    public function nameAndCodeMustBeStrings(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this
            ->from('/')
            ->post('/couriers', [
                'name' => null,
                'code' => 42,
            ]);

        $response->assertSessionHasErrors(['name', 'code']);
    }
}
