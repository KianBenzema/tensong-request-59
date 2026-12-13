<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestHistory extends Model
{
    protected $fillable = [
        'song_request_id',
        'admin_id',
        'old_status',
        'new_status',
        'note',
    ];

    public function songRequest()
    {
        return $this->belongsTo(SongRequest::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}