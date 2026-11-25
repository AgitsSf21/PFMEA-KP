<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Log;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use App\Services\Login\RememberMeExpiration;

class LoginController extends Controller
{
    use RememberMeExpiration;

    public function __construct()
    {
    }

    /**
     * Display login page.
     * 
     * @return \Illuminate\View\View
     */
    public function show(Request $request)
    {
        $intended = $request->query('redirect') ?: session('url.intended');

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($intended) {
            session(['url.intended' => $intended]);
        }

        return view('auth.login');
    }

    /**
     * Handle account login request
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'min:4'],
            'password' => ['required', 'min:4'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()) {
                $user = Auth::getProvider()->retrieveByCredentials($credentials);
                $this->authenticated($request, $user);

                if ($request->filled('redirect')) {
                    return redirect()->to($request->input('redirect'));
                }

                return redirect()->intended(route('home.dashboard'));
            }
        }

        return back()->withErrors([
            'main_alert' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Handle response after user authenticated
     * 
     * @param Request $request
     * @param mixed $user
     * @return void
     */
    protected function authenticated(Request $request, $user)
    {
        Log::create([
            'user_id' => $user->id,
            'last_login_at' => Carbon::now()->toDateTimeString(),
            'last_login_ip' => $request->getClientIp()
        ]);
    }
}
