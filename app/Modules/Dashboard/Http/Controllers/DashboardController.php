<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Core\Support\Rupiah;
use App\Modules\Dashboard\Services\BusinessMetrics;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Settings\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Dashboard KPI (prd.md M5-13) serta presentasi & laporan cetak
 * perkembangan bisnis.
 */
class DashboardController extends Controller
{
    /**
     * Bagian yang dapat dipilih saat mencetak laporan.
     *
     * @var array<string, string>
     */
    public const REPORT_SECTIONS = [
        'ringkasan' => 'Ringkasan Kinerja',
        'keuangan' => 'Keuangan & Arus Kas',
        'pipeline' => 'Pipeline Klien',
        'sumber-lead' => 'Sumber Lead',
        'paket' => 'Paket Terlaris',
        'agenda' => 'Agenda 30 Hari',
        'pembayaran' => 'Pembayaran Terbaru',
        'pengeluaran' => 'Pengeluaran per Kategori',
        'klien' => 'Klien Terbaru',
    ];

    public function __construct(
        private readonly NotificationService $notifications,
        private readonly BusinessMetrics $metrics,
        private readonly SettingService $settings,
    ) {}

    public function index(): View
    {
        $summary = $this->metrics->summary();
        $previousMonth = $this->metrics->summary(
            now()->subMonthNoOverflow()->startOfMonth(),
            now()->subMonthNoOverflow()->endOfMonth(),
        );

        return view('dashboard.index', [
            'summary' => $summary,
            'leadsGrowth' => $this->metrics->growth($summary['leads'], $previousMonth['leads']),
            'revenueGrowth' => $this->metrics->growth($summary['revenue'], $previousMonth['revenue']),
            'leadsBulanIni' => $summary['leads'],
            'dealBulanIni' => $summary['deals'],
            'omzetBulanIni' => $summary['revenue'],
            'omzetBulanIniLabel' => Rupiah::format($summary['revenue']),
            'piutang' => $summary['piutang'],
            'piutangLabel' => Rupiah::format($summary['piutang']),
            'chartData' => $this->metrics->monthlySeries(6),
            'pipeline' => $this->metrics->pipeline(),
            'leadSources' => $this->metrics->leadSources(),
            'topPackages' => $this->metrics->topPackages(4),
            'expenseBreakdown' => $this->metrics->expenseBreakdown(),
            'upcomingWeddings' => $this->metrics->upcomingWeddings(30, 5),
            'latestClients' => $this->metrics->latestClients(5),
            'latestPayments' => $this->metrics->latestPayments(5),
            'unreadNotifications' => $this->notifications->unreadCount(),
            'reportSections' => self::REPORT_SECTIONS,
        ]);
    }

    /**
     * Deck presentasi perkembangan bisnis (dapat dicetak menjadi PDF).
     */
    public function presentation(Request $request): View
    {
        $months = $this->metrics->normalizeMonths($request->integer('bulan', 6));
        $series = $this->metrics->monthlySeries($months);

        $from = now()->startOfMonth()->subMonths($months - 1);
        $range = $this->metrics->summary($from, now()->endOfMonth());
        $summary = $this->metrics->summary();

        $bestMonth = 0;
        foreach ($series['revenue'] as $index => $value) {
            if ($value > $series['revenue'][$bestMonth]) {
                $bestMonth = $index;
            }
        }

        $lastRevenue = (float) end($series['revenue']);
        $previousRevenue = (float) ($series['revenue'][count($series['revenue']) - 2] ?? 0);

        return view('dashboard.presentation', [
            'summary' => $summary,
            'range' => $range,
            'series' => $series,
            'months' => $months,
            'bestMonth' => [
                'label' => $series['labels'][$bestMonth] ?? '—',
                'revenue' => $series['revenue'][$bestMonth] ?? 0,
            ],
            'revenueGrowth' => $this->metrics->growth($lastRevenue, $previousRevenue),
            'pipeline' => $this->metrics->pipeline(),
            'leadSources' => $this->metrics->leadSources($from, now()->endOfMonth()),
            'topPackages' => $this->metrics->topPackages(4),
            'upcomingWeddings' => $this->metrics->upcomingWeddings(30, 4),
            'generatedAt' => now(),
            'companyName' => (string) ($this->settings->get('company_name') ?: config('app.name', 'WedFlow CRM')),
            'companyPhone' => (string) ($this->settings->get('company_phone') ?? ''),
            'companyLogo' => (string) ($this->settings->get('company_logo') ?? ''),
        ]);
    }

    /**
     * Laporan cetak dengan bagian yang dipilih pengguna.
     */
    public function report(Request $request): View
    {
        $months = $this->metrics->normalizeMonths($request->integer('bulan', 6));

        $requested = $request->input('sections', []);
        $requested = is_array($requested) ? array_filter($requested, 'is_string') : [];
        $sections = array_values(array_intersect(array_keys(self::REPORT_SECTIONS), $requested));

        if ($sections === []) {
            $sections = array_keys(self::REPORT_SECTIONS);
        }

        return view('dashboard.report', [
            'sections' => $sections,
            'sectionLabels' => self::REPORT_SECTIONS,
            'months' => $months,
            'summary' => $this->metrics->summary(),
            'series' => $this->metrics->monthlySeries($months),
            'pipeline' => $this->metrics->pipeline(),
            'leadSources' => $this->metrics->leadSources(),
            'topPackages' => $this->metrics->topPackages(5),
            'expenseBreakdown' => $this->metrics->expenseBreakdown(),
            'upcomingWeddings' => $this->metrics->upcomingWeddings(30, 8),
            'latestPayments' => $this->metrics->latestPayments(8),
            'latestClients' => $this->metrics->latestClients(8),
            'generatedAt' => Carbon::now(),
        ]);
    }
}
