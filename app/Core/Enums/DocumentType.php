<?php

namespace App\Core\Enums;

/**
 * Jenis dokumen surat menyurat (document_templates.type, generated_documents.type).
 */
enum DocumentType: string
{
    case Quotation = 'quotation';
    case Spk = 'spk';
    case Invoice = 'invoice';
    case Kuitansi = 'kuitansi';
    case VendorAssignment = 'vendor_assignment';
    case Permit = 'permit';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Quotation => 'Quotation / Penawaran',
            self::Spk => 'SPK (Surat Perintah Kerja)',
            self::Invoice => 'Invoice',
            self::Kuitansi => 'Kuitansi',
            self::VendorAssignment => 'Surat Tugas Vendor',
            self::Permit => 'Surat Izin Keramaian',
            self::Custom => 'Kustom',
        };
    }

    /**
     * Prefix penomoran bawaan bila template tidak menentukan prefix.
     */
    public function defaultPrefix(): string
    {
        return match ($this) {
            self::Quotation => 'QT-WO',
            self::Spk => 'SPK-WO',
            self::Invoice => 'INV-WO',
            self::Kuitansi => 'KUIT-WO',
            self::VendorAssignment => 'TGS-WO',
            self::Permit => 'IZN-WO',
            self::Custom => 'DOC-WO',
        };
    }
}
