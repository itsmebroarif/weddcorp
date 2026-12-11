<?php

namespace App\Core\Contracts;

/**
 * Hasil pengiriman satu pesan WhatsApp.
 */
final class WhatsappSendResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $externalId = null,
        public readonly ?string $error = null,
    ) {}

    public static function sent(?string $externalId = null): self
    {
        return new self(true, $externalId);
    }

    public static function failed(string $error): self
    {
        return new self(false, null, $error);
    }

    public static function skipped(string $reason): self
    {
        return new self(false, null, 'dilewati: '.$reason);
    }
}
