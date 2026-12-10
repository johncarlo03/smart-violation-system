<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $cooldownSeconds = 60;
        $availableAt = (int) $request->session()->get('verification_resend_available_at', 0);

        if (now()->timestamp < $availableAt) {
            return back()->withErrors([
                'resend' => 'Please wait ' . ($availableAt - now()->timestamp) . ' seconds before requesting another email.',
            ]);
        }

        $request->user()->sendEmailVerificationNotification();

        $request->session()->put(
            'verification_resend_available_at',
            now()->addSeconds($cooldownSeconds)->timestamp
        );

        return back()->with('status', 'verification-link-sent');
    }
}