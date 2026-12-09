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

        // Other roles do not need Google Authenticator.
        if ((int) $user->role !== 4) {
            return $next($request);
        }

        // Admin has not completed initial enrollment.
        if (!$user->google2fa_enabled) {
            return redirect()->route('admin.2fa.setup');
        }

        // Admin must verify the code after every login.
        if (!(bool) $request->session()->get('admin_2fa_passed', false)) {
            return redirect()->route('admin.2fa.challenge');
        }

        return $next($request);
    }
}
