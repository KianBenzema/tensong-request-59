
@extends('layouts.app')

@section('title', 'User Management — TENSONG-REQUEST 59')

@section('content')
    <div class="admin-users-page">

        <x-page-header
            title="User Management"
            description="Manage accounts and monitor the TENSONG-REQUEST 59 community."
        />

        <div class="stats-grid">
            <div class="content-card">
                <span class="stat-label">Total Accounts</span>
                <strong class="stat-value">{{ number_format($stats['total']) }}</strong>
            </div>

            <div class="content-card">
                <span class="stat-label">Administrators</span>
                <strong class="stat-value">{{ number_format($stats['admins']) }}</strong>
            </div>

            <div class="content-card">
                <span class="stat-label">Regular Users</span>
                <strong class="stat-value">{{ number_format($stats['users']) }}</strong>
            </div>
        </div>

        <section class="content-card admin-users-card">

            <div class="admin-users-heading">
                <div>
                    <h2>All Accounts</h2>
                    <p>Search and manage registered accounts.</p>
                </div>
            </div>

            <form
                action="{{ route('admin.users.index') }}"
                method="GET"
                class="admin-users-filters"
                id="adminUsersSearchForm"
            >

                <div class="admin-users-search">
                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        name="search"
                        id="adminUsersSearchInput"
                        value="{{ $search }}"
                        placeholder="Search name, username, or email..."
                        autocomplete="off"
                        maxlength="100"
                    >
                </div>

                <select name="role" id="adminUsersRoleFilter" aria-label="Filter by role">
                    <option value="">All Roles</option>
                    <option value="Admin" @selected($role === 'Admin')>Admin</option>
                    <option value="User" @selected($role === 'User')>User</option>
                </select>

            </form>

            @include('admin.users.partials.results')

        </section>

    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('adminUsersSearchInput');
    const form = document.getElementById('adminUsersSearchForm');
    const roleFilter = document.getElementById('adminUsersRoleFilter');

    const heading = document.getElementById('adminUsersResultsHeading');
    const results = document.getElementById('adminUsersResults');
    const pagination = document.getElementById('adminUsersPagination');

    if (!input || !form || !roleFilter || !heading || !results || !pagination) {
        console.error('Admin user search elements not found.');
        return;
    }

    let timer = null;
    let controller = null;

    async function performSearch(url = null) {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        heading.classList.add('is-loading');
        results.classList.add('is-loading');

        let requestUrl;

        if (url) {
            requestUrl = url;
        } else {
            const search = input.value.trim().replace(/^@+/, '');
            const params = new URLSearchParams();

            if (search !== '') {
                params.set('search', search);
            }

            if (roleFilter.value !== '') {
                params.set('role', roleFilter.value);
            }

            requestUrl = form.action +
                (params.toString() ? '?' + params.toString() : '');
        }

        try {

            const response = await fetch(requestUrl, {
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

            const newHeading = parsed.getElementById('adminUsersResultsHeading');
            const newResults = parsed.getElementById('adminUsersResults');
            const newPagination = parsed.getElementById('adminUsersPagination');

            if (!newHeading || !newResults || !newPagination) {
                throw new Error('Search result elements are missing.');
            }

            heading.innerHTML = newHeading.innerHTML;
            results.innerHTML = newResults.innerHTML;
            pagination.innerHTML = newPagination.innerHTML;

            if (url) {
                const target = new URL(url, window.location.origin);

                input.value = target.searchParams.get('search') || '';
                roleFilter.value = target.searchParams.get('role') || '';
            }

            window.history.replaceState(
                {},
                '',
                requestUrl
            );

        } catch (error) {

            if (error.name !== 'AbortError') {
                console.error('Admin live search error:', error);
            }

        } finally {

            if (controller && !controller.signal.aborted) {
                heading.classList.remove('is-loading');
                results.classList.remove('is-loading');
            }
        }
    }

    input.addEventListener('input', function () {

        clearTimeout(timer);

        timer = setTimeout(function () {
            performSearch();
        }, 250);

    });

    roleFilter.addEventListener('change', function () {

        clearTimeout(timer);
        performSearch();

    });

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        clearTimeout(timer);
        performSearch();

    });

    document.addEventListener('click', function (event) {

        const link = event.target.closest(
            '#adminUsersPagination a'
        );

        if (!link) return;

        const url = new URL(link.href);

        if (url.pathname !== window.location.pathname) return;

        event.preventDefault();

        performSearch(url.toString());

    });

});
</script>
@endpush
