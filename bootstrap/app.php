<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
    )
    // ->withExceptions(function (Exceptions $exceptions): void {

    //     $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
    //         // Do not redirect API or AJAX requests.
    //         if ($request->expectsJson()) {
    //             return null;
    //         }

    //         // Identify authorization-related 403 errors.
    //         $status = match (true) {
    //             $e instanceof \Illuminate\Auth\Access\AuthorizationException => 403,

    //             $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface =>
    //                 $e->getStatusCode(),

    //             default => null,
    //         };

    //         // Only handle unauthorized access.
    //         if ($status !== 403) {
    //             return null;
    //         }

    //         // Let Laravel's authentication middleware handle guests.
    //         if (!auth()->check()) {
    //             return null;
    //         }
            
    //         $dashboardRoute = 'dashboard';

    //         // Use the landing page if the dashboard route does not exist.
    //         if (!\Illuminate\Support\Facades\Route::has($dashboardRoute)) {
    //             $dashboardRoute = \Illuminate\Support\Facades\Route::has('welcome')
    //                 ? 'welcome'
    //                 : 'login';
    //         }

    //         return redirect()
    //             ->route('dashboard')
    //             ->with(
    //                 'access_denied',
    //                 'You are not authorized to access this page.'
    //             );
    //     });

    // })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();


