
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Jika belum login dan membuka halaman yang dilindungi,
        // arahkan ke Welcome dengan tanda untuk membuka popup.
        $middleware->redirectGuestsTo(function ($request) {
            return route('home', ['login' => 1]);
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
