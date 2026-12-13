<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    @include('layouts.partials.head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="#main" class="skip-link">Skip to content</a>

    <main class="guest-main" id="main">
        <a href="{{ route('public.queue') }}" class="guest-brand"
            aria-label="TENSONG-REQUEST 59, view the public queue">
            <div class="brand-icon" aria-hidden="true">T</div>
            <div class="brand-text">
                <strong>TENSONG</strong>
                <span>Your Song. Your Moment.</span>
            </div>
        </a>

        <div class="guest-card">
            @if(session('success'))
                <div class="alert alert-success" role="status"><x-icon name="check-circle" :size="18" />
                    <div>{{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error" role="alert"><x-icon name="alert" :size="18" />
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @yield('content')
        </div>

        <p class="guest-foot">&copy; {{ date('Y') }} TENSONG-REQUEST 59</p>
    </main>

    @include('layouts.partials.scripts')
    @stack('scripts')
</body>

</html>