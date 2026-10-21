<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Models\Course;
use App\Models\KonflikJadwal;
use App\Models\Lecturer;
use App\Models\RekomendasiJadwal;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ScheduleConflictCleanupTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Course $course;
    private Lecturer $lecturer;
    private Room $room;
    private Room $otherRoom;
    private Semester $semester;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin    = User::factory()->create();
        $this->admin->assignRole(Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']));
        $this->course   = Course::factory()->create();
        $this->lecturer = Lecturer::factory()->create();
        $this->room     = Room::factory()->create(['capacity' => 40]);
        $this->otherRoom = Room::factory()->create(['capacity' => 40]);
        $this->semester = Semester::factory()->create(['is_active' => true]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'course_id'   => $this->course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id'     => $this->room->id,
            'semester_id' => $this->semester->id,
            'day'         => 'Senin',
            'start_time'  => '08:00',
            'end_time'    => '10:00',
            'class_name'  => 'A',
            'status'      => 'Aktif',
        ], $overrides);
    }

    public function test_update_dari_kondisi_berkonflik_ke_bersih_menghapus_record_konflik_dan_rekomendasi_basi(): void
    {
        // Jadwal eksisting di slot Senin 08:00–10:00
        Schedule::factory()->create($this->payload());

        // Buat jadwal baru yang sengaja bentrok -> Draft + konflik + 3 rekomendasi
        $this->actingAs($this->admin)
            ->post(route('schedules.store'), $this->payload(['class_name' => 'B']))
            ->assertRedirect(route('schedules.conflict', Schedule::latest('id')->first()->id));

        $schedule = Schedule::latest('id')->first();
        $this->assertSame('Draft', $schedule->publikasi_status);
        $this->assertGreaterThan(0, KonflikJadwal::where('schedule_id', $schedule->id)->where('status_konflik', 'Terdeteksi')->count());
        $this->assertGreaterThan(0, RekomendasiJadwal::where('schedule_id', $schedule->id)->where('status_pilihan', 'Menunggu')->count());

        // Update ke slot bersih (Sabtu sore, ruangan & dosen lain) -> seharusnya Final
        // dan TIDAK menyisakan konflik/rekomendasi basi
        $this->actingAs($this->admin)
            ->patch(route('schedules.update', $schedule->id), $this->payload([
                'room_id'     => $this->otherRoom->id,
                'day'         => 'Sabtu',
                'start_time'  => '13:00',
                'end_time'    => '15:00',
                'class_name'  => 'B',
            ]))
            ->assertRedirect(route('schedules.index'));

        $schedule->refresh();
        $this->assertSame('Final', $schedule->publikasi_status);

        $this->assertSame(
            0,
            KonflikJadwal::where('schedule_id', $schedule->id)->where('status_konflik', 'Terdeteksi')->count(),
            'Tidak boleh ada konflik "Terdeteksi" tersisa setelah update bersih.'
        );
        $this->assertSame(
            0,
            RekomendasiJadwal::where('schedule_id', $schedule->id)->where('status_pilihan', 'Menunggu')->count(),
            'Tidak boleh ada rekomendasi "Menunggu" tersisa setelah update bersih.'
        );
    }

    public function test_update_masih_berkonflik_mengganti_record_lama_dengan_record_baru(): void
    {
        // Dua jadwal bentrok: slot asal Senin 08:00–10:00 (konflik ruangan + dosen)
        Schedule::factory()->create($this->payload());

        $this->actingAs($this->admin)
            ->post(route('schedules.store'), $this->payload(['class_name' => 'B']))
            ->assertRedirect();

        $schedule = Schedule::latest('id')->first();
        $konflikLama  = KonflikJadwal::where('schedule_id', $schedule->id)->pluck('id');
        $rekomLama    = RekomendasiJadwal::where('schedule_id', $schedule->id)->pluck('id');
        $this->assertNotEmpty($konflikLama);
        $this->assertNotEmpty($rekomLama);

        // Update ke konflik BARU (Selasa 08:00–10:00 dengan jadwal ketiga) ->
        // record lama harus terganti, bukan menumpuk
        Schedule::factory()->create($this->payload(['day' => 'Selasa', 'class_name' => 'C']));

        $this->actingAs($this->admin)
            ->patch(route('schedules.update', $schedule->id), $this->payload([
                'day'        => 'Selasa',
                'class_name' => 'B',
            ]))
            ->assertRedirect(route('schedules.conflict', $schedule->id));

        $schedule->refresh();
        $this->assertSame('Draft', $schedule->publikasi_status);

        $aktif = KonflikJadwal::where('schedule_id', $schedule->id)->where('status_konflik', 'Terdeteksi');
        $this->assertGreaterThan(0, $aktif->count());
        $this->assertEmpty(
            $aktif->pluck('id')->intersect($konflikLama),
            'Konflik lama tidak boleh muncul lagi sebagai "Terdeteksi".'
        );

        $menunggu = RekomendasiJadwal::where('schedule_id', $schedule->id)->where('status_pilihan', 'Menunggu');
        $this->assertLessThanOrEqual(3, $menunggu->count(), 'Rekomendasi menunggu maksimal 3 (top-N), tidak menumpuk.');
        $this->assertEmpty(
            $menunggu->pluck('id')->intersect($rekomLama),
            'Rekomendasi lama tidak boleh masih "Menunggu" setelah regenerasi.'
        );
    }
}
