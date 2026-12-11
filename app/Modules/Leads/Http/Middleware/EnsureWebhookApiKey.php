<?php

namespace App\Modules\Leads\Http\Middleware;

use App\Modules\Settings\Services\SettingService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Autentikasi webhook lead via header `X-CRM-API-KEY` (prd.md M1-02).
 *
 * Fail-closed: bila API key belum dikonfigurasi, SEMUA request ditolak.
 * Perbandingan memakai hash_equals (anti timing attack).
 */
class EnsureWebhookApiKey
{
    public function __construct(private readonly SettingService $settings) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expected = $this->settings->webhookApiKey();
        $provided = (string) $request->header('X-CRM-API-KEY', '');

        if ($expected === '' || $provided === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'API key tidak valid.'], 401);
        }

        return $next($request);
    }
}
