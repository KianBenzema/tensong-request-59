@extends('layouts.app')

@section('title', 'Manage events — TENSONG-REQUEST 59')
@section('page-name', 'Manage events')

@section('content')
    @php $Carbon = \Illuminate\Support\Carbon::class; @endphp
    <x-page-header eyebrow="Administration" title="Events" subtitle="Each event gets its own song request queue.">
        <x-slot name="actions">
            <a href="{{ route('admin.events.create') }}" class="button button-primary">
                <x-icon name="plus" :size="18" /> Create event
            </a>
        </x-slot>
    </x-page-header>

    <section class="content-card" aria-labelledby="events-title">
        <div class="card-heading">
            <h2 id="events-title">All events</h2>
            <span class="count-label">{{ $events->count() }}
                {{ \Illuminate\Support\Str::plural('event', $events->count()) }}</span>
        </div>

        <div class="event-grid">
            @forelse($events as $event)
                @php
                    $deadline = $Carbon::parse($event->request_deadline);

                    if (!$event->is_active) {
                        $state = ['completed', 'Completed'];
                    } elseif ($deadline->isPast()) {
                        $state = ['closed', 'Requests closed'];
                    } else {
                        $state = ['active', 'Accepting requests'];
                    }
                @endphp

                <article class="event-card">
                    <div class="event-card-top">
                        <x-status-badge :status="$state[0]" :label="$state[1]" />
                    </div>

                    <h3>{{ $event->event_name }}</h3>
                    <p>{{ $event->description ?: 'No description provided.' }}</p>

                    <div class="event-dates">
                        <div><small>Event
                                date</small><strong>{{ $Carbon::parse($event->event_date)->format('d M Y, H:i') }}</strong>
                        </div>
                        <div><small>Request deadline</small><strong>{{ $deadline->format('d M Y, H:i') }}</strong></div>
                    </div>

                    <div class="event-card-actions event-card-actions-expanded">
                        <a href="{{ route('events.played-songs', $event) }}" class="button button-secondary button-small">
                            <x-icon name="music" :size="15" />
                            Played Songs
                        </a>
                        <a href="{{ route('admin.events.edit', $event) }}" class="button button-secondary button-small">
                            Edit
                        </a>

                        <form action="{{ route('admin.events.toggle', $event) }}" method="POST"
                            onsubmit="return confirm('{{ $event->is_active ? 'Complete' : 'Activate' }} event {{ addslashes($event->event_name) }}?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="button {{ $event->is_active ? 'button-primary' : 'button-secondary' }} button-small">
                                {{ $event->is_active ? 'Complete Event' : 'Activate' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                            onsubmit="return confirm('PERMANENTLY DELETE {{ addslashes($event->event_name) }}? All song requests, votes, and histories belonging to this event will also be deleted. This cannot be undone.')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="button button-danger button-small">
                                Delete Event
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <x-empty-state title="No events yet" icon="calendar">
                    <p>Create an event to open a dedicated song queue for it.</p>
                    <a href="{{ route('admin.events.create') }}" class="button button-primary">Create the first event</a>
                </x-empty-state>
            @endforelse
        </div>
    </section>
@endsection