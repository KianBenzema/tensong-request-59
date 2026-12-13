@extends('layouts.app')

@section('title', 'Create event — TENSONG-REQUEST 59')
@section('page-name', 'Create event')

@section('content')
<x-page-header eyebrow="Administration" title="Create an event" subtitle="Set up an event and its own song request queue.">
    <x-slot name="actions">
        <a href="{{ route('admin.events.index') }}" class="button button-secondary">
            <x-icon name="arrow-left" :size="16" /> Back to events
        </a>
    </x-slot>
</x-page-header>

<div class="content-card form-card">
    <form action="{{ route('admin.events.store') }}" method="POST">
        @csrf
        

        <div class="form-section">
            <h2>Event details</h2>

            <div class="form-group">
                <label for="event_name">Event name <span class="required" aria-hidden="true">*</span></label>
                <input type="text" id="event_name" name="event_name" value="{{ old('event_name') }}" maxlength="255"
                    class="@error('event_name') is-invalid @enderror" placeholder="Bulan Bahasa 2026" required>
                @error('event_name')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="description">Description <span class="optional-label">Optional</span></label>
                <textarea id="description" name="description" rows="4"
                    class="@error('description') is-invalid @enderror"
                    placeholder="What is this event, and what kind of songs fit?">{{ old('description') }}</textarea>
                @error('description')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="form-divider"></div>

        <div class="form-section">
            <h2>Schedule</h2>

            <div class="form-row">
                <div class="form-group">
                    <label for="event_date">Event date <span class="required" aria-hidden="true">*</span></label>
                    <input type="datetime-local" id="event_date" name="event_date" value="{{ old('event_date') }}"
                        class="@error('event_date') is-invalid @enderror" required>
                    @error('event_date')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label for="request_deadline">Request deadline <span class="required" aria-hidden="true">*</span></label>
                    <input type="datetime-local" id="request_deadline" name="request_deadline" value="{{ old('request_deadline') }}"
                        class="@error('request_deadline') is-invalid @enderror" aria-describedby="deadline_hint" required>
                    <small class="field-hint" id="deadline_hint">Users can't send requests after this time. Set it before the event date.</small>
                    @error('request_deadline')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.events.index') }}" class="button button-secondary">Cancel</a>
            <button type="submit" class="button button-primary">Create event</button>
        </div>
    </form>
</div>
@endsection
