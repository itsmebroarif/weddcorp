<?php

namespace App\Modules\Clients\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Http\Requests\StoreGuestRequest;
use App\Modules\Clients\Http\Requests\UpdateGuestRequest;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientGuest;
use Illuminate\Http\RedirectResponse;

/**
 * Daftar tamu & seating per klien (prd.md M3-07/M5-02).
 */
class GuestController extends Controller
{
    public function store(Client $client, StoreGuestRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['category'] = $data['category'] ?? 'Umum';

        $client->guests()->create($data);

        session()->flash('success', 'Tamu berhasil ditambahkan.');

        return redirect()->back();
    }

    public function update(ClientGuest $guest, UpdateGuestRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['category'] = $data['category'] ?? 'Umum';

        $guest->update($data);

        session()->flash('success', 'Data tamu berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy(ClientGuest $guest): RedirectResponse
    {
        $this->authorize('clients.manage');

        $guest->delete();

        session()->flash('success', 'Tamu berhasil dihapus.');

        return redirect()->back();
    }
}
