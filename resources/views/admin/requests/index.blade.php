@extends('layouts.app')

@section('title', 'Manage requests — TENSONG-REQUEST 59')
@section('page-name', 'Manage requests')

@section('content')
    <x-page-header eyebrow="Administration" title="Requests"
        subtitle="Review submissions and move songs through the queue.">
        <x-slot name="actions">
            <a href="{{ route('public.queue') }}" class="button button-secondary">
                View public queue <x-icon name="external" :size="16" />
            </a>
        </x-slot>
    </x-page-header>

    <section class="content-card" aria-labelledby="req-title">
        <div class="card-heading">
            <h2 id="req-title">All requests</h2>
            <span class="count-label">{{ $requests->count() }}
                {{ \Illuminate\Support\Str::plural('request', $requests->count()) }}</span>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Song</th>
                        <th scope="col">Requester &amp; contributors</th>
                        <th scope="col">Destination</th>
                        <th scope="col">Votes</th>
                        <th scope="col">Status</th>
                        <th scope="col">Date</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $item)
                        <tr>
                            <td data-label="">
                                <div class="table-song">
                                    <div class="table-song-art">
                                        @if($item->album_artwork_url)
                                            <img src="{{ $item->album_artwork_url }}" alt="" loading="lazy"
                                                referrerpolicy="no-referrer">
                                        @else
                                            <x-icon name="music" :size="18" />
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $item->song_title }}</strong>
                                        <small>{{ $item->artist }}</small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Requester & contributors">
                                <div class="requester-summary">
                                    <strong>{{ $item->user?->username ? '@' . $item->user?->username : ($item->user?->name ?? 'Unknown user') }}</strong>
                                    <small>Original requester</small>
                                    <details class="contributor-details">
                                        <summary>{{ $item->votes_count }}
                                            {{ \Illuminate\Support\Str::plural('vote', $item->votes_count) }} · View
                                            contributors</summary>
                                        <ul>
                                            @forelse($item->voters as $voter)
                                                <li>{{ $voter->username ? '@' . $voter->username : $voter->name }}</li>
                                            @empty
                                                <li>Contributor details are not available.</li>
                                            @endforelse
                                        </ul>
                                    </details>
                                </div>
                            </td>
                            <td data-label="Destination"><x-destination :item="$item" /></td>
                            <td data-label="Votes">{{ $item->votes_count }}</td>
                            <td data-label="Status"><x-status-badge :status="$item->status" /></td>
                            <td data-label="Date">{{ $item->created_at->format('d M Y') }}</td>
                            <td data-label="">
                                <div class="table-actions">
                                    <a href="{{ route('admin.requests.history', $item) }}"
                                        class="button button-secondary button-small">History</a>

                                    @if($item->status === 'pending')
                                        <form action="{{ route('admin.requests.status', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button class="button button-primary button-small" type="submit">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.requests.status', $item) }}" method="POST"
                                            onsubmit="return confirm('Reject and permanently delete {{ addslashes($item->song_title) }}?')">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="rejected">

                                            <button class="button button-danger button-small" type="submit">
                                                Reject &amp; delete
                                            </button>
                                        </form>
                                    @elseif($item->status === 'approved')
                                        <form action="{{ route('admin.requests.playing', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="button button-primary button-small" type="submit">Play now</button>
                                        </form>
                                        <form action="{{ route('admin.requests.played', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="button button-secondary button-small" type="submit">Mark played</button>
                                        </form>
                                    @elseif($item->status === 'playing')
                                        <form action="{{ route('admin.requests.played', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="button button-primary button-small" type="submit">Mark played</button>
                                        </form>
                                    @endif
                                    @if($item->status !== 'pending')
    <form
        action="{{ route('admin.requests.destroy', $item) }}"
        method="POST"
        onsubmit="return confirm('Delete this song request permanently?')"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="button button-danger button-small"
        >
            Delete Song
        </button>
    </form>
@endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-empty">No song requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection