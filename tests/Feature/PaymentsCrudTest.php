<?php

use App\Core\Enums\PaymentStatus;
use App\Core\Enums\PaymentTermStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Expense;
use App\Modules\Payments\Models\Payment;
use App\Modules\Payments\Models\PaymentTerm;

test('halaman index pembayaran dapat dimuat', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->get(route('payments.index'))
        ->assertOk();
});

test('KPI rekap kas menghitung pembayaran lunas dan pengeluaran', function () {
    $finance = User::factory()->finance()->create();

    Payment::factory()->create(['status' => PaymentStatus::Paid, 'amount' => 5000000]);
    Payment::factory()->create(['status' => PaymentStatus::Void, 'amount' => 9000000]);
    Expense::factory()->create(['amount' => 2000000]);

    $this->actingAs($finance)
        ->get(route('payments.index'))
        ->assertOk()
        ->assertViewHas('totalMasuk', fn ($value): bool => (float) $value === 5000000.0)
        ->assertViewHas('totalKeluar', fn ($value): bool => (float) $value === 2000000.0);
});

test('pembayaran baru tersimpan dan termin ikut diperbarui', function () {
    $finance = User::factory()->finance()->create();
    $client = Client::factory()->create();
    $term = PaymentTerm::query()->create([
        'client_id' => $client->id,
        'label' => 'DP',
        'sequence' => 1,
        'amount' => 10000000,
        'paid_amount' => 0,
        'status' => PaymentTermStatus::Unpaid,
    ]);

    $this->actingAs($finance)
        ->from(route('payments.index'))
        ->post(route('payments.store'), [
            'client_id' => $client->id,
            'payment_term_id' => $term->id,
            'amount' => 5000000,
            'method' => 'transfer',
            'bank_account' => 'BCA - 1234567890',
            'paid_at' => '2026-12-01',
            'notes' => 'DP awal',
        ])
        ->assertRedirect(route('payments.index'));

    $payment = Payment::query()->firstOrFail();

    expect($payment->invoice_number)->toStartWith('INV/')
        ->and($payment->status)->toBe(PaymentStatus::Paid)
        ->and((float) $payment->amount)->toBe(5000000.0)
        ->and($payment->received_by)->toBe($finance->id);

    $term->refresh();

    expect((float) $term->paid_amount)->toBe(5000000.0)
        ->and($term->status)->toBe(PaymentTermStatus::Partial);
});

test('form pembayaran tidak valid ditolak', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->from(route('payments.index'))
        ->post(route('payments.store'), ['client_id' => null, 'amount' => 0])
        ->assertRedirect(route('payments.index'))
        ->assertSessionHasErrors(['client_id', 'amount']);

    expect(Payment::count())->toBe(0);
});

test('update pembayaran mengubah data yang tersimpan', function () {
    $finance = User::factory()->finance()->create();
    $payment = Payment::factory()->create(['notes' => 'Catatan lama', 'payment_term_id' => null]);

    $this->actingAs($finance)
        ->from(route('payments.index'))
        ->put(route('payments.update', $payment), [
            'method' => 'qris',
            'bank_account' => 'QRIS - Tokopedia',
            'paid_at' => $payment->paid_at->toDateString(),
            'notes' => 'Catatan baru',
        ])
        ->assertRedirect(route('payments.index'));

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'method' => 'qris',
        'bank_account' => 'QRIS - Tokopedia',
        'notes' => 'Catatan baru',
    ]);
});

test('void pembayaran mengubah status menjadi batal', function () {
    $finance = User::factory()->finance()->create();
    $client = Client::factory()->create();
    $term = PaymentTerm::query()->create([
        'client_id' => $client->id,
        'label' => 'Pelunasan',
        'sequence' => 1,
        'amount' => 8000000,
        'paid_amount' => 0,
        'status' => PaymentTermStatus::Unpaid,
    ]);
    $payment = Payment::factory()->create([
        'client_id' => $client->id,
        'payment_term_id' => $term->id,
        'amount' => 8000000,
        'status' => PaymentStatus::Paid,
    ]);
    $term->update(['paid_amount' => 8000000, 'status' => PaymentTermStatus::Paid]);

    $this->actingAs($finance)
        ->from(route('payments.index'))
        ->post(route('payments.void', $payment))
        ->assertRedirect(route('payments.index'));

    expect($payment->fresh()->status)->toBe(PaymentStatus::Void);

    $term->refresh();

    expect((float) $term->paid_amount)->toBe(0.0)
        ->and($term->status)->toBe(PaymentTermStatus::Unpaid);
});

test('hapus pembayaran menghapus record dari database', function () {
    $finance = User::factory()->finance()->create();
    $payment = Payment::factory()->create(['payment_term_id' => null]);

    $this->actingAs($finance)
        ->from(route('payments.index'))
        ->delete(route('payments.destroy', $payment))
        ->assertRedirect(route('payments.index'));

    $this->assertSoftDeleted('payments', ['id' => $payment->id]);
});

test('termin pembayaran dapat ditambahkan', function () {
    $finance = User::factory()->finance()->create();
    $client = Client::factory()->create();

    $this->actingAs($finance)
        ->from(route('clients.show', $client))
        ->post(route('payment-terms.store', $client), [
            'label' => 'Booking Fee',
            'sequence' => 1,
            'due_date' => '2027-01-15',
            'amount' => 5000000,
            'notes' => 'Bayar di muka',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('payment_terms', [
        'client_id' => $client->id,
        'label' => 'Booking Fee',
        'sequence' => 1,
        'amount' => 5000000,
        'status' => 'unpaid',
    ]);
});

test('termin pembayaran dapat diubah', function () {
    $finance = User::factory()->finance()->create();
    $client = Client::factory()->create();
    $term = PaymentTerm::query()->create([
        'client_id' => $client->id,
        'label' => 'DP Lama',
        'sequence' => 1,
        'amount' => 3000000,
        'paid_amount' => 0,
        'status' => PaymentTermStatus::Unpaid,
    ]);

    $this->actingAs($finance)
        ->from(route('clients.show', $client))
        ->put(route('payment-terms.update', $term), [
            'label' => 'DP Baru',
            'sequence' => 2,
            'due_date' => '2027-02-20',
            'amount' => 4500000,
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('payment_terms', [
        'id' => $term->id,
        'label' => 'DP Baru',
        'sequence' => 2,
        'amount' => 4500000,
    ]);
});

test('termin pembayaran dapat dihapus', function () {
    $finance = User::factory()->finance()->create();
    $client = Client::factory()->create();
    $term = PaymentTerm::query()->create([
        'client_id' => $client->id,
        'label' => 'Termin Uji',
        'sequence' => 3,
        'amount' => 1000000,
        'paid_amount' => 0,
        'status' => PaymentTermStatus::Unpaid,
    ]);

    $this->actingAs($finance)
        ->from(route('clients.show', $client))
        ->delete(route('payment-terms.destroy', $term))
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseMissing('payment_terms', ['id' => $term->id]);
});

test('factory PaymentTerm selalu dapat membuat record tanpa error', function () {
    foreach (range(1, 20) as $index) {
        PaymentTerm::factory()->create(['due_date' => '2027-0'.($index % 9 + 1).'-15']);
    }

    expect(PaymentTerm::count())->toBe(20);
});
