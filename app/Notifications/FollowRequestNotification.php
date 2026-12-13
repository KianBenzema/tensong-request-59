<?php

namespace App\Notifications;

use App\Models\FollowRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FollowRequestNotification extends Notification
{
    use Queueable;

    public function __construct(
        public FollowRequest $followRequest
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $follower = $this->followRequest->follower;

        return [
            'type' => 'follow_request',
            'title' => 'New follow request',
            'message' => '@' . $follower->username . ' wants to follow you.',
            'follow_request_id' => $this->followRequest->id,
            'follower_username' => $follower->username,
            'follower_name' => $follower->name,
            'follower_avatar' => $follower->avatar,
        ];
    }
}