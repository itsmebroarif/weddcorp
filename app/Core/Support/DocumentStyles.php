<?php

namespace App\Core\Support;

/**
 * Stylesheet surat yang dipakai baik di halaman preview maupun di PDF cetak.
 * Ditempatkan di satu tempat agar tampilannya identik.
 */
final class DocumentStyles
{
    public const CSS = <<<'CSS'
        .doc-paper { max-width: 210mm; margin: 0 auto; background: #fff; color: #1f2937;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif; font-size: 12px; line-height: 1.65; }
        .doc-letterhead { display: flex; align-items: center; justify-content: space-between; gap: 16px;
            border-bottom: 3px solid #2563eb; padding-bottom: 12px; margin-bottom: 24px; }
        .doc-letterhead__brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .doc-letterhead__logo { width: 46px; height: 46px; object-fit: contain; border: 1px solid #e5e7eb;
            border-radius: 8px; padding: 4px; }
        .doc-letterhead__fallback { width: 46px; height: 46px; flex: 0 0 46px; border-radius: 8px; background: #2563eb;
            color: #fff; font-size: 20px; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; }
        .doc-letterhead__name { font-size: 17px; font-weight: 800; letter-spacing: -.02em; color: #111827; line-height: 1.2; }
        .doc-letterhead__meta { font-size: 10px; color: #6b7280; line-height: 1.4; }
        .doc-letterhead__contact { text-align: right; font-size: 10px; color: #4b5563; line-height: 1.6; }
        .doc-letterhead__contact strong { color: #111827; }
        .doc-title { text-align: center; font-size: 20px; font-weight: 800; letter-spacing: .09em;
            margin: 0 0 4px; color: #111827; }
        .doc-subtitle { text-align: center; color: #6b7280; font-size: 11px; margin: 0 0 20px; }
        .doc-number { display: flex; justify-content: space-between; gap: 12px; border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb; padding: 8px 0; margin-bottom: 20px; font-size: 11px; }
        .doc-salutation { font-weight: 700; margin: 0 0 14px; }
        .doc-content p { margin: 0 0 12px; text-align: justify; }
        .doc-table { width: 100%; border-collapse: collapse; margin: 14px 0 18px; font-size: 11px; }
        .doc-table th { background: #eff6ff; color: #1e3a8a; text-transform: uppercase; font-size: 9px;
            letter-spacing: .06em; text-align: left; padding: 8px 10px; border: 1px solid #dbeafe; }
        .doc-table td { padding: 8px 10px; border: 1px solid #e5e7eb; vertical-align: top; }
        .doc-table td:last-child, .doc-table th:last-child { text-align: right; }
        .doc-table tbody tr:nth-child(even) { background: #f9fafb; }
        .doc-table .text-center, .doc-table th.text-center, .doc-table td.text-center { text-align: center; }
        .doc-total { display: flex; justify-content: space-between; align-items: baseline; gap: 12px;
            border-top: 2px solid #111827; padding-top: 10px; margin: 12px 0 18px; }
        .doc-total strong { font-size: 15px; }
        .doc-sign { display: flex; justify-content: flex-end; margin-top: 32px; }
        .doc-sign__block { text-align: center; min-width: 210px; }
        .doc-sign__space { height: 58px; }
        .doc-sign__name { font-weight: 700; border-top: 1px solid #111827; padding-top: 6px; margin-top: 4px; }
        .doc-footer { margin-top: 32px; border-top: 1px solid #e5e7eb; padding-top: 8px; font-size: 9px;
            color: #9ca3af; display: flex; justify-content: space-between; gap: 12px; }
        @media print {
            html, body { background: #fff !important; }
            .doc-paper { max-width: none; margin: 0; }
            .doc-letterhead, .doc-title, .doc-number, .doc-sign, .doc-footer, .doc-table { break-inside: avoid; }
        }
        CSS;
}
