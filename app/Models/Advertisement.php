<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'link',
        'image_path',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the correct URL for the advertisement image.
     */
    public function getImagePathAttribute($value)
    {
        if (!$value) {
            return 'https://via.placeholder.com/150';
        }

        // If it's already a full URL
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            // Fix localhost issue
            if (str_contains($value, 'localhost/storage')) {
                return str_replace('http://localhost/storage', asset('storage'), $value);
            }
            return $value;
        }

        // If it starts with /storage or storage, we need to handle it
        $cleanPath = ltrim($value, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        // Otherwise assume it's just the relative path from storage/app/public
        return asset('storage/' . $cleanPath);
    }
}
