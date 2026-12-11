<?php

namespace App\Modules\Notifications\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Notifications\Models\NotificationLog;
use App\Modules\Notifications\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Lonceng notifikasi & riwayat pesan (prd.md M1-05/M1-10).
 */
class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function index(): View
    {
        return view('notifications.index', [
            'notifications' => NotificationLog::query()->latest('id')->limit(60)->get(),
            'unreadCount' => $this->notifications->unreadCount(),
        ]);
    }

    public function markRead(NotificationLog $notificationLog): RedirectResponse
    {
        $this->notifications->markRead($notificationLog);

        session()->flash('success', 'Notifikasi ditandai sudah dibaca.');

        return redirect()->back();
    }

    public function markAllRead(): RedirectResponse
    {
        $count = $this->notifications->markAllRead();

        session()->flash('success', "Semua notifikasi ({$count}) ditandai sudah dibaca.");

        return redirect()->back();
    }
}
