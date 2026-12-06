<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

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
        Validator::make($request->all(), [
            'cf-turnstile-response' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    try {
                        $response = Http::asForm()
                            ->timeout(5)
                            ->post(
                                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                                [
                                    'secret' => config('services.turnstile.secret'),
                                    'response' => $value,
                                    'remoteip' => $request->ip(),
                                ]
                            );

                        if (
                            !$response->successful() ||
                            !$response->json('success')
                        ) {
                            $fail('CAPTCHA verification failed. Please try again.');
                        }

                    } catch (\Throwable $e) {
                        report($e);

                        $fail('CAPTCHA verification is unavailable. Please try again.');
                    }
                },
            ],
        ])->validate();
        
        $request->authenticate();

        $request->session()->regenerate();

        $home = match ((int) $request->user()->role) {
            4 => '/admin/dashboard',
            3 => '/violations/dashboard',
            2, 5 => '/violation',
            default => route('dashboard', absolute: false),
        };

        $response = redirect()->to($home);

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
