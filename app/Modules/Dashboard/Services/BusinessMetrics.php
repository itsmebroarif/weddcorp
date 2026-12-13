<?php

namespace App\Modules\Dashboard\Services;

use App\Core\Enums\ClientStatus;
use App\Core\Enums\LeadSource;
use App\Core\Enums\PaymentStatus;
use App\Modules\Clients\Models\Client;
use App\Modules\Packages\Models\Package;
use App\Modules\Payments\Models\Expense;
use App\Modules\Payments\Models\Payment;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Agregasi angka bisnis untuk dashboard, presentasi, dan laporan cetak.
 *
 * Semua nominal memakai status `paid` (pembayaran) dan kolom `incurred_at`
 * (pengeluaran) agar konsisten dengan Rekap Kas (prd.md M3-06/M5-13).
 */
class BusinessMetrics
{
    /**
     * Tren bulanan: omzet, pengeluaran, dan lead baru.
     *
     * @return array{labels: list<string>, revenue: list<float>, expenses: list<float>, leads: list<int>}
     */
    public function monthlySeries(int $months = 6): array
    {
        $months = $this->normalizeMonths($months);

        $labels = [];
        $revenue = [];
        $expenses = [];
        $leads = [];

        for ($monthsAgo = $months - 1; $monthsAgo >= 0; $monthsAgo--) {
            $start = now()->startOfMonth()->subMonths($monthsAgo);
            $end = $start->copy()->endOfMonth();

            $labels[] = $start->locale('id')->isoFormat('MMM Y');
            $revenue[] = (float) Payment::query()
                ->where('status', PaymentStatus::Paid)
                ->whereBetween('paid_at', [$start, $end])
                ->sum('amount');
            $expenses[] = (float) Expense::query()
                ->whereBetween('incurred_at', [$start->toDateString(), $end->toDateString()])
                ->sum('amount');
            $leads[] = Client::query()
                ->whereBetween('created_at', [$start, $end])
                ->count();
        }

        return [
            'labels' => $labels,
            'revenue' => $revenue,
            'expenses' => $expenses,
            'leads' => $leads,
        ];
    }

    /**
     * Ringkasan satu periode (default: bulan berjalan).
     *
     * @return array{
     *     from: CarbonInterface,
     *     to: CarbonInterface,
     *     revenue: float,
     *     expenses: float,
     *     profit: float,
     *     leads: int,
     *     deals: int,
     *     conversion: float,
     *     avg_deal: float,
     *     new_budget: float,
     *     piutang: float,
     *     active_clients: int,
     *     completed_clients: int,
     *     total_clients: int
     * }
     */
    public function summary(?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $from ??= now()->startOfMonth();
        $to ??= now()->endOfMonth();

        $revenue = (float) Payment::query()
            ->where('status', PaymentStatus::Paid)
            ->whereBetween('paid_at', [$from, $to])
            ->sum('amount');

        $expenses = (float) Expense::query()
            ->whereBetween('incurred_at', [$from->toDateString(), $to->toDateString()])
            ->sum('amount');

        $leads = Client::query()
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $deals = Client::query()
            ->whereNotNull('deal_at')
            ->whereBetween('deal_at', [$from, $to])
            ->count();

        $dealBudget = (float) Client::query()
            ->whereNotNull('deal_at')
            ->whereBetween('deal_at', [$from, $to])
            ->sum('total_budget');

        $newBudget = (float) Client::query()
            ->whereBetween('created_at', [$from, $to])
            ->sum('total_budget');

        $totalBudget = (float) Client::query()
            ->where('status', '!=', ClientStatus::Cancelled)
            ->sum('total_budget');
        $totalPaid = (float) Payment::query()
            ->where('status', PaymentStatus::Paid)
            ->sum('amount');

        return [
            'from' => $from,
            'to' => $to,
            'revenue' => $revenue,
            'expenses' => $expenses,
            'profit' => $revenue - $expenses,
            'leads' => $leads,
            'deals' => $deals,
            'conversion' => $leads > 0 ? round($deals / $leads * 100, 1) : 0.0,
            'avg_deal' => $deals > 0 ? $dealBudget / $deals : 0.0,
            'new_budget' => $newBudget,
            'piutang' => max(0.0, $totalBudget - $totalPaid),
            'active_clients' => Client::query()
                ->whereIn('status', [
                    ClientStatus::Inquiry,
                    ClientStatus::Meeting,
                    ClientStatus::Deal,
                    ClientStatus::Preparation,
                ])
                ->count(),
            'completed_clients' => Client::query()
                ->where('status', ClientStatus::Completed)
                ->count(),
            'total_clients' => Client::query()->count(),
        ];
    }

    /**
     * Distribusi klien per status pipeline.
     *
     * @return list<array{status: string, label: string, count: int, percent: float, bar: int}>
     */
    public function pipeline(): array
    {
        /** @var Collection<string, int> $counts */
        $counts = Client::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $total = max(1, (int) $counts->sum());
        $max = max(1, (int) $counts->max());

        $rows = [];

        foreach ([
            ClientStatus::Inquiry,
            ClientStatus::Meeting,
            ClientStatus::Deal,
            ClientStatus::Preparation,
            ClientStatus::Completed,
            ClientStatus::Cancelled,
        ] as $status) {
            $count = (int) ($counts[$status->value] ?? 0);

            $rows[] = [
                'status' => $status->value,
                'label' => $status->label(),
                'count' => $count,
                'percent' => round($count / $total * 100, 1),
                'bar' => (int) round($count / $max * 100),
            ];
        }

        return $rows;
    }

    /**
     * Asal lead pada periode terpilih.
     *
     * @return list<array{key: string, label: string, count: int, percent: float}>
     */
    public function leadSources(?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $from ??= now()->startOfMonth();
        $to ??= now()->endOfMonth();

        /** @var Collection<string, int> $counts */
        $counts = Client::query()
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('lead_source, count(*) as aggregate')
            ->groupBy('lead_source')
            ->pluck('aggregate', 'lead_source');

        $total = max(1, (int) $counts->sum());
        $rows = [];

        foreach (LeadSource::cases() as $source) {
            $count = (int) ($counts[$source->value] ?? 0);

            $rows[] = [
                'key' => $source->value,
                'label' => $source->label(),
                'count' => $count,
                'percent' => round($count / $total * 100, 1),
            ];
        }

        usort($rows, fn (array $a, array $b): int => $b['count'] <=> $a['count']);

        return $rows;
    }

    /**
     * Paket terlaris berdasarkan jumlah klien.
     *
     * @return Collection<int, Package>
     */
    public function topPackages(int $limit = 4): Collection
    {
        return Package::query()
            ->withCount('clients')
            ->withSum('clients as clients_revenue', 'total_budget')
            ->orderByDesc('clients_count')
            ->orderByDesc('clients_revenue')
            ->limit($limit)
            ->get();
    }

    /**
     * Pengeluaran per kategori pada periode terpilih.
     *
     * @return list<array{category: string, label: string, total: float, percent: float}>
     */
    public function expenseBreakdown(?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $from ??= now()->startOfMonth();
        $to ??= now()->endOfMonth();

        $rows = Expense::query()
            ->whereBetween('incurred_at', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('category, sum(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $sum = max(1.0, (float) $rows->sum('total'));

        return $rows->map(fn (Expense $row): array => [
            'category' => (string) $row->category,
            'label' => ucfirst((string) $row->category),
            'total' => (float) $row->total,
            'percent' => round((float) $row->total / $sum * 100, 1),
        ])->all();
    }

    /**
     * Pernikahan dalam N hari ke depan.
     *
     * @return Collection<int, Client>
     */
    public function upcomingWeddings(int $days = 30, int $limit = 6): Collection
    {
        return Client::query()
            ->with('package')
            ->upcomingWeddings($days)
            ->orderBy('wedding_date')
            ->limit($limit)
            ->get();
    }

    /**
     * Pembayaran terbaru (void dikecualikan).
     *
     * @return Collection<int, Payment>
     */
    public function latestPayments(int $limit = 5): Collection
    {
        return Payment::query()
            ->with('client')
            ->where('status', '!=', PaymentStatus::Void)
            ->latest('paid_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Klien terbaru.
     *
     * @return Collection<int, Client>
     */
    public function latestClients(int $limit = 5): Collection
    {
        return Client::query()
            ->with(['package', 'assignedTo'])
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Persentase pertumbuhan; null bila pembanding nol.
     */
    public function growth(float|int $current, float|int $previous): ?float
    {
        if ($previous <= 0) {
            return null;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    public function normalizeMonths(int $months): int
    {
        return in_array($months, [3, 6, 12], true) ? $months : 6;
    }
}
