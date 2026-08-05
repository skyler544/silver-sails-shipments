<?php

declare(strict_types=1);

namespace App\Data;

class CourierData
{
    public function __construct(
        public readonly string $name,
        public readonly string $code,
    ) {}
}
