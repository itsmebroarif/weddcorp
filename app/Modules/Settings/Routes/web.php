<?php

use App\Core\Contracts\WhatsappGatewayConfig;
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
*/

app()->singleton(SettingService::class);
app()->bind(WhatsappGatewayConfig::class, SettingsWhatsappGatewayConfig::class);

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/api-key/rotate', [SettingController::class, 'rotateApiKey'])->name('settings.api-key.rotate');
    Route::post('/settings/test/whatsapp', [SettingController::class, 'testWhatsapp'])->name('settings.test.whatsapp');
});
