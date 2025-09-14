<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FriendController;

Route::get('/', [PageController::class, 'dashboard'])->name('home');

Route::get('/dashboard', [PageController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');


//Route::view('dashboard', 'dashboard')


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->middleware('verified')->name('dashboard');
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{user}', [PageController::class, 'profile'])->name('profile.show');
    Route::post('/friends/{user}', [FriendController::class, 'store'])->name('friends.store');
    Route::get('/status', [PageController::class, 'status'])->name('status');
    Route::put('/friends/{user}', [FriendController::class, 'update'])->name('friends.update');
});

require __DIR__ . '/auth.php';
