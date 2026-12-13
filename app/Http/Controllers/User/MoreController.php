<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SongRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class MoreController extends Controller
{
    public function index()
    {
        return view('user.more.index');
    }

    public function updatePrivacy(Request $request)
    {
        $validated = $request->validate([
            'is_private' => ['required', 'boolean'],
        ]);

        $request->user()->update([
            'is_private' => $validated['is_private'],
        ]);

        return back()->with('success', 'Privacy settings updated.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    private function clearUserActivity(User $user): void
    {
        DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $user->id)
            ->delete();

        DB::table('song_request_votes')
            ->where('user_id', $user->id)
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
    }

    public function clearData(Request $request)
    {
        $user = $request->user();

        DB::transaction(function () use ($user) {
            $this->clearUserActivity($user);
        });

        return back()->with(
            'success',
            'Your activity data has been cleared.'
        );
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if (
            $user->role === 'Admin'
            && User::where('role', 'Admin')->count() <= 1
        ) {
            return back()->with(
                'error',
                'The last Admin account cannot be deleted.'
            );
        }

        $avatar = $user->avatar;

        DB::transaction(function () use ($user) {
            $this->clearUserActivity($user);

            $user->delete();
        });

        if ($avatar) {
            Storage::disk('public')->delete($avatar);
        }

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Your account has been permanently deleted.'
            );
    }
}
