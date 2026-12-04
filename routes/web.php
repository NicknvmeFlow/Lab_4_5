<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('players.index');
});

Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/players')->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

    Route::get('/feed', [FeedController::class, 'index'])->name('feed.index');

    Route::post('/friends/{user}', [FriendController::class, 'store'])->name('friends.store');
    Route::delete('/friends/{user}', [FriendController::class, 'destroy'])->name('friends.destroy');

    Route::post('/players/{player}/comments', [CommentController::class, 'store'])
        ->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // Корзина и действия администратора.
    Route::get('/admin/players/trashed', [PlayerController::class, 'trashed'])
        ->name('players.trashed');
    Route::patch('/admin/players/{player}/restore', [PlayerController::class, 'restore'])
        ->withTrashed()
        ->name('players.restore');
    Route::delete('/admin/players/{player}/force-delete', [PlayerController::class, 'forceDestroy'])
        ->withTrashed()
        ->name('players.force-destroy');
    Route::patch('/admin/players/restore-all', [PlayerController::class, 'restoreAll'])
        ->name('players.restore-all');
    Route::delete('/admin/players/force-delete-all', [PlayerController::class, 'forceDestroyAll'])
        ->name('players.force-destroy-all');

    Route::resource('players', PlayerController::class);
});

require __DIR__.'/auth.php';
