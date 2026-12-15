<?php

namespace App\Providers;

use App\Core\Contracts\CalendarGateway;
use App\Core\Contracts\PdfRenderer;
use App\Core\Contracts\WhatsappGatewayConfig;
use App\Core\Contracts\WhatsappSender;
use App\Core\Integrations\HttpWhatsappSender;
use App\Core\Integrations\LinkOnlyCalendarGateway;
use App\Core\Integrations\PrintableHtmlRenderer;
use App\Core\Support\Permissions;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Services\RolePermissionService;
use App\Modules\Payments\Events\PaymentRecorded;
use App\Modules\Payments\Listeners\NotifyPaymentRecorded;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bind interface integrasi ke implementasi default (composition root).
     * Modul hanya bergantung pada kontrak di App\Core\Contracts.
     */
    public function register(): void
    {
        $this->registerFactoryNames();
        $this->app->bind(WhatsappSender::class, function ($app): WhatsappSender {
            return new HttpWhatsappSender($app->make(WhatsappGatewayConfig::class));
        });

        $this->app->bind(CalendarGateway::class, LinkOnlyCalendarGateway::class);
        $this->app->bind(PdfRenderer::class, PrintableHtmlRenderer::class);
        $this->app->singleton(RolePermissionService::class);
    }

    public function boot(): void
    {
        // Pagination memakai view Bootstrap 4 (AdminLTE) — bukan Tailwind bawaan,
        // yang ikon SVG-nya tampil raksasa karena tidak ada CSS Tailwind.
        Paginator::useBootstrapFour();

        $this->registerGates();
        $this->registerRateLimiters();
        $this->registerListeners();
    }

    /**
     * Model modul (App\Modules\{X}\Models\{Y}) memakai factory datar di
     * database/factories/{Y}Factory — tanpa sub-namespace Modules.
     */
    private function registerFactoryNames(): void
    {
        Factory::guessFactoryNamesUsing(
            static fn (string $modelName): string => 'Database\\Factories\\'.class_basename($modelName).'Factory',
        );
    }

    /**
     * Pendaftaran listener event domain (prd.md M5-08).
     */
    private function registerListeners(): void
    {
        Event::listen(PaymentRecorded::class, NotifyPaymentRecorded::class);
    }

    /**
     * Seluruh gate dibaca dari tabel tbl_role (kolom 1/0), bukan hard-coded.
     */
    private function registerGates(): void
    {
        foreach (Permissions::ALL as $permission) {
            Gate::define($permission, static fn (User $user): bool => app(RolePermissionService::class)->allows($user, $permission));
        }
    }

    private function registerRateLimiters(): void
    {
        // Webhook lead: 30 request/menit/IP (prd.md M1-03).
        RateLimiter::for('lead-webhook', function ($request): Limit {
            return Limit::perMinute(30)->by($request->ip() ?? 'unknown');
        });

        // Login: 5 percobaan/menit per kombinasi email+IP.
        RateLimiter::for('login', function ($request): Limit {
            $email = strtolower((string) $request->input('email'));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });
    }
}
