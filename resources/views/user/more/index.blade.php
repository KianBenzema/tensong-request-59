
@extends('layouts.app')

@section('title', 'More — TENSONG-REQUEST 59')
@section('page-name', 'More')

@section('content')

@php
    $profile = auth()->user();
@endphp

<x-page-header
    title="More"
    description="Manage your privacy, security, and account preferences."
/>

<div class="more-page">

    @if($errors->any())
        <div class="more-alert more-alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                <strong>Something needs your attention.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ACCOUNT PRIVACY --}}
    <section class="more-card">

        <div class="more-card-heading">
            <div class="more-heading-icon privacy-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

            <div class="more-heading-content">
                <span class="more-eyebrow">VISIBILITY</span>
                <h3>Account Privacy</h3>
                <p>Choose who can see your profile activity.</p>
            </div>
        </div>

        <form action="{{ route('user.more.privacy') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="more-privacy-options">

                <label class="more-option {{ !$profile->is_private ? 'selected' : '' }}">
                    <input
                        type="radio"
                        name="is_private"
                        value="0"
                        {{ !$profile->is_private ? 'checked' : '' }}
                    >

                    <span class="more-option-icon">
                        <i class="bi bi-globe2"></i>
                    </span>

                    <span class="more-option-content">
                        <strong>Public profile</strong>
                        <small>Your profile activity is visible to everyone.</small>
                    </span>

                    <span class="more-option-check">
                        <i class="bi bi-check-lg"></i>
                    </span>
                </label>

                <label class="more-option {{ $profile->is_private ? 'selected' : '' }}">
                    <input
                        type="radio"
                        name="is_private"
                        value="1"
                        {{ $profile->is_private ? 'checked' : '' }}
                    >

                    <span class="more-option-icon">
                        <i class="bi bi-lock"></i>
                    </span>

                    <span class="more-option-content">
                        <strong>Private profile</strong>
                        <small>Only you and your followers can see your activity.</small>
                    </span>

                    <span class="more-option-check">
                        <i class="bi bi-check-lg"></i>
                    </span>
                </label>

            </div>

            <div class="more-card-footer">
                <span class="more-footer-note">
                    <i class="bi bi-info-circle"></i>
                    Your basic profile information remains visible.
                </span>

                <button type="submit" class="more-button more-button-primary">
                    <i class="bi bi-check2"></i>
                    Save Privacy
                </button>
            </div>
        </form>
    </section>


    {{-- CHANGE PASSWORD --}}
    <section class="more-card">

        <div class="more-card-heading">
            <div class="more-heading-icon security-icon">
                <i class="bi bi-key"></i>
            </div>

            <div class="more-heading-content">
                <span class="more-eyebrow">SECURITY</span>
                <h3>Change Password</h3>
                <p>Update your password to keep your account secure.</p>
            </div>
        </div>

        <form action="{{ route('user.more.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="more-password-grid">

                <div class="more-field">
                    <label for="current_password">Current Password</label>

                    <div class="more-input-wrapper">
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            placeholder="Enter current password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <div class="more-field">
                    <label for="password">New Password</label>

                    <div class="more-input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter new password"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

                <div class="more-field">
                    <label for="password_confirmation">Confirm New Password</label>

                    <div class="more-input-wrapper">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter new password"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

            </div>

            <div class="more-password-hint">
                <i class="bi bi-info-circle"></i>
                Use at least 8 characters for your new password.
            </div>

            <div class="more-card-footer">
                <span class="more-footer-note">
                    <i class="bi bi-shield-check"></i>
                    Your password is securely stored.
                </span>

                <button type="submit" class="more-button more-button-primary">
                    <i class="bi bi-arrow-repeat"></i>
                    Update Password
                </button>
            </div>
        </form>
    </section>


    {{-- CLEAR ALL DATA --}}
    <section class="more-card more-card-warning">

        <div class="more-card-heading">
            <div class="more-heading-icon warning-icon">
                <i class="bi bi-eraser"></i>
            </div>

            <div class="more-heading-content">
                <span class="more-eyebrow">DATA MANAGEMENT</span>
                <h3>Clear All Data</h3>
                <p>Remove your activity without deleting your account.</p>
            </div>
        </div>

        <div class="more-detail-panel">
            <div class="more-detail-title">
                <i class="bi bi-trash3"></i>
                <strong>The following data will be cleared</strong>
            </div>

            <div class="more-data-list">

                <div class="more-data-item">
                    <span class="more-data-icon">
                        <i class="bi bi-music-note-list"></i>
                    </span>

                    <span>
                        <strong>Song request activity</strong>
                        <small>Your submitted song requests.</small>
                    </span>
                </div>

                <div class="more-data-item">
                    <span class="more-data-icon">
                        <i class="bi bi-hand-thumbs-up"></i>
                    </span>

                    <span>
                        <strong>Votes</strong>
                        <small>Your votes on song requests.</small>
                    </span>
                </div>

                <div class="more-data-item">
                    <span class="more-data-icon">
                        <i class="bi bi-bell"></i>
                    </span>

                    <span>
                        <strong>Notifications</strong>
                        <small>All notifications associated with your account.</small>
                    </span>
                </div>

            </div>

            <div class="more-preserve-note">
                <i class="bi bi-check-circle-fill"></i>
                <span>
                    Your profile, password, role, profile picture, and follow connections will remain unchanged.
                </span>
            </div>
        </div>

        <form
            action="{{ route('user.more.clear-data') }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to clear all your activity data? This action cannot be undone.');"
        >
            @csrf
            @method('DELETE')

            <div class="more-card-footer">
                <span class="more-footer-note">
                    <i class="bi bi-info-circle"></i>
                    This action cannot be undone.
                </span>

                <button type="submit" class="more-button more-button-warning">
                    <i class="bi bi-eraser"></i>
                    Clear All Data
                </button>
            </div>
        </form>
    </section>


    {{-- DELETE ACCOUNT --}}
    <section class="more-card more-card-danger">

        <div class="more-card-heading">
            <div class="more-heading-icon danger-icon">
                <i class="bi bi-person-x"></i>
            </div>

            <div class="more-heading-content">
                <span class="more-eyebrow">PERMANENT ACTION</span>
                <h3>Delete Account</h3>
                <p>Permanently remove your TENSONG account.</p>
            </div>
        </div>

        <div class="more-detail-panel">

            <div class="more-detail-title">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>What happens when you delete your account?</strong>
            </div>

            <div class="more-data-list">

                <div class="more-data-item">
                    <span class="more-data-icon">
                        <i class="bi bi-person-vcard"></i>
                    </span>

                    <span>
                        <strong>Account information</strong>
                        <small>Your personal account details and profile picture will be removed.</small>
                    </span>
                </div>

                <div class="more-data-item">
                    <span class="more-data-icon">
                        <i class="bi bi-activity"></i>
                    </span>

                    <span>
                        <strong>Personal activity</strong>
                        <small>Your notifications, submissions, and votes will be removed.</small>
                    </span>
                </div>

                <div class="more-data-item">
                    <span class="more-data-icon">
                        <i class="bi bi-people"></i>
                    </span>

                    <span>
                        <strong>Connections</strong>
                        <small>Your follower and following connections will be removed.</small>
                    </span>
                </div>

            </div>

            <div class="more-danger-note">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>
                    This action is permanent. Your account cannot be recovered after deletion.
                </span>
            </div>
        </div>

        <form
            action="{{ route('user.more.delete-account') }}"
            method="POST"
            class="more-delete-form"
            onsubmit="return confirm('Permanently delete your TENSONG account? This action cannot be undone.');"
        >
            @csrf
            @method('DELETE')

            <div class="more-field">
                <label for="delete_password">Confirm your current password</label>

                <div class="more-input-wrapper">
                    <input
                        type="password"
                        id="delete_password"
                        name="password"
                        placeholder="Enter your current password"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            <div class="more-card-footer">
                <span class="more-footer-note">
                    <i class="bi bi-shield-exclamation"></i>
                    Password verification is required.
                </span>

                <button type="submit" class="more-button more-button-danger">
                    <i class="bi bi-person-x"></i>
                    Delete My Account
                </button>
            </div>
        </form>
    </section>

</div>

<script>
    document.querySelectorAll('.more-option input[type="radio"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.more-option').forEach((option) => {
                option.classList.remove('selected');
            });

            radio.closest('.more-option')?.classList.add('selected');
        });
    });
</script>

@endsection
