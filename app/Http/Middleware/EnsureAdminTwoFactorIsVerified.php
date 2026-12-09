<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminTwoFactorIsVerified
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        // Only roles 3, 4, 6, and 7 require Google Authenticator.
        if (! $user || ! in_array((int) $user->role, [3, 4, 6, 7], true)) {
            return $next($request);
        }

        // User has not completed initial enrollment.
        if (! $user->google2fa_enabled) {
            return redirect()->route('admin.2fa.setup');
        }

        // User must verify the code after every login.
        if (! (bool) $request->session()->get('admin_2fa_passed', false)) {
            return redirect()->route('admin.2fa.challenge');
        }

        return $next($request);
    }
}