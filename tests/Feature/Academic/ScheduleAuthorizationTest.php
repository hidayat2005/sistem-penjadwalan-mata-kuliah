<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ScheduleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $dosen;
    private User $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'dosen', 'mahasiswa'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->dosen = User::factory()->create();
        $this->dosen->assignRole('dosen');

        $this->mahasiswa = User::factory()->create();
        $this->mahasiswa->assignRole('mahasiswa');
    }

    public function test_dosen_dan_mahasiswa_menerima_403_pada_operasi_tulis_jadwal(): void
    {
        $schedule = Schedule::factory()->create();

        foreach ([$this->dosen, $this->mahasiswa] as $user) {
            $this->actingAs($user)->post(route('schedules.store'), [])->assertForbidden();
            $this->actingAs($user)->get(route('schedules.create'))->assertForbidden();
            $this->actingAs($user)->get(route('schedules.edit', $schedule->id))->assertForbidden();
            $this->actingAs($user)->patch(route('schedules.update', $schedule->id), [])->assertForbidden();
            $this->actingAs($user)->put(route('schedules.update', $schedule->id), [])->assertForbidden();
            $this->actingAs($user)->delete(route('schedules.destroy', $schedule->id))->assertForbidden();
            $this->actingAs($user)->post(route('schedules.publish', $schedule->id))->assertForbidden();
            $this->actingAs($user)->post(route('schedules.apply-recommendation', $schedule->id), [])->assertForbidden();
            $this->actingAs($user)->get(route('schedules.conflict', $schedule->id))->assertForbidden();
        }
    }

    public function test_dosen_dan_mahasiswa_menerima_403_pada_master_data(): void
    {
        foreach ([$this->dosen, $this->mahasiswa] as $user) {
            $this->actingAs($user)->get(route('faculties.index'))->assertForbidden();
            $this->actingAs($user)->post(route('faculties.store'), [])->assertForbidden();
            $this->actingAs($user)->get(route('courses.index'))->assertForbidden();
            $this->actingAs($user)->post(route('rooms.store'), [])->assertForbidden();
        }
    }

    public function test_admin_dapat_membuka_form_tulis_dan_master_data(): void
    {
        // `schedules/create` harus menang atas `schedules/{schedule}` (urutan route)
        $this->actingAs($this->admin)->get(route('schedules.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('faculties.index'))->assertOk();

        $this->actingAs($this->admin)
            ->post(route('schedules.store'), [])
            ->assertSessionHasErrors(['course_id', 'lecturer_id', 'room_id', 'semester_id']);
    }

    public function test_admin_dapat_mengubah_dan_menghapus_jadwal(): void
    {
        $schedule = Schedule::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('schedules.destroy', $schedule->id))
            ->assertRedirect(route('schedules.index'));

        $this->assertSoftDeleted('schedules', ['id' => $schedule->id]);
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $schedule = Schedule::factory()->create();

        $this->post(route('schedules.store'), [])->assertRedirect(route('login'));
        $this->delete(route('schedules.destroy', $schedule->id))->assertRedirect(route('login'));
    }

    public function test_semua_user_terautentikasi_tetap_dapat_melihat_daftar_jadwal(): void
    {
        $this->actingAs($this->dosen)->get(route('schedules.index'))->assertOk();
        $this->actingAs($this->mahasiswa)->get(route('schedules.index'))->assertOk();
    }
}
