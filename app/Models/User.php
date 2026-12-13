<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'google_id',
        'role',
        'avatar',
        'is_private',
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_private' => 'boolean',
        ];
    }
    public function songRequests()
    {
        return $this->hasMany(SongRequest::class);
    }

    public function songRequestVotes()
    {
        return $this->hasMany(SongRequestVote::class);
    }

    public function requestHistories()
    {
        return $this->hasMany(RequestHistory::class, 'admin_id');
    }

    public function songRequestSubmissions()
    {
        return $this->hasMany(SongRequestSubmission::class);
    }

    public function submittedSongRequests()
    {
        return $this->belongsToMany(
            SongRequest::class,
            'song_request_submissions'
        )->withTimestamps();
    }

    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'following_id',
            'follower_id'
        )->withTimestamps();
    }

    public function following()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'follower_id',
            'following_id'
        )->withTimestamps();
    }

    public function isFollowing(User $user): bool
    {
        return $this->following()
            ->where('users.id', $user->id)
            ->exists();
    }
    public function followRequestsSent()
    {
        return $this->hasMany(FollowRequest::class, 'follower_id');
    }

    public function followRequestsReceived()
    {
        return $this->hasMany(FollowRequest::class, 'following_id');
    }

    public function hasPendingFollowRequest(User $user): bool
    {
        return $this->followRequestsSent()
            ->where('following_id', $user->id)
            ->exists();
    }


}