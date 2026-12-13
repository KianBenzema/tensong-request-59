@extends('layouts.app')

@section('title', 'Admin dashboard — TENSONG-REQUEST 59')
@section('page-name', 'Admin dashboard')

@section('content')
@php $Str = \Illuminate\Support\Str::class; @endphp
<x-page-header eyebrow="Administration" :title="'Good day, ' . auth()->user()->name" subtitle="An overview of requests, events and the queue.">
    <x-slot name="actions">
        <a href="{{ route('admin.events.index') }}" class="button button-secondary">Manage events</a>
        <a href="{{ route('admin.requests.index') }}" class="button button-primary">Manage requests</a>
    </x-slot>
</x-page-header>

@if($stats['pending'] > 0)
    <div class="attention" role="status">
        <div>
            <strong>{{ $stats['pending'] }} {{ $Str::plural('request', $stats['pending']) }} waiting for review</strong>
            <span>Approve or reject them so they can reach the queue.</span>
        </div>
        <a href="{{ route('admin.requests.index') }}" class="button button-primary button-small">Review now</a>
    </div>
@endif

<div class="stats-grid stats-3" role="list" aria-label="Platform totals">
    <div class="stat-card" role="listitem"><span>Users</span><strong>{{ $stats['users'] }}</strong><small>Registered accounts</small></div>
    <div class="stat-card" role="listitem"><span>Events</span><strong>{{ $stats['events'] }}</strong><small>Created so far</small></div>
    <div class="stat-card" role="listitem"><span>Requests</span><strong>{{ $stats['requests'] }}</strong><small>All submissions</small></div>
</div>

<section aria-labelledby="summary-title">
    <div class="section-heading"><h2 id="summary-title">Requests by status</h2></div>
    <div class="status-summary-grid">
        <div class="status-summary-item"><span class="status-dot dot-pending"></span><div><strong>{{ $stats['pending'] }}</strong><span>Pending</span></div></div>
        <div class="status-summary-item"><span class="status-dot dot-approved"></span><div><strong>{{ $stats['approved'] }}</strong><span>Approved</span></div></div>
        <div class="status-summary-item"><span class="status-dot dot-playing"></span><div><strong>{{ $stats['playing'] }}</strong><span>Playing</span></div></div>
        <div class="status-summary-item"><span class="status-dot dot-played"></span><div><strong>{{ $stats['played'] }}</strong><span>Played</span></div></div>
        <div class="status-summary-item"><span class="status-dot dot-rejected"></span><div><strong>{{ $stats['rejected'] }}</strong><span>Rejected</span></div></div>
    </div>
</section>

<section class="content-card" aria-labelledby="latest-title">
    <div class="card-heading">
        <h2 id="latest-title">Latest requests</h2>
        <a href="{{ route('admin.requests.index') }}" class="text-link">View all <x-icon name="arrow-right" :size="16" /></a>
    </div>

    @forelse($latestRequests as $item)
        <div class="request-row">
            <x-song-art :item="$item" />

            <div class="song-info">
                <strong>{{ $item->song_title }}</strong>
                <span>{{ $item->artist }}</span>
                <small>By {{ $item->user?->username ? '@' . $item->user?->username : ($item->user?->name ?? 'Unknown user') }}, <x-destination :item="$item" /></small>
            </div>

            <div class="request-meta">
                <x-status-badge :status="$item->status" />
                <small>{{ $item->created_at->format('d M Y') }}</small>
            </div>
        </div>
    @empty
        <x-empty-state title="No requests yet" icon="inbox" compact>
            <p>New song requests will appear here.</p>
        </x-empty-state>
    @endforelse
</section>
@endsection
