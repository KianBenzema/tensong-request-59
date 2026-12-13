@extends('layouts.guest')

@section('title', 'Reset password — TENSONG-REQUEST 59')

@section('content')
    <h1>Reset your password</h1>
    <p>Enter your email address and we'll send you a link to choose a new password.</p>

    @if(session('status'))
        <div class="alert alert-success" role="status">
            <x-icon name="check-circle" :size="18" />
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="@error('email') is-invalid @enderror"
                required autofocus autocomplete="email" placeholder="you@example.com"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<small class="field-error" id="email-error">{{ $message }}</small>@enderror
        </div>

        <button type="submit" class="button button-primary button-full">Send reset link</button>

        <div class="auth-links">
            <a href="{{ route('login') }}">Back to log in</a>
        </div>
    </form>
@endsection
