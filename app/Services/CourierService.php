<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\CourierData;
use App\Models\Courier;

class CourierService
{
    public function store(CourierData $data): Courier
    {
        $courier = new Courier();
        $courier->name = $data->name;
        $courier->code = $data->code;
        $courier->save();

        return $courier;
    }
}
