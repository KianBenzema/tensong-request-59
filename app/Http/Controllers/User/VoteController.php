<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SongRequest;
use App\Models\SongRequestVote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function store(SongRequest $songRequest)
    {
        if (!in_array($songRequest->status, [
            'pending',
            'approved',
            'playing',
        ])) {
            return back()->with('error', 'Request ini sudah tidak aktif.');
        }

        SongRequestVote::firstOrCreate([
            'song_request_id' => $songRequest->id,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Vote berhasil ditambahkan!');
    }

    public function destroy(SongRequest $songRequest)
    {
        SongRequestVote::where('song_request_id', $songRequest->id)
            ->where('user_id', auth()->id())
            ->delete();

        return back()->with('success', 'Vote berhasil dibatalkan.');
    }
}