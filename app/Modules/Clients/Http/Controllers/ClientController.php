<?php

namespace App\Modules\Clients\Http\Controllers;

use App\Core\Enums\ClientStatus;
use App\Core\Enums\LeadSource;
use App\Core\Enums\MeetingType;
use App\Core\Enums\RundownStatus;
use App\Core\Exceptions\DomainException;
use App\Core\Exceptions\InvalidStatusTransition;
use App\Core\Http\Controllers\Controller;
use App\Core\Support\Rupiah;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Http\Requests\StoreClientRequest;
use App\Modules\Clients\Http\Requests\TransitionClientRequest;
use App\Modules\Clients\Http\Requests\UpdateClientRequest;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Services\ClientService;
use App\Modules\Packages\Models\Package;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD klien + pipeline status (prd.md M5-01/M5-02/M5-03).
 * Controller tipis: validasi (FormRequest) → ClientService → view/redirect.
 */
class ClientController extends Controller
{
    public function __construct(private readonly ClientService $clients) {}

    public function index(Request $request): View
    {
        $this->authorize('clients.view');

        $clients = Client::query()
            ->with(['package', 'assignedTo'])
            ->search($request->query('q'))
            ->status($request->query('status'))
            ->assignedTo($request->query('assigned_to'))
            ->when($request->filled('lead_source'), function ($query) use ($request): void {
                $query->where('lead_source', $request->query('lead_source'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('clients.index', [
            'clients' => $clients,
            'filters' => $request->only(['q', 'status', 'lead_source', 'assigned_to']),
            'statuses' => ClientStatus::cases(),
            'leadSources' => LeadSource::cases(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('clients.manage');

        return view('clients.create', [
            'packages' => Package::query()->where('is_active', true)->orderBy('name')->get(),
            'leadSources' => LeadSource::cases(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function edit(Client $client): View
    {
        $this->authorize('clients.manage');

        return view('clients.edit', [
            'client' => $client,
            'packages' => Package::query()->where('is_active', true)->orderBy('name')->get(),
            'leadSources' => LeadSource::cases(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        try {
            $client = $this->clients->create($request->validated());
        } catch (DomainException $exception) {
            session()->flash('error', $exception->getMessage());

            return redirect()->back()->withInput();
        }

        session()->flash('success', 'Klien berhasil ditambahkan.');

        return redirect()->route('clients.show', $client);
    }

    public function show(Client $client): View
    {
        $this->authorize('clients.view');

        $client->load([
            'package',
            'assignedTo',
            'packageItems.serviceItem',
            'vendorAssignments.vendor',
            'guests',
            'meetings',
            'rundowns.vendor',
            'paymentTerms.payments',
            'documents',
            'spreadsheets',
            'statusHistories.changedBy',
        ]);

        return view('clients.show', [
            'client' => $client,
            'outstanding' => $client->outstandingBalance(),
            'totalPaid' => $client->totalPaid(),
            'outstandingLabel' => Rupiah::format($client->outstandingBalance()),
            'statuses' => ClientStatus::cases(),
            'meetingTypes' => MeetingType::cases(),
            'rundownStatuses' => RundownStatus::cases(),
            'vendors' => Vendor::query()->where('is_active', true)->orderBy('name')->get(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Client $client, UpdateClientRequest $request): RedirectResponse
    {
        try {
            $this->clients->update($client, $request->validated());
        } catch (DomainException $exception) {
            session()->flash('error', $exception->getMessage());

            return redirect()->back()->withInput();
        }

        session()->flash('success', 'Data klien berhasil di update.');

        return redirect()->route('clients.show', $client);
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->authorize('clients.manage');
        $client->delete();
        session()->flash('success', 'Klien berhasil dihapus.');

        return redirect()->route('clients.index');
    }

    public function transition(Client $client, TransitionClientRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $this->clients->transitionTo(
                $client,
                ClientStatus::from($validated['status']),
                $request->user(),
                $validated['notes'] ?? null,
            );
        } catch (InvalidStatusTransition $exception) {
            session()->flash('error', $exception->getMessage());

            return redirect()->back();
        }

        session()->flash('success', 'Status klien diperbarui ke '.$client->status->label().'.');

        return redirect()->back();
    }
}
