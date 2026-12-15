<?php

use App\Core\Contracts\WhatsappGatewayConfig;
use App\Modules\Settings\Http\Controllers\AccountController;
use App\Modules\Settings\Http\Controllers\SettingController;
use App\Modules\Settings\Services\SettingService;
use App\Modules\Settings\Support\WhatsappGatewayConfig as SettingsWhatsappGatewayConfig;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Composition root modul Settings
|--------------------------------------------------------------------------
| AppServiceProvider (Core/Providers) hanya mengikat kontrak integrasi umum;
| modul Settings menyediakan implementasi WhatsappGatewayConfig sehingga
| HttpWhatsappSender (Core) dapat membaca wa_* dari tabel settings.
| Otorisasi memakai gate dari tbl_role, bukan middleware role statis.
*/

app()->singleton(SettingService::class);
app()->bind(WhatsappGatewayConfig::class, SettingsWhatsappGatewayConfig::class);

Route::middleware('auth')->group(function (): void {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/api-key/rotate', [SettingController::class, 'rotateApiKey'])->name('settings.api-key.rotate');
    Route::post('/settings/test/whatsapp', [SettingController::class, 'testWhatsapp'])->name('settings.test.whatsapp');
    Route::post('/settings/reset-data', [SettingController::class, 'resetData'])->name('settings.reset-data');

    Route::get('/settings/accounts', [AccountController::class, 'index'])->name('settings.accounts.index');
    Route::get('/settings/accounts/create', [AccountController::class, 'create'])->name('settings.accounts.create');
    Route::post('/settings/accounts', [AccountController::class, 'store'])->name('settings.accounts.store');
    Route::get('/settings/accounts/{account}/edit', [AccountController::class, 'edit'])->name('settings.accounts.edit');
    Route::put('/settings/accounts/{account}', [AccountController::class, 'update'])->name('settings.accounts.update');
    Route::post('/settings/accounts/{account}/reset-password', [AccountController::class, 'resetPassword'])->name('settings.accounts.reset-password');
    Route::post('/settings/accounts/{account}/toggle-active', [AccountController::class, 'toggleActive'])->name('settings.accounts.toggle-active');

    Route::put('/settings/roles/{role}/permissions', [AccountController::class, 'updatePermissions'])->name('settings.roles.permissions');
});
