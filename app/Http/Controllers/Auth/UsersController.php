<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    /**
     * Invalidate session, logout and redirect user back to the main AJI portal.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toPortal(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Auth::logout();

        // Di lingkungan lokal / sidang KP, redirect ke login lokal agar tidak gagal koneksi port 8000
        if (app()->environment('local', 'testing') || env('APP_ENV') == 'local') {
            return redirect()->route('login.show');
        }

        return redirect(config('services.portal_aji.base_url', env('API_BASE_URL', 'http://localhost:8000')));
    }
}

