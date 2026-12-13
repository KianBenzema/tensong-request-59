@extends('layouts.guest')

@section('title', 'Verify email — TENSONG-REQUEST 59')

@section('content')
    <h1>Check your email</h1>
    <p>We sent a verification link to your email address. Open it to finish setting up your account.</p>

    @if(session('resent'))
        <div class="alert alert-success" role="status">
            <x-icon name="check-circle" :size="18" />
            <div>A new verification link has been sent to your email address.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="button button-primary button-full">Resend verification link</button>
    </form>

    <div class="auth-links">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-link-button">Log out</button>
        </form>
    </div>
@endsection
