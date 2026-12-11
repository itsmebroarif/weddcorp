<?php

use App\Modules\Leads\Http\Controllers\WebhookTesterController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/webhook-tester', [WebhookTesterController::class, 'show'])->name('leads.tester.show');
    Route::post('/webhook-tester', [WebhookTesterController::class, 'run'])->name('leads.tester.run');
});
