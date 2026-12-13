<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventHistoryController extends Controller
{
    public function index()
    {
        $events = Event::query()
            ->withCount([
                'songRequests as played_songs_count' => function ($query) {
                    $query->where('status', 'played');
                },
            ])
            ->orderByDesc('event_date')
            ->get();

        return view('user.events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load([
            'songRequests' => function ($query) {
                $query->where('status', 'played')
                    ->with('user')
                    ->withCount('votes')
                    ->orderByRaw('CASE WHEN played_at IS NULL THEN 1 ELSE 0 END')
                    ->orderBy('played_at')
                    ->orderBy('id');
            },
        ]);

        return view('events.played-songs', compact('event'));
    }
}
