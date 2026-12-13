<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\SongRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::where('role', 'User')->count(),
            'events' => Event::count(),
            'requests' => SongRequest::count(),
            'pending' => SongRequest::where('status', 'pending')->count(),
            'approved' => SongRequest::where('status', 'approved')->count(),
            'playing' => SongRequest::where('status', 'playing')->count(),
            'played' => SongRequest::where('status', 'played')->count(),
            'rejected' => SongRequest::where('status', 'rejected')->count(),
        ];

        $latestRequests = SongRequest::with(['user', 'event'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestRequests'));
    }
}
