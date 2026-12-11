<?php

namespace App\Modules\Notifications\Models;

use Illuminate\Support\HtmlString;

/**
 * Pengganti placeholder {{variabel}} pada template/merge tag.
 * Nilai selalu di-escape kecuali ditandai trusted (untuk tabel HTML).
 */
final class MessageTemplateRenderer
{
    /**
     * @param  array<string, scalar|null>  $variables
     * @param  list<string>  $trustedKeys  kunci yang TIDAK di-escape (dari sumber tepercaya)
     */
    public static function render(string $template, array $variables, array $trustedKeys = []): string
    {
        return (string) preg_replace_callback(
            '/\{\{\s*([a-zA-Z0-9_\.]+)\s*\}\}/',
            static function (array $match) use ($variables, $trustedKeys): string {
                $key = $match[1];

                if (! array_key_exists($key, $variables)) {
                    return $match[0]; // tag tak dikenal dibiarkan apa adanya
                }

                $value = $variables[$key];

                if ($value === null) {
                    return '';
                }

                $stringValue = is_scalar($value) ? (string) $value : '';

                return in_array($key, $trustedKeys, true)
                    ? $stringValue
                    : e($stringValue);
            },
            $template,
        );
    }

    /**
     * Daftar tag dalam template yang tidak tersedia pada konteks tertentu
     * (untuk peringatan editor — prd.md C4 aturan 4).
     *
     * @param  list<string>  $availableKeys
     * @return list<string>
     */
    public static function unknownTags(string $template, array $availableKeys): array
    {
        preg_match_all('/\{\{\s*([a-zA-Z0-9_\.]+)\s*\}\}/', $template, $matches);

        return array_values(array_unique(array_diff($matches[1] ?? [], $availableKeys)));
    }

    /**
     * Bungkus string sebagai HtmlString (untuk tag tabel tepercaya).
     */
    public static function trusted(string $html): HtmlString
    {
        return new HtmlString($html);
    }
}
