<?php

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');

        // Di Vercel, HTTPS berakhir di proxy. Tanpa ini Laravel mengira situs memakai http.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Dua kiriman bersamaan bisa sama-sama lolos validasi; indeks unik di database yang menahannya.
        $exceptions->render(fn (UniqueConstraintViolationException $e) => back()->withInput()->withErrors([
            'period_month' => 'Properti ini sudah punya laporan untuk bulan tersebut. Ubah laporan yang ada.',
        ]));
    })->create();
