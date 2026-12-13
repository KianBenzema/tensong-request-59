<?php

namespace App\Services;

use App\Models\SongRequest;
use App\Models\SongRequestVote;
use Illuminate\Support\Facades\DB;

class SongRequestService
{
    public function submit(array $data, int $userId): array
    {
        return DB::transaction(function () use ($data, $userId) {

            $query = SongRequest::query()
                ->where('destination', $data['destination'])
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'playing',
                ]);

            if ($data['destination'] === 'rados') {
                $query->whereNull('event_id');
            } else {
                $query->where('event_id', $data['event_id']);
            }

            if (!empty($data['provider_track_id'])) {
                $query->where('music_provider', $data['music_provider'])
                    ->where('provider_track_id', $data['provider_track_id']);
            } else {
                $query->whereRaw(
                    'LOWER(song_title) = ?',
                    [mb_strtolower(trim($data['song_title']))]
                )->whereRaw(
                        'LOWER(artist) = ?',
                        [mb_strtolower(trim($data['artist']))]
                    );
            }

            $existing = $query->lockForUpdate()->first();


            if ($existing) {
                \App\Models\SongRequestSubmission::firstOrCreate([
                    'song_request_id' => $existing->id,
                    'user_id' => $userId,
                ]);

                SongRequestVote::firstOrCreate([
                    'song_request_id' => $existing->id,
                    'user_id' => $userId,
                ]);

                return [
                    'request' => $existing->fresh(),
                    'merged' => true,
                ];
            }


            $request = SongRequest::create([
                ...$data,
                'user_id' => $userId,
                'status' => 'pending',
            ]);

            \App\Models\SongRequestSubmission::firstOrCreate([
                'song_request_id' => $request->id,
                'user_id' => $userId,
            ]);

            SongRequestVote::create([
                'song_request_id' => $request->id,
                'user_id' => $userId,
            ]);

            return [
                'request' => $request,
                'merged' => false,
            ];
        }, 3);
    }
}