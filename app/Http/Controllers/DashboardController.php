<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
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

        // Fetch approved ads for students and teachers
        if (in_array($role, ['student', 'teacher'])) {
            $ads = Advertisement::where('status', 'approved')
                ->with('user')
                ->latest()
                ->take(6)
                ->get();
            
            return match ($role) {
                'teacher' => view('teacher.dashboard', compact('ads')),
                'student' => view('student.dashboard', compact('ads')),
            };
        }

        return match ($role) {
            'admin' => view('admin.dashboard'),
            'organization' => view('organization.dashboard'),
            default => view('welcome'),
        };
    }
}
