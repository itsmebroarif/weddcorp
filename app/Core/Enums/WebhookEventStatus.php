<?php

namespace App\Core\Enums;

/**
 * Status pemrosesan masukan webhook (webhook_events.status).
 */
enum WebhookEventStatus: string
{
    case Received = 'received';
    case Processed = 'processed';
    case Duplicate = 'duplicate';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Diterima',
            self::Processed => 'Diproses',
            self::Duplicate => 'Duplikat',
            self::Failed => 'Gagal',
        };
    }
}
