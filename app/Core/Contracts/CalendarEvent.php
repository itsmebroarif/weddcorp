<?php

namespace App\Core\Contracts;

use Carbon\CarbonInterface;

/**
 * DTO peristiwa kalender — dipakai CalendarGateway & link builder.
 */
final class CalendarEvent
{
    public function __construct(
        public readonly string $title,
        public readonly CarbonInterface $start,
        public readonly ?CarbonInterface $end = null,
        public readonly ?string $location = null,
        public readonly ?string $description = null,
    ) {}

    public function effectiveEnd(): CarbonInterface
    {
        return $this->end ?? $this->start->copy()->addHour();
    }
}
