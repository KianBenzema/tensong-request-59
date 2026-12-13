<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SongRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $requests = SongRequest::where('user_id', $user->id);

        $stats = [
            'total' => (clone $requests)->count(),
            'pending' => (clone $requests)->where('status', 'pending')->count(),
            'approved' => (clone $requests)->where('status', 'approved')->count(),
            'played' => (clone $requests)->where('status', 'played')->count(),
        ];

        $recentRequests = SongRequest::where('user_id', $user->id)
            ->with('event')
            ->latest()
            ->limit(5)
            ->get();

        $unreadNotifications = $user->unreadNotifications()->count();

        return view('user.dashboard', compact(
            'stats',
            'recentRequests',
            'unreadNotifications'
        ));
    }
}
