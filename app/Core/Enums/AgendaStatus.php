<?php

namespace App\Core\Enums;

/**
 * Status kartu agenda pada papan Kanban project wedding.
 * Terpisah dari ClientStatus (pipeline klien).
 */
enum AgendaStatus: string
{
    case Registered = 'registered';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Terdaftar',
            self::InProgress => 'Sedang Dilaksanakan',
            self::Completed => 'Selesai Dilaksanakan',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Registered => 'fas fa-clipboard-list',
            self::InProgress => 'fas fa-tasks',
            self::Completed => 'fas fa-check-circle',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Registered => 'primary',
            self::InProgress => 'warning',
            self::Completed => 'success',
        };
    }

    /** @return list<AgendaStatus> */
    public static function ordered(): array
    {
        return [self::Registered, self::InProgress, self::Completed];
    }

    public function next(): ?self
    {
        return match ($this) {
            self::Registered => self::InProgress,
            self::InProgress => self::Completed,
            self::Completed => null,
        };
    }

    public function previous(): ?self
    {
        return match ($this) {
            self::Completed => self::InProgress,
            self::InProgress => self::Registered,
            self::Registered => null,
        };
    }
}
