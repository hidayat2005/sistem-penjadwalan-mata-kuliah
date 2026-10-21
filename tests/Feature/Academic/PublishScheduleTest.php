<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Models\KonflikJadwal;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PublishScheduleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    private function conflict(Schedule $schedule, string $status = 'Terdeteksi'): KonflikJadwal
    {
        return KonflikJadwal::create([
            'schedule_id'   => $schedule->id,
            'jenis_konflik' => 'Ruangan',
            'deskripsi'     => 'Bentrok ruangan',
            'status_konflik' => $status,
        ]);
    }

    public function test_jadwal_final_tanpa_konflik_dapat_dipublikasikan(): void
    {
        $schedule = Schedule::factory()->create(['publikasi_status' => 'Final']);

        $this->actingAs($this->admin)
            ->post(route('schedules.publish', $schedule->id))
            ->assertRedirect(route('schedules.index'));

        $schedule->refresh();
        $this->assertSame('Dipublikasi', $schedule->publikasi_status);
        $this->assertSame($this->admin->id, $schedule->published_by);
        $this->assertNotNull($schedule->published_at);
    }

    public function test_jadwal_final_dengan_konflik_aktif_tidak_dapat_dipublikasikan(): void
    {
        $schedule = Schedule::factory()->create(['publikasi_status' => 'Final']);
        $this->conflict($schedule, 'Terdeteksi');

        $this->actingAs($this->admin)
            ->post(route('schedules.publish', $schedule->id))
            ->assertForbidden();

        $this->assertSame('Final', $schedule->fresh()->publikasi_status);
        $this->assertNull($schedule->fresh()->published_at);
    }

    public function test_konflik_yang_sudah_diselesaikan_tidak_menghalangi_publikasi(): void
    {
        $schedule = Schedule::factory()->create(['publikasi_status' => 'Final']);
        $this->conflict($schedule, 'Diselesaikan');

        $this->actingAs($this->admin)
            ->post(route('schedules.publish', $schedule->id))
            ->assertRedirect(route('schedules.index'));

        $this->assertSame('Dipublikasi', $schedule->fresh()->publikasi_status);
    }

    public function test_jadwal_draft_tidak_dapat_dipublikasikan(): void
    {
        $schedule = Schedule::factory()->create(['publikasi_status' => 'Draft']);

        $this->actingAs($this->admin)
            ->post(route('schedules.publish', $schedule->id))
            ->assertForbidden();

        $this->assertSame('Draft', $schedule->fresh()->publikasi_status);
    }
}
