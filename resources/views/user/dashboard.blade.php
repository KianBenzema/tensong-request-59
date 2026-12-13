@extends('layouts.app')

@section('title', 'Dashboard — TENSONG-REQUEST 59')
@section('page-name', 'Dashboard')

@section('content')
<x-page-header :title="'Welcome back, ' . auth()->user()->name" subtitle="Request a song or check where your requests stand.">
    <x-slot name="actions">
        <a href="{{ route('user.requests.create') }}" class="button button-primary">
            <x-icon name="plus" :size="18" /> Request a song
        </a>
    </x-slot>
</x-page-header>

<div class="stats-grid" role="list" aria-label="Your request summary">
    <div class="stat-card" role="listitem"><span>Total requests</span><strong>{{ $stats['total'] }}</strong><small>All your submissions</small></div>
    <div class="stat-card" role="listitem"><span>Pending</span><strong>{{ $stats['pending'] }}</strong><small>Waiting for review</small></div>
    <div class="stat-card" role="listitem"><span>Approved</span><strong>{{ $stats['approved'] }}</strong><small>In the queue</small></div>
    <div class="stat-card" role="listitem"><span>Played</span><strong>{{ $stats['played'] }}</strong><small>Already played</small></div>
</div>

<div class="dashboard-grid">
    <section class="content-card" aria-labelledby="recent-title">
        <div class="card-heading">
            <h2 id="recent-title">Recent requests</h2>
            <a href="{{ route('user.requests.history') }}" class="text-link">View all <x-icon name="arrow-right" :size="16" /></a>
        </div>

        @forelse($recentRequests as $item)
            <div class="request-row">
                <x-song-art :item="$item" />

                <div class="song-info">
                    <strong>{{ $item->song_title }}</strong>
                    <span>{{ $item->artist }}</span>
                    <small><x-destination :item="$item" /></small>
                </div>

                <div class="request-meta">
                    <x-status-badge :status="$item->status" />
                    <small>{{ $item->created_at->format('d M Y') }}</small>
                </div>
            </div>
        @empty
            <x-empty-state title="No requests yet" compact>
                <p>Pick a song and it will show up here with its status.</p>
                <a href="{{ route('user.requests.create') }}" class="button button-primary">Request your first song</a>
            </x-empty-state>
        @endforelse
    </section>

    <aside class="side-widgets" aria-label="Shortcuts">
        <div class="content-card side-widget">
            <h3>Notifications</h3>
            <p>
                @if($unreadNotifications > 0)
                    You have <strong>{{ $unreadNotifications }}</strong> <br> unread {{ \Illuminate\Support\Str::plural('notification', $unreadNotifications) }}.
                @else
                    You're all caught up.
                @endif
            </p>
            <a href="{{ route('user.notifications.index') }}" class="button button-secondary button-full">Open notifications</a>
        </div>

        <div class="content-card side-widget">
            <h3>Public queue</h3>
            <p>See what's coming up and vote for songs you want to hear.</p>
            <a href="{{ route('public.queue') }}" class="text-link">Open queue <x-icon name="arrow-right" :size="16" /></a>
        </div>
    </aside>
</div>
@endsection
