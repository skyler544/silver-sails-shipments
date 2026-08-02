<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use Inertia\Response;

class DashboardController
{
    public function __construct() {}

    public function show(): Response
    {
        return Inertia::render('Admin/Dashboard');
    }
}
