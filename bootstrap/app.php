<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/auth.php'));
            Route::middleware(['web', 'private.no-cache', 'auth', 'role:admin'])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
            Route::middleware(['web', 'private.no-cache', 'auth', 'role:hr', 'hr.company.verified'])
                ->prefix('hr')
                ->name('hr.')
                ->group(base_path('routes/hr.php'));
            Route::middleware(['web', 'private.no-cache', 'auth', 'role:mahasiswa'])
                ->prefix('mahasiswa')
                ->name('mahasiswa.')
                ->group(base_path('routes/mahasiswa.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'hr.company.verified' => \App\Http\Middleware\EnsureHrCompanyVerified::class,
            'private.no-cache' => \App\Http\Middleware\PreventBackHistory::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response): Response {
            return app(\App\Http\Middleware\SecurityHeaders::class)->apply($response, request());
        });
    })->create();
