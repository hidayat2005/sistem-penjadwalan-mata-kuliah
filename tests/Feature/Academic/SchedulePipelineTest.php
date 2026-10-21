<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Models\Course;
use App\Models\HistoriJadwal;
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

class SchedulePipelineTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Course $course;
    private Lecturer $lecturer;
    private Room $room;
    private Semester $semester;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->course   = Course::factory()->create();
        $this->lecturer = Lecturer::factory()->create();
        $this->room     = Room::factory()->create(['capacity' => 40, 'type' => 'Kelas']);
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

    public function test_store_tanpa_konflik_langsung_final_dan_mencatat_histori(): void
    {
        $this->actingAs($this->admin)
            ->post(route('schedules.store'), $this->payload())
            ->assertRedirect(route('schedules.index'))
            ->assertSessionHas('success');

        $schedule = Schedule::latest('id')->firstOrFail();

        $this->assertSame('Final', $schedule->publikasi_status);
        $this->assertSame(0, KonflikJadwal::where('schedule_id', $schedule->id)->count());

        $histori = HistoriJadwal::where('schedule_id', $schedule->id)->get();
        $this->assertCount(1, $histori);
        $this->assertSame(1, $histori->first()->versi);
        $this->assertSame('Dibuat', $histori->first()->aksi);
    }

    public function test_store_dengan_konflik_membuat_draft_konflik_dan_tiga_rekomendasi(): void
    {
        Schedule::factory()->create($this->payload(['class_name' => 'B']));

        $this->actingAs($this->admin)
            ->post(route('schedules.store'), $this->payload(['class_name' => 'A']))
            ->assertRedirect(route('schedules.conflict', Schedule::latest('id')->first()->id));

        $schedule = Schedule::latest('id')->firstOrFail();
        $this->assertSame('Draft', $schedule->publikasi_status);

        $this->assertGreaterThanOrEqual(
            1,
            KonflikJadwal::where('schedule_id', $schedule->id)->where('status_konflik', 'Terdeteksi')->count()
        );

        $rekomendasi = RekomendasiJadwal::where('schedule_id', $schedule->id)
            ->where('status_pilihan', 'Menunggu')
            ->orderBy('urutan')
            ->get();

        $this->assertCount(3, $rekomendasi);
        $this->assertSame([1, 2, 3], $rekomendasi->pluck('urutan')->all());
    }

    public function test_apply_recommendation_lewat_http_menambah_histori_dan_mengubah_jadwal(): void
    {
        Schedule::factory()->create($this->payload(['class_name' => 'B']));
        $this->actingAs($this->admin)
            ->post(route('schedules.store'), $this->payload(['class_name' => 'A']));

        $schedule = Schedule::latest('id')->firstOrFail();
        $this->assertSame('Draft', $schedule->publikasi_status);

        $rekomendasi = RekomendasiJadwal::where('schedule_id', $schedule->id)
            ->where('status_pilihan', 'Menunggu')
            ->orderBy('urutan')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('schedules.apply-recommendation', $schedule->id), [
                'rekomendasi_id' => $rekomendasi->id,
            ])
            ->assertRedirect(route('schedules.index'));

        $schedule->refresh();
        $this->assertSame('Final', $schedule->publikasi_status);
        $this->assertSame($rekomendasi->ruang_alternatif_id, $schedule->room_id);
        $this->assertSame($rekomendasi->hari_alternatif, $schedule->day);
        $this->assertSame(
            $rekomendasi->jam_mulai_alternatif->format('H:i'),
            $schedule->start_time->format('H:i')
        );

        $histori = HistoriJadwal::where('schedule_id', $schedule->id)->orderBy('versi')->get();
        $this->assertCount(2, $histori);
        $this->assertSame([1, 2], $histori->pluck('versi')->all());
        $this->assertSame('Diubah', $histori->last()->aksi);
    }
}
