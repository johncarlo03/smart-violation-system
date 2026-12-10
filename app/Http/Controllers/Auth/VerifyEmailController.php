<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified (works across devices without requiring an active session).
     */
    public function __invoke(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid verification link.');
        }

        if ($user->hasVerifiedEmail()) {
            return Auth::check()
                ? redirect()->intended(route('dashboard', absolute: false) . '?verified=1')
                : redirect()->route('login')->with('status', 'Your email is already verified. You can now log in.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        if (Auth::check()) {
            return redirect()->intended(route('dashboard', absolute: false) . '?verified=1');
        }

        return redirect()->route('login')
            ->with('status', 'Email verified successfully! You may now log in to your account.');
    }
}