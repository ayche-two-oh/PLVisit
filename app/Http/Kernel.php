<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{

    protected $routeMiddleware = [
        // Other middleware entries...
        'role' => \App\Http\Middleware\CheckRole::class,
        'core.admin' => \App\Http\Middleware\CheckCoreAdmin::class,
    ];
}