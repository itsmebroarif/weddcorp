<?php

namespace App\Core\Integrations;

use App\Core\Contracts\PdfRenderer;
use App\Core\Support\DocumentStyles;

/**
 * Renderer default: membungkus HTML dengan stylesheet surat A4
 * sehingga browser dapat "Print → Save as PDF" tanpa dependency tambahan
 * (prd.md M4-07, keputusan D8).
 */
class PrintableHtmlRenderer implements PdfRenderer
{
    /**
     * @param  array<string, mixed>  $options
     */
    public function render(string $html, array $options = []): string
    {
        $paper = $options['paper'] ?? 'A4';
        $styles = DocumentStyles::CSS;
        $company = is_array($options['company'] ?? null) ? $options['company'] : [];
        $letterhead = $this->letterhead($company);
        $footer = $this->footer($company);

        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dokumen</title>
<style>
  @page { size: {$paper}; margin: 16mm; }
  body { margin: 0; color: #111; font-size: 12px; }
  {$styles}
</style>
</head>
<body>
<main class="doc-paper">
{$letterhead}
<div class="doc-content">{$html}</div>
{$footer}
</main>
</body>
</html>
HTML;
    }

    /**
     * @param  array<string, mixed>  $company
     */
    private function letterhead(array $company): string
    {
        $name = e((string) ($company['name'] ?? config('app.name', 'WedFlow CRM')));
        $address = e((string) ($company['address'] ?? ''));
        $phone = e((string) ($company['phone'] ?? ''));
        $email = e((string) ($company['email'] ?? ''));
        $logo = (string) ($company['logo'] ?? '');

        $brandMark = $logo !== ''
            ? '<img class="doc-letterhead__logo" src="'.e($logo).'" alt="">'
            : '<span class="doc-letterhead__fallback">W</span>';

        $contact = trim($phone.' · '.$email, ' ·');

        return '<header class="doc-letterhead">'
            .'<div class="doc-letterhead__brand">'
            .$brandMark
            .'<div><div class="doc-letterhead__name">'.$name.'</div>'
            .'<div class="doc-letterhead__meta">'.$address.'</div></div>'
            .'</div>'
            .'<div class="doc-letterhead__contact">'.($contact !== '' ? '<strong>'.$contact.'</strong>' : '').'</div>'
            .'</header>';
    }

    /**
     * @param  array<string, mixed>  $company
     */
    private function footer(array $company): string
    {
        $name = e((string) ($company['name'] ?? config('app.name', 'WedFlow CRM')));

        return '<footer class="doc-footer"><span>'.$name.'</span>'
            .'<span>Dokumen ini dihasilkan oleh WedFlow CRM</span></footer>';
    }
}
