<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(\App\Models\Post $post)
    {
        $like = $post->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
            return back()->with('status', 'Post unliked.');
        } else {
            $post->likes()->create([
                'user_id' => auth()->id(),
            ]);
            return back()->with('status', 'Post liked.');
        }
    }
}
