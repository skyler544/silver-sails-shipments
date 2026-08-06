<?php

declare(strict_types=1);

namespace App\Data;

final readonly class CourierData
{
    public function __construct(
        public readonly string $name,
        public readonly string $code,
    ) {}
}
