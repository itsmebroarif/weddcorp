<?php

namespace App\Providers;

use App\Modules\Notifications\Models\NotificationLog;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

/**
 * Pendaftar route semua modul.
 *
 * - Routes/web.php tiap modul dimasukkan ke grup middleware `web`.
 * - Routes/api.php tiap modul dimasukkan ke grup `api` dengan prefix `api`.
 *
 * Modul baru cukup didaftarkan di config/modules.php tanpa menyentuh file ini.
 */
class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Nama-nama modul terdaftar (dari config/modules.php).
     *
     * @var list<string>
     */
    protected array $modules = [];

    public function boot(): void
    {
        $this->modules = config('modules.enabled', []);

        foreach ($this->modules as $module) {
            $this->loadModuleRoutes($module);
        }

        // Lonceng notifikasi selalu terisi di navbar & drawer (prd.md M1-05).
        View::composer(['partials.navbar', 'partials.sidebar', 'partials.bottom-nav'], function ($view): void {
            $view->with('unreadCount', NotificationLog::query()->unread()->count());
        });
    }

    /**
     * Daftar modul yang sedang aktif.
     *
     * @return list<string>
     */
    public function modules(): array
    {
        return $this->modules;
    }

    private function loadModuleRoutes(string $module): void
    {
        $routesPath = app_path('Modules/'.$module.'/Routes');

        $web = $routesPath.'/web.php';
        if (is_file($web)) {
            Route::middleware('web')->group($web);
        }

        $api = $routesPath.'/api.php';
        if (is_file($api)) {
            Route::middleware('api')->prefix('api')->group($api);
        }
    }
}
