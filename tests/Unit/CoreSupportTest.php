<?php

use App\Core\Enums\ClientStatus;
use App\Core\Support\HtmlSanitizer;
use App\Core\Support\PhoneNormalizer;
use App\Core\Support\RomanMonth;
use App\Core\Support\Rupiah;
use App\Core\Support\Terbilang;

test('Rupiah memformat angka dengan pemisah ribuan', function () {
    expect(Rupiah::format(25000000))->toBe('Rp 25.000.000')
        ->and(Rupiah::plain(1_500_000))->toBe('1.500.000')
        ->and(Rupiah::parse('Rp 25.000.000'))->toBe(25000000.0);
});

test('Terbilang mengubah angka menjadi kata Indonesia', function () {
    expect(Terbilang::convert(0))->toBe('nol rupiah')
        ->and(Terbilang::convert(20))->toBe('dua puluh rupiah')
        ->and(Terbilang::convert(25))->toBe('dua puluh lima rupiah')
        ->and(Terbilang::convert(1_000_000))->toBe('satu juta rupiah')
        ->and(Terbilang::convert(1500))->toBe('seribu lima ratus rupiah');
});

test('PhoneNormalizer menormalkan nomor ke format 62', function () {
    expect(PhoneNormalizer::normalize('0812-3456-7890'))->toBe('6281234567890')
        ->and(PhoneNormalizer::normalize('+62 812 3456 7890'))->toBe('6281234567890')
        ->and(PhoneNormalizer::normalize('81234567890'))->toBe('6281234567890')
        ->and(PhoneNormalizer::normalize('12345'))->toBeNull();
});

test('RomanMonth mengubah bulan menjadi angka romawi', function () {
    expect(RomanMonth::from(1))->toBe('I')
        ->and(RomanMonth::from(12))->toBe('XII');
});

test('RomanMonth menolak bulan di luar rentang', function () {
    RomanMonth::from(13);
})->throws(InvalidArgumentException::class);

test('HtmlSanitizer membuang script, event handler, dan URL javascript', function () {
    $clean = HtmlSanitizer::sanitize(
        '<p onclick="alert(1)">Halo <script>alert(2)</script>'
        .'<a href="javascript:alert(3)">tautan</a></p>'
    );

    expect($clean)->toContain('Halo')
        ->toContain('tautan')
        ->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('javascript:');
});

test('HtmlSanitizer mempertahankan tabel surat dan gambar base64 yang aman', function () {
    $clean = HtmlSanitizer::sanitize(
        '<table><tr><td>Item</td></tr></table>'
        .'<img src="data:image/png;base64,iVBORw0KGgo=" alt="logo">'
        .'<img src="data:text/html;base64,PHNjcmlwdD4=" alt="xss">'
    );

    expect($clean)->toContain('<table>')
        ->toContain('data:image/png;base64')
        ->not->toContain('data:text/html');
});

test('ClientStatus hanya mengizinkan transisi valid', function () {
    expect(ClientStatus::Inquiry->canTransitionTo(ClientStatus::Meeting))->toBeTrue()
        ->and(ClientStatus::Inquiry->canTransitionTo(ClientStatus::Deal))->toBeFalse()
        ->and(ClientStatus::Completed->allowedTransitions())->toBe([])
        ->and(ClientStatus::Completed->isTerminal())->toBeTrue();
});
