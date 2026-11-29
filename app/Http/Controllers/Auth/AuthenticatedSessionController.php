<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        logger()->info('LOGIN DIAGNOSTIC BEFORE AUTH', [
            'session_driver' => config('session.driver'),
            'session_started' => $request->hasSession(),
            'session_id' => $request->session()->getId(),
        ]);

        $request->authenticate();

        logger()->info('LOGIN DIAGNOSTIC AFTER AUTH', [
            'authenticated' => auth()->check(),
            'user_id' => auth()->id(),
        ]);

        $request->session()->regenerate();

        logger()->info('LOGIN DIAGNOSTIC AFTER REGENERATE', [
            'session_id' => $request->session()->getId(),
        ]);

        $home = match ((int) $request->user()->role) {
            4 => '/superadmin/dashboard',
            3 => '/violations/dashboard',
            2, 5 => '/violation',
            default => route('dashboard', absolute: false),
        };

        $response = redirect()->to($home);

        logger()->info('LOGIN REDIRECT RESPONSE', [
            'status' => $response->getStatusCode(),
            'location' => $response->headers->get('Location'),
        ]);

        return $response;
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
