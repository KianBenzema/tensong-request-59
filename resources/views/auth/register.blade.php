@extends('layouts.guest')

@section('title', 'Create account — TENSONG-REQUEST 59')

@section('content')
    <h1>Create your account</h1>
    <p>Request songs for school events and vote on what plays next.</p>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="@error('name') is-invalid @enderror"
                required autocomplete="name" autofocus placeholder="Your full name">

            @error('name')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}"
                class="@error('username') is-invalid @enderror" required minlength="3" maxlength="30"
                pattern="[a-zA-Z0-9_]+" autocomplete="username" placeholder="e.g. kianbenzema">

            @error('username')
                <small class="field-error">{{ $message }}</small>
            @enderror

            <small>3–30 characters. Letters, numbers, and underscores only.</small>
        </div>

        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="@error('email') is-invalid @enderror" required autocomplete="email" placeholder="you@example.com">

            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="@error('password') is-invalid @enderror" required
                autocomplete="new-password" placeholder="Create a password">

            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password-confirm">Confirm password</label>
            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Type your password again">
        </div>

        <div class="auth-divider">
            <span>OR</span>
        </div>

        <a href="{{ route('google.redirect') }}" class="google-login-button">
            <i class="bi bi-google"></i>
            <span>Continue with Google</span>
        </a>

        <button type="submit" class="button button-primary button-full">
            Create account
        </button>

        <div class="auth-links">
            <span>Already have an account? <a href="{{ route('login') }}">Log in</a></span>
        </div>
    </form>
@endsection