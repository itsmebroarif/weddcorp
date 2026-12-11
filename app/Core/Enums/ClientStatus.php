<?php

namespace App\Core\Enums;

/**
 * Pipeline status klien. Transisi hanya boleh mengikuti allowedTransitions();
 * pelanggaran dibuang sebagai InvalidStatusTransition (prd.md M5-03).
 */
enum ClientStatus: string
{
    case Inquiry = 'inquiry';
    case Meeting = 'meeting';
    case Deal = 'deal';
    case Preparation = 'preparation';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * @return list<string> nilai status yang boleh dituju dari status ini
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Inquiry => [self::Meeting->value, self::Cancelled->value],
            self::Meeting => [self::Deal->value, self::Cancelled->value],
            self::Deal => [self::Preparation->value, self::Cancelled->value],
            self::Preparation => [self::Completed->value, self::Cancelled->value],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        if ($this === $next) {
            return false;
        }

        return in_array($next->value, $this->allowedTransitions(), true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Inquiry => 'Inquiry',
            self::Meeting => 'Meeting',
            self::Deal => 'Deal',
            self::Preparation => 'Persiapan',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function isTerminal(): bool
    {
        return $this->allowedTransitions() === [];
    }
}
