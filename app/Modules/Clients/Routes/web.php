<?php

use App\Modules\Clients\Http\Controllers\AgendaController;
use App\Modules\Clients\Http\Controllers\ClientController;
use App\Modules\Clients\Http\Controllers\ClientPortalController;
use App\Modules\Clients\Http\Controllers\ClientVendorController;
use App\Modules\Clients\Http\Controllers\GuestController;
use App\Modules\Clients\Http\Controllers\MeetingController;
use App\Modules\Clients\Http\Controllers\RundownController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::post('/clients/{client}/status', [ClientController::class, 'transition'])->name('clients.status');

    // Kanban agenda per project wedding
    Route::get('/clients/{client}/agenda', [AgendaController::class, 'index'])->name('clients.agenda.index');
    Route::get('/clients/{client}/agenda/create', [AgendaController::class, 'create'])->name('clients.agenda.create');
    Route::post('/clients/{client}/agenda', [AgendaController::class, 'store'])->name('clients.agenda.store');
    Route::get('/clients/{client}/agenda/{agendaItem}/edit', [AgendaController::class, 'edit'])->name('clients.agenda.edit');
    Route::put('/clients/{client}/agenda/{agendaItem}', [AgendaController::class, 'update'])->name('clients.agenda.update');
    Route::delete('/clients/{client}/agenda/{agendaItem}', [AgendaController::class, 'destroy'])->name('clients.agenda.destroy');
    Route::post('/clients/{client}/agenda/{agendaItem}/status', [AgendaController::class, 'transition'])->name('clients.agenda.status');

    Route::post('/clients/{client}/meetings', [MeetingController::class, 'store'])->name('clients.meetings.store');
    Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])->name('clients.meetings.update');
    Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('clients.meetings.destroy');

    Route::post('/clients/{client}/rundowns', [RundownController::class, 'store'])->name('clients.rundowns.store');
    Route::put('/rundowns/{rundown}', [RundownController::class, 'update'])->name('clients.rundowns.update');
    Route::delete('/rundowns/{rundown}', [RundownController::class, 'destroy'])->name('clients.rundowns.destroy');

    Route::post('/clients/{client}/guests', [GuestController::class, 'store'])->name('clients.guests.store');
    Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('clients.guests.update');
    Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('clients.guests.destroy');

    Route::post('/clients/{client}/vendors', [ClientVendorController::class, 'store'])->name('clients.vendors.store');
    Route::put('/client-vendors/{clientVendor}', [ClientVendorController::class, 'update'])->name('clients.vendors.update');
    Route::delete('/client-vendors/{clientVendor}', [ClientVendorController::class, 'destroy'])->name('clients.vendors.destroy');
});

Route::get('/client-portal/{uuid}', [ClientPortalController::class, 'show'])
    ->whereUuid('uuid')
    ->middleware('throttle:60,1')
    ->name('clients.portal');
