<?php

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Documents\Models\DocumentTemplate;
use App\Modules\Documents\Models\GeneratedDocument;
use App\Modules\Packages\Models\Package;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Payments\Models\Expense;
use App\Modules\Spreadsheets\Models\Spreadsheet;
use App\Modules\Vendors\Models\Vendor;
use App\Modules\Vendors\Models\VendorCategory;
use Illuminate\Support\Str;

/**
 * Smoke test: setiap halaman GET utama harus merender 200 tanpa error
 * (menangkap mismatch data key antara controller dan view).
 */
test('semua halaman GET utama dapat dimuat tanpa error', function () {
    $this->actingAs(User::factory()->admin()->create());

    $client = Client::factory()->create();
    $package = Package::factory()->create();
    $serviceItem = ServiceItem::factory()->create();
    $vendor = Vendor::factory()->create();
    $vendorCategory = VendorCategory::factory()->create();
    $expense = Expense::factory()->create();
    $template = DocumentTemplate::factory()->create();
    $document = GeneratedDocument::factory()->create();
    $spreadsheet = Spreadsheet::factory()->create();

    $pages = [
        'dashboard.index' => [],
        'dashboard.presentation' => [],
        'dashboard.report' => [],
        'guide.index' => [],

        'clients.index' => [],
        'clients.create' => [],
        'clients.show' => ['client' => $client],
        'clients.edit' => ['client' => $client],
        'clients.agenda.index' => ['client' => $client],
        'clients.agenda.create' => ['client' => $client],

        'packages.index' => [],
        'packages.create' => [],
        'packages.show' => ['package' => $package],
        'packages.edit' => ['package' => $package],

        'service-items.index' => [],
        'service-items.create' => [],
        'service-items.edit' => ['serviceItem' => $serviceItem],

        'vendors.index' => [],
        'vendors.create' => [],
        'vendors.edit' => ['vendor' => $vendor],

        'vendor-categories.index' => [],
        'vendor-categories.create' => [],
        'vendor-categories.edit' => ['vendorCategory' => $vendorCategory],

        'payments.index' => [],
        'expenses.index' => [],
        'expenses.create' => [],
        'expenses.edit' => ['expense' => $expense],

        'document-templates.index' => [],
        'document-templates.create' => [],
        'document-templates.edit' => ['documentTemplate' => $template],

        'documents.index' => [],
        'documents.show' => ['generatedDocument' => $document],
        'documents.print' => ['generatedDocument' => $document],

        'spreadsheets.index' => [],
        'spreadsheets.create' => [],
        'spreadsheets.show' => ['spreadsheet' => $spreadsheet],

        'notifications.index' => [],
        'settings.index' => [],
        'settings.accounts.index' => [],
        'settings.accounts.create' => [],
        'leads.tester.show' => [],

        'clients.portal' => ['uuid' => $client->uuid],
    ];

    $failures = [];

    foreach ($pages as $routeName => $params) {
        $response = $this->get(route($routeName, $params));

        if ($response->status() !== 200) {
            $exception = $response->exception;

            $failures[] = $exception !== null
                ? "{$routeName} — ".get_class($exception).': '
                    .Str::of($exception->getMessage())->squish()->limit(240)
                : "{$routeName} — HTTP {$response->status()} tanpa exception";
        }
    }

    expect($failures)->toBeEmpty('Halaman gagal dimuat:'.PHP_EOL.PHP_EOL.implode(PHP_EOL, $failures));
});
