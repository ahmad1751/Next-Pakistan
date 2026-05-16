<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Advertisement;
use App\Models\Post;
use App\Models\Dataset;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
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

        $showGreeting = false;

        return view('admin.dashboard', compact('stats', 'showGreeting'));
    }
}
