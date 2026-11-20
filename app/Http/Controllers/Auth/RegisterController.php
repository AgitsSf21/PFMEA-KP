<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /**
     * Display register page.
     * 
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $depts = Department::all();
        return view('auth.register_agil', compact(['depts']));
    }

    /**
     * Handle account registration request
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'email' => [
                'required',
                'email',
                'unique:users,email',
            ],
            'password' => ['required', 'confirmed', 'min:5'],
            'name' => ['required', 'min:5', 'unique:users'],
            'username' => ['required', 'min:5', 'unique:users'],
            'dept_id' => ['required', 'filled'],
        ]);

        $user = User::create($data);
    
        return redirect()->intended('/login')->with('success', 'Registration succesfull! Please login');
    }
}
