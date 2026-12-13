<?php

namespace App\Http\Controllers;

use App\Models\FollowRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class FollowRequestController extends Controller
{
    public function accept(FollowRequest $followRequest): RedirectResponse
    {
        abort_unless(
            $followRequest->following_id === auth()->id(),
            403
        );

        DB::transaction(function () use ($followRequest) {
            $owner = User::findOrFail($followRequest->following_id);

            $owner->followers()->syncWithoutDetaching([
                $followRequest->follower_id,
            ]);

            $requestId = $followRequest->id;

            $followRequest->delete();

            $this->removeRequestNotification($owner, $requestId);
        });

        return back()->with('success', 'Follow request accepted.');
    }

    public function decline(FollowRequest $followRequest): RedirectResponse
    {
        abort_unless(
            $followRequest->following_id === auth()->id(),
            403
        );

        $owner = auth()->user();
        $requestId = $followRequest->id;

        $followRequest->delete();

        $this->removeRequestNotification($owner, $requestId);

        return back()->with('success', 'Follow request declined.');
    }

    private function removeRequestNotification(User $user, int $requestId): void
    {
        $user->notifications()
            ->get()
            ->each(function ($notification) use ($requestId) {
                if (
                    ($notification->data['type'] ?? null) === 'follow_request'
                    && (int) ($notification->data['follow_request_id'] ?? 0) === $requestId
                ) {
                    $notification->delete();
                }
            });
    }
}