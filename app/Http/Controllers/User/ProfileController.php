<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return redirect()->route('user.profile.information');
    }

    public function editInformation()
    {
        return view('user.profile.information');
    }

    public function updateInformation(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/^[a-zA-Z0-9_]+$/',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $validated['username'] = strtolower($validated['username']);

        // Remove uploaded file from the normal user update data.
        unset($validated['profile_photo']);

        // Update personal information.
        $user->update($validated);

        // Update profile picture if a new one was selected.
        if ($request->hasFile('profile_photo')) {
            $oldAvatar = $user->avatar;

            $newAvatar = $request->file('profile_photo')
                ->store('avatars', 'public');

            $user->update([
                'avatar' => $newAvatar,
            ]);

            if ($oldAvatar && Storage::disk('public')->exists($oldAvatar)) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        return redirect()
            ->route('public.profile', $user->username)
            ->with('success', 'Profile successfully updated.');
    }

    public function destroyAvatar(Request $request)
    {
        $user = $request->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);

            $user->update([
                'avatar' => null,
            ]);
        }

        return redirect()
            ->route('public.profile', $user->username)
            ->with('success', 'Profile picture successfully removed.');
    }
}
