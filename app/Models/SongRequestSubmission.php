<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SongRequestSubmission extends Model
{
    protected $fillable = [
        'song_request_id',
        'user_id',
    ];

    public function songRequest()
    {
        return $this->belongsTo(SongRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
