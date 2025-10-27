<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // !! TAMBAHKAN ALIAS ANDA DI SINI !!
        // Daftarkan 'admin' sebagai alias untuk AdminMiddleware
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            // Breeze mungkin juga mendaftarkan alias 'guest' dan 'auth' di sini.
            // Biarkan saja, cukup tambahkan 'admin'.
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
