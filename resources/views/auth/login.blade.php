@extends('layouts.guest')

@section('title', 'Log in — TENSONG-REQUEST 59')

@section('content')
    <h1>Log in</h1>
    <p>Welcome back. Log in to request songs and vote.</p>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="@error('email') is-invalid @enderror" required autocomplete="email" autofocus
                placeholder="you@example.com">

            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="@error('password') is-invalid @enderror" required
                autocomplete="current-password" placeholder="Your password">

            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="auth-divider">
            <span>OR</span>
        </div>


        <a href="{{ route('google.redirect') }}" class="google-login-button">
            <i class="bi bi-google"></i>
            <span>Continue with Google</span>
        </a>

        <label class="checkbox-label auth-remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <span>Keep me logged in on this device</span>
        </label>

        <button type="submit" class="button button-primary button-full">
            Log in
        </button>

        <div class="auth-links">
            <a href="{{ route('password.request') }}">Forgot your password?</a>
            <span>New here? <a href="{{ route('register') }}">Create an account</a></span>
        </div>
    </form>
@endsection