<?php

declare(strict_types=1);

namespace Tests\Unit\Helpers;

use App\Helpers\TypeHelper;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TypeHelperTest extends TestCase
{
    #[Test]
    public function mixedToStringReturnsStringInput(): void
    {
        $input = ['value' => 'something'];

        self::assertSame('something', TypeHelper::mixedToString($input['value']));
    }

    #[Test]
    public function mixedToStringReturnsEmptyStringForNonStringInput(): void
    {
        $input = ['value' => 42];

        self::assertSame('', TypeHelper::mixedToString($input['value']));
    }
}
