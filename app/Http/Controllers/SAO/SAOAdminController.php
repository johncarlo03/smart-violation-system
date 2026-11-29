<?php

namespace App\Http\Controllers\SAO;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SAOAdminController extends Controller
{
    public function index()
    {
        logger()->info('DASHBOARD SESSION DIAGNOSTIC', [
            'authenticated' => auth()->check(),
            'user_id' => auth()->id(),
            'session_id' => request()->session()->getId(),
            'session_driver' => config('session.driver'),
            'has_session_cookie' => request()->cookies->has(
                config('session.cookie')
            ),
        ]);
        return view('sao.dashboard');
    }
}