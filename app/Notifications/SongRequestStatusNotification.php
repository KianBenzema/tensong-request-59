<?php

namespace App\Notifications;

use App\Models\SongRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SongRequestStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public SongRequest $songRequest
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'song_request_id' => $this->songRequest->id,
            'song_title' => $this->songRequest->song_title,
            'status' => $this->songRequest->status,
            'message' => match ($this->songRequest->status) {
                'approved' => 'Request lagu kamu telah disetujui!',
                'rejected' => 'Request lagu kamu ditolak.',
                'playing' => 'Lagu kamu sedang diputar!',
                'played' => 'Lagu kamu telah selesai diputar!',
                default => 'Status request lagu diperbarui.',
            },
        ];
    }
}
