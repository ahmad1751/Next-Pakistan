<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\User;
use App\Models\Post;
use App\Models\Dataset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role;
        $showGreeting = !session()->has('dashboard_greeted');
        if ($showGreeting) {
            session()->put('dashboard_greeted', true);
        }

        // Fetch approved ads for students and teachers
        if (in_array($role, ['student', 'teacher'])) {
            $ads = Advertisement::where('status', 'approved')
                ->with('user')
                ->latest()
                ->take(6)
                ->get();
            
            return match ($role) {
                'teacher' => view('teacher.dashboard', compact('ads', 'showGreeting')),
                'student' => view('student.dashboard', compact('ads', 'showGreeting')),
            };
        }

        if ($role === 'admin') {
            $stats = [
                'total_users' => User::count(),
                'students' => User::where('role', 'student')->count(),
                'teachers' => User::where('role', 'teacher')->count(),
                'organizations' => User::where('role', 'organization')->count(),
                
                'pending_ads' => Advertisement::where('status', 'pending')->count(),
                'total_ads' => Advertisement::count(),
                
                'pending_posts' => Post::where('status', 'pending')->count(),
                'total_posts' => Post::count(),
                
                'total_datasets' => Dataset::count(),
            ];
            
            return view('admin.dashboard', compact('showGreeting', 'stats'));
        }

        return match ($role) {
            'organization' => view('organization.dashboard', compact('showGreeting')),
            default => view('welcome'),
        };
    }
}
