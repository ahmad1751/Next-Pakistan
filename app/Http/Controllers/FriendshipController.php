<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FriendshipController extends Controller
{

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('home')->with('error', 'Admins do not have access to the Friends page.');
        }

        $user = auth()->user();
        $friends = \App\Models\User::where(function($query) use ($user) {
            $query->whereHas('friendshipsSent', function($q) use ($user) {
                $q->where('receiver_id', $user->id)->where('status', 'accepted');
            })
            ->orWhereHas('friendshipsReceived', function($q) use ($user) {
                $q->where('sender_id', $user->id)->where('status', 'accepted');
            });
        })->where('id', '!=', $user->id)->get();

        // Pending requests received
        $requests = $user->friendRequestsReceived()->with('sender')->get();

        // Pending requests sent
        $sentRequests = $user->friendRequestsSent()->with('receiver')->get();

        return view('friends.index', compact('friends', 'requests', 'sentRequests'));
    }

    public function sendRequest(\App\Models\User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot befriend yourself.');
        }

        if (auth()->user()->role === 'admin' || $user->role === 'admin') {
            return back()->with('error', 'Admins cannot participate in the friendship system.');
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
    public function destroy(\App\Models\User $user)
    {
        $friendship = \App\Models\Friendship::where(function($q) use ($user) {
            $q->where('sender_id', auth()->id())->where('receiver_id', $user->id);
        })->orWhere(function($q) use ($user) {
            $q->where('sender_id', $user->id)->where('receiver_id', auth()->id());
        })->where('status', 'accepted')->firstOrFail();

        $friendship->delete();

        return back()->with('status', 'Friend removed successfully.');
    }
}
