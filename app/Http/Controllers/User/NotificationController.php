<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\FollowRequest;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->get();

        $requestIds = $notifications
            ->filter(
                fn($notification) =>
                    ($notification->data['type'] ?? null) === 'follow_request'
            )
            ->map(
                fn($notification) =>
                    $notification->data['follow_request_id'] ?? null
            )
            ->filter()
            ->unique()
            ->values();

        $followRequests = FollowRequest::with('follower')
            ->where('following_id', $user->id)
            ->whereIn('id', $requestIds)
            ->get()
            ->keyBy('id');
            
        return view('user.notifications.index', compact(
            'notifications',
            'followRequests'
        ));
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}