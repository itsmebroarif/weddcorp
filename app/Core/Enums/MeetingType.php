<?php

namespace App\Core\Enums;

/**
 * Jenis pertemuan dengan klien (meetings.type).
 */
enum MeetingType: string
{
    case Initial = 'initial';
    case FollowUp = 'follow_up';
    case Survey = 'survey';
    case Closing = 'closing';
    case Coordination = 'coordination';

    public function label(): string
    {
        return match ($this) {
            self::Initial => 'Konsultasi Awal',
            self::FollowUp => 'Follow Up',
            self::Survey => 'Survei Lokasi',
            self::Closing => 'Closing',
            self::Coordination => 'Koordinasi',
        };
    }
}
