<?php

namespace App\Core\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Sanitasi HTML untuk konten dokumen/surat (prd.md N3).
 *
 * Konten template dan dokumen bersifat HTML yang dapat diedit pengguna,
 * lalu dirender dengan {!! !!}. Tanpa sanitasi, seorang pengguna dengan
 * akses "documents.manage" (semua role) bisa menyisipkan <script> dan
 * mencuri sesi pengguna lain (stored XSS).
 *
 * Strategi: allowlist tag + hapus atribut berbahaya (event handler,
 * javascript:, data:text/html, dst.). Bukan sanitizer lengkap seperti
 * HTMLPurifier, tetapi menutup vektor XSS utama tanpa dependency baru.
 */
final class HtmlSanitizer
{
    /**
     * Tag yang diizinkan muncul di surat/dokumen.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'a', 'abbr', 'address', 'article', 'aside', 'b', 'blockquote', 'br',
        'caption', 'code', 'col', 'colgroup', 'dd', 'div', 'dl', 'dt', 'em',
        'figcaption', 'figure', 'footer', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'header', 'hr', 'i', 'img', 'li', 'main', 'mark', 'ol', 'p', 'pre',
        's', 'section', 'small', 'span', 'strong', 'sub', 'sup', 'table',
        'tbody', 'td', 'tfoot', 'th', 'thead', 'tr', 'u', 'ul',
    ];

    /**
     * Atribut yang selalu dibuang, apa pun nilainya.
     *
     * @var list<string>
     */
    private const FORBIDDEN_ATTRIBUTES = [
        'srcdoc', 'formaction', 'xlink:href', 'http-equiv', 'ping', 'nonce',
    ];

    /**
     * Atribut yang nilainya berupa URL dan harus diperiksa protokolnya.
     *
     * @var list<string>
     */
    private const URL_ATTRIBUTES = [
        'href', 'src', 'action', 'poster', 'background', 'cite', 'data',
    ];

    public static function sanitize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);
        libxml_clear_errors();

        $document = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>'
            .'<div id="crm-sanitize-root">'.$html.'</div></body></html>';

        $loaded = $document->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return e(strip_tags($html));
        }

        $root = (new DOMXPath($document))
            ->query('//div[@id="crm-sanitize-root"]')
            ->item(0);

        if (! $root instanceof DOMElement) {
            return '';
        }

        self::cleanChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return $output;
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        $children = iterator_to_array($parent->childNodes);

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    $parent->removeChild($child);

                    continue;
                }

                self::cleanAttributes($child);
            }

            self::cleanChildren($child);
        }
    }

    private static function cleanAttributes(DOMElement $element): void
    {
        $attributes = iterator_to_array($element->attributes);

        foreach ($attributes as $attribute) {
            $name = strtolower($attribute->nodeName);
            $value = trim($attribute->nodeValue ?? '');

            if (
                str_starts_with($name, 'on')
                || in_array($name, self::FORBIDDEN_ATTRIBUTES, true)
                || ! self::isSafeAttribute($name, $value)
            ) {
                $element->removeAttribute($attribute->nodeName);
            }
        }
    }

    private static function isSafeAttribute(string $name, string $value): bool
    {
        if ($name === 'style') {
            return preg_match('/(expression|javascript:|vbscript:|behavior\s*:)/i', $value) !== 1;
        }

        if (! in_array($name, self::URL_ATTRIBUTES, true)) {
            return true;
        }

        $normalized = strtolower((string) preg_replace('/[\x00-\x20]+/', '', $value));

        if (str_starts_with($normalized, 'javascript:') || str_starts_with($normalized, 'vbscript:')) {
            return false;
        }

        if (str_starts_with($normalized, 'data:')) {
            return $name === 'src'
                && preg_match('#^data:image/(png|jpeg|gif|webp);base64,#', $normalized) === 1;
        }

        return true;
    }
}
