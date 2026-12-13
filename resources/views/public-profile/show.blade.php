@extends('layouts.app')

@section('title', $user->name . ' — TENSONG-REQUEST 59')

@section('content')
    <div class="public-profile-page">

        <section class="content-card public-profile-card">

            <div class="public-profile-header">

                <div class="public-profile-avatar">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>

                <div class="public-profile-identity">

                    <div class="public-profile-name">
                        <h1>{{ $user->name }}</h1>

                        @if($user->role === 'Admin')
                            <span class="public-profile-role">Admin</span>
                        @endif
                    </div>

                    <p class="public-profile-username">
                        {{ '@' . $user->username }}

                        @if($user->role === 'Admin')
                            <i class="bi bi-patch-check-fill verified-badge" title="Admin"></i>
                        @endif
                    </p>

                    <p class="public-profile-joined">
                        Member since {{ $user->created_at?->format('d F Y') }}
                    </p>

                    <div class="public-profile-actions">

                        @auth
                            @if(auth()->id() === $user->id)

                                <a href="{{ route('user.profile.information') }}"
                                    class="button button-secondary public-profile-edit-button">
                                    <x-icon name="edit" :size="15" />
                                    <span>Edit Profile</span>
                                </a>

                            @elseif($isFollowing)

                                <form action="{{ route('users.unfollow', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="button button-secondary">
                                        Following
                                    </button>
                                </form>

                            @elseif($isFollowRequested)

                                <form action="{{ route('users.unfollow', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="button button-secondary">
                                        Requested
                                    </button>
                                </form>

                            @else

                                <form action="{{ route('users.follow', $user->id) }}" method="POST">
                                    @csrf

                                    <button type="submit" class="button button-primary">
                                        Follow
                                    </button>
                                </form>

                            @endif
                        @else

                            <a href="{{ route('login') }}" class="button button-primary">
                                Login to Follow
                            </a>

                        @endauth

                    </div>

                </div>

            </div>

            <div class="public-profile-stats">

                @if(!$isPrivateView)
                    <div class="public-profile-stat">
                        <strong>{{ number_format($user->song_request_submissions_count) }}</strong>
                        <span>Requests</span>
                    </div>

                    <div class="public-profile-stat">
                        <strong>{{ number_format($playedCount) }}</strong>
                        <span>Played</span>
                    </div>
                @endif

                <a href="{{ route('public.followers', $user->username) }}"
                    class="public-profile-stat public-profile-stat-link">
                    <strong>{{ number_format($user->followers_count) }}</strong>
                    <span>Followers</span>
                </a>

                <a href="{{ route('public.following', $user->username) }}"
                    class="public-profile-stat public-profile-stat-link">
                    <strong>{{ number_format($user->following_count) }}</strong>
                    <span>Following</span>
                </a>

            </div>

        </section>

        <section class="content-card public-profile-history">

            @if($isPrivateView)

                <div class="public-profile-empty">
                    <i class="bi bi-lock" style="font-size: 32px;"></i>
                    <h3>This account is private</h3>
                    <p>Follow this account to see their song requests and music activity.</p>
                </div>

            @else

                <div class="public-profile-section-heading">
                    <div>
                        <h2>Request History</h2>
                        <p>Music submitted by {{ $user->name }}.</p>
                    </div>
                </div>

                @forelse($submissions as $submission)

                    @php
                        $song = $submission->songRequest;
                    @endphp

                    @if($song)
                        <article class="public-request-row">

                            <div class="public-request-artwork">
                                @if($song->album_artwork_url)
                                    <img src="{{ $song->album_artwork_url }}" alt="" loading="lazy">
                                @else
                                    <span>♪</span>
                                @endif
                            </div>

                            <div class="public-request-info">
                                <strong>{{ $song->song_title }}</strong>
                                <span>{{ $song->artist }}</span>

                                <small>
                                    @if($song->destination === 'event' && $song->event)
                                        {{ $song->event->event_name }}
                                    @else
                                        RADOS
                                    @endif

                                    <span class="public-request-separator">·</span>
                                    {{ $submission->created_at?->format('d M Y') }}
                                </small>
                            </div>

                            <div class="public-request-status">
                                <span class="status-badge status-{{ $song->status }}">
                                    {{ ucfirst($song->status) }}
                                </span>
                            </div>

                        </article>
                    @endif

                @empty

                    <div class="public-profile-empty">
                        <h3>No requests yet</h3>
                        <p>This user has not submitted any songs.</p>
                    </div>

                @endforelse

                @if($submissions->hasPages())
                    <div class="public-profile-pagination">
                        {{ $submissions->links() }}
                    </div>
                @endif

            @endif

        </section>

    </div>
@endsection