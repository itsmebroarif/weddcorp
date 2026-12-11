<?php

namespace App\Modules\Packages\Events;

use App\Modules\Clients\Models\Client;
use App\Modules\Packages\Models\Package;

/**
 * Dipakakan setelah paket diterapkan / item klien berubah (prd.md M2-07) —
 * listener (mis. penyegaran RAB) dapat menyimak perubahan snapshot klien.
 */
readonly class ClientPackageChanged
{
    public function __construct(
        public Client $client,
        public Package $package,
    ) {}
}
