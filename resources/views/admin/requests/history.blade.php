@extends('layouts.app')

@section('title', 'Request history — TENSONG-REQUEST 59')
@section('page-name', 'Request history')

@section('content')
<x-page-header eyebrow="Administration" title="Request history" subtitle="Every status change for this song.">
    <x-slot name="actions">
        <a href="{{ route('admin.requests.index') }}" class="button button-secondary">
            <x-icon name="arrow-left" :size="16" /> Back to requests
        </a>
    </x-slot>
</x-page-header>

<section class="content-card" aria-labelledby="song-title">
    <div class="request-detail-top">
        <x-song-art :item="$songRequest" large />

        <div>
            <h2 id="song-title">{{ $songRequest->song_title }}</h2>
            <p>{{ $songRequest->artist }}</p>
            <x-status-badge :status="$songRequest->status" />
        </div>
    </div>

    <div class="detail-grid">
        <div><small>Requested by</small><strong>{{ $songRequest->user?->username ? '@' . $songRequest->user?->username : ($songRequest->user?->name ?? 'Unknown user') }}</strong></div>
        <div><small>Destination</small><strong><x-destination :item="$songRequest" /></strong></div>
        <div><small>Submitted</small><strong>{{ $songRequest->created_at->format('d M Y, H:i') }}</strong></div>
    </div>
</section>

<section class="content-card" aria-labelledby="timeline-title">
    <div class="card-heading">
        <h2 id="timeline-title">Status timeline</h2>
        <span class="count-label">{{ $histories->count() }} {{ \Illuminate\Support\Str::plural('update', $histories->count()) }}</span>
    </div>

    <div class="timeline">
        @forelse($histories as $history)
            <div class="timeline-item">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <div class="timeline-heading">
                        <strong>
                            {{ ucfirst($history->old_status) }}
                            <x-icon name="arrow-right" :size="14" />
                            {{ ucfirst($history->new_status) }}
                        </strong>
                        <small>{{ $history->created_at->format('d M Y, H:i') }}</small>
                    </div>

                    <p>Updated by {{ $history->admin->name ?? 'the system' }}</p>

                    @if($history->note)
                        <div class="timeline-note">{{ $history->note }}</div>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state title="No status changes yet" icon="clock" compact>
                <p>Changes will be listed here as the request moves through the queue.</p>
            </x-empty-state>
        @endforelse
    </div>
</section>
@endsection
