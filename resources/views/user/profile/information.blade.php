
@extends('layouts.app')

@section('title', 'Edit Profile — TENSONG-REQUEST 59')
@section('page-name', 'Edit Profile')

@section('content')

@php
    $profile = auth()->user();
@endphp

<x-page-header
    title="Edit Profile"
    description="Manage your personal account information."
/>

@if($errors->any())
    <div class="alert alert-danger">
        Please check the information you entered.
    </div>
@endif

<div class="profile-page">
    <section class="content-card profile-main-card">

        <form
            id="profileInformationForm"
            action="{{ route('user.profile.information.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- PROFILE PICTURE --}}
            <div class="profile-section-heading">
                <div>
                    <h2>Profile Picture</h2>
                    <p>Choose a picture to represent your account.</p>
                </div>
            </div>

            <div class="profile-picture-top">
                <div class="profile-avatar">
                    @if($profile->avatar)
                        <img
                            src="{{ asset('storage/' . $profile->avatar) }}"
                            alt="Profile picture"
                            id="profilePhotoPreview"
                        >
                        <span id="profileInitial" hidden>
                            {{ strtoupper(substr($profile->name, 0, 1)) }}
                        </span>
                    @else
                        <span id="profileInitial">
                            {{ strtoupper(substr($profile->name, 0, 1)) }}
                        </span>
                        <img
                            src=""
                            alt="Profile picture preview"
                            id="profilePhotoPreview"
                            hidden
                        >
                    @endif
                </div>

                <div class="profile-avatar-info">
                    <strong>{{ $profile->name }}</strong>
                    <span>{{ '@' . $profile->username }}</span>
                    <small>JPG, PNG, WEBP · Maximum 2 MB</small>
                </div>
            </div>

            <div class="profile-avatar-form">
                <div class="form-group">
                    <label for="profile_photo">Choose New Picture</label>
                    <input
                        type="file"
                        id="profile_photo"
                        name="profile_photo"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    @error('profile_photo')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="profile-divider"></div>

            {{-- PERSONAL INFORMATION --}}
            <div class="profile-section-heading">
                <div>
                    <h2>Personal Information</h2>
                    <p>Update your personal account information.</p>
                </div>
            </div>

            <div class="profile-edit-fields">

                <div class="form-group">
                    <label for="name">Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $profile->name) }}"
                        maxlength="100"
                        required
                    >

                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group profile-username-field">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username', $profile->username) }}"
                        minlength="3"
                        maxlength="30"
                        required
                    >

                    <small class="field-hint">
                        Letters, numbers, and underscores only.
                    </small>

                    @error('username')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $profile->email) }}"
                        required
                    >

                    @error('email')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

        </form>

        {{-- ACTION BUTTONS --}}
        <div class="profile-footer">

            <button
                type="submit"
                form="profileInformationForm"
                class="button button-primary"
            >
                <i class="bi bi-check2"></i>
                Save Changes
            </button>

            @if($profile->avatar)
                <form
                    action="{{ route('user.profile.avatar.destroy') }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to remove your profile picture?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="button button-secondary">
                        <i class="bi bi-trash3"></i>
                        Remove Picture
                    </button>
                </form>
            @endif

            <a
                href="{{ route('public.profile', $profile->username) }}"
                class="button button-secondary"
            >
                Cancel
            </a>

        </div>

    </section>
</div>

@endsection

@push('scripts')
<script>
    const photoInput = document.getElementById('profile_photo');
    const photoPreview = document.getElementById('profilePhotoPreview');
    const profileInitial = document.getElementById('profileInitial');

    photoInput?.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Image size must not exceed 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            photoPreview.src = event.target.result;
            photoPreview.hidden = false;

            if (profileInitial) {
                profileInitial.hidden = true;
            }
        };

        reader.readAsDataURL(file);
    });
</script>
@endpush
