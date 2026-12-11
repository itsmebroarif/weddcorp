<?php

namespace App\Core\Integrations;

use App\Core\Contracts\CalendarEvent;
use Carbon\Carbon;

/**
 * Builder URL "Add to Google Calendar" (murni, tanpa HTTP).
 * Dipakai oleh LinkOnlyCalendarGateway dan LeadAutomationService.
 */
final class GoogleCalendarLinkBuilder
{
    public static function build(CalendarEvent $event): string
    {
        $start = $event->start->copy()->setTimezone(new \DateTimeZone('UTC'));
        $end = $event->effectiveEnd()->copy()->setTimezone(new \DateTimeZone('UTC'));

        $query = http_build_query([
            'action' => 'TEMPLATE',
            'text' => $event->title,
            'dates' => $start->format('Ymd\THis\Z').'/'.$end->format('Ymd\THis\Z'),
            'details' => $event->description ?? '',
            'location' => $event->location ?? '',
        ]);

        return 'https://calendar.google.com/calendar/render?'.$query;
    }

    /**
     * Event bawaan untuk konsultasi awal: H+1 pukul 10.00 (atau jadwal klien).
     */
    public static function consultationEvent(
        string $groomName,
        string $brideName,
        \DateTimeInterface $meetingDate,
        ?string $venue = null,
    ): CalendarEvent {
        $start = Carbon::instance(
            \DateTime::createFromInterface($meetingDate)
        );

        return new CalendarEvent(
            title: "Konsultasi Awal: {$groomName} & {$brideName}",
            start: $start,
            end: $start->copy()->addHour(),
            location: $venue,
            description: 'Konsultasi awal bersama WedFlow CRM.',
        );
    }
}
