@extends('layouts.guest')

@section('title', 'Confirm password — TENSONG-REQUEST 59')

@section('content')
    <h1>Confirm your password</h1>
    <p>This area is protected. Enter your password to continue.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                class="@error('password') is-invalid @enderror"
                required autofocus autocomplete="current-password" placeholder="Your password"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')<small class="field-error" id="password-error">{{ $message }}</small>@enderror
        </div>

        <button type="submit" class="button button-primary button-full">Confirm and continue</button>
    </form>
@endsection
