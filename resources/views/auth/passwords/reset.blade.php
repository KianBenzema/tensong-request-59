@extends('layouts.guest')

@section('title', 'Choose a new password — TENSONG-REQUEST 59')

@section('content')
    <h1>Choose a new password</h1>
    <p>Pick a password you haven't used before.</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}"
                class="@error('email') is-invalid @enderror"
                required autocomplete="email"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<small class="field-error" id="email-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
            <label for="password">New password</label>
            <input id="password" type="password" name="password"
                class="@error('password') is-invalid @enderror"
                required autocomplete="new-password" placeholder="Enter a new password"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')<small class="field-error" id="password-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
            <label for="password-confirm">Confirm new password</label>
            <input id="password-confirm" type="password" name="password_confirmation"
                required autocomplete="new-password" placeholder="Type it again">
        </div>

        <button type="submit" class="button button-primary button-full">Save new password</button>
    </form>
@endsection
