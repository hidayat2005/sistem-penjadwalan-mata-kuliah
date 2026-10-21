<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function notificationFor(User $user, string $title, bool $read = false): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'title'   => $title,
            'message' => 'Isi notifikasi',
            'type'    => 'Umum',
            'read_at' => $read ? now() : null,
        ]);
    }

    public function test_user_hanya_melihat_notifikasinya_sendiri(): void
    {
        $user  = User::factory()->create();
        $other = User::factory()->create();

        $this->notificationFor($user, 'Milik Saya');
        $this->notificationFor($other, 'Milik Orang Lain');

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Milik Saya')
            ->assertDontSee('Milik Orang Lain');
    }

    public function test_user_dapat_menandai_notifikasinya_sendiri(): void
    {
        $user         = User::factory()->create();
        $notification = $this->notificationFor($user, 'Baca Saya');

        $this->actingAs($user)
            ->post(route('notifications.mark-read', $notification->id))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_tidak_dapat_menandai_notifikasi_milik_orang_lain(): void
    {
        $user  = User::factory()->create();
        $other = User::factory()->create();

        $notification = $this->notificationFor($other, 'Milik Orang Lain');

        $this->actingAs($user)
            ->post(route('notifications.mark-read', $notification->id));

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_mark_all_read_hanya_menyentuh_notifikasi_milik_sendiri(): void
    {
        $user  = User::factory()->create();
        $other = User::factory()->create();

        $mine   = $this->notificationFor($user, 'Satu');
        $mine2  = $this->notificationFor($user, 'Dua');
        $theirs = $this->notificationFor($other, 'Punya Orang');

        $this->actingAs($user)
            ->post(route('notifications.mark-all-read'))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($mine->fresh()->read_at);
        $this->assertNotNull($mine2->fresh()->read_at);
        $this->assertNull($theirs->fresh()->read_at);
    }

    public function test_tidak_ada_route_hapus_notifikasi(): void
    {
        $user         = User::factory()->create();
        $notification = $this->notificationFor($user, 'Tidak Boleh Dihapus');

        $this->actingAs($user)
            ->delete("/notifications/{$notification->id}")
            ->assertNotFound();

        $this->assertNotNull($notification->fresh());
    }
}
