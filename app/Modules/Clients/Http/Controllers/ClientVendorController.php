<?php

namespace App\Modules\Clients\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Http\Requests\StoreClientVendorRequest;
use App\Modules\Clients\Http\Requests\UpdateClientVendorRequest;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientVendor;
use Illuminate\Http\RedirectResponse;

/**
 * Penugasan vendor ke klien (prd.md M5-05).
 */
class ClientVendorController extends Controller
{
    public function store(Client $client, StoreClientVendorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['assigned_by'] = $request->user()?->id;
        $client->vendorAssignments()->create($data);

        session()->flash(
            'success', 
            'Vendor berhasil ditugaskan ke klien.'
        );
        return redirect()->back();
    }

    public function update(ClientVendor $clientVendor, UpdateClientVendorRequest $request): RedirectResponse
    {
        $clientVendor->update($request->validated());

        session()->flash('success', 'Penugasan vendor berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy(ClientVendor $clientVendor): RedirectResponse
    {
        $this->authorize('clients.manage');

        $clientVendor->delete();

        session()->flash('success', 'Penugasan vendor berhasil dihapus.');

        return redirect()->back();
    }
}
