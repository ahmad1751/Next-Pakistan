<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'file_path',
        'category',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
