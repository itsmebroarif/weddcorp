<?php

use App\Modules\Leads\Http\Controllers\Api\LeadWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/v1/leads/incoming', [LeadWebhookController::class, 'store'])
    ->middleware(['throttle:lead-webhook', 'webhook.apikey'])
    ->name('api.leads.incoming');
