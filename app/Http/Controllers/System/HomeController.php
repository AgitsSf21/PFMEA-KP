<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
    }

    public function index() 
    {   
        return view('home.index');
    }

    public function dashboard()
    {
        $user = Auth::user();
        return view('home.dashboard', compact('user'));
    }
}
