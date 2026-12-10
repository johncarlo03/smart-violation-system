<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Support\Facades\Auth;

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

        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            if ($exception->getStatusCode() !== 403) {
                return null;
            }

            // Avoid redirecting AJAX, Livewire, or API requests.
            if (
                $request->expectsJson() ||
                $request->header('X-Livewire')
            ) {
                return response()->json([
                    'message' => 'You are not authorized to access this resource.',
                ], 403);
            }

            // Guest users go to the welcome page.
            if (!Auth::check()) {
                return redirect()->route('welcome');
            }

            // Redirect authenticated users according to their roles.
            return match ((int) Auth::user()->role) {
                1 => redirect()->route('dashboard'),

                2, 5 => redirect()->route(
                    'ViolationManagement.violation-reporting'
                ),

                3, 6, 7 => redirect()->route(
                    'ViolationManagement.dashboard'
                ),

                4 => redirect()->route('admin.dashboard'),

                default => redirect()->route('welcome'),
            };
        });

    })->create();