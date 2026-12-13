<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class PublicProfileController extends Controller
{
    public function show(string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $user->loadCount([
            'followers',
            'following',
        ]);

        $isOwner = auth()->check() && auth()->id() === $user->id;

        $isFollowing = auth()->check()
            && !$isOwner
            && auth()->user()->isFollowing($user);

        $isFollowRequested = auth()->check()
            && !$isOwner
            && !$isFollowing
            && auth()->user()->hasPendingFollowRequest($user);

        $canViewActivity = !$user->is_private
            || $isOwner
            || $isFollowing;

        if ($canViewActivity) {
            $user->loadCount('songRequestSubmissions');

            $playedCount = $user->songRequestSubmissions()
                ->whereHas('songRequest', function ($query) {
                    $query->where('status', 'played');
                })
                ->count();

            $submissions = $user->songRequestSubmissions()
                ->with('songRequest.event')
                ->whereHas('songRequest')
                ->latest()
                ->paginate(10);
        } else {
            $user->setAttribute('song_request_submissions_count', 0);

            $playedCount = 0;

            $submissions = collect();
        }

        $isPrivateView = !$canViewActivity;

        return view('public-profile.show', compact(
            'user',
            'submissions',
            'playedCount',
            'isFollowing',
            'isFollowRequested',
            'isPrivateView'
        ));
    }
}