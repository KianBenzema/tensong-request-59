<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\SongRequest;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $search = ltrim($search, '@');

        $role = $request->query('role', '');

        $users = User::query()
            ->withCount([
                'songRequestSubmissions',
                'followers',
                'following',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['User', 'Admin'], true), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        if ($request->ajax()) {
            return view('admin.users.partials.results', compact(
                'users',
                'search',
                'role'
            ));
        }

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'Admin')->count(),
            'users' => User::where('role', 'User')->count(),
        ];

        return view('admin.users.index', compact(
            'users',
            'search',
            'role',
            'stats'
        ));
    }

    public function show(User $user)
    {
        $user->loadCount([
            'songRequestSubmissions',
            'followers',
            'following',
            'songRequestVotes',
        ]);

        $recentRequests = $user->songRequestSubmissions()
            ->with('songRequest.event')
            ->latest()
            ->paginate(10);

        $playedCount = $user->songRequestSubmissions()
            ->whereHas('songRequest', function ($query) {
                $query->where('status', 'played');
            })
            ->count();

        return view('admin.users.show', compact(
            'user',
            'recentRequests',
            'playedCount'
        ));
    }

    public function updateRole(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['User', 'Admin'])],
        ]);

        if ($user->role === 'Admin' && $validated['role'] === 'User') {
            if (User::where('role', 'Admin')->count() <= 1) {
                return back()->with('error', 'The last Admin account cannot be demoted.');
            }
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'User role updated successfully.');
    }


    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if (
            $user->role === 'Admin'
            && User::where('role', 'Admin')->count() <= 1
        ) {
            return back()->with('error', 'The last Admin account cannot be deleted.');
        }

        $avatar = $user->avatar;

        DB::transaction(function () use ($user) {
            DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->id)
                ->delete();

            $requestIds = SongRequest::query()
                ->where('user_id', $user->id)
                ->orWhereHas('submissions', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->pluck('id');

            foreach ($requestIds as $requestId) {
                $songRequest = SongRequest::whereKey($requestId)
                    ->lockForUpdate()
                    ->first();

                if (!$songRequest) {
                    continue;
                }

                DB::table('song_request_votes')
                    ->where('song_request_id', $requestId)
                    ->where('user_id', $user->id)
                    ->delete();

                DB::table('song_request_submissions')
                    ->where('song_request_id', $requestId)
                    ->where('user_id', $user->id)
                    ->delete();

                if ((int) $songRequest->user_id === (int) $user->id) {
                    $replacement = DB::table('song_request_submissions')
                        ->where('song_request_id', $requestId)
                        ->orderBy('id')
                        ->value('user_id');

                    if ($replacement) {
                        $songRequest->update([
                            'user_id' => $replacement,
                        ]);
                    } else {
                        $songRequest->delete();
                    }
                }
            }

            $user->delete();
        });

        if ($avatar) {
            Storage::disk('public')->delete($avatar);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account deleted successfully.');
    }
}
