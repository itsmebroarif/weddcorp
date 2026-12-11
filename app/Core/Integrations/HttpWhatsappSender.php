<?php

namespace App\Core\Integrations;

use App\Core\Contracts\WhatsappGatewayConfig;
use App\Core\Contracts\WhatsappSender;
use App\Core\Contracts\WhatsappSendResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Pengirim WhatsApp generik via HTTP gateway (prd.md M1-08).
 *
 * - Timeout ≤ 5 detik (keputusan D6).
 * - Gagal/konfigurasi kosong → hasil `failed`/`skipped`, TIDAK melempar
 *   exception (gagal kirim tidak boleh membatalkan webhook — prd.md N4).
 * - Token tidak pernah ikut dicatat ke log.
 */
class HttpWhatsappSender implements WhatsappSender
{
    public function __construct(private readonly WhatsappGatewayConfig $config) {}

    public function send(string $phone, string $message): WhatsappSendResult
    {
        if (! $this->config->enabled()) {
            return WhatsappSendResult::skipped('gateway WhatsApp tidak diaktifkan di Settings');
        }

        $url = $this->config->url();
        $token = $this->config->token();

        if ($url === '' || $token === '') {
            return WhatsappSendResult::skipped('URL/token gateway belum dikonfigurasi');
        }

        try {
            $response = Http::timeout(5)
                ->withToken($token)
                ->acceptJson()
                ->post($url, [
                    'to' => $phone,
                    'message' => $message,
                ]);

            if ($response->failed()) {
                return WhatsappSendResult::failed('Gateway merespons HTTP '.$response->status());
            }

            $body = $response->json();
            $externalId = is_array($body)
                ? ($body['id'] ?? $body['data']['id'] ?? $body['message_id'] ?? null)
                : null;

            return WhatsappSendResult::sent(is_string($externalId) ? $externalId : null);
        } catch (\Throwable $exception) {
            return WhatsappSendResult::failed(
                Str::limit('Gagal menghubungi gateway: '.$exception->getMessage(), 200)
            );
        }
    }
}
