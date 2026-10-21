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
use App\Services\Academic\GreedySchedulingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApplyRecommendationTest extends TestCase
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

        $this->admin     = User::factory()->create();
        $this->admin->assignRole(Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']));
        $this->course    = Course::factory()->create();
        $this->lecturer  = Lecturer::factory()->create();
        $this->room      = Room::factory()->create(['capacity' => 40]);
        $this->otherRoom = Room::factory()->create(['capacity' => 40]);
        $this->semester  = Semester::factory()->create(['is_active' => true]);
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

    private function makeConflictingSchedule(string $className): Schedule
    {
        $this->actingAs($this->admin)
            ->post(route('schedules.store'), $this->payload(['class_name' => $className]));

        return Schedule::where('class_name', $className)->latest('id')->firstOrFail();
    }

    private function snapshot(Schedule $schedule): array
    {
        return [
            'room_id'          => $schedule->room_id,
            'day'              => $schedule->day,
            'start_time'       => $schedule->start_time->format('H:i'),
            'end_time'         => $schedule->end_time->format('H:i'),
            'publikasi_status' => $schedule->publikasi_status,
        ];
    }

    public function test_rekomendasi_milik_jadwal_lain_ditolak_dan_tidak_mengubah_apa_pun(): void
    {
        Schedule::factory()->create($this->payload(['class_name' => 'BASE']));
        $scheduleA = $this->makeConflictingSchedule('A');
        $scheduleB = $this->makeConflictingSchedule('B');

        $rekomendasiB = RekomendasiJadwal::where('schedule_id', $scheduleB->id)->firstOrFail();
        $before       = $this->snapshot($scheduleA->fresh());

        $this->actingAs($this->admin)
            ->from(route('schedules.conflict', $scheduleA->id))
            ->post(route('schedules.apply-recommendation', $scheduleA->id), [
                'rekomendasi_id' => $rekomendasiB->id,
            ])
            ->assertRedirect(route('schedules.conflict', $scheduleA->id))
            ->assertSessionHasErrors('rekomendasi_id');

        $this->assertSame($before, $this->snapshot($scheduleA->fresh()));
        $this->assertSame('Menunggu', $rekomendasiB->fresh()->status_pilihan);
    }

    public function test_rekomendasi_milik_jadwal_sendiri_dapat_diterapkan(): void
    {
        Schedule::factory()->create($this->payload(['class_name' => 'BASE']));
        $schedule = $this->makeConflictingSchedule('A');

        $rekomendasi = RekomendasiJadwal::where('schedule_id', $schedule->id)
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
        $this->assertSame('Dipilih', $rekomendasi->fresh()->status_pilihan);
        $this->assertSame(
            0,
            KonflikJadwal::where('schedule_id', $schedule->id)->where('status_konflik', 'Terdeteksi')->count()
        );
    }

    public function test_service_menolak_rekomendasi_yang_bukan_milik_jadwal(): void
    {
        Schedule::factory()->create($this->payload(['class_name' => 'BASE']));
        $scheduleA = $this->makeConflictingSchedule('A');
        $scheduleB = $this->makeConflictingSchedule('B');

        $rekomendasiB = RekomendasiJadwal::where('schedule_id', $scheduleB->id)->firstOrFail();

        $this->expectException(ModelNotFoundException::class);

        app(GreedySchedulingService::class)->applyRecommendation($scheduleA->id, $rekomendasiB->id);
    }
}
