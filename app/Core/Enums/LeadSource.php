<?php

namespace App\Core\Enums;

/**
 * Asal prospek (lead source).
 */
enum LeadSource: string
{
    case LandingPage = 'landing_page';
    case Whatsapp = 'whatsapp';
    case Instagram = 'instagram';
    case Referral = 'referral';

    public function label(): string
    {
        return match ($this) {
            self::LandingPage => 'Landing Page',
            self::Whatsapp => 'WhatsApp',
            self::Instagram => 'Instagram',
            self::Referral => 'Referral',
        };
    }
}
