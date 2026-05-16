<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    /**
     * Display the login view.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Block pending organizations from accessing the platform
            if (Auth::user()->role === 'organization' && Auth::user()->status === 'pending') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('organization.pending')
                    ->with('pending_email', $request->email);
            }

            return redirect()->intended($this->redirectPath());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Display the registration view.
     */
    public function showRegister()
    {
        $adminCount = \App\Models\User::where('role', 'admin')->count();
        return view('auth.register', compact('adminCount'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:student,teacher,organization,admin'],
        ]);

        if ($request->role === 'admin') {
            if (User::where('role', 'admin')->count() >= 2) {
                return back()->withErrors(['role' => 'The maximum limit of 2 administrators has already been reached.'])->withInput();
            }
        }

        // Organizations require admin approval before accessing the platform
        $status = ($request->role === 'organization') ? 'pending' : 'active';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $status,
        ]);

        // event(new Registered($user)); // 2FA / email verification disabled

        if ($request->role === 'organization') {
            // Do NOT log in — redirect to a pending approval notice
            return redirect()->route('organization.pending');
        }

        Auth::login($user);

        return redirect()->intended($this->redirectPath());
    }

    /**
     * Destroy an authenticated session.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Get the post-login redirect path based on role.
     */
    protected function redirectPath()
    {
        $role = Auth::user()->role;

        return match ($role) {
            'admin' => route('admin.dashboard'),
            'organization' => route('organization.dashboard'),
            'teacher' => route('teacher.dashboard'),
            'student' => route('student.dashboard'),
            default => route('home'),
        };
    }
}
