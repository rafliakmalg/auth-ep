<?php

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (QueryException $e) {
            // Baris masih dipakai tabel lain: MySQL/MariaDB 1451, PostgreSQL 23503, SQLite lewat pesannya.
            $inUse = ($e->errorInfo[1] ?? null) === 1451
                || ($e->errorInfo[0] ?? null) === '23503'
                || str_contains($e->getMessage(), 'FOREIGN KEY constraint failed');

            if ($inUse) {
                return response()->json(['message' => __('index.conflict')], 409);
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
