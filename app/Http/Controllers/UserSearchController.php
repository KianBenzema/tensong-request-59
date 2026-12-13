<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserSearchController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->query('q', ''));
        $search = ltrim($search, '@');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('username', 'like', $search . '%');
            })
            ->orderByRaw('LOWER(username) ASC')
            ->paginate(15)
            ->withQueryString();

        return view('public-profile.search', compact(
            'users',
            'search'
        ));
    }
}
