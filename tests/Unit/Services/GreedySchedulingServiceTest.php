<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\KonflikJadwal;
use App\Models\Lecturer;
use App\Models\RekomendasiJadwal;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\StudyProgram;
use App\Models\Student;
use App\Services\Academic\GreedySchedulingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GreedySchedulingServiceTest extends TestCase
{
    use RefreshDatabase;

    private GreedySchedulingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(GreedySchedulingService::class);
    }

    /**
     * Skor kapasitas ruangan (35%) diharapkan memakai jumlah mahasiswa nyata,
     * bukan default 30.
     *
     * Rumus: min(100, mahasiswa/kapasitas*100) / 100 * 35
     *   - 5/50  -> 3.5
     *   - 4/40  -> 3.5
     *   - 30/50 -> 21.0 (default 30 — BUG K1 lama)
     *   - 30/60 -> 17.5 (default 30 — fallback tanpa data)
     */
    private function kapasitasScore(Course $course, Room $room, Lecturer $lecturer): float
    {
        $candidates = [[
            'strategi'            => 'A',
            'ruang_alternatif_id' => $room->id,
            'hari_alternatif'     => 'Senin',
            'jam_mulai_alternatif'   => '08:00',
            'jam_selesai_alternatif' => '10:00',
            'room'                => $room,
        ]];

        $result = $this->service->evaluateCandidates($candidates, [
            'course_id'   => $course->id,
            'lecturer_id' => $lecturer->id,
            'room_id'     => $room->id,
            'day'         => 'Senin',
            'start_time'  => '08:00',
            'end_time'    => '10:00',
        ]);

        $this->assertNotEmpty($result);

        return (float) $result[0]['detail_skor']['kapasitas_ruangan'];
    }

    public function test_kapasitas_memakai_jumlah_mahasiswa_terdaftar_pada_jadwal_mata_kuliah(): void
    {
        $course    = Course::factory()->create();
        $lecturer  = Lecturer::factory()->create();
        $room      = Room::factory()->create(['capacity' => 50]);

        // Jadwal pertama tanpa mahasiswa (id schedule == id course, jebakan bug lama:
        // Schedule::find(course_id) menemukan jadwal ini lalu jatuh ke default 30)
        $scheduleKosong = Schedule::factory()->create([
            'course_id'   => $course->id,
            'lecturer_id' => $lecturer->id,
            'room_id'     => $room->id,
        ]);
        $this->assertSame($course->id, $scheduleKosong->id);

        // Jadwal kedua membawa 5 mahasiswa terdaftar — inilah data riil yang harus dipakai
        $scheduleBerpenghuni = Schedule::factory()->create([
            'course_id'   => $course->id,
            'lecturer_id' => $lecturer->id,
            'room_id'     => $room->id,
        ]);
        $scheduleBerpenghuni->students()->attach(
            Student::factory()
                ->count(5)
                ->create(['faculty_id' => Faculty::factory()->create()->id])
                ->pluck('id')
        );

        $this->assertEqualsWithDelta(3.5, $this->kapasitasScore($course, $room, $lecturer), 0.01);
    }

    public function test_kapasitas_fallback_ke_cohort_prodi_dan_semester_mata_kuliah(): void
    {
        $program   = StudyProgram::factory()->create();
        $course    = Course::factory()->create([
            'study_program_id' => $program->id,
            'semester_number'  => 3,
        ]);
        $lecturer  = Lecturer::factory()->create();
        $room      = Room::factory()->create(['capacity' => 40]);

        // 4 mahasiswa aktif angkatan pengambil MK ini
        $faculty = Faculty::factory()->create();
        Student::factory()->count(4)->create([
            'study_program_id' => $program->id,
            'semester'         => 3,
            'faculty_id'       => $faculty->id,
        ]);
        // Tidak ikut: nonaktif
        Student::factory()->create([
            'study_program_id' => $program->id,
            'semester'         => 3,
            'is_active'        => false,
            'faculty_id'       => $faculty->id,
        ]);
        // Tidak ikut: semester berbeda
        Student::factory()->count(2)->create([
            'study_program_id' => $program->id,
            'semester'         => 5,
            'faculty_id'       => $faculty->id,
        ]);

        // Tidak ada jadwal sama sekali untuk course ini -> tanpa bug lama skor jadi 21.0 (default 30)
        $this->assertEqualsWithDelta(3.5, $this->kapasitasScore($course, $room, $lecturer), 0.01);
    }

    public function test_kapasitas_fallback_ke_default_30_ketika_tidak_ada_data_mahasiswa(): void
    {
        $course   = Course::factory()->create();
        $lecturer = Lecturer::factory()->create();
        $room     = Room::factory()->create(['capacity' => 60]);

        $this->assertEqualsWithDelta(17.5, $this->kapasitasScore($course, $room, $lecturer), 0.01);
    }

    public function test_detail_skor_total_dalam_rentang_0_sampai_100(): void
    {
        $course   = Course::factory()->create();
        $lecturer = Lecturer::factory()->create();
        $room     = Room::factory()->create(['capacity' => 40]);

        $result = $this->service->evaluateCandidates([[
            'strategi'            => 'B',
            'ruang_alternatif_id' => $room->id,
            'hari_alternatif'     => 'Rabu',
            'jam_mulai_alternatif'   => '10:00',
            'jam_selesai_alternatif' => '12:00',
            'room'                => $room,
        ]], [
            'course_id'   => $course->id,
            'lecturer_id' => $lecturer->id,
            'room_id'     => $room->id,
            'day'         => 'Senin',
            'start_time'  => '08:00',
            'end_time'    => '10:00',
        ]);

        $total = array_sum($result[0]['detail_skor']);
        $this->assertGreaterThanOrEqual(0, $total);
        $this->assertLessThanOrEqual(100, $total);
        $this->assertSame(
            ['kapasitas_ruangan', 'efisiensi_waktu', 'beban_dosen', 'tipe_ruangan', 'preferensi_hari'],
            array_keys($result[0]['detail_skor'])
        );
    }

    // =========================================================================
    // Deteksi Konflik — predikat overlap (kebijakan G3: berdempetan = konflik)
    // =========================================================================

    private function schedule(array $attrs = []): Schedule
    {
        return Schedule::factory()->create(array_merge([
            'day'        => 'Senin',
            'start_time' => '08:00',
            'end_time'   => '10:00',
        ], $attrs));
    }

    private function data(array $attrs = []): array
    {
        return array_merge([
            'course_id'   => Course::factory()->create()->id,
            'lecturer_id' => Lecturer::factory()->create()->id,
            'room_id'     => Room::factory()->create()->id,
            'day'         => 'Senin',
            'start_time'  => '08:00',
            'end_time'    => '10:00',
        ], $attrs);
    }

    public function test_predikat_overlap_berdempetan_dan_containment_dianggap_konflik(): void
    {
        $room     = Room::factory()->create();
        $lecturer = Lecturer::factory()->create();

        $this->schedule([
            'room_id'     => $room->id,
            'lecturer_id' => $lecturer->id,
            'start_time'  => '08:00',
            'end_time'    => '10:00',
        ]);

        $check = fn (string $start, string $end) => $this->service->detectConflicts(
            $this->data([
                'room_id'     => $room->id,
                'lecturer_id' => Lecturer::factory()->create()->id,
                'start_time'  => $start,
                'end_time'    => $end,
            ])
        );

        // Berdempetan (10:00 tepat setelah 10:00) -> tetap konflik (G3 revisi)
        $this->assertNotEmpty($check('10:00', '12:00'), 'Jadwal berdempetan harus dianggap konflik.');
        // Overlap parsial
        $this->assertNotEmpty($check('09:00', '11:00'), 'Overlap parsial harus konflik.');
        // Containment
        $this->assertNotEmpty($check('07:00', '20:00'), 'Jadwal yang membungkus jadwal lain harus konflik.');
        // Benar-benar terpisah
        $this->assertEmpty($check('10:30', '12:00'), 'Slot yang terpisah tidak boleh konflik.');
        // Berdempet di awal (selesai tepat saat jadwal lain mulai)
        $this->assertNotEmpty($check('06:00', '08:00'), 'Slot yang berdempet di awal harus konflik.');
    }

    public function test_detect_conflicts_mengembalikan_jenis_konflik_yang_tepat(): void
    {
        $room     = Room::factory()->create();
        $roomLain = Room::factory()->create();
        $lecturer = Lecturer::factory()->create();
        $dosenLain = Lecturer::factory()->create();

        $this->schedule([
            'room_id'     => $room->id,
            'lecturer_id' => $lecturer->id,
        ]);

        $types = fn (array $override) => array_column(
            $this->service->detectConflicts($this->data(array_merge([
                'room_id'     => $room->id,
                'lecturer_id' => $lecturer->id,
            ], $override))),
            'type'
        );

        $this->assertSame(['Ruangan'], $types(['lecturer_id' => $dosenLain->id]));
        $this->assertSame(['Dosen'], $types(['room_id' => $roomLain->id]));
        $this->assertSame(['Ruangan', 'Dosen'], $types([]));
        $this->assertSame([], $types([
            'room_id'     => $roomLain->id,
            'lecturer_id' => $dosenLain->id,
            'day'         => 'Selasa',
        ]));
    }

    // =========================================================================
    // Generate Kandidat — 3 strategi
    // =========================================================================

    public function test_generate_candidates_menghasilkan_tiga_strategi_yang_bebas_konflik(): void
    {
        $roomAsal = Room::factory()->create([
            'is_active' => true,
            'status'    => 'Tersedia',
            'capacity'  => 40,
            'type'      => 'Kelas',
        ]);
        $roomLain = Room::factory()->create([
            'is_active' => true,
            'status'    => 'Tersedia',
            'capacity'  => 40,
            'type'      => 'Kelas',
        ]);

        $lecturer       = Lecturer::factory()->create();
        $lecturerBentrok = Lecturer::factory()->create();
        $course         = Course::factory()->create(['name' => 'Algoritma', 'code' => 'ALG101']);
        $semester       = Semester::factory()->create(['is_active' => true]);

        // Jadwal yang menempati ruangan asal pada Senin 08:00–10:00
        $this->schedule([
            'room_id'     => $roomAsal->id,
            'lecturer_id' => $lecturerBentrok->id,
            'start_time'  => '08:00',
            'end_time'    => '10:00',
        ]);

        $data = [
            'course_id'   => $course->id,
            'lecturer_id' => $lecturer->id,
            'room_id'     => $roomAsal->id,
            'semester_id' => $semester->id,
            'day'         => 'Senin',
            'start_time'  => '08:00',
            'end_time'    => '10:00',
            'class_name'  => 'A',
            'status'      => 'Aktif',
        ];

        $candidates = $this->service->generateCandidates($data, $semester->id);

        $this->assertNotEmpty($candidates);

        $strategies = array_unique(array_column($candidates, 'strategi'));
        sort($strategies);
        $this->assertSame(['A', 'B', 'C'], $strategies, 'Ketiga strategi harus menghasilkan kandidat.');

        foreach ($candidates as $candidate) {
            if ($candidate['strategi'] === 'B') {
                $this->assertNotSame(
                    '08:00',
                    $candidate['jam_mulai_alternatif'],
                    'Strategi B tidak boleh menawarkan jam asal.'
                );
            }

            $this->assertLessThanOrEqual(
                '18:00',
                $candidate['jam_selesai_alternatif'],
                'Tidak boleh ada kandidat yang selesai setelah 18:00.'
            );

            $this->assertEmpty(
                $this->service->detectConflicts([
                    'course_id'   => $data['course_id'],
                    'lecturer_id' => $data['lecturer_id'],
                    'room_id'     => $candidate['ruang_alternatif_id'],
                    'day'         => $candidate['hari_alternatif'],
                    'start_time'  => $candidate['jam_mulai_alternatif'],
                    'end_time'    => $candidate['jam_selesai_alternatif'],
                ]),
                'Kandidat tidak boleh mengandung konflik ruangan/dosen.'
            );

            if ($candidate['strategi'] === 'A') {
                $this->assertNotSame($roomAsal->id, $candidate['ruang_alternatif_id']);
                $this->assertSame('Senin', $candidate['hari_alternatif']);
            }
            if ($candidate['strategi'] === 'B') {
                $this->assertSame($roomAsal->id, $candidate['ruang_alternatif_id']);
                $this->assertSame('Senin', $candidate['hari_alternatif']);
            }
            if ($candidate['strategi'] === 'C') {
                $this->assertSame($roomAsal->id, $candidate['ruang_alternatif_id']);
                $this->assertNotSame('Senin', $candidate['hari_alternatif']);
            }
        }
    }

    public function test_evaluate_candidates_mengambil_top_n_terurut_tanpa_duplikat(): void
    {
        $course   = Course::factory()->create();
        $lecturer = Lecturer::factory()->create();
        $semester = Semester::factory()->create();
        $roomA    = Room::factory()->create(['capacity' => 40, 'type' => 'Kelas']);
        $roomB    = Room::factory()->create(['capacity' => 30, 'type' => 'Kelas']);

        $candidate = fn (Room $room, string $day, string $start, string $end) => [
            'strategi'               => 'A',
            'ruang_alternatif_id'    => $room->id,
            'hari_alternatif'        => $day,
            'jam_mulai_alternatif'   => $start,
            'jam_selesai_alternatif' => $end,
            'room'                   => $room,
        ];

        $candidates = [
            $candidate($roomA, 'Senin', '08:00', '10:00'),
            $candidate($roomA, 'Senin', '08:00', '10:00'), // duplikat kunci
            $candidate($roomB, 'Rabu', '13:00', '15:00'),
            $candidate($roomA, 'Sabtu', '16:00', '18:00'),
            $candidate($roomB, 'Selasa', '09:00', '11:00'),
        ];

        $result = $this->service->evaluateCandidates($candidates, [
            'course_id'   => $course->id,
            'lecturer_id' => $lecturer->id,
            'room_id'     => $roomA->id,
            'day'         => 'Senin',
            'start_time'  => '08:00',
            'end_time'    => '10:00',
        ], 3);

        $this->assertCount(3, $result);

        $skor     = array_column($result, 'skor');
        $sorted   = $skor;
        rsort($sorted);
        $this->assertSame($sorted, $skor, 'Hasil harus terurut menurun (Greedy).');

        $keys = array_map(
            fn ($item) => "{$item['ruang_alternatif_id']}-{$item['hari_alternatif']}-{$item['jam_mulai_alternatif']}",
            $result
        );
        $this->assertSame(array_values(array_unique($keys)), $keys, 'Tidak boleh ada duplikat slot.');

        foreach ($result as $item) {
            $this->assertLessThanOrEqual(100, $item['skor']);
            $this->assertGreaterThanOrEqual(0, $item['skor']);
            $this->assertCount(5, $item['detail_skor']);
            $this->assertNotEmpty($item['alasan']);
        }
    }

    // =========================================================================
    // Apply Recommendation — efek samping
    // =========================================================================

    public function test_apply_recommendation_memindahkan_jadwal_dan_menutup_rekomendasi_lain(): void
    {
        $schedule = Schedule::factory()->create(['publikasi_status' => 'Draft']);
        $roomAsal = $schedule->room_id;
        $roomBaru = Room::factory()->create(['capacity' => 40]);

        $konflik = KonflikJadwal::create([
            'schedule_id'    => $schedule->id,
            'jenis_konflik'  => 'Ruangan',
            'deskripsi'      => 'Bentrok',
            'status_konflik' => 'Terdeteksi',
        ]);

        $make = fn (int $urutan, Room $room, string $status = 'Menunggu') => RekomendasiJadwal::create([
            'schedule_id'            => $schedule->id,
            'konflik_id'             => $konflik->id,
            'ruang_alternatif_id'    => $room->id,
            'hari_alternatif'        => 'Rabu',
            'jam_mulai_alternatif'   => '13:00',
            'jam_selesai_alternatif' => '15:00',
            'skor'                   => 90 - $urutan,
            'detail_skor'            => [],
            'alasan'                 => 'Alternatif',
            'urutan'                 => $urutan,
            'status_pilihan'         => $status,
        ]);

        $dipilih = $make(1, $roomBaru);
        $lain1   = $make(2, Room::factory()->create());
        $lain2   = $make(3, Room::factory()->create());

        $updated = $this->service->applyRecommendation($schedule->id, $dipilih->id);

        $this->assertSame($roomBaru->id, $updated->room_id);
        $this->assertSame('Rabu', $updated->day);
        $this->assertSame('Final', $updated->publikasi_status);
        $this->assertNotSame($roomAsal, $updated->room_id);

        $this->assertSame('Dipilih', $dipilih->fresh()->status_pilihan);
        $this->assertSame('Ditolak', $lain1->fresh()->status_pilihan);
        $this->assertSame('Ditolak', $lain2->fresh()->status_pilihan);
        $this->assertSame('Diselesaikan', $konflik->fresh()->status_konflik);
    }
}
