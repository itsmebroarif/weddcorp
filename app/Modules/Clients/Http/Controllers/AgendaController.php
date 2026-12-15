<?php

namespace App\Modules\Clients\Http\Controllers;

use App\Core\Enums\AgendaStatus;
use App\Core\Http\Controllers\Controller;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Http\Requests\StoreAgendaItemRequest;
use App\Modules\Clients\Http\Requests\UpdateAgendaItemRequest;
use App\Modules\Clients\Models\AgendaItem;
use App\Modules\Clients\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Papan Kanban agenda per project wedding.
 * Kolom: Terdaftar → Sedang Dilaksanakan → Selesai Dilaksanakan.
 */
class AgendaController extends Controller
{
    public function index(Client $client): View
    {
        Gate::authorize('clients.view');

        $items = $client->agendaItems()->get()->groupBy(
            static fn (AgendaItem $item): string => $item->status->value,
        );

        return view('clients.agenda', [
            'client' => $client,
            'columns' => AgendaStatus::ordered(),
            'items' => $items,
            'assignees' => User::query()->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function create(Client $client): View
    {
        Gate::authorize('clients.manage');

        return view('clients.agenda-form', [
            'client' => $client,
            'item' => null,
            'assignees' => User::query()->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(StoreAgendaItemRequest $request, Client $client): RedirectResponse
    {
        $data = $request->validated();
        $data['client_id'] = $client->id;
        $data['status'] = AgendaStatus::tryFrom($data['status'] ?? AgendaStatus::Registered->value) ?? AgendaStatus::Registered;

        AgendaItem::create($data);

        session()->flash('success', 'Agenda ditambahkan ke papan Kanban.');

        return redirect()->route('clients.agenda.index', $client);
    }

    public function edit(Client $client, AgendaItem $agendaItem): View
    {
        Gate::authorize('clients.manage');
        $this->ensureOwned($client, $agendaItem);

        return view('clients.agenda-form', [
            'client' => $client,
            'item' => $agendaItem,
            'assignees' => User::query()->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(UpdateAgendaItemRequest $request, Client $client, AgendaItem $agendaItem): RedirectResponse
    {
        Gate::authorize('clients.manage');
        $this->ensureOwned($client, $agendaItem);

        $data = $request->validated();
        $data['status'] = AgendaStatus::tryFrom($data['status'] ?? AgendaStatus::Registered->value) ?? AgendaStatus::Registered;

        $agendaItem->update($data);

        session()->flash('success', 'Agenda diperbarui.');

        return redirect()->route('clients.agenda.index', $client);
    }

    public function destroy(Client $client, AgendaItem $agendaItem): RedirectResponse
    {
        Gate::authorize('clients.manage');
        $this->ensureOwned($client, $agendaItem);

        $agendaItem->delete();

        session()->flash('success', 'Agenda dihapus.');

        return redirect()->route('clients.agenda.index', $client);
    }

    public function transition(Request $request, Client $client, AgendaItem $agendaItem): RedirectResponse
    {
        Gate::authorize('clients.manage');
        $this->ensureOwned($client, $agendaItem);

        $status = AgendaStatus::tryFrom((string) $request->input('status'));

        if ($status === null) {
            session()->flash('error', 'Status agenda tidak dikenal.');

            return redirect()->back();
        }

        $agendaItem->update(['status' => $status]);

        session()->flash('success', 'Agenda dipindah ke "'.$status->label().'".');

        return redirect()->back();
    }

    private function ensureOwned(Client $client, AgendaItem $agendaItem): void
    {
        if ($agendaItem->client_id !== $client->id) {
            abort(404, 'Agenda tidak ditemukan pada project ini.');
        }
    }
}
