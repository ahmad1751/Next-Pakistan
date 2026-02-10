<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'link',
        'type',
        'difficulty',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
