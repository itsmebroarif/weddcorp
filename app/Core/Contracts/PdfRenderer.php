<?php

namespace App\Core\Contracts;

/**
 * Kontrak renderer PDF (prd.md B2, M4-07 / keputusan D8).
 *
 * Implementasi default: App\Core\Integrations\PrintableHtmlRenderer
 * (HTML siap cetak — bebas dependency). Bila `barryvdh/laravel-dompdf`
 * disetujui, implement interface ini untuk menghasilkan berkas PDF.
 */
interface PdfRenderer
{
    /**
     * @param  array<string, mixed>  $options  mis. ['paper' => 'A4', 'orientation' => 'portrait']
     * @return string konten hasil render (HTML printable, atau bytes PDF bila renderer PDF)
     */
    public function render(string $html, array $options = []): string;
}
