<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\RequestController as AdminRequestController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\RequestController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\VoteController;
use App\Http\Controllers\User\MusicSearchController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\MoreController;

use App\Http\Controllers\PublicQueueController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\EventHistoryController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\UserConnectionController;
use App\Http\Controllers\UserSearchController;
use App\Http\Controllers\FollowRequestController;
use App\Http\Controllers\Auth\GoogleController;

// AUTHENTICATION
Auth::routes();
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->middleware('guest')
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->middleware('guest')
    ->name('google.callback');

// HOME
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role === 'Admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
});


// PUBLIC ROUTES
Route::get('/queue', [PublicQueueController::class, 'index'])
    ->name('public.queue');

Route::get('/users/search', [UserSearchController::class, 'index'])
    ->name('users.search');

Route::get('/users/{username}', [PublicProfileController::class, 'show'])
    ->where('username', '[A-Za-z0-9_]+')
    ->name('public.profile');

Route::get('/users/{username}/followers', [UserConnectionController::class, 'followers'])
    ->where('username', '[A-Za-z0-9_]+')
    ->name('public.followers');

Route::get('/users/{username}/following', [UserConnectionController::class, 'following'])
    ->where('username', '[A-Za-z0-9_]+')
    ->name('public.following');

Route::post('/follow-requests/{followRequest}/accept', [FollowRequestController::class, 'accept'])
    ->name('follow-requests.accept');

Route::delete('/follow-requests/{followRequest}/decline', [FollowRequestController::class, 'decline'])
    ->name('follow-requests.decline');


// AUTHENTICATED ROUTES
Route::middleware(['auth'])->group(function () {

    // ADMIN ROUTES
    Route::middleware(['role:Admin'])->group(function () {

        // Dashboard
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Events
        Route::get('/admin/events', [EventController::class, 'index'])
            ->name('admin.events.index');

        Route::get('/admin/events/create', [EventController::class, 'create'])
            ->name('admin.events.create');

        Route::post('/admin/events', [EventController::class, 'store'])
            ->name('admin.events.store');

        Route::get('/admin/events/{event}/edit', [EventController::class, 'edit'])
            ->name('admin.events.edit');

        Route::put('/admin/events/{event}', [EventController::class, 'update'])
            ->name('admin.events.update');

        Route::patch('/admin/events/{event}/toggle', [EventController::class, 'toggleStatus'])
            ->name('admin.events.toggle');

        Route::delete('/admin/events/{event}', [EventController::class, 'destroy'])
            ->name('admin.events.destroy');


        // Song Requests
        Route::get('/admin/requests', [AdminRequestController::class, 'index'])
            ->name('admin.requests.index');

        Route::patch('/admin/requests/{songRequest}/status', [AdminRequestController::class, 'updateStatus'])
            ->name('admin.requests.status');

        Route::patch('/admin/requests/{songRequest}/played', [AdminRequestController::class, 'markAsPlayed'])
            ->name('admin.requests.played');

        Route::get('/admin/requests/{songRequest}/history', [AdminRequestController::class, 'history'])
            ->name('admin.requests.history');

        Route::patch('/admin/requests/{songRequest}/playing', [AdminRequestController::class, 'startPlaying'])
            ->name('admin.requests.playing');

        Route::patch('/admin/requests/reorder', [AdminRequestController::class, 'reorder'])
            ->name('admin.requests.reorder');

        Route::delete('/admin/requests/{songRequest}', [AdminRequestController::class, 'destroy'])
            ->name('admin.requests.destroy');


        // User Management
        Route::get('/admin/users', [AdminUserController::class, 'index'])
            ->name('admin.users.index');

        Route::get('/admin/users/{user}', [AdminUserController::class, 'show'])
            ->name('admin.users.show');

        Route::patch('/admin/users/{user}/role', [AdminUserController::class, 'updateRole'])
            ->name('admin.users.role');

        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('admin.users.destroy');

    });


    // USER ROUTES
    Route::middleware(['role:User,Admin'])->group(function () {

        // Dashboard
        Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
            ->name('user.dashboard');


        // Song Requests
        Route::get('/user/requests/create', [RequestController::class, 'create'])
            ->name('user.requests.create');

        Route::post('/user/requests', [RequestController::class, 'store'])
            ->name('user.requests.store');

        Route::get('/user/requests/history', [RequestController::class, 'history'])
            ->name('user.requests.history');

        Route::post('/user/requests/{songRequest}/vote', [VoteController::class, 'store'])
            ->name('user.requests.vote');

        Route::delete('/user/requests/{songRequest}/vote', [VoteController::class, 'destroy'])
            ->name('user.requests.unvote');


        // Notifications
        Route::get('/user/notifications', [NotificationController::class, 'index'])
            ->name('user.notifications.index');

        Route::patch('/user/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('user.notifications.read');


        // Music Search
        Route::get('/user/music/search', [MusicSearchController::class, 'index'])
            ->name('user.music.search');


        // Profile
        Route::get('/user/profile', [ProfileController::class, 'index'])
            ->name('user.profile');

        Route::get('/edit/profile/information', [ProfileController::class, 'editInformation'])
            ->name('user.profile.information');

        Route::put('/user/profile/information', [ProfileController::class, 'updateInformation'])
            ->name('user.profile.information.update');

        Route::delete('/user/profile/avatar', [ProfileController::class, 'destroyAvatar'])
            ->name('user.profile.avatar.destroy');


        // Event History
        Route::get('/user/events', [EventHistoryController::class, 'index'])
            ->name('user.events.index');

        Route::get('/events/{event}/played-songs', [EventHistoryController::class, 'show'])
            ->name('events.played-songs');


        // Follow System
        Route::post('/users/{user}/follow', [FollowController::class, 'store'])
            ->name('users.follow');

        Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])
            ->name('users.unfollow');

        // More
        Route::get('/user/more', [MoreController::class, 'index'])
            ->name('user.more.index');

        Route::patch('/user/more/privacy', [MoreController::class, 'updatePrivacy'])
            ->name('user.more.privacy');

        Route::put('/user/more/password', [MoreController::class, 'updatePassword'])
            ->name('user.more.password');

        Route::delete('/user/more/clear-data', [MoreController::class, 'clearData'])
            ->name('user.more.clear-data');

        Route::delete('/user/more/delete-account', [MoreController::class, 'deleteAccount'])
            ->name('user.more.delete-account');

    });

});
