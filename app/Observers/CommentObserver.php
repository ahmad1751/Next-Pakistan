<?php

namespace App\Observers;

use App\Models\Comment;

class CommentObserver
{
    public function created(Comment $comment): void
    {
        if ($comment->user) {
            $comment->user->increment('points', 5);
        }
    }

    public function deleted(Comment $comment): void
    {
        if ($comment->user) {
            $comment->user->decrement('points', 5);
        }
    }
}
