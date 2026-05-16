<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('status', '!=', 'pending')->latest()->paginate(10);
        $pendingOrgs = User::where('role', 'organization')->where('status', 'pending')->latest()->get();
        return view('admin.users.index', compact('users', 'pendingOrgs'));
    }

    public function approve(User $user)
    {
        if ($user->role !== 'organization') {
            return back()->with('error', 'Only organizations can be approved.');
        }
        $user->update(['status' => 'active']);
        return back()->with('success', "Organization '{$user->name}' has been approved and can now access the platform.");
    }

    public function reject(User $user)
    {
        if ($user->role !== 'organization') {
            return back()->with('error', 'Only organizations can be rejected.');
        }
        $user->delete();
        return back()->with('success', 'Organization registration has been rejected and removed.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting self
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        
        return back()->with('success', 'User deleted successfully.');
    }
}

