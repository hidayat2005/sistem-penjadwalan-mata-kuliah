<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Contracts\Services\AutoScheduleServiceInterface;
use App\Enums\AutoScheduleItemStatus;
use App\Enums\AutoScheduleStatus;
use App\Models\AutoScheduleItem;
use App\Models\Course;
use App\Models\HistoriJadwal;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AutoScheduleServiceTest extends TestCase
{
    use RefreshDatabase;

    private AutoScheduleServiceInterface $service;
    private User $user;
    private StudyProgram $studyProgram;
    private Lecturer $lecturer;
    private Room $room;
    private Semester $semester;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(AutoScheduleServiceInterface::class);
        $this->user        = User::factory()->create();
        $this->studyProgram = StudyProgram::factory()->create();
        $this->lecturer    = Lecturer::factory()->create(['study_program_id' => $this->studyProgram->id]);
        $this->room        = Room::factory()->create(['capacity' => 40, 'type' => 'Kelas']);
        $this->semester    = Semester::factory()->create(['number' => 1, 'is_active' => true]);
    }

    private function course(array $overrides = []): Course
    {
        return Course::factory()->create(array_merge([
            'study_program_id' => $this->studyProgram->id,
            'semester_number' => 1,
            'credit' => 3,
            'status' => 'Aktif',
        ], $overrides));
    }

    private function minutes(?string $time): int
    {
        if ($time === null || $time === '') {
            return 0;
        }

        [$hours, $minutes] = array_map('intval', explode(':', $time));

        return $hours * 60 + $minutes;
    }

    /**
     * @param  array<int, AutoScheduleItem>  $items
     */
    private function assertNoConflict(array $items): void
    {
        foreach ($items as $i => $a) {
            if ($a->status !== AutoScheduleItemStatus::TERJADWAL || $a->day === null) {
                continue;
            }

            foreach (array_slice($items, $i + 1) as $b) {
                if ($b->status !== AutoScheduleItemStatus::TERJADWAL || $b->day === null) {
                    continue;
                }

                $overlap = $a->day === $b->day
                    && $this->minutes($a->start_time?->format('H:i')) <= $this->minutes($b->end_time?->format('H:i'))
                    && $this->minutes($a->end_time?->format('H:i')) >= $this->minutes($b->start_time?->format('H:i'));

                if (!$overlap) {
                    continue;
                }

                $this->assertFalse(
                    $a->room_id === $b->room_id,
                    "Bentrok ruangan {$a->room_id} pada {$a->day} {$a->start_time?->format('H:i')}"
                );
                $this->assertFalse(
                    $a->lecturer_id === $b->lecturer_id,
                    "Bentrok dosen {$a->lecturer_id} pada {$a->day} {$a->start_time?->format('H:i')}"
                );
            }
        }
    }

    public function test_readiness_melaporkan_kesiapan_data_semester(): void
    {
        $course = $this->course();
        $this->course(['semester_number' => 2]);

        Schedule::factory()->create([
            'course_id' => $course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $readiness = $this->service->getReadiness($this->semester);

        $this->assertSame([1, 3, 5, 7], $readiness['parity_numbers']);
        $this->assertSame(1, $readiness['course_total']);
        $this->assertSame(1, $readiness['course_with_schedule']);
        $this->assertSame(0, $readiness['course_without_schedule']);
        $this->assertSame(1, $readiness['draft_schedules']);
        $this->assertSame(1, $readiness['eligible_rooms']);
    }

    public function test_run_membuat_preview_tanpa_mengubah_jadwal_resmi(): void
    {
        $course = $this->course();

        $run = $this->service->run($this->semester, false, $this->user->id);

        $this->assertSame(AutoScheduleStatus::PREVIEW, $run->status);
        $this->assertSame(1, $run->total_courses);
        $this->assertSame(1, $run->scheduled_count);
        $this->assertSame(0, $run->failed_count);
        $this->assertSame(0, Schedule::count());

        $item = $run->items->firstOrFail();
        $this->assertSame($course->id, $item->course_id);
        $this->assertSame(AutoScheduleItemStatus::TERJADWAL, $item->status);
        $this->assertSame($this->room->id, $item->room_id);
        $this->assertSame($this->lecturer->id, $item->lecturer_id);
        $this->assertSame(150, $this->minutes($item->end_time?->format('H:i')) - $this->minutes($item->start_time?->format('H:i')));
    }

    public function test_run_hanya_mengambil_mk_dengan_paritas_semester(): void
    {
        $targeted = $this->course(['semester_number' => 1]);
        $alsoTargeted = $this->course(['semester_number' => 3]);
        $this->course(['semester_number' => 2]);
        $this->course(['semester_number' => 4]);
        $this->course(['semester_number' => 5, 'status' => 'Nonaktif']);

        $run = $this->service->run($this->semester, false, $this->user->id);

        $this->assertSame(2, $run->total_courses);
        $this->assertSame(
            [$targeted->id, $alsoTargeted->id],
            $run->items->where('status', AutoScheduleItemStatus::TERJADWAL)->pluck('course_id')->sort()->values()->all()
        );
    }

    public function test_run_hanya_memproses_tingkat_yang_dipilih(): void
    {
        $sem1 = $this->course(['semester_number' => 1]);
        $sem3 = $this->course(['semester_number' => 3]);
        $this->course(['semester_number' => 5]);

        $run = $this->service->run($this->semester, false, $this->user->id, [3]);

        $this->assertSame(1, $run->total_courses);
        $this->assertSame([3], $run->summary['selected_numbers']);
        $this->assertSame(
            [$sem3->id],
            $run->items->pluck('course_id')->all()
        );
        $this->assertNotContains($sem1->id, $run->items->pluck('course_id')->all());
    }

    public function test_run_beberapa_tingkat_dipilih_sekaligus(): void
    {
        $this->course(['semester_number' => 1]);
        $this->course(['semester_number' => 3]);
        $this->course(['semester_number' => 5]);

        $run = $this->service->run($this->semester, false, $this->user->id, [1, 5]);

        $this->assertSame(2, $run->total_courses);
        $this->assertSame([1, 5], $run->summary['selected_numbers']);
    }

    public function test_run_tingkat_di_luar_paritas_diabaikan(): void
    {
        $this->course(['semester_number' => 1]);
        $this->course(['semester_number' => 3]);

        $run = $this->service->run($this->semester, false, $this->user->id, [1, 2, 4]);

        $this->assertSame([1], $run->summary['selected_numbers']);
        $this->assertSame(1, $run->total_courses);
    }

    public function test_run_semua_pilihan_di_luar_paritas_jatuh_ke_semua_paritas(): void
    {
        $this->course(['semester_number' => 1]);
        $this->course(['semester_number' => 3]);

        $run = $this->service->run($this->semester, false, $this->user->id, [2, 4]);

        $this->assertSame([1, 3, 5, 7], $run->summary['selected_numbers']);
        $this->assertSame(2, $run->total_courses);
    }

    public function test_readiness_menghormati_tingkat_yang_dipilih(): void
    {
        $this->course(['semester_number' => 1]);
        $this->course(['semester_number' => 3]);
        $this->course(['semester_number' => 5]);

        $readiness = $this->service->getReadiness($this->semester, [3]);

        $this->assertSame([3], $readiness['selected_numbers']);
        $this->assertSame(1, $readiness['course_total']);
    }

    public function test_run_mode_tanpa_penggantian_melewatkan_mk_yang_sudah_berjadwal(): void
    {
        $course = $this->course();

        Schedule::factory()->create([
            'course_id' => $course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $run = $this->service->run($this->semester, false, $this->user->id);

        $this->assertSame(0, $run->scheduled_count);
        $this->assertSame(1, $run->total_courses);        $this->assertSame(
            'Sudah memiliki jadwal pada semester ini (mode terkunci).',
            $run->summary['skipped'][0]['reason']
        );
        $this->assertSame(1, Schedule::count());
    }

    public function test_run_mode_ganti_mengunci_mk_dengan_jadwal_published(): void
    {
        $draftCourse = $this->course();
        $publishedCourse = $this->course();

        $draft = Schedule::factory()->create([
            'course_id' => $draftCourse->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);
        Schedule::factory()->create([
            'course_id' => $publishedCourse->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Dipublikasi',
        ]);

        $run = $this->service->run($this->semester, true, $this->user->id);

        $this->assertSame([$draft->id], $run->summary['replaced_schedule_ids']);
        $this->assertSame(1, $run->replaced_count);
        $this->assertSame(1, $run->scheduled_count);
        $this->assertStringContainsString('terkunci', $run->summary['skipped'][0]['reason']);
        $this->assertNotNull(Schedule::find($draft->id), 'Preview tidak boleh menghapus jadwal lama.');
    }

    public function test_run_melaporkan_mk_tanpa_dosen_pengampu(): void
    {
        $emptyProgram = StudyProgram::factory()->create();
        $course = $this->course(['study_program_id' => $emptyProgram->id]);

        $run = $this->service->run($this->semester, false, $this->user->id);

        $this->assertSame(0, $run->scheduled_count);
        $this->assertSame(1, $run->failed_count);

        $item = $run->items->firstOrFail();
        $this->assertSame(AutoScheduleItemStatus::GAGAL, $item->status);
        $this->assertSame($course->id, $item->course_id);
        $this->assertStringContainsString('belum punya dosen pengampu', (string) $item->alasan_gagal);
        $this->assertStringContainsString('Tambahkan dosen aktif', (string) $item->alasan_gagal);
        $this->assertStringContainsString("\n", (string) $item->alasan_gagal);
    }

    public function test_run_gagal_ketika_tidak_ada_ruangan_berkapasitas_mencukupi(): void
    {
        $this->course();

        Student::factory()->count(45)->create([
            'study_program_id' => $this->studyProgram->id,
            'semester' => 1,
            'is_active' => true,
        ]);

        $run = $this->service->run($this->semester, false, $this->user->id);

        $this->assertSame(0, $run->scheduled_count);
        $item = $run->items->firstOrFail();
        $this->assertSame(AutoScheduleItemStatus::GAGAL, $item->status);
        $this->assertStringContainsString('Tidak ada ruangan yang cukup', (string) $item->alasan_gagal);
    }

    public function test_run_tidak_menghasilkan_bentrok_ruang_dosen_dan_kelompok(): void
    {
        $courses = collect([
            $this->course(),
            $this->course(),
            $this->course(),
        ]);
        Room::factory()->create(['capacity' => 40, 'type' => 'Kelas']);

        $run = $this->service->run($this->semester, false, $this->user->id);

        $this->assertSame(3, $run->scheduled_count);
        $this->assertNoConflict($run->items->all());
    }

    public function test_approve_menyimpan_jadwal_final_dan_menghapus_draft_yang_diganti(): void
    {
        $course = $this->course();
        $draft = Schedule::factory()->create([
            'course_id' => $course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $run = $this->service->run($this->semester, true, $this->user->id);
        $result = $this->service->approve($run->id, $this->user->id);

        $this->assertSame(1, $result['saved']);
        $this->assertSame(1, $result['replaced']);

        $this->assertSoftDeleted('schedules', ['id' => $draft->id]);

        $saved = Schedule::where('semester_id', $this->semester->id)
            ->where('course_id', $course->id)
            ->whereNull('deleted_at')
            ->firstOrFail();

        $this->assertSame('Final', $saved->publikasi_status);
        $this->assertSame('Aktif', $saved->status);
        $this->assertStringContainsString('Disusun otomatis', (string) $saved->notes);

        $this->assertSame(AutoScheduleStatus::SAVED, $run->fresh()->status);

        $histori = HistoriJadwal::where('schedule_id', $saved->id)->get();
        $this->assertCount(1, $histori);
        $this->assertSame('Dibuat', $histori->first()->aksi);
        $this->assertSame(1, $histori->first()->versi);
    }

    public function test_approve_ditolak_ketika_dijalankan_dua_kali(): void
    {
        $this->course();
        $run = $this->service->run($this->semester, false, $this->user->id);

        $this->service->approve($run->id, $this->user->id);
        $count = Schedule::count();

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('sudah diproses');

        try {
            $this->service->approve($run->id, $this->user->id);
        } finally {
            $this->assertSame($count, Schedule::count(), 'Approve ganda tidak boleh menambah jadwal.');
        }
    }

    public function test_approve_ditolak_ketika_jadwal_draft_yang_diganti_sudah_hilang(): void
    {
        $course = $this->course();
        $draft = Schedule::factory()->create([
            'course_id' => $course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $run = $this->service->run($this->semester, true, $this->user->id);

        $draft->delete();

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('berubah atau dihapus');

        $this->service->approve($run->id, $this->user->id);
    }

    public function test_discard_mengubah_status_preview_dan_tidak_menyentuh_jadwal(): void
    {
        $course = $this->course();
        $draft = Schedule::factory()->create([
            'course_id' => $course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $run = $this->service->run($this->semester, true, $this->user->id);
        $this->service->discard($run->id);

        $this->assertSame(AutoScheduleStatus::DISCARDED, $run->fresh()->status);
        $this->assertNotNull(Schedule::find($draft->id));
        $this->assertSame(1, Schedule::count());
    }

    public function test_export_csv_menghasilkan_header_dan_baris_terjadwal(): void
    {
        $this->course(['code' => 'IF101', 'name' => 'Pemrograman Dasar']);
        $run = $this->service->run($this->semester, false, $this->user->id);

        $csv = $this->service->exportCsv($run->id);
        $lines = array_values(array_filter(explode("\n", trim($csv))));

        $this->assertSame(
            'hari,jam_mulai,jam_selesai,kode_mk,nama_mk,dosen,ruangan,kelas,status,skor,keterangan',
            $lines[0]
        );
        $this->assertStringContainsString('IF101', $lines[1]);
        $this->assertStringContainsString('Pemrograman Dasar', $lines[1]);
        $this->assertStringContainsString('Terjadwal', $lines[1]);
    }

    public function test_export_csv_menyertakan_baris_dilewati(): void
    {
        $this->course();
        $run = $this->service->run($this->semester, false, $this->user->id);

        $occupant = $this->course(['code' => 'IF202']);
        Schedule::factory()->create([
            'course_id' => $occupant->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $run = $this->service->run($this->semester, false, $this->user->id);
        $csv = $this->service->exportCsv($run->id);

        $this->assertStringContainsString('Dilewati', $csv);
    }

    public function test_export_csv_ditolak_ketika_run_tidak_dikenal(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->exportCsv(999999);
    }
}

