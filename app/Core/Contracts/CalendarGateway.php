<?php

namespace App\Core\Contracts;

/**
 * Kontrak integrasi Google Calendar (prd.md B2, M1-06/M1-07).
 *
 * Implementasi default: App\Core\Integrations\LinkOnlyCalendarGateway
 * (hanya membuat link "Add to Google Calendar" — fallback tanpa API).
 * Bila dependency `google/apiclient` disetujui, cukup implement interface ini
 * dan ikat ulang di AppServiceProvider.
 */
interface CalendarGateway
{
    /**
     * Buat event sungguhan via API. Mengembalikan external id event,
     * atau null bila gagal/tidak didukung (pemanggil jatuh ke link()).
     */
    public function createEvent(CalendarEvent $event): ?string;

    /**
     * Link publik "Add to Google Calendar" — selalu tersedia (fallback).
     */
    public function link(CalendarEvent $event): string;
}
