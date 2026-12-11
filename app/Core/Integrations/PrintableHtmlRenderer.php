<?php

namespace App\Core\Integrations;

use App\Core\Contracts\PdfRenderer;

/**
 * Renderer default: membungkus HTML dengan stylesheet cetak A4
 * sehingga browser dapat "Print → Save as PDF" tanpa dependency tambahan
 * (prd.md M4-07, keputusan D8).
 */
class PrintableHtmlRenderer implements PdfRenderer
{
    public function render(string $html, array $options = []): string
    {
        $paper = $options['paper'] ?? 'A4';

        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dokumen</title>
<style>
  @page { size: {$paper}; margin: 18mm; }
  body { font-family: "DejaVu Sans", Arial, Helvetica, sans-serif; color: #111; font-size: 12pt; line-height: 1.5; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
  .no-border td { border: none; }
  .text-center { text-align: center; }
  .text-right { text-align: right; }
  @media print { .no-print { display: none; } }
</style>
</head>
<body>
{$html}
</body>
</html>
HTML;
    }
}
