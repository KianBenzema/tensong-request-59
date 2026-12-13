
@extends('layouts.app')

@section('title', $user->name . ' — User Details')

@section('content')
    <div class="admin-users-page">

        <x-page-header
            title="User Details"
            description="View account information and manage user permissions."
        />

        <a href="{{ route('admin.users.index') }}" class="admin-user-back">
            <i class="bi bi-arrow-left"></i>
            Back to User Management
        </a>

        <section class="content-card admin-user-detail-card">

            <div class="admin-user-detail-header">

                <div class="admin-user-detail-avatar">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>

                <div class="admin-user-detail-identity">
                    <h2>{{ $user->name }}</h2>
                    <p>{{ '@' . $user->username }}</p>

                    <span class="admin-user-role {{ $user->role === 'Admin' ? 'is-admin' : 'is-user' }}">
                        {{ $user->role }}
                    </span>
                </div>

                <a
                    href="{{ route('public.profile', $user->username) }}"
                    class="button button-secondary admin-user-public-link"
                >
                    <i class="bi bi-box-arrow-up-right"></i>
                    Public Profile
                </a>

            </div>

            <div class="admin-user-detail-information">

                <div>
                    <span>Email Address</span>
                    <strong>{{ $user->email }}</strong>
                </div>

                <div>
                    <span>Account ID</span>
                    <strong>#{{ $user->id }}</strong>
                </div>

                <div>
                    <span>Joined Date</span>
                    <strong>{{ $user->created_at?->format('d F Y') }}</strong>
                </div>

                <div>
                    <span>Email Verification</span>
                    <strong>
                        {{ $user->email_verified_at ? 'Verified' : 'Not verified' }}
                    </strong>
                </div>

            </div>

        </section>

        <div class="stats-grid admin-user-detail-stats">

            <div class="content-card">
                <span class="stat-label">Song Submissions</span>
                <strong class="stat-value">
                    {{ number_format($user->song_request_submissions_count) }}
                </strong>
            </div>

            <div class="content-card">
                <span class="stat-label">Played Songs</span>
                <strong class="stat-value">
                    {{ number_format($playedCount) }}
                </strong>
            </div>

            <div class="content-card">
                <span class="stat-label">Votes</span>
                <strong class="stat-value">
                    {{ number_format($user->song_request_votes_count) }}
                </strong>
            </div>

            <div class="content-card">
                <span class="stat-label">Followers</span>
                <strong class="stat-value">
                    {{ number_format($user->followers_count) }}
                </strong>
            </div>

        </div>

        <section class="content-card admin-user-management-card">

            <div class="admin-user-section-heading">
                <div>
                    <h2>Account Management</h2>
                    <p>Manage this user's account permissions.</p>
                </div>
            </div>

            <form
                action="{{ route('admin.users.role', $user) }}"
                method="POST"
                class="admin-user-role-form"
            >
                @csrf
                @method('PATCH')

                <div>
                    <label for="role">Account Role</label>
                    <select name="role" id="role">
                        <option value="User" @selected($user->role === 'User')>User</option>
                        <option value="Admin" @selected($user->role === 'Admin')>Admin</option>
                    </select>
                </div>

                <button type="submit" class="button button-primary">
                    Save Changes
                </button>
            </form>

            <div class="admin-user-danger-zone">
                <div>
                    <strong>Delete Account</strong>
                    <p>Permanently delete this account and its associated data.</p>
                </div>

                <form
                    action="{{ route('admin.users.destroy', $user) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to permanently delete this account? This action cannot be undone.')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="button button-danger">
                        Delete Account
                    </button>
                </form>
            </div>

        </section>

        <section class="content-card admin-user-activity-card">

            <div class="admin-user-section-heading">
                <div>
                    <h2>Recent Song Submissions</h2>
                    <p>Song requests submitted by this account.</p>
                </div>
            </div>

            <div class="admin-user-activity-list">

                @forelse($recentRequests as $submission)

                    @php
                        $song = $submission->songRequest;
                    @endphp

                    @if($song)
                        <div class="admin-user-activity-item">

                            <div class="admin-user-activity-info">
                                <strong>{{ $song->song_title }}</strong>
                                <span>{{ $song->artist }}</span>

                                <small>
                                    @if($song->destination === 'event' && $song->event)
                                        {{ $song->event->event_name }}
                                    @else
                                        RADOS
                                    @endif

                                    · {{ $submission->created_at?->format('d M Y') }}
                                </small>
                            </div>

                            <span class="status-badge status-{{ $song->status }}">
                                {{ ucfirst($song->status) }}
                            </span>

                        </div>
                    @endif

                @empty
                    <div class="admin-users-empty">
                        <i class="bi bi-music-note-list"></i>
                        <strong>No submissions yet</strong>
                        <span>This account has not submitted any songs.</span>
                    </div>
                @endforelse

            </div>

            @if($recentRequests->hasPages())
                <div class="admin-users-pagination">
                    {{ $recentRequests->links() }}
                </div>
            @endif

        </section>

    </div>
@endsection
