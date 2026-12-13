<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\FollowRequestNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function store(User $user): RedirectResponse
    {
        $currentUser = Auth::user();

        if ($currentUser->id === $user->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        if ($currentUser->isFollowing($user)) {
            return back()->with('success', 'You already follow this account.');
        }

        if ($user->is_private) {
            $request = $currentUser->followRequestsSent()
                ->firstOrCreate([
                    'following_id' => $user->id,
                ]);

            if ($request->wasRecentlyCreated) {
                $user->notify(new FollowRequestNotification($request));

                return back()->with(
                    'success',
                    'Follow request sent to @' . $user->username . '.'
                );
            }

            return back()->with('success', 'Your follow request is still pending.');
        }

        $currentUser->following()->syncWithoutDetaching([
            $user->id,
        ]);

        return back()->with(
            'success',
            'You are now following @' . $user->username . '.'
        );
    }

    public function destroy(User $user): RedirectResponse
    {
        $currentUser = Auth::user();

        $currentUser->following()->detach($user->id);

        $currentUser->followRequestsSent()
            ->where('following_id', $user->id)
            ->delete();

        return back()->with(
            'success',
            'Follow relationship or request removed.'
        );
    }
}