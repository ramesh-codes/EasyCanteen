<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show registration page
    public function register()
    {
        return view('auth.register');
    }

    // Register new student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->role = 'student';

        $user->save();

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/student/dashboard');
    }

    // Show login page
    public function login()
    {
        return view('auth.login');
    }

    // Login user and redirect according to role
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'student') {
                return redirect('/student/dashboard');
            }

            if ($role === 'staff') {
                return redirect('/staff/dashboard');
            }

            if ($role === 'admin') {
                return redirect('/admin/dashboard');
            }

            Auth::logout();

            return redirect('/login')->withErrors([
                'email' => 'Your account role is not recognized.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    // Logout user
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}