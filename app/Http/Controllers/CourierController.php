<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourierRequest;
use App\Http\Resources\CourierResource;
use App\Services\CourierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

final readonly class CourierController
{
    public function __construct(
        private readonly CourierService $courierService
    ) {}

    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = $this->courierService->store(
            $request->fromValidated()
        );

        return new CourierResource($courier)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
