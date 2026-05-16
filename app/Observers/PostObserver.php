<?php

namespace App\Observers;

use App\Models\Post;

class PostObserver
{
    public function created(Post $post): void
    {
        if ($post->user) {
            $post->user->increment('points', 10);
        }
    }

    public function deleted(Post $post): void
    {
        if ($post->user) {
            $post->user->decrement('points', 10);
        }
    }
}
