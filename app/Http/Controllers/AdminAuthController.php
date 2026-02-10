<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Access denied. Use user login for non-admin accounts.',
                ]);
            }

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showRegister()
    {
        // Check limit
        $adminCount = User::where('role', 'admin')->count();
        if ($adminCount >= 2) {
            return view('admin.auth.register-closed');
        }
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $adminCount = User::where('role', 'admin')->count();
        if ($adminCount >= 2) {
            return back()->withErrors(['general' => 'Admin registration limit reached (Max 2).']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'status' => 'active', // Admin is auto approved/active?
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }
}
