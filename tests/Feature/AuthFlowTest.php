<?php

use App\Modules\Auth\Models\User;

test('pengguna dapat login dengan kredensial valid', function () {
    $user = User::factory()->create([
        'email' => 'admin@wedflow.test',
        'password' => bcrypt('password'),
    ]);

    $this->post('/login', [
        'email' => 'admin@wedflow.test',
        'password' => 'password',
    ])->assertRedirect(route('dashboard.index'));

    $this->assertAuthenticatedAs($user);

    $this->get('/')
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('WedFlow CRM');
});

test('login dengan password salah ditolak dan menampilkan error', function () {
    User::factory()->create([
        'email' => 'admin@wedflow.test',
        'password' => bcrypt('password'),
    ]);

    $this->from('/login')
        ->post('/login', [
            'email' => 'admin@wedflow.test',
            'password' => 'salah',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('login menolak email yang belum terdaftar', function () {
    $this->post('/login', [
        'email' => 'tidak-ada@wedflow.test',
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('logout mengakhiri sesi dan mengarahkan ke login', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/logout')->assertRedirect(route('login'));

    $this->assertGuest();

    $this->get('/')->assertRedirect(route('login'));
});

test('empat kredensial demo dapat digunakan untuk masuk', function (string $email) {
    User::factory()->create([
        'email' => $email,
        'password' => bcrypt('password'),
    ]);

    $this->post('/login', [
        'email' => $email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard.index'));

    $this->assertAuthenticated();
})->with([
    'admin' => 'admin@wedflow.test',
    'koordinator' => 'coordinator@wedflow.test',
    'keuangan' => 'finance@wedflow.test',
]);
