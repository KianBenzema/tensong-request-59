<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SongRequest extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'song_title',
        'artist',
        'music_link',
        'music_provider',
        'provider_track_id',
        'album_name',
        'album_artwork_url',
        'spotify_url',
        'duration_ms',
        'destination',
        'message',
        'status',
        'admin_note',
        'reviewed_by',
        'played_at',
        'approved_at',
        'started_at',
        'queue_position',
    ];

    protected function casts(): array
    {
        return [
            'played_at' => 'datetime',
            'approved_at' => 'datetime',
            'started_at' => 'datetime',
            'duration_ms' => 'integer',
            'queue_position' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function votes()
    {
        return $this->hasMany(SongRequestVote::class);
    }

    public function histories()
    {
        return $this->hasMany(RequestHistory::class);
    }

    public function voters()
    {
        return $this->belongsToMany(
            User::class,
            'song_request_votes'
        )->withTimestamps();
    }

    public function scopeActiveQueue($query)
    {
        return $query->whereIn('status', [
            'approved',
            'playing',
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function submissions()
    {
        return $this->hasMany(SongRequestSubmission::class);
    }

    public function submitters()
    {
        return $this->belongsToMany(
            User::class,
            'song_request_submissions'
        )->withTimestamps();
    }

}