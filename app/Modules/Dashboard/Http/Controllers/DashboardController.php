<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Core\Enums\ClientStatus;
use App\Core\Enums\PaymentStatus;
use App\Core\Http\Controllers\Controller;
use App\Core\Support\Rupiah;
use App\Modules\Clients\Models\Client;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Payments\Models\Payment;
use Illuminate\View\View;

/**
 * Dashboard KPI (prd.md M5-13): lead, deal, omzet, piutang,
 * upcoming wedding, lonceng notifikasi, aktivitas terbaru.
 */
class DashboardController extends Controller
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function index(): View
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $leadsBulanIni = Client::query()
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $dealBulanIni = Client::query()
            ->whereIn('status', [
                ClientStatus::Deal->value,
                ClientStatus::Preparation->value,
                ClientStatus::Completed->value,
            ])
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $omzetBulanIni = (float) Payment::query()
            ->where('status', PaymentStatus::Paid)
            ->whereBetween('paid_at', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $totalBudget = (float) Client::query()->sum('total_budget');
        $totalPaid = (float) Payment::query()->where('status', PaymentStatus::Paid)->sum('amount');
        $piutang = max(0, $totalBudget - $totalPaid);

        $upcomingWeddings = Client::query()
            ->upcomingWeddings(30)
            ->latest('wedding_date')
            ->limit(5)
            ->get();

        $latestClients = Client::query()
            ->with(['package', 'assignedTo'])
            ->latest('id')
            ->limit(5)
            ->get();

        $latestPayments = Payment::query()
            ->with('client')
            ->latest('paid_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'leadsBulanIni' => $leadsBulanIni,
            'dealBulanIni' => $dealBulanIni,
            'omzetBulanIni' => $omzetBulanIni,
            'omzetBulanIniLabel' => Rupiah::format($omzetBulanIni),
            'piutang' => $piutang,
            'piutangLabel' => Rupiah::format($piutang),
            'upcomingWeddings' => $upcomingWeddings,
            'unreadNotifications' => $this->notifications->unreadCount(),
            'latestClients' => $latestClients,
            'latestPayments' => $latestPayments,
        ]);
    }
}
