@extends('layouts.app')

@section('title', 'Home — TENSONG-REQUEST 59')
@section('page-name', 'Home')

@section('content')
<div class="content-card">
    <x-empty-state title="Welcome to TENSONG-REQUEST 59" icon="music">
        <p>
            @auth
                Pick up where you left off.
            @else
                Log in to request songs and vote.
            @endauth
        </p>

        @auth
            @if(auth()->user()->role === 'Admin')
                <a href="{{ route('admin.dashboard') }}" class="button button-primary">Open admin dashboard</a>
            @else
                <a href="{{ route('user.dashboard') }}" class="button button-primary">Open my dashboard</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="button button-primary">Log in</a>
        @endauth
    </x-empty-state>
</div>
@endsection
