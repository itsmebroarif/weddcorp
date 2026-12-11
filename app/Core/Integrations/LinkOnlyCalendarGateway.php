<?php

namespace App\Core\Integrations;

use App\Core\Contracts\CalendarEvent;
use App\Core\Contracts\CalendarGateway;

/**
 * Fallback tanpa API: hanya menghasilkan link "Add to Google Calendar"
 * (prd.md M1-06). Dipakai sebagai implementasi default CalendarGateway.
 */
class LinkOnlyCalendarGateway implements CalendarGateway
{
    public function createEvent(CalendarEvent $event): ?string
    {
        // Tidak ada kredensial API → selalu gagal supaya pemanggil memakai link().
        return null;
    }

    public function link(CalendarEvent $event): string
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
}
