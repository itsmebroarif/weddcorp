<?php

use App\Modules\Notifications\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notificationLog}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/{notificationLog}/retry', [NotificationController::class, 'retry'])->name('notifications.retry');
});
