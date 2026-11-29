<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // if (!auth()->check()) {
        //     return redirect('/login');
        // }

        $userRole = (int) auth()->user()->role;
        $allowedRoles = array_map('intval', $roles);

        // if (!in_array($userRole, $allowedRoles, true)) {
        //     abort(403, 'Unauthorized access');
        // }

        return $next($request);
    }
}