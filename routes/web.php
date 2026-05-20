<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MessageRequestController;
use App\Http\Controllers\SnapController;
use App\Http\Controllers\UserSearchController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('chat.index')
        : view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('chat.index'))->name('dashboard');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/discover', [ChatController::class, 'discover'])->name('chat.discover');
    Route::get('/chat/requests', [ChatController::class, 'requests'])->name('chat.requests');
    Route::get('/chat/snaps', [ChatController::class, 'snaps'])->name('chat.snaps');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/profile', [ChatController::class, 'profile'])->name('profile.me');
    Route::get('/u/{vaultId}', [ChatController::class, 'profile'])->name('profile.show');

    Route::prefix('api')->group(function () {
        Route::get('/conversations', [ConversationController::class, 'index']);
        Route::post('/conversations/start', [ConversationController::class, 'start']);
        Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);

        Route::get('/conversations/{conversation}/messages', [MessageController::class, 'index']);
        Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store']);
        Route::get('/messages/{message}/media', [MessageController::class, 'download'])->name('messages.media');

        Route::get('/message-requests', [MessageRequestController::class, 'index']);
        Route::post('/message-requests', [MessageRequestController::class, 'store']);
        Route::post('/message-requests/{messageRequest}/accept', [MessageRequestController::class, 'accept']);
        Route::post('/message-requests/{messageRequest}/decline', [MessageRequestController::class, 'decline']);

        Route::get('/friends', [FriendController::class, 'index']);
        Route::post('/friends', [FriendController::class, 'store']);
        Route::delete('/friends/{user}', [FriendController::class, 'destroy']);

        Route::get('/users/search', [UserSearchController::class, 'search']);
        Route::get('/users/{vaultId}', [UserSearchController::class, 'show']);
        Route::post('/keys', [UserSearchController::class, 'storePublicKey']);

        Route::get('/snaps', [SnapController::class, 'index']);
        Route::post('/snaps', [SnapController::class, 'store']);
        Route::post('/snaps/{snap}/open', [SnapController::class, 'open']);
        Route::get('/snaps/{snap}/media', [SnapController::class, 'media'])->name('snaps.media');
    });

    Route::get('/profile/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
