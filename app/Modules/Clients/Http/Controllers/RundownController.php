<?php

namespace App\Modules\Clients\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Http\Requests\StoreRundownRequest;
use App\Modules\Clients\Http\Requests\UpdateRundownRequest;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\Rundown;
use Illuminate\Http\RedirectResponse;

/**
 * Rundown hari-H per klien (prd.md M5-10).
 */
class RundownController extends Controller
{
    public function store(Client $client, StoreRundownRequest $request): RedirectResponse
    {
        $client->rundowns()->create($request->validated());

        session()->flash('success', 'Item rundown berhasil ditambahkan.');

        return redirect()->back();
    }

    public function update(Rundown $rundown, UpdateRundownRequest $request): RedirectResponse
    {
        $rundown->update($request->validated());

        session()->flash('success', 'Item rundown berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy(Rundown $rundown): RedirectResponse
    {
        $this->authorize('rundowns.manage');

        $rundown->delete();

        session()->flash('success', 'Item rundown berhasil dihapus.');

        return redirect()->back();
    }
}
