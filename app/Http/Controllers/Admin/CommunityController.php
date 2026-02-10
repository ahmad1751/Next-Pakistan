<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('admin.community.index', compact('posts'));
    }

    public function updateStatus(Request $request, Post $post)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $post->update(['status' => $request->status]);

        return back()->with('status', 'Post status updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('status', 'Post deleted successfully.');
    }
}
