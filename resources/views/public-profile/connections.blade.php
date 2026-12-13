
@extends('layouts.app')

@section('title', $type . ' — ' . $user->name)

@section('content')
<div class="public-profile-page">

    <section class="content-card public-connections-card">

        <div class="public-connections-heading">
            <div>
                <a href="{{ route('public.profile', $user->username) }}"
                   class="public-connections-back">
                    ← Back to profile
                </a>

                <h1>{{ $type }}</h1>

                <p>
                    {{ $type }} of {{ '@' . $user->username }}
                </p>
            </div>
        </div>

        <div class="public-connections-list">

            @forelse($users as $connection)

                <a href="{{ route('public.profile', $connection->username) }}"
                   class="public-connection-item">

                    <div class="public-connection-avatar">
                        @if($connection->avatar)
                            <img
                                src="{{ asset('storage/' . $connection->avatar) }}"
                                alt="{{ $connection->name }}"
                            >
                        @else
                            {{ strtoupper(substr($connection->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="public-connection-info">
                        <strong>{{ $connection->name }}</strong>
                        <span>{{ '@' . $connection->username }}</span>
                    </div>

                    <span class="public-connection-arrow">→</span>

                </a>

            @empty

                <div class="public-profile-empty">
                    <h3>No users found</h3>
                    <p>This list is currently empty.</p>
                </div>

            @endforelse

        </div>

        @if($users->hasPages())
            <div class="public-profile-pagination">
                {{ $users->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
