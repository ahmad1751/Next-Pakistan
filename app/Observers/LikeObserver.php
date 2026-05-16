<?php

namespace App\Observers;

use App\Models\Like;

class LikeObserver
{
    public function created(Like $like): void
    {
        if ($like->user) {
            $like->user->increment('points', 2);
        }
    }

    public function deleted(Like $like): void
    {
        if ($like->user) {
            $like->user->decrement('points', 2);
        }
    }
}
