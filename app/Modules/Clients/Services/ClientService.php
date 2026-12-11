<?php

namespace App\Modules\Clients\Services;

use App\Core\Enums\ClientStatus;
use App\Core\Exceptions\DomainException;
use App\Core\Exceptions\InvalidStatusTransition;
use App\Core\Support\PhoneNormalizer;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientStatusHistory;
use Illuminate\Support\Facades\DB;

/**
 * Logika bisnis klien: create, update, transisi pipeline, rekap total
 * (kontrak prd.md B2 — signature wajib dipatuhi).
 */
class ClientService
{
    public function create(array $data): Client
    {
        $phone = PhoneNormalizer::normalize((string) ($data['phone'] ?? ''));

        if ($phone === null) {
            throw DomainException::because('Nomor telepon tidak valid.');
        }

        $data['phone'] = $phone;
        $data['status'] = ClientStatus::Inquiry;
        $data['total_budget'] = $data['total_budget'] ?? 0;
        $data['total_cost'] = $data['total_cost'] ?? 0;

        return DB::transaction(function () use ($data): Client {
            $client = Client::create($data);

            ClientStatusHistory::create([
                'client_id' => $client->id,
                'from_status' => null,
                'to_status' => ClientStatus::Inquiry,
                'changed_by' => auth()->id(),
                'notes' => 'Klien baru dibuat.',
            ]);

            return $this->recalculateTotals($client);
        });
    }

    public function update(Client $client, array $data): Client
    {
        if (array_key_exists('phone', $data) && $data['phone'] !== null && $data['phone'] !== '') {
            $phone = PhoneNormalizer::normalize((string) $data['phone']);

            if ($phone === null) {
                throw DomainException::because('Nomor telepon tidak valid.');
            }

            $data['phone'] = $phone;
        }

        $client->fill($data);
        $client->save();

        return $client;
    }

    public function transitionTo(Client $client, ClientStatus $to, ?User $actor = null, ?string $notes = null): Client
    {
        $from = $client->status ?? ClientStatus::Inquiry;

        if (! $from->canTransitionTo($to)) {
            throw InvalidStatusTransition::make($from->value, $to->value, $from->allowedTransitions());
        }

        return DB::transaction(function () use ($client, $to, $from, $actor, $notes): Client {
            $client->status = $to;

            if ($to === ClientStatus::Deal) {
                $client->deal_at = now();
            }

            if ($to === ClientStatus::Completed) {
                $client->completed_at = now();
            }

            $client->save();

            ClientStatusHistory::create([
                'client_id' => $client->id,
                'from_status' => $from,
                'to_status' => $to,
                'changed_by' => $actor?->id,
                'notes' => $notes,
            ]);

            return $client;
        });
    }

    /**
     * Recalculate total_budget & total_cost dari snapshot client_package_items.
     */
    public function recalculateTotals(Client $client): Client
    {
        $totals = $client->packageItems()
            ->selectRaw('COALESCE(SUM(total_price), 0) as budget, COALESCE(SUM(total_cost), 0) as cost')
            ->first();

        $client->total_budget = round((float) ($totals->budget ?? 0), 2);
        $client->total_cost = round((float) ($totals->cost ?? 0), 2);
        $client->save();

        return $client;
    }
}
