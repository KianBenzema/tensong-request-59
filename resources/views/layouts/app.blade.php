@php
    $user = auth()->user();
    $isAdmin = $user && $user->role === 'Admin';
@endphp

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    @include('layouts.partials.head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="#main" class="skip-link">Skip to content</a>

    <div class="app-shell">
        <aside class="sidebar" id="sidebar" aria-label="Main navigation">
            <a href="{{ $user ? ($isAdmin ? route('admin.dashboard') : route('user.dashboard')) : route('public.queue') }}"
                class="brand">
                <div class="brand-icon" aria-hidden="true">T</div>
                <div class="brand-text">
                    <strong>TENSONG</strong>
                    <span>Your Song. Your Moment.</span>
                </div>
            </a>

            <nav class="sidebar-nav">
                @auth
                    @if($isAdmin)
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                            @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                            <x-icon name="grid" /><span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.requests.index') }}"
                            class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}"
                            @if(request()->routeIs('admin.requests.*')) aria-current="page" @endif>
                            <x-icon name="inbox" /><span>Requests</span>
                        </a>
                        <a href="{{ route('admin.events.index') }}"
                            class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}"
                            @if(request()->routeIs('admin.events.*')) aria-current="page" @endif>
                            <x-icon name="calendar" /><span>Events</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}"
    class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
    @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
    <x-icon name="users" /><span>Users</span>
</a>
                    @else
                        <a href="{{ route('user.dashboard') }}"
                            class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                            @if(request()->routeIs('user.dashboard')) aria-current="page" @endif>
                            <x-icon name="grid" /><span>Dashboard</span>
                        </a>
                        <a href="{{ route('user.requests.create') }}"
                            class="nav-link {{ request()->routeIs('user.requests.create') ? 'active' : '' }}"
                            @if(request()->routeIs('user.requests.create')) aria-current="page" @endif>
                            <x-icon name="plus" /><span>Request a song</span>
                        </a>
                        <a href="{{ route('user.requests.history') }}"
                            class="nav-link {{ request()->routeIs('user.requests.history') ? 'active' : '' }}"
                            @if(request()->routeIs('user.requests.history')) aria-current="page" @endif>
                            <x-icon name="clock" /><span>My history</span>
                        </a>
                        <a href="{{ route('user.events.index') }}"
                            class="nav-link {{ request()->routeIs('user.events.*') || request()->routeIs('events.played-songs') ? 'active' : '' }}"
                            @if(request()->routeIs('user.events.*') || request()->routeIs('events.played-songs'))
                            aria-current="page" @endif>
                            <x-icon name="music" /><span>Event history</span>
                        </a>
                        <a href="{{ route('user.notifications.index') }}"
                            class="nav-link {{ request()->routeIs('user.notifications.*') ? 'active' : '' }}"
                            @if(request()->routeIs('user.notifications.*')) aria-current="page" @endif>
                            <x-icon name="bell" /><span>Notifications</span>
                        </a>
                    @endif
                    @if($user && filled($user->username))
    <a href="{{ route('public.profile', ['username' => $user->username]) }}"
        class="nav-link {{ request()->routeIs('public.profile') && request()->route('username') === $user->username ? 'active' : '' }}">
        <x-icon name="users" />
        <span>My profile</span>
    </a>
@endif

<a href="{{ route('user.more.index') }}"
    class="nav-link {{ request()->routeIs('user.more.*') ? 'active' : '' }}"
    @if(request()->routeIs('user.more.*')) aria-current="page" @endif>
    <i class="bi bi-sliders"></i>
    <span>More</span>
</a>
                    <div class="nav-group">Community</div>

                    <a href="{{ route('users.search') }}"
                        class="nav-link {{ request()->routeIs('users.search') ? 'active' : '' }}"
                        @if(request()->routeIs('users.search')) aria-current="page" @endif>
                        <x-icon name="search" />
                        <span>Find People</span>
                    </a>
                @endauth

                <a href="{{ route('public.queue') }}"
                    class="nav-link {{ request()->routeIs('public.queue') ? 'active' : '' }}"
                    @if(request()->routeIs('public.queue')) aria-current="page" @endif>
                    <x-icon name="list" /><span>Public queue</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                @auth
                    <div class="profile-mini">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Profile picture" class="avatar"
                                style="object-fit: cover;">
                        @else
                            <div class="avatar" aria-hidden="true">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="profile-info">
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->username ? '@' . $user->username : $user->role }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="button button-secondary button-small button-full">
                                <x-icon name="logout" :size="16" /> Log out
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="button button-primary button-full">Log in</a>
                    <a href="{{ route('register') }}" class="button button-secondary button-full">Create account</a>
                @endauth
            </div>
        </aside>

        <div class="mobile-overlay" id="mobileOverlay" aria-hidden="true"></div>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="icon-button menu-toggle" id="menuToggle" aria-label="Open menu"
                        aria-controls="sidebar" aria-expanded="false">
                        <x-icon name="menu" />
                    </button>
                    <button type="button" class="icon-button" id="themeToggle"
                        aria-label="Switch between light and dark theme" title="Switch theme">
                        <x-icon name="contrast" />
                    </button>

                </div>

                <div class="topbar-right">
                    <span class="topbar-title">@yield('page-name', 'TENSONG 59')</span>

                    @auth
                        <div class="topbar-user">
                            <span>{{ $user->name }}</span>
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Profile picture"
                                    class="avatar avatar-small" style="object-fit: cover;">
                            @else
                                <div class="avatar avatar-small" aria-hidden="true">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    @endauth
                </div>
            </header>

            <main class="page-content" id="main">
                @if(session('success'))
                    <div class="alert alert-success" role="status">
                        <x-icon name="check-circle" :size="18" />
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error" role="alert">
                        <x-icon name="alert" :size="18" />
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error" role="alert">
                        <x-icon name="alert" :size="18" />
                        <div>
                            <strong>We couldn't save that. Please fix the following:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer">&copy; {{ date('Y') }} TENSONG-REQUEST 59 &middot; OSIS 59</footer>
        </div>
    </div>

   @include('layouts.partials.scripts')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.alert-success').forEach((alert) => {
            if (alert.parentElement !== document.body) {
                document.body.appendChild(alert);
            }

            setTimeout(() => {
                alert.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-8px)';

                setTimeout(() => alert.remove(), 300);
            }, 2500);
        });
    });
</script>

@stack('scripts')
</body>

</html>