@extends('layouts.app')

@section('title', 'Request a song — TENSONG-REQUEST 59')
@section('page-name', 'Request a song')

@section('content')
<x-page-header title="Request a song" subtitle="Choose where it should play, then find the track." />

<div class="content-card form-card">
    <form action="{{ route('user.requests.store') }}" method="POST" id="songRequestForm">
        @csrf

        {{-- Destination --}}
        <fieldset class="form-section">
            <legend class="sr-only">Destination</legend>
            <h2>Where should it play?</h2>

            <div class="destination-options">
                <label class="destination-option">
                    <input type="radio" name="destination" value="rados" {{ old('destination', 'rados') === 'rados' ? 'checked' : '' }}>
                    <span class="destination-option-content">
                        <x-icon name="music" />
                        <strong>RADOS</strong>
                        <small>Main school queue</small>
                    </span>
                </label>

                <label class="destination-option">
                    <input type="radio" name="destination" value="event" {{ old('destination') === 'event' ? 'checked' : '' }} {{ $events->isEmpty() ? 'disabled' : '' }}>
                    <span class="destination-option-content">
                        <x-icon name="calendar" />
                        <strong>School event</strong>
                        <small>{{ $events->isEmpty() ? 'No events are open right now' : 'Dedicated event queue' }}</small>
                    </span>
                </label>
            </div>
            @error('destination')<small class="field-error">{{ $message }}</small>@enderror

            <div class="form-group" id="eventField" style="{{ old('destination') === 'event' ? '' : 'display:none;' }}">
                <label for="event_id">Event</label>
                <select name="event_id" id="event_id" class="@error('event_id') is-invalid @enderror">
                    <option value="">Select an event</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ (string) old('event_id') === (string) $event->id ? 'selected' : '' }}>
                            {{ $event->event_name }}
                        </option>
                    @endforeach
                </select>
                @error('event_id')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </fieldset>

        <div class="form-divider"></div>

        {{-- Song --}}
        <div class="form-section">
            <h2>Find your song</h2>
            <p class="form-description">Search by title or artist and pick a result. The details below are filled in for you.</p>

            <div class="form-group">
                <label for="musicSearchInput" class="sr-only">Search songs or artists</label>
                <div class="music-search-box">
                    <x-icon name="search" class="music-search-icon" />
                    <input type="search" id="musicSearchInput" data-search-url="{{ route('user.music.search') }}"
                        placeholder="Search songs or artists" autocomplete="off" maxlength="100">
                    <span class="music-search-shortcut">Spotify</span>
                </div>
            </div>

            <div id="musicSearchStatus" class="music-search-status" aria-live="polite">
                <p>Start typing to see matching songs.</p>
            </div>

            <div id="musicSearchResults" class="music-search-results"></div>

            <div id="selectedSong" class="selected-song" hidden>
                <div class="selected-song-heading">
                    <span>Selected track</span>
                    <button type="button" id="clearSelectedSong" class="text-button">Change song</button>
                </div>
                <div class="selected-song-content">
                    <img id="selectedSongArtwork" src="" alt="Album artwork">
                    <div>
                        <strong id="selectedSongTitle"></strong>
                        <span id="selectedSongArtist"></span>
                        <small id="selectedSongProvider"></small>
                    </div>
                    <span class="selected-check"><x-icon name="check" :size="20" /></span>
                </div>
            </div>

            <div class="manual-song-divider"><span>or enter the details yourself</span></div>

            <div class="form-row">
                <div class="form-group">
                    <label for="song_title">Song title <span class="required" aria-hidden="true">*</span></label>
                    <input type="text" id="song_title" name="song_title" value="{{ old('song_title') }}" maxlength="255"
                        class="@error('song_title') is-invalid @enderror" placeholder="A Sky Full of Stars" required>
                    @error('song_title')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label for="artist">Artist <span class="required" aria-hidden="true">*</span></label>
                    <input type="text" id="artist" name="artist" value="{{ old('artist') }}" maxlength="255"
                        class="@error('artist') is-invalid @enderror" placeholder="Coldplay" required>
                    @error('artist')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="music_link">Music link <span class="optional-label">Optional</span></label>
                <input type="url" id="music_link" name="music_link" value="{{ old('music_link') }}"
                    class="@error('music_link') is-invalid @enderror" placeholder="https://open.spotify.com/..." aria-describedby="music_link_hint">
                <small class="field-hint" id="music_link_hint">Paste a Spotify, YouTube or other link if you have one.</small>
                @error('music_link')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <input type="hidden" name="music_provider" id="music_provider" value="{{ old('music_provider', 'manual') }}">
            <input type="hidden" name="provider_track_id" id="provider_track_id" value="{{ old('provider_track_id') }}">
            <input type="hidden" name="album_name" id="album_name" value="{{ old('album_name') }}">
            <input type="hidden" name="album_artwork_url" id="album_artwork_url" value="{{ old('album_artwork_url') }}">
            <input type="hidden" name="spotify_url" id="spotify_url" value="{{ old('spotify_url') }}">
            <input type="hidden" name="duration_ms" id="duration_ms" value="{{ old('duration_ms') }}">

            <div class="form-group">
                <label for="message">Message <span class="optional-label">Optional</span></label>
                <textarea id="message" name="message" rows="4" maxlength="1000"
                    class="@error('message') is-invalid @enderror"
                    placeholder="Dedicate it to someone or add a short note">{{ old('message') }}</textarea>
                <div class="field-counter" id="messageCount" aria-hidden="true"></div>
                @error('message')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="form-divider"></div>

        {{-- Confirmation --}}
        <div class="form-section">
            <div class="terms-notice">
                <strong>Request guidelines</strong>
                <p>Songs with SARA content (ethnicity, religion, race or group conflict), pornography, hate speech or other inappropriate content will be rejected.</p>
            </div>

            <label class="checkbox-label" for="termsConfirm">
                <input type="checkbox" id="termsConfirm" required>
                <span>I confirm my request follows the guidelines.</span>
            </label>
        </div>

        <div class="form-actions">
            <a href="{{ route('user.dashboard') }}" class="button button-secondary">Cancel</a>
            <button type="submit" class="button button-primary">Submit request</button>
        </div>
    </form>
</div>
@endsection

