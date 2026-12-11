<?php

use App\Core\Enums\NotificationChannel;
use App\Core\Enums\NotificationStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Notifications\Models\NotificationLog;

test('halaman index notifikasi dapat dimuat', function () {
    $user = User::factory()->admin()->create();
    NotificationLog::factory()->unread()->create();

    $this->actingAs($user)
        ->get(route('notifications.index'))
        ->assertOk();
});

test('notifikasi internal dapat ditandai sudah dibaca', function () {
    $user = User::factory()->admin()->create();
    $notification = NotificationLog::factory()->unread()->create();

    $this->actingAs($user)
        ->from(route('notifications.index'))
        ->post(route('notifications.read', $notification))
        ->assertRedirect(route('notifications.index'));

    $notification->refresh();

    expect($notification->read_at)->not->toBeNull()
        ->and($notification->status)->toBe(NotificationStatus::Read);
});

test('seluruh notifikasi dapat ditandai sudah dibaca sekaligus', function () {
    $user = User::factory()->admin()->create();
    NotificationLog::factory()->count(3)->unread()->create();

    expect(NotificationLog::query()->unread()->count())->toBe(3);

    $this->actingAs($user)
        ->from(route('notifications.index'))
        ->post(route('notifications.read-all'))
        ->assertRedirect(route('notifications.index'));

    expect(NotificationLog::query()->unread()->count())->toBe(0);
});

test('index menampilkan notifikasi gagal dengan tombol kirim ulang', function () {
    $user = User::factory()->admin()->create();

    NotificationLog::factory()->create([
        'channel' => NotificationChannel::Whatsapp,
        'status' => NotificationStatus::Failed,
        'error_message' => 'Gateway tidak merespons',
        'read_at' => null,
    ]);

    $this->actingAs($user)
        ->get(route('notifications.index'))
        ->assertOk()
        ->assertSee('Gateway tidak merespons');
});
