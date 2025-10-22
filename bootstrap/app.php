<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Middleware global (berlaku untuk semua route, opsional)
        // $middleware->append(\App\Http\Middleware\CheckSomething::class);

        // Middleware untuk route web (autentikasi berbasis session)
        $middleware->web(append: [
            \App\Http\Middleware\StoreIntendedApiUrl::class,
        ]);

        // Middleware untuk route API (autentikasi berbasis token)
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class, // penting untuk Sanctum
            \App\Http\Middleware\ApiTokenMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Di sini kamu bisa menambahkan custom handler nanti kalau perlu
    })
    ->create();
