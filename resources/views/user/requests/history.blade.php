@extends('layouts.app')

@section('title', 'My history — TENSONG-REQUEST 59')
@section('page-name', 'My history')

@section('content')
@php $Str = \Illuminate\Support\Str::class; @endphp
<x-page-header title="My history" subtitle="Songs you've requested and the songs you've voted for.">
    <x-slot name="actions">
        <a href="{{ route('user.requests.create') }}" class="button button-primary">
            <x-icon name="plus" :size="18" /> New request
        </a>
    </x-slot>
</x-page-header>

<section class="content-card" aria-labelledby="mine-title">
    <div class="card-heading">
        <h2 id="mine-title">Your requests</h2>
        <span class="count-label">{{ $requests->count() }} {{ $Str::plural('song', $requests->count()) }}</span>
    </div>

    @forelse($requests as $item)
        <div class="request-row">
            <x-song-art :item="$item" />

            <div class="song-info">
                <strong>{{ $item->song_title }}</strong>
                <span>{{ $item->artist }}</span>
                <small><x-destination :item="$item" />, {{ $item->created_at->format('d M Y, H:i') }}</small>
                @if($item->message)
                    <small class="song-message">&ldquo;{{ $item->message }}&rdquo;</small>
                @endif
                @if($item->admin_note)
                    <small class="song-message">Note from admin: {{ $item->admin_note }}</small>
                @endif
            </div>

            <div class="request-meta">
                <x-status-badge :status="$item->status" />
                <small>{{ $item->votes->count() }} {{ $Str::plural('vote', $item->votes->count()) }}</small>
            </div>
        </div>
    @empty
        <x-empty-state title="No requests yet" compact>
            <p>Songs you request will appear here.</p>
            <a href="{{ route('user.requests.create') }}" class="button button-primary">Request a song</a>
        </x-empty-state>
    @endforelse
</section>

<section class="content-card" aria-labelledby="voted-title">
    <div class="card-heading">
        <h2 id="voted-title">Songs you voted for</h2>
        <span class="count-label">{{ $votedRequests->count() }} {{ $Str::plural('vote', $votedRequests->count()) }}</span>
    </div>

    @forelse($votedRequests as $vote)
        @if($vote->songRequest)
            @php $item = $vote->songRequest; @endphp
            <div class="request-row">
                <x-song-art :item="$item" />

                <div class="song-info">
                    <strong>{{ $item->song_title }}</strong>
                    <span>{{ $item->artist }}</span>
                    <small><x-destination :item="$item" /></small>
                </div>

                <div class="request-meta">
                    <x-status-badge :status="$item->status" />
                    <small>{{ $item->votes->count() }} {{ $Str::plural('vote', $item->votes->count()) }}</small>
                </div>
            </div>
        @endif
    @empty
        <x-empty-state title="No votes yet" icon="chevron-up" compact>
            <p>Vote for songs in the public queue to support them.</p>
            <a href="{{ route('public.queue') }}" class="text-link">Open public queue <x-icon name="arrow-right" :size="16" /></a>
        </x-empty-state>
    @endforelse
</section>
@endsection
