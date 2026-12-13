
<div>

    <div class="admin-users-result-heading" id="adminUsersResultsHeading">

        <div>
            <h3>
                @if($search !== '')
                    Search Results
                @else
                    All Accounts
                @endif
            </h3>

            <p>
                {{ number_format($users->total()) }}
                {{ Str::plural('account', $users->total()) }} found
            </p>
        </div>

    </div>

    <div id="adminUsersResults" class="admin-users-results">

        <div class="admin-users-table-wrapper">

            <table class="admin-users-table">

                <thead>
                    <tr>
                        <th>Account</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Requests</th>
                        <th>Joined</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>
                            <td>
                                <div class="admin-user-account">

                                    <div class="admin-user-avatar">
                                        @if($user->avatar)
                                            <img
                                                src="{{ asset('storage/' . $user->avatar) }}"
                                                alt="{{ $user->name }}"
                                                loading="lazy"
                                            >
                                        @else
                                            <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        @endif
                                    </div>

                                    <div class="admin-user-identity">
                                        <strong>{{ $user->name }}</strong>
                                        <span>{{ '@' . $user->username }}</span>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="admin-user-role {{ $user->role === 'Admin' ? 'is-admin' : 'is-user' }}">
                                    {{ $user->role }}
                                </span>
                            </td>

                            <td>{{ number_format($user->song_request_submissions_count) }}</td>

                            <td>{{ $user->created_at?->format('d M Y') }}</td>

                            <td>
                                <a
                                    href="{{ route('admin.users.show', $user) }}"
                                    class="admin-user-view"
                                    aria-label="View {{ $user->name }}"
                                >
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="admin-users-empty">
                                    <i class="bi bi-people"></i>

                                    <strong>
                                        @if($search !== '')
                                            No accounts found
                                        @else
                                            No accounts available
                                        @endif
                                    </strong>

                                    <span>
                                        @if($search !== '')
                                            Try another name, username, or email.
                                        @else
                                            There are no accounts to display yet.
                                        @endif
                                    </span>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="admin-users-pagination" id="adminUsersPagination">

        @if($users->hasPages())
            {{ $users->links() }}
        @endif

    </div>

</div>
