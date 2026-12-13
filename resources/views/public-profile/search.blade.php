@extends('layouts.app')

@section('title', 'Find Users — TENSONG-REQUEST 59')

@section('content')
    <div class="public-profile-page">

        <section class="content-card user-search-card">

            <div class="user-search-heading">
                <span class="user-search-eyebrow">COMMUNITY</span>
                <h1>Find People</h1>
                <p>Discover people and explore their music activity.</p>
            </div>

            <form action="{{ route('users.search') }}" method="GET" class="user-search-form" id="userSearchForm">

                <div class="user-search-input-wrap">
                    <span class="user-search-icon">⌕</span>

                    <input type="search" id="userSearchInput" name="q" value="{{ request('q') }}"
                        placeholder="Search by username..." maxlength="50" autocomplete="off">

                    @if(request('q'))
                        <a href="{{ route('users.search') }}" class="user-search-clear">
                            Clear
                        </a>
                    @endif
                </div>

                <button type="submit" class="button button-primary">
                    Search
                </button>

            </form>

            <div class="user-search-results-heading" id="userSearchResultsHeading">

                <div>
                    <h2>
                        @if($search !== '')
                            Search Results
                        @else
                            Community Members
                        @endif
                    </h2>

                    <p>
                        {{ $users->total() }}
                        {{ Str::plural('account', $users->total()) }} found
                    </p>
                </div>

            </div>

            <div class="user-search-results" id="userSearchResults">

                @forelse($users as $user)

                    <a href="{{ route('public.profile', $user->username) }}" class="user-search-result">

                        <div class="user-search-avatar">

                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" loading="lazy">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif

                        </div>

                        <div class="user-search-info">

                            <strong>
                                {{ $user->name }}
                            </strong>

                            <span>
                                {{ '@' . $user->username }}

                                @if($user->role === 'Admin')
                                    <i class="bi bi-patch-check-fill verified-badge" title="Admin"></i>
                                @endif
                            </span>

                        </div>

                        <span class="user-search-arrow">→</span>

                    </a>

                @empty

                    <div class="public-profile-empty">
                        <h3>
                            @if($search !== '')
                                No users found
                            @else
                                No accounts available
                            @endif
                        </h3>

                        <p>
                            @if($search !== '')
                                Try another username or check your spelling.
                            @else
                                There are no accounts to display yet.
                            @endif
                        </p>
                    </div>

                @endforelse

            </div>

            <div class="public-profile-pagination" id="userSearchPagination">

                @if($users->hasPages())
                    {{ $users->links() }}
                @endif

            </div>

        </section>

    </div>
@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const input = document.getElementById('userSearchInput');
            const form = document.getElementById('userSearchForm');
            const heading = document.getElementById('userSearchResultsHeading');
            const results = document.getElementById('userSearchResults');
            const pagination = document.getElementById('userSearchPagination');

            if (!input || !form || !heading || !results || !pagination) {
                console.error('Live search elements not found.');
                return;
            }

            let timer = null;
            let controller = null;

            async function performSearch() {
                results.classList.add('is-loading');
                heading.classList.add('is-loading');

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                let search = input.value.trim().replace(/^@+/, '');

                const params = new URLSearchParams();

                if (search !== '') {
                    params.set('q', search);
                }

                const url = window.location.pathname +
                    (params.toString() ? '?' + params.toString() : '');

                try {

                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        },
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error('Search request failed: ' + response.status);
                    }

                    const html = await response.text();

                    const parsed = new DOMParser().parseFromString(
                        html,
                        'text/html'
                    );

                    const newHeading = parsed.getElementById(
                        'userSearchResultsHeading'
                    );

                    const newResults = parsed.getElementById(
                        'userSearchResults'
                    );

                    const newPagination = parsed.getElementById(
                        'userSearchPagination'
                    );

                    if (!newHeading || !newResults || !newPagination) {
                        throw new Error('Search result elements are missing.');
                    }

                    results.classList.remove('is-loading');

                    results.innerHTML = newResults.innerHTML;
                    heading.innerHTML = newHeading.innerHTML;
                    pagination.innerHTML = newPagination.innerHTML;

                    heading.classList.remove('is-loading');

                    window.history.replaceState({}, '', url);

                } catch (error) {

                    results.classList.remove('is-loading');
                    heading.classList.remove('is-loading');

                    if (error.name !== 'AbortError') {
                        console.error('Live search error:', error);
                    }
                }
            }

            input.addEventListener('input', function () {

                clearTimeout(timer);

                timer = setTimeout(function () {
                    performSearch();
                }, 250);

            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                clearTimeout(timer);
                performSearch();
            });

            document.addEventListener('click', function (event) {

                const link = event.target.closest(
                    '#userSearchPagination a'
                );

                if (!link) return;

                const url = new URL(link.href);

                if (url.pathname !== window.location.pathname) return;

                event.preventDefault();

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                fetch(url.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    },
                    signal: controller.signal
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Pagination request failed.');
                        }

                        return response.text();
                    })
                    .then(html => {

                        const parsed = new DOMParser().parseFromString(
                            html,
                            'text/html'
                        );

                        const newResults = parsed.getElementById(
                            'userSearchResults'
                        );

                        const newPagination = parsed.getElementById(
                            'userSearchPagination'
                        );

                        if (newResults && newPagination) {
                            results.innerHTML = newResults.innerHTML;
                            pagination.innerHTML = newPagination.innerHTML;

                            window.history.replaceState(
                                {},
                                '',
                                url.pathname + url.search
                            );
                        }

                    })
                    .catch(error => {
                        if (error.name !== 'AbortError') {
                            console.error('Pagination error:', error);
                        }
                    });

            });

        });
    </script>
@endpush