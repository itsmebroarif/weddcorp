<?php

namespace App\Modules\Packages\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientPackageItem;
use App\Modules\Clients\Services\ClientService;
use App\Modules\Packages\Http\Requests\UpdateClientPackageItemRequest;
use Illuminate\Http\RedirectResponse;

/**
 * Edit / hapus baris snapshot item klien (add-on, diskon, item paket).
 */
class ClientPackageItemController extends Controller
{
    public function __construct(private readonly ClientService $clients) {}

    public function update(Client $client, ClientPackageItem $packageItem, UpdateClientPackageItemRequest $request): RedirectResponse
    {
        $this->guardOwnership($client, $packageItem);

        $packageItem->fill($request->validated());
        $packageItem->recalculateTotals();
        $packageItem->save();

        $this->clients->recalculateTotals($client);

        session()->flash('success', 'Item klien berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy(Client $client, ClientPackageItem $packageItem): RedirectResponse
    {
        $this->authorize('clients.manage');
        $this->guardOwnership($client, $packageItem);

        $packageItem->delete();

        $this->clients->recalculateTotals($client);

        session()->flash('success', 'Item klien berhasil dihapus.');

        return redirect()->back();
    }

    private function guardOwnership(Client $client, ClientPackageItem $packageItem): void
    {
        abort_unless(
            $client->packageItems()->whereKey($packageItem->getKey())->exists(),
            404,
        );
    }
}
