<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\SongRequest;
use App\Services\SongRequestService;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function create()
    {
        $events = Event::where('is_active', true)
            ->where('request_deadline', '>=', now())
            ->orderBy('event_date')
            ->get();

        return view('user.requests.create', compact('events'));
    }

    public function store(Request $request, SongRequestService $service)
    {
        $data = $request->validate([
            'destination' => 'required|in:rados,event',
            'event_id' => 'required_if:destination,event|nullable|exists:events,id',
            'song_title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'music_link' => 'nullable|url|max:2048',
            'message' => 'nullable|string|max:1000',
            'music_provider' => 'nullable|in:youtube,itunes,manual',
            'provider_track_id' => 'nullable|string|max:191',
            'album_name' => 'nullable|string|max:255',
            'album_artwork_url' => 'nullable|url|max:2048',
            'spotify_url' => 'nullable|url|max:2048',
            'duration_ms' => 'nullable|integer|min:0',
        ]);

        $eventId = null;

        if ($data['destination'] === 'event') {
            $event = Event::whereKey($data['event_id'])
                ->where('is_active', true)
                ->where('request_deadline', '>=', now())
                ->firstOrFail();

            $eventId = $event->id;
        }

        $data['event_id'] = $eventId;
        $data['music_provider'] = $data['music_provider'] ?? 'manual';

        $result = $service->submit($data, auth()->id());

        return redirect()
            ->route('user.requests.history')
            ->with(
                'success',
                $result['merged']
                    ? 'Lagu sudah ada! Vote kamu berhasil ditambahkan ke request tersebut.'
                    : 'Request lagu berhasil dikirim dan menunggu persetujuan Admin.'
            );
    }

    public function history()
    {
        $requests = SongRequest::where('user_id', auth()->id())
            ->with(['event', 'votes'])
            ->latest()
            ->get();

        $votedRequests = auth()->user()
            ->songRequestVotes()
            ->with(['songRequest.event', 'songRequest.votes'])
            ->latest()
            ->get();

        return view('user.requests.history', compact(
            'requests',
            'votedRequests'
        ));
    }
}
