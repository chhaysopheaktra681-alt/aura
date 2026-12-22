<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'rapid.refresh' => \App\Http\Middleware\PreventRapidRefresh::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Temporary: log a short error for Vercel
        $exceptions->report(function (\Throwable $e) {
            error_log('AURA_ERROR: '.get_class($e).': '
                .substr($e->getMessage(), 0, 300)
                .' @ '.$e->getFile().':'.$e->getLine());

            return false;
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
