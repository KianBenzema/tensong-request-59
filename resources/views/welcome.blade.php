@extends('layouts.app')

@section('title', 'TENSONG-REQUEST 59')
@section('page-name', 'Welcome')

@section('content')
<section class="hero">
    <div>
        <span class="eyebrow">OSIS 59</span>
        <h1>Your song, played at school.</h1>
    </div>
    <p>Request a song for the daily RADOS queue or for a school event. Vote for what you want to hear next.</p>

    <div class="hero-actions">
        <a href="{{ route('login') }}" class="button button-primary">Log in to request a song</a>
        <a href="{{ route('public.queue') }}" class="button button-secondary">See the queue</a>
        <a href="{{ route('register') }}" class="text-link">Create an account</a>
    </div>
</section>

<section aria-labelledby="how-title">
    <div class="section-heading"><h2 id="how-title">How it works</h2></div>
    <ol class="steps">
        <li><strong>Pick a destination</strong><span>Choose the RADOS queue or a school event that is open for requests.</span></li>
        <li><strong>Find your song</strong><span>Search by title or artist, add a short message if you like, and submit.</span></li>
        <li><strong>Follow it in the queue</strong><span>Admins review each request. Vote on others to move them up.</span></li>
    </ol>
</section>
@endsection
