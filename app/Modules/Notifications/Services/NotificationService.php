<?php

namespace App\Modules\Notifications\Services;

use App\Core\Contracts\WhatsappSender;
use App\Core\Contracts\WhatsappSendResult;
use App\Core\Enums\NotificationChannel;
use App\Core\Enums\NotificationStatus;
use App\Modules\Clients\Models\Client;
use App\Modules\Notifications\Models\NotificationLog;

/**
 * Pencatatan & status notifikasi (prd.md M1-05/M1-10, kontrak B2).
 *
 * - channel + event wajib.
 * - channel internal (crm_internal) langsung berstatus Sent + sent_at.
 * - kanal WhatsApp dicatat dulu (Pending), lalu diperbarui setelah pengiriman.
 */
class NotificationService
{
    /**
     * @param  array<string, mixed>  $attrs
     */
    public function log(array $attrs): NotificationLog
    {
        $channel = $attrs['channel'] ?? NotificationChannel::CrmInternal;
        $channel = $channel instanceof NotificationChannel
            ? $channel
            : NotificationChannel::from((string) $channel);

        $attrs['channel'] = $channel;

        if (! isset($attrs['status'])) {
            $attrs['status'] = NotificationStatus::Pending;
        } elseif (! $attrs['status'] instanceof NotificationStatus) {
            $attrs['status'] = NotificationStatus::from((string) $attrs['status']);
        }

        if ($channel->isInternal() && $attrs['status'] !== NotificationStatus::Read) {
            $attrs['status'] = NotificationStatus::Sent;
            $attrs['sent_at'] = $attrs['sent_at'] ?? now();
        }

        return NotificationLog::create($attrs);
    }

    public function markRead(NotificationLog $log): NotificationLog
    {
        if ($log->channel === NotificationChannel::CrmInternal) {
            $log->read_at = now();
            $log->status = NotificationStatus::Read;
            $log->save();
        }

        return $log;
    }

    public function markAllRead(): int
    {
        return NotificationLog::query()
            ->unread()
            ->update([
                'status' => NotificationStatus::Read->value,
                'read_at' => now(),
            ]);
    }

    public function unreadCount(): int
    {
        return NotificationLog::query()->unread()->count();
    }

    /**
     * Kirim ulang notifikasi yang gagal (tombol "Kirim Ulang" di halaman notifikasi).
     *
     * Hanya kanal WhatsApp yang dapat dikirim ulang (gateway sudah tersedia);
     * kanal lain dikembalikan apa adanya dengan pesan galat.
     * Kegagalan tidak melempar exception (prd.md N4).
     */
    public function retry(NotificationLog $log): NotificationLog
    {
        if ($log->channel !== NotificationChannel::Whatsapp || $log->status === NotificationStatus::Sent) {
            return $log;
        }

        try {
            /** @var WhatsappSender $sender */
            $sender = app(WhatsappSender::class);

            $result = $sender->send((string) $log->recipient, (string) $log->body);
        } catch (\Throwable $exception) {
            $result = WhatsappSendResult::failed($exception->getMessage());
        }

        $log->status = $result->success ? NotificationStatus::Sent : NotificationStatus::Failed;
        $log->external_id = $result->externalId;
        $log->error_message = $result->error;
        $log->sent_at = $result->success ? now() : null;
        $log->retry_count = $log->retry_count + 1;
        $log->save();

        return $log;
    }

    /**
     * Kirim pesan WhatsApp dan catat hasilnya ke notification_logs.
     *
     * Kegagalan pengiriman TIDAK melempar exception (prd.md N4).
     *
     * @param  array<string, mixed>  $payload
     */
    public function notifyWhatsapp(?Client $client, string $event, string $to, string $message, array $payload = []): NotificationLog
    {
        $log = $this->log([
            'channel' => NotificationChannel::Whatsapp,
            'event' => $event,
            'client_id' => $client?->id,
            'recipient' => $to,
            'subject' => 'WhatsApp: '.$event,
            'body' => $message,
            'payload' => $payload,
            'status' => NotificationStatus::Pending,
        ]);

        try {
            /** @var WhatsappSender $sender */
            $sender = app(WhatsappSender::class);

            $result = $sender->send($to, $message);
        } catch (\Throwable $exception) {
            $result = WhatsappSendResult::failed($exception->getMessage());
        }

        $log->status = $result->success ? NotificationStatus::Sent : NotificationStatus::Failed;
        $log->external_id = $result->externalId;
        $log->error_message = $result->error;
        $log->sent_at = $result->success ? now() : null;
        $log->retry_count = $log->retry_count + ($result->success ? 0 : 1);
        $log->save();

        return $log;
    }
}
