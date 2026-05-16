<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LeaderboardController extends Controller
{
    public function index()
    {
        // Get the top 100 users ranked by points, excluding admins
        $users = User::where('role', '!=', 'admin')->orderByDesc('points')->take(100)->get();
        
        return view('leaderboard.index', compact('users'));
    }
}
