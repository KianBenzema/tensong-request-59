<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'event_name',
        'description',
        'event_date',
        'request_deadline',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'request_deadline' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function songRequests()
    {
        return $this->hasMany(SongRequest::class);
    }
}