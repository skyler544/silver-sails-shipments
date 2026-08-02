<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Inertia\Inertia;
use Inertia\Response;

class LoginController
{
    public function __construct() {}

    public function show(): Response
    {
        return Inertia::render('Login');
    }

    public function store(LoginRequest $request): string
    {
        return 'Hello world!';
    }
}
