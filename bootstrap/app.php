<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// bootstrap/app.php

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        // Add your custom route files here
        health: '/up',
        using: function (Illuminate\Routing\Router $router) {
            $router->middleware('web')
                ->group(base_path('routes/web.php'));

            $router->middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));



            $router->middleware('api')
                ->prefix('api/v1/payments')
                ->group(base_path('routes/api/V1/payment.php'));
        },
    )
    // ...
    ->create();
