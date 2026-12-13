
@extends('layouts.app')

@section('title', 'Event History — TENSONG-REQUEST 59')
@section('page-name', 'Event History')

@section('content')
    <x-page-header
        eyebrow="Event Archive"
        title="Event History"
        subtitle="Explore songs that have been played at every event."
    />

    <section class="content-card">
        <div class="card-heading">
            <h2>All events</h2>
            <span class="count-label">{{ $events->count() }} events</span>
        </div>

        <div class="event-history-grid">
            @forelse($events as $event)
                @php
                    $completed = !$event->is_active;
                    $deadlinePassed = $event->request_deadline &&
                        $event->request_deadline->isPast();
                @endphp

                <article class="event-history-card">
                    <div class="event-history-card-top">
                        <span class="event-history-date">
                            {{ $event->event_date->format('d M Y') }}
                        </span>

                        <span class="event-history-status {{ $completed ? 'completed' : 'active' }}">
                            {{ $completed ? 'Completed' : ($deadlinePassed ? 'Requests closed' : 'Active') }}
                        </span>
                    </div>

                    <div class="event-history-content">
                        <h3>{{ $event->event_name }}</h3>

                        <p>
                            {{ $event->description ?: 'No event description available.' }}
                        </p>
                    </div>

                    <div class="event-history-footer">
                        <span>
                            {{ $event->played_songs_count }}
                            {{ \Illuminate\Support\Str::plural('song', $event->played_songs_count) }} played
                        </span>

                        <a href="{{ route('events.played-songs', $event) }}"
                            class="button button-secondary button-small">
                            View songs
                            <x-icon name="arrow-right" :size="15" />
                        </a>
                    </div>
                </article>
            @empty
                <x-empty-state title="No events available" icon="calendar">
                    <p>Event history will appear here when events are created.</p>
                </x-empty-state>
            @endforelse
        </div>
    </section>
@endsection
