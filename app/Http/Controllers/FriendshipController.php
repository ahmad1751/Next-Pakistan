<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FriendshipController extends Controller
{

    public function index()
    {
        $user = auth()->user();
        $friends = \App\Models\User::whereHas('friendships', function($q) use ($user) {
             $q->where(function($q2) use ($user) {
                 $q2->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
             })->where('status', 'accepted');
        })->where('id', '!=', $user->id)->get();

        // Pending requests
        $requests = $user->friendRequestsReceived()->with('sender')->get();

        return view('friends.index', compact('friends', 'requests'));
    }

    public function sendRequest(\App\Models\User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot befriend yourself.');
        }
        
        // Check existence
        $exists = \App\Models\Friendship::where(function($q) use ($user) {
            $q->where('sender_id', auth()->id())->where('receiver_id', $user->id);
        })->orWhere(function($q) use ($user) {
            $q->where('sender_id', $user->id)->where('receiver_id', auth()->id());
        })->exists();

        if ($exists) {
            return back()->with('error', 'Friend request already exists or you are already friends.');
        }

        \App\Models\Friendship::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $user->id,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Friend request sent.');
    }

    public function acceptRequest(\App\Models\Friendship $friendship)
    {
        if ($friendship->receiver_id !== auth()->id()) {
            abort(403);
        }

        $friendship->update(['status' => 'accepted']);

        return back()->with('status', 'Friend request accepted.');
    }

    public function rejectRequest(\App\Models\Friendship $friendship)
    {
        if ($friendship->receiver_id !== auth()->id()) {
            abort(403);
        }

        $friendship->delete();

        return back()->with('status', 'Friend request rejected.');
    }
}
