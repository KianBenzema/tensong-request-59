@extends('layouts.app')

@section('title', 'Public queue — TENSONG-REQUEST 59')
@section('page-name', 'Public queue')

@section('content')
@php
    $Str = \Illuminate\Support\Str::class;
    $canRequest = auth()->check() && in_array(auth()->user()->role, ['User', 'Admin']);
@endphp

<x-page-header title="Public queue" subtitle="Songs requested by everyone. Vote for the ones you want to hear.">
    <x-slot name="actions">
        @auth
            @if($canRequest)
                <a href="{{ route('user.requests.create') }}" class="button button-primary">
                    <x-icon name="plus" :size="18" /> Request a song
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="button button-primary">Log in to request</a>
        @endauth
    </x-slot>
</x-page-header>

<div class="content-card queue-filter-card">
    <form method="GET" action="{{ route('public.queue') }}" class="filter-bar">
        <div class="form-group">
            <label for="destination">Queue</label>
            <select name="destination" id="destination" onchange="this.form.submit()">
                <option value="rados" {{ $destination === 'rados' ? 'selected' : '' }}>RADOS main queue</option>
                <option value="event" {{ $destination === 'event' ? 'selected' : '' }}>School event</option>
            </select>
        </div>

        @if($destination === 'event')
            <div class="form-group">
                <label for="event_id">Event</label>
                <select name="event_id" id="event_id" onchange="this.form.submit()">
                    <option value="">Choose an event</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ (string) $eventId === (string) $event->id ? 'selected' : '' }}>
                            {{ $event->event_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <noscript><button type="submit" class="button button-secondary">Apply</button></noscript>
    </form>
</div>

<section class="content-card" aria-labelledby="queue-title">
    <div class="card-heading">
        <h2 id="queue-title">{{ $destination === 'rados' ? 'RADOS queue' : 'Event queue' }}</h2>
        <span class="count-label">{{ $queue->count() }} {{ $Str::plural('song', $queue->count()) }}</span>
    </div>

    @forelse($queue as $index => $item)
        @php
            $votes = $item->votes->count();
            $hasVoted = auth()->check() ? $item->votes->contains('user_id', auth()->id()) : false;
            $votable = $canRequest && in_array($item->status, ['pending', 'approved', 'playing']);
        @endphp

        <div class="queue-row">
            <div class="queue-number" aria-label="Position {{ $index + 1 }}">{{ $index + 1 }}</div>

            <x-song-art :item="$item" />

            <div class="song-info">
                <strong>{{ $item->song_title }}</strong>
                <span>{{ $item->artist }}</span>
                <small>Requested by {{ $item->user?->username ? '@' . $item->user?->username : ($item->user?->name ?? 'a community member') }}@if($destination === 'event' || $item->destination === 'event'), <x-destination :item="$item" />@endif</small>
            </div>

            <div class="queue-actions">
                <x-status-badge :status="$item->status" />

                <div class="vote-area">
                    @auth
                        @if($votable)
                            @if($hasVoted)
                                <form action="{{ route('user.requests.unvote', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="vote-button voted" aria-pressed="true"
                                            aria-label="Remove your vote for {{ $item->song_title }}">
                                        <x-icon name="chevron-up" :size="16" /> {{ $votes }}
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('user.requests.vote', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="vote-button" aria-pressed="false"
                                            aria-label="Vote for {{ $item->song_title }}">
                                        <x-icon name="chevron-up" :size="16" /> {{ $votes }}
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="vote-count">{{ $votes }} {{ $Str::plural('vote', $votes) }}</span>
                        @endif
                    @else
                        <span class="vote-count">{{ $votes }} {{ $Str::plural('vote', $votes) }}</span>
                        <a href="{{ route('login') }}" class="vote-button">Log in to vote</a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <x-empty-state title="No songs in this queue" icon="list" compact>
            <p>
                @if($destination === 'event' && !$eventId)
                    Choose an event above to see its queue.
                @else
                    Nothing has been requested here yet.
                @endif
            </p>

            @auth
                @if($canRequest)
                    <a href="{{ route('user.requests.create') }}" class="button button-primary">Request the first song</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="button button-primary">Log in to request</a>
            @endauth
        </x-empty-state>
    @endforelse
</section>
@endsection
