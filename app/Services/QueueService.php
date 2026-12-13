<?php

namespace App\Services;

use App\Models\SongRequest;

class QueueService
{
    public function getQueue(string $destination, ?int $eventId = null)
    {
        return SongRequest::with([
                'user:id,name,avatar',
                'event:id,event_name',
            ])
            ->withCount('votes')
            ->where('destination', $destination)
            ->whereIn('status', ['approved', 'playing'])
            ->when(
                $destination === 'rados',
                fn ($query) => $query->whereNull('event_id'),
                fn ($query) => $query->where('event_id', $eventId)
            )
            ->orderByRaw(
                'CASE WHEN queue_position IS NULL THEN 1 ELSE 0 END'
            )
            ->orderBy('queue_position')
            ->orderBy('approved_at')
            ->orderBy('id')
            ->get();
    }

    public function reorder(array $ids): void
    {
        foreach ($ids as $index => $id) {
            SongRequest::where('id', $id)
                ->whereIn('status', ['approved', 'playing'])
                ->update([
                    'queue_position' => $index + 1,
                ]);
        }
    }
}