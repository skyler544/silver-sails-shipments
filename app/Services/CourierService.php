<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\CourierData;
use App\Models\Courier;

class CourierService
{
    public function store(CourierData $data): Courier
    {
        return Courier::create([
            'name' => $data->name,
            'code' => $data->code,
        ]);
    }
}
