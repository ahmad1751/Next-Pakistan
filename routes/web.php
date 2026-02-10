<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

    // Admin Authentication Routes
    Route::prefix('admin')->middleware('guest')->group(function () {
        Route::get('/login', [App\Http\Controllers\AdminAuthController::class, 'showLogin'])->name('admin.login');
        Route::post('/login', [App\Http\Controllers\AdminAuthController::class, 'login']);
        Route::get('/register', [App\Http\Controllers\AdminAuthController::class, 'showRegister'])->name('admin.register');
        Route::post('/register', [App\Http\Controllers\AdminAuthController::class, 'register']);
    });

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



    // Role specific dashboards and routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
        
        // Admin User Management Routes
        Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
        Route::delete('/admin/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
        
        Route::get('/admin/ads', [App\Http\Controllers\AdvertisementController::class, 'index'])->name('admin.ads.index');
        Route::patch('/admin/ads/{advertisement}', [App\Http\Controllers\AdvertisementController::class, 'updateStatus'])->name('admin.ads.updateStatus');
        Route::delete('/admin/ads/{advertisement}', [App\Http\Controllers\AdvertisementController::class, 'destroy'])->name('admin.ads.destroy');
        Route::get('/admin/community', [App\Http\Controllers\Admin\CommunityController::class, 'index'])->name('admin.community.index');
        Route::patch('/admin/community/{post}', [App\Http\Controllers\Admin\CommunityController::class, 'updateStatus'])->name('admin.community.updateStatus');
        Route::delete('/admin/community/{post}', [App\Http\Controllers\Admin\CommunityController::class, 'destroy'])->name('admin.community.destroy');
        Route::get('/admin/datasets', [App\Http\Controllers\DatasetController::class, 'adminIndex'])->name('admin.datasets.index');
        Route::get('/admin/datasets/create', [App\Http\Controllers\DatasetController::class, 'create'])->name('admin.datasets.create');
        Route::post('/admin/datasets', [App\Http\Controllers\DatasetController::class, 'store'])->name('admin.datasets.store');
        Route::delete('/admin/datasets/{dataset}', [App\Http\Controllers\DatasetController::class, 'destroy'])->name('admin.datasets.destroy');
    });

    // Public/Shared Routes (Authenticated)
    Route::get('/datasets', [App\Http\Controllers\DatasetController::class, 'index'])->name('datasets.index');

    Route::middleware(['role:organization'])->group(function () {
        Route::view('/organization/dashboard', 'organization.dashboard')->name('organization.dashboard');
        Route::get('/organization/ads', [App\Http\Controllers\AdvertisementController::class, 'index'])->name('organization.ads.index');
        Route::get('/organization/ads/create', [App\Http\Controllers\AdvertisementController::class, 'create'])->name('organization.ads.create');
        Route::post('/organization/ads', [App\Http\Controllers\AdvertisementController::class, 'store'])->name('organization.ads.store');
        Route::delete('/organization/ads/{advertisement}', [App\Http\Controllers\AdvertisementController::class, 'destroy'])->name('organization.ads.destroy');
    });

    Route::middleware(['role:teacher'])->group(function () {
        Route::view('/teacher/dashboard', 'teacher.dashboard')->name('teacher.dashboard');
        Route::get('/teacher/resources/create', [App\Http\Controllers\ResourceController::class, 'create'])->name('teacher.resources.create');
        Route::post('/teacher/resources', [App\Http\Controllers\ResourceController::class, 'store'])->name('teacher.resources.store');
    });

    Route::middleware(['role:student'])->group(function () {
        Route::view('/student/dashboard', 'student.dashboard')->name('student.dashboard');
    });

    // Public/Shared Routes (Authenticated)
    Route::get('/datasets', [App\Http\Controllers\DatasetController::class, 'index'])->name('datasets.index');
    Route::get('/resources', [App\Http\Controllers\ResourceController::class, 'index'])->name('resources.index');
    Route::delete('/resources/{resource}', [App\Http\Controllers\ResourceController::class, 'destroy'])->name('resources.destroy');

    // Community Routes
    Route::get('/community', [App\Http\Controllers\CommunityController::class, 'index'])->name('community.index');
    Route::get('/community/create', [App\Http\Controllers\PostController::class, 'create'])->name('community.create');
    Route::post('/community', [App\Http\Controllers\PostController::class, 'store'])->name('community.store');
    Route::get('/community/{post}', [App\Http\Controllers\PostController::class, 'show'])->name('community.show');
    Route::delete('/community/{post}', [App\Http\Controllers\PostController::class, 'destroy'])->name('community.destroy');
    
    // Comments & Likes
    Route::post('/community/{post}/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/community/{post}/like', [App\Http\Controllers\LikeController::class, 'toggle'])->name('likes.toggle');

    // Friends
    Route::get('/friends', [App\Http\Controllers\FriendshipController::class, 'index'])->name('friends.index');
    Route::post('/friends/{user}', [App\Http\Controllers\FriendshipController::class, 'sendRequest'])->name('friends.add');
    Route::patch('/friends/{friendship}/accept', [App\Http\Controllers\FriendshipController::class, 'acceptRequest'])->name('friends.accept');
    Route::delete('/friends/{friendship}/reject', [App\Http\Controllers\FriendshipController::class, 'rejectRequest'])->name('friends.reject');
    
    Route::get('/ads', [App\Http\Controllers\AdvertisementController::class, 'index'])->name('ads.index');

    // Profile Routes
    Route::get('/profile/search', [App\Http\Controllers\ProfileController::class, 'search'])->name('profile.search');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/{user}', [App\Http\Controllers\ProfileController::class, 'publicProfile'])->name('profile.show');
});

