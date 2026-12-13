<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserConnectionController extends Controller
{
    public function followers(string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $users = $user->followers()
            ->latest('follows.created_at')
            ->paginate(20);

        $type = 'Followers';

        return view('public-profile.connections', compact(
            'user',
            'users',
            'type'
        ));
    }

    public function following(string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $users = $user->following()
            ->latest('follows.created_at')
            ->paginate(20);

        $type = 'Following';

        return view('public-profile.connections', compact(
            'user',
            'users',
            'type'
        ));
    }
}