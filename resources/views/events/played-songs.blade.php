
@extends('layouts.app')

@section('title', 'Played Songs — ' . $event->event_name)
@section('page-name', 'Played Songs')

@section('content')
    <x-page-header
        eyebrow="Event Archive"
        :title="$event->event_name"
        subtitle="A collection of songs played during this event."
    >
        <x-slot name="actions">
            <a href="{{ route('user.events.index') }}" class="button button-secondary">
                <x-icon name="arrow-left" :size="16" />
                All events
            </a>
        </x-slot>
    </x-page-header>

    <section class="content-card">
        <div class="played-event-overview">
            <div>
                <span class="played-overview-label">Event date</span>
                <strong>{{ $event->event_date->format('d F Y') }}</strong>
            </div>

            <div>
                <span class="played-overview-label">Songs played</span>
                <strong>{{ $event->songRequests->count() }}</strong>
            </div>

            <div>
                <span class="played-overview-label">Event status</span>
                <strong>{{ $event->is_active ? 'Active' : 'Completed' }}</strong>
            </div>
        </div>
    </section>

    <section class="content-card">
        <div class="card-heading">
            <div>
                <h2>Played Songs</h2>
                <p class="played-section-description">
                    Songs that were successfully played during this event.
                </p>
            </div>

            <span class="count-label">{{ $event->songRequests->count() }} songs</span>
        </div>

        @forelse($event->songRequests as $index => $song)
            <article class="played-song-row">
                <span class="played-song-number">
                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                </span>

                @if($song->album_artwork_url)
                    <img
                        src="{{ $song->album_artwork_url }}"
                        alt="{{ $song->song_title }} cover"
                        class="played-song-art"
                        loading="lazy"
                    >
                @else
                    <div class="played-song-art played-song-art-empty">
                        <x-icon name="music" :size="22" />
                    </div>
                @endif

                <div class="played-song-info">
                    <strong>{{ $song->song_title }}</strong>
                    <span>{{ $song->artist }}</span>

                    <small>
                        Requested by
                        {{ $song->user?->username ? '@' . $song->user->username : ($song->user?->name ?? 'Unknown user') }}
                    </small>
                </div>

                <div class="played-song-meta">
                    <span class="played-song-votes">
                        <x-icon name="thumbs-up" :size="14" />
                        {{ $song->votes_count }} votes
                    </span>

                    <span class="played-song-time">
                        {{ $song->played_at?->format('d M Y, H:i') ?? 'Time unavailable' }}
                    </span>

                    <span class="event-history-status completed">Played</span>
                </div>
            </article>
        @empty
            <div class="played-songs-empty">
                <div class="played-empty-icon">
                    <x-icon name="music" :size="26" />
                </div>

                <h3>No songs played yet</h3>

                <p>
                    Songs will appear here after the Admin marks them as Played.
                </p>
            </div>
        @endforelse
    </section>
@endsection
