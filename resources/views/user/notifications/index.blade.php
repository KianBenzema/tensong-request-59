
@extends('layouts.app')

@section('title', 'Notifications — TENSONG-REQUEST 59')
@section('page-name', 'Notifications')

@section('content')
    <x-page-header title="Notifications" subtitle="Updates about your song requests." />

    <section class="content-card" aria-labelledby="notif-title">
        <div class="card-heading">
            <h2 id="notif-title">All notifications</h2>
            <span class="count-label">
                {{ $notifications->count() }}
                {{ \Illuminate\Support\Str::plural('update', $notifications->count()) }}
            </span>
        </div>

        @forelse($notifications as $notification)
            @php
                $data = $notification->data ?? [];
                $title = $data['title'] ?? 'Request update';
                $message = $data['message'] ?? 'There is an update to your song request.';
                $isUnread = is_null($notification->read_at);
                $isFollowRequest = ($data['type'] ?? null) === 'follow_request';

                $followRequest = $isFollowRequest
                    ? $followRequests->get($data['follow_request_id'] ?? 0)
                    : null;

                $follower = $followRequest?->follower;
                $followerUsername = $follower?->username ?? ($data['follower_username'] ?? null);
                $followerName = $follower?->name ?? ($data['follower_name'] ?? $followerUsername);
            @endphp

            <div class="notification-row {{ $isUnread ? 'notification-unread' : '' }}">

                @if($isFollowRequest && $followerUsername)
                    <a href="{{ route('public.profile', ['username' => $followerUsername]) }}"
                        class="notification-profile-avatar">

                        @if($follower?->avatar)
                            <img
                                src="{{ asset('storage/' . $follower->avatar) }}"
                                alt="{{ $followerName }}"
                                loading="lazy"
                            >
                        @else
                            <span>{{ strtoupper(substr($followerName ?? '?', 0, 1)) }}</span>
                        @endif

                    </a>
                @else
                    <div class="notification-icon">
                        <x-icon :name="$isUnread ? 'bell' : 'check'" :size="18" />
                    </div>
                @endif

                <div class="notification-content">
                    @if($isFollowRequest && $followerUsername)
                        <strong>
                            <a href="{{ route('public.profile', ['username' => $followerUsername]) }}"
                                class="notification-profile-link">
                                {{ $followerName }}
                            </a>
                        </strong>

                        <p>
                            <a href="{{ route('public.profile', ['username' => $followerUsername]) }}"
                                class="notification-profile-link">
                                {{ '@' . $followerUsername }}
                            </a>
                            wants to follow you.
                        </p>
                    @else
                        <strong>{{ $title }}</strong>
                        <p>{{ $message }}</p>
                    @endif

                    <small>{{ $notification->created_at->format('d M Y, H:i') }}</small>

                    @if($followRequest)
                        <div class="notification-actions">
                            <form action="{{ route('follow-requests.accept', $followRequest) }}" method="POST">
                                @csrf
                                <button type="submit" class="button button-primary button-small">
                                    Accept
                                </button>
                            </form>

                            <form action="{{ route('follow-requests.decline', $followRequest) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button button-secondary button-small">
                                    Decline
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <x-empty-state title="You're all caught up" icon="bell" compact>
                <p>When there are updates to your account, you'll see them here.</p>
            </x-empty-state>
        @endforelse
    </section>
@endsection
