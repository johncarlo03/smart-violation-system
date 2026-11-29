
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (Throwable $e, Request $request) {

            if ($request->expectsJson()) {
                return null;
            }

            $status = match (true) {
                $e instanceof AuthorizationException => 403,
                $e instanceof HttpExceptionInterface => $e->getStatusCode(),
                default => null,
            };

            if ($status !== 403 || !auth()->check()) {
                return null;
            }

            $dashboardRoute = match ((int) auth()->user()->role) {
                3 => 'sao.dashboard',
                default => 'dashboard',
            };

            if (!Route::has($dashboardRoute)) {
                $dashboardRoute = Route::has('welcome')
                    ? 'welcome'
                    : 'login';
            }

            return redirect()
                ->route($dashboardRoute)
                ->with(
                    'access_denied',
                    'You are not authorized to access this page.'
                );
        });

    })
    ->create();
