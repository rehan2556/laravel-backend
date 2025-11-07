<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->group('api', [
            \App\Http\Middleware\ConvertAuthorizationTokenHeader::class,
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
        $middleware->alias([
        'is_admin' => \App\Http\Middleware\IsAdmin::class,
        'basic.auth' => \App\Http\Middleware\BasicAuthMiddleware::class,
        'convert.auth' => \App\Http\Middleware\ConvertCustomAuthHeader::class,
        'optional.auth' => \App\Http\Middleware\OptionalAuthMiddleware::class,
    ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
    })->create();
