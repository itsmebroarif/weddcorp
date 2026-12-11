<?php

use App\Modules\Auth\Models\User;

test('guest diarahkan ke halaman login', function () {
    $this->get('/')->assertRedirect('/login');
});

test('pengguna terautentikasi melihat dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/')
        ->assertOk()
        ->assertSee('Dashboard');
});

test('halaman login menampilkan kredensial demo', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Kredensial Demo')
        ->assertSee('admin@wedflow.test');
});
