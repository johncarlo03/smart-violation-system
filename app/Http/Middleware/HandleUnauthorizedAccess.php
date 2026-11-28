<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleUnauthorizedAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response->getStatusCode() === 403 && auth()->check()) {
            $dashboardRoute = match ((int) auth()->user()->role) {
                3 => 'sao.dashboard',
                default => 'dashboard',
            };

            return redirect()
                ->route($dashboardRoute)
                ->with(
                    'access_denied',
                    'You are not authorized to access this page.'
                );
        }

        return $response;
    }
}