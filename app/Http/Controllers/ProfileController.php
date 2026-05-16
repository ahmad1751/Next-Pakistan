<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function myProfile()
    {
        return redirect()->route('profile.show', Auth::user());
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $users = \App\Models\User::where('name', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%")
            ->get();

        if ($users->count() === 1) {
            return redirect()->route('profile.show', $users->first());
        }

        return view('profile.search_results', compact('users', 'query'));
    }

    public function publicProfile(\App\Models\User $user)
    {
        $posts = $user->posts()->latest()->get();
        
        $isFriend = false;
        $friendRequestSent = false;
        $friendRequestReceived = false;
        $friendship = null;

        if (Auth::check() && Auth::id() !== $user->id) {
            $authUserId = Auth::id();
            
            // Check for any friendship record between the two users
            $friendship = \App\Models\Friendship::where(function($q) use ($user, $authUserId) {
                $q->where('sender_id', $user->id)->where('receiver_id', $authUserId);
            })->orWhere(function($q) use ($user, $authUserId) {
                $q->where('sender_id', $authUserId)->where('receiver_id', $user->id);
            })->first();

            if ($friendship) {
                if ($friendship->status === 'accepted') {
                    $isFriend = true;
                } elseif ($friendship->status === 'pending') {
                    if ($friendship->sender_id === $authUserId) {
                        $friendRequestSent = true;
                    } else {
                        $friendRequestReceived = true;
                    }
                }
            }
        }

        return view('profile.show', compact('user', 'posts', 'isFriend', 'friendRequestSent', 'friendRequestReceived', 'friendship'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|max:1024', // 1MB Max
            'cover_photo' => 'nullable|image|max:2048', // 2MB Max
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->bio = $request->bio;

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo_path = $path;
        }

        if ($request->hasFile('cover_photo')) {
            $path = $request->file('cover_photo')->store('cover-photos', 'public');
            $user->cover_photo_path = $path;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile.me')->with('success', 'Profile updated successfully.');
    }
}
