<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AdminReplyController;
use Modules\Admin\Http\Controllers\AuthController;
use Modules\Admin\Http\Controllers\ChatController;
use Modules\Admin\Http\Controllers\ChunkController;
use Modules\Admin\Http\Controllers\DashboardController;
use Modules\Admin\Http\Controllers\DocumentController;
use Modules\Admin\Http\Controllers\MessageController;
use Modules\Admin\Http\Controllers\OperatorController;
use Modules\Admin\Http\Controllers\UserController;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.post');
    });

    Route::middleware('admin.auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::middleware('admin.restrict_operator')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            Route::resource('documents', DocumentController::class)
                ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
            Route::post('documents/{document}/reembed', [DocumentController::class, 'reembed'])
                ->name('documents.reembed');

            Route::resource('documents.chunks', ChunkController::class)
                ->only(['create', 'store', 'edit', 'update', 'destroy']);

            Route::resource('users', UserController::class)
                ->only(['index', 'edit', 'update', 'destroy']);
        });

        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');

        Route::middleware('admin.super')->group(function () {
            Route::resource('operators', OperatorController::class)->except(['show']);
        });

        Route::resource('chats', ChatController::class)
            ->only(['index', 'show']);

        Route::delete('chats/{chat}', [ChatController::class, 'destroy'])
            ->name('chats.destroy');

        Route::post('chats/{chat}/assign', [ChatController::class, 'assign'])
            ->name('chats.assign');
        Route::post('chats/{chat}/take', [ChatController::class, 'take'])
            ->name('chats.take');
        Route::post('chats/{chat}/status', [ChatController::class, 'updateStatus'])
            ->name('chats.status');

        Route::delete('chats/{chat}/messages/{message}', [MessageController::class, 'destroy'])
            ->name('chats.messages.destroy');
        Route::delete('chats/{chat}/messages', [MessageController::class, 'destroyAll'])
            ->name('chats.messages.destroyAll');

        Route::post('chats/{chat}/reply', [AdminReplyController::class, 'reply'])
            ->name('chats.reply');
    });
});
