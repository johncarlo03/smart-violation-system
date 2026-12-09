<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use PragmaRX\Google2FAQRCode\Google2FA;

class AdminTwoFactorController extends Controller
{
    public function setup(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->google2fa_enabled) {
            return redirect()->route('admin.2fa.challenge');
        }

        // Generate a secret only if one does not already exist.
        if (!$user->google2fa_secret) {
            $google2fa = new Google2FA();

            $user->google2fa_secret =
                $google2fa->generateSecretKey();

            $user->save();
        }

        $google2fa = new Google2FA();

        $qrCode = $google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('auth.two-factor-setup', compact('qrCode'));
    }

    public function enable(
        Request $request
    ): RedirectResponse {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if (!$user->google2fa_secret) {
            return redirect()->route('admin.2fa.setup');
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $user->google2fa_secret,
            $request->code
        );

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Invalid verification code. Please try again.',
            ]);
        }

        $user->google2fa_enabled = true;
        $user->save();

        // Mark this login as verified.
        $request->session()->regenerate();
        $request->session()->put('admin_2fa_passed', true);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Two-factor authentication enabled.');
    }

    public function challenge(): View|RedirectResponse
    {
        if (!auth()->user()->google2fa_enabled) {
            return redirect()->route('admin.2fa.setup');
        }

        return view('auth.two-factor-challenge');
    }

    public function verify(
        Request $request
    ): RedirectResponse {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        $google2fa = new Google2FA();

        $valid = $user->google2fa_secret
            && $google2fa->verifyKey(
                $user->google2fa_secret,
                $request->code
            );

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Invalid verification code. Please try again.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_2fa_passed', true);

        return redirect()->intended(
            route('admin.dashboard')
        );
    }
}
