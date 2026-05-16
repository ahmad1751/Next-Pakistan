<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'role',
        'status',
        'profile_photo_path',
        'cover_photo_path',
    ];

    protected $appends = [
        'profile_photo_url',
        'cover_photo_url',
    ];

    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo_path
                    ? asset('storage/' . $this->profile_photo_path)
                    : 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&color=7F9CF5&background=EBF4FF';
    }

    public function getCoverPhotoUrlAttribute()
    {
        return $this->cover_photo_path
                    ? asset('storage/' . $this->cover_photo_path)
                    : null; // Or a default cover image URL
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function getFriendsCountAttribute()
    {
        return Friendship::where('status', 'accepted')
            ->where(function($q) {
                $q->where('sender_id', $this->id)
                  ->orWhere('receiver_id', $this->id);
            })->count();
    }

    // Keeping existing relations for sent/received
    public function friendRequestsSent()
    {
        return $this->hasMany(Friendship::class, 'sender_id')->where('status', 'pending');
    }

    public function friendRequestsReceived()
    {
        return $this->hasMany(Friendship::class, 'receiver_id')->where('status', 'pending');
    }
    public function friendshipsSent()
    {
        return $this->hasMany(Friendship::class, 'sender_id');
    }

    public function friendshipsReceived()
    {
        return $this->hasMany(Friendship::class, 'receiver_id');
    }
}
