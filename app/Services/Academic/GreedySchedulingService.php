<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Models\Course;
use App\Models\KonflikJadwal;
use App\Models\Lecturer;
use App\Models\RekomendasiJadwal;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * GreedySchedulingService
 *
 * Mengimplementasikan Algoritma Greedy untuk:
 * 1. Deteksi konflik jadwal (Ruangan, Dosen, Waktu)
 * 2. Generasi kandidat slot alternatif
 * 3. Evaluasi & scoring kandidat dengan fungsi greedy multi-kriteria
 * 4. Pemilihan top-N rekomendasi terbaik
 *
 * Fungsi Scoring (Greedy Criterion):
 *   Skor = w1*KapasitasRuangan + w2*EfisiensiWaktu + w3*BebanDosen + w4*TipeRuangan + w5*PilihanHari
 *   Bobot: w1=35%, w2=25%, w3=20%, w4=15%, w5=5%
 */
class GreedySchedulingService
{
    // =========================================================================
    // Bobot Greedy (harus total = 100)
    // =========================================================================
    private const BOBOT_KAPASITAS_RUANGAN  = 35.0;
    private const BOBOT_EFISIENSI_WAKTU    = 25.0;
    private const BOBOT_BEBAN_DOSEN        = 20.0;
    private const BOBOT_TIPE_RUANGAN       = 15.0;
    private const BOBOT_PREFERENSI_HARI    = 5.0;

    // Hari dengan preferensi paling produktif (nilai tertinggi)
    private const PREFERENSI_HARI = [
        'Senin'  => 100,
        'Selasa' => 90,
        'Rabu'   => 85,
        'Kamis'  => 80,
        'Jumat'  => 60,
        'Sabtu'  => 40,
    ];

    // Jam mulai yang paling efisien (pagi lebih baik)
    private const PREFERENSI_JAM = [
        '07' => 100, '08' => 100, '09' => 95,
        '10' => 90,  '11' => 85,  '12' => 60,
        '13' => 75,  '14' => 70,  '15' => 65,
        '16' => 50,  '17' => 40,  '18' => 30,
    ];

    // =========================================================================
    // STEP 1 — Deteksi Jenis Konflik
    // =========================================================================

    /**
     * Deteksi semua jenis konflik untuk data jadwal yang diberikan.
     * Mengembalikan array konflik (bisa lebih dari 1 jenis).
     *
     * @param  array    $data       Data jadwal yang akan disimpan
     * @param  int|string|null $excludeId  ID jadwal yang dikecualikan (saat update)
     * @return array<int, array{type: string, description: string, conflicting_schedule: Schedule|null}>
     */
    public function detectConflicts(array $data, int|string|null $excludeId = null): array
    {
        $conflicts = [];

        // -- Konflik Ruangan --
        $roomConflict = $this->checkRoomConflict($data, $excludeId);
        if ($roomConflict) {
            $conflicts[] = [
                'type'                 => 'Ruangan',
                'description'          => "Ruangan {$roomConflict->room->name} sudah digunakan oleh "
                    . "{$roomConflict->course->name} ({$roomConflict->class_name}) "
                    . "pada {$data['day']} {$data['start_time']}–{$data['end_time']}.",
                'conflicting_schedule' => $roomConflict,
            ];
        }

        // -- Konflik Dosen --
        $lecturerConflict = $this->checkLecturerConflict($data, $excludeId);
        if ($lecturerConflict) {
            $conflicts[] = [
                'type'                 => 'Dosen',
                'description'          => "Dosen {$lecturerConflict->lecturer->name} sudah mengajar "
                    . "{$lecturerConflict->course->name} ({$lecturerConflict->class_name}) "
                    . "pada {$data['day']} {$data['start_time']}–{$data['end_time']}.",
                'conflicting_schedule' => $lecturerConflict,
            ];
        }

        return $conflicts;
    }

    // =========================================================================
    // STEP 2 — Generate Kandidat Slot Alternatif
    // =========================================================================

    /**
     * Hasilkan daftar kandidat slot jadwal alternatif berdasarkan konflik.
     * Tiga strategi:
     *   Strategi A: Ruangan lain, hari & jam sama
     *   Strategi B: Jam lain di hari yang sama, ruangan sama
     *   Strategi C: Hari lain yang tersedia, ruangan & jam dioptimalkan
     *
     * @param  array  $data      Data jadwal asal yang konflik
     * @param  int    $semesterId Semester aktif
     * @return array             Daftar kandidat slot
     */
    public function generateCandidates(array $data, int $semesterId): array
    {
        $candidates = [];

        // Strategi A: Ruangan lain, hari & jam sama
        $candidates = array_merge($candidates, $this->candidatesByOtherRoom($data, $semesterId));

        // Strategi B: Jam lain, hari & ruangan sama
        $candidates = array_merge($candidates, $this->candidatesByOtherTime($data, $semesterId));

        // Strategi C: Hari lain
        $candidates = array_merge($candidates, $this->candidatesByOtherDay($data, $semesterId));

        return $candidates;
    }

    // =========================================================================
    // STEP 3 — Greedy Evaluation: Scoring & Ranking
    // =========================================================================

    /**
     * Evaluasi semua kandidat menggunakan Algoritma Greedy:
     * hitung skor setiap kandidat → sort descending → ambil top-N.
     *
     * @param  array  $candidates Daftar kandidat dari generateCandidates()
     * @param  array  $data       Data jadwal asal
     * @param  int    $topN       Jumlah rekomendasi yang dikembalikan
     * @return array              Kandidat terurut berdasarkan skor (terbaik pertama)
     */
    public function evaluateCandidates(array $candidates, array $data, int $topN = 3): array
    {
        $scored = [];

        foreach ($candidates as $candidate) {
            $detail = $this->calculateDetailScore($candidate, $data);
            $totalScore = array_sum($detail);

            $scored[] = array_merge($candidate, [
                'skor'        => round($totalScore, 2),
                'detail_skor' => $detail,
                'alasan'      => $this->buildReason($candidate, $detail),
            ]);
        }

        // Greedy: pilih yang skornya paling tinggi terlebih dahulu
        usort($scored, fn($a, $b) => $b['skor'] <=> $a['skor']);

        // Hilangkan duplikat berdasarkan kombinasi ruangan+hari+jam
        $seen      = [];
        $unique    = [];
        foreach ($scored as $item) {
            $key = "{$item['ruang_alternatif_id']}-{$item['hari_alternatif']}-{$item['jam_mulai_alternatif']}";
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $unique[]   = $item;
            }
        }

        return array_slice($unique, 0, $topN);
    }

    // =========================================================================
    // STEP 4 — Simpan Konflik & Rekomendasi ke Database
    // =========================================================================

    /**
     * Simpan konflik yang terdeteksi dan rekomendasi Greedy ke database.
     *
     * @param  int   $scheduleId   ID jadwal yang konflik
     * @param  array $conflicts    Hasil detectConflicts()
     * @param  array $candidates   Hasil evaluateCandidates()
     * @return array{konflik_ids: int[], rekomendasi_ids: int[]}
     */
    public function saveConflictsAndRecommendations(
        int $scheduleId,
        array $conflicts,
        array $candidates
    ): array {
        return DB::transaction(function () use ($scheduleId, $conflicts, $candidates) {
            $konflikIds      = [];
            $rekomendasiIds  = [];

            // Simpan setiap konflik
            foreach ($conflicts as $conflict) {
                $konflik = KonflikJadwal::create([
                    'schedule_id'            => $scheduleId,
                    'jenis_konflik'          => $conflict['type'],
                    'deskripsi'              => $conflict['description'],
                    'status_konflik'         => 'Terdeteksi',
                    'conflicting_schedule_id' => $conflict['conflicting_schedule']?->id,
                ]);
                $konflikIds[] = $konflik->id;
            }

            $konflikId = $konflikIds[0] ?? null; // Asosiasikan rekomendasi ke konflik pertama

            // Simpan rekomendasi (sudah terurut dari terbaik)
            foreach ($candidates as $urutan => $candidate) {
                $rek = RekomendasiJadwal::create([
                    'schedule_id'            => $scheduleId,
                    'konflik_id'             => $konflikId,
                    'ruang_alternatif_id'    => $candidate['ruang_alternatif_id'],
                    'hari_alternatif'        => $candidate['hari_alternatif'],
                    'jam_mulai_alternatif'   => $candidate['jam_mulai_alternatif'],
                    'jam_selesai_alternatif' => $candidate['jam_selesai_alternatif'],
                    'skor'                   => $candidate['skor'],
                    'detail_skor'            => $candidate['detail_skor'],
                    'alasan'                 => $candidate['alasan'],
                    'urutan'                 => $urutan + 1,
                    'status_pilihan'         => 'Menunggu',
                ]);
                $rekomendasiIds[] = $rek->id;
            }

            return [
                'konflik_ids'     => $konflikIds,
                'rekomendasi_ids' => $rekomendasiIds,
            ];
        });
    }

    /**
     * Terapkan rekomendasi yang dipilih admin ke jadwal.
     * Update jadwal dengan slot alternatif dan tandai konflik sebagai diselesaikan.
     *
     * @param  int $scheduleId     ID jadwal yang akan diupdate
     * @param  int $rekomendasiId  ID rekomendasi yang dipilih
     * @return Schedule            Jadwal yang sudah diupdate
     */
    public function applyRecommendation(int $scheduleId, int $rekomendasiId): Schedule
    {
        return DB::transaction(function () use ($scheduleId, $rekomendasiId) {
            $schedule    = Schedule::findOrFail($scheduleId);
            $rekomendasi = RekomendasiJadwal::where('schedule_id', $scheduleId)
                ->findOrFail($rekomendasiId);

            // Terapkan slot alternatif ke jadwal
            $schedule->update([
                'room_id'    => $rekomendasi->ruang_alternatif_id ?? $schedule->room_id,
                'day'        => $rekomendasi->hari_alternatif    ?? $schedule->day,
                'start_time' => $rekomendasi->jam_mulai_alternatif   ?? $schedule->start_time,
                'end_time'   => $rekomendasi->jam_selesai_alternatif ?? $schedule->end_time,
                'publikasi_status' => 'Final',
            ]);

            // Tandai rekomendasi yang dipilih
            $rekomendasi->update(['status_pilihan' => 'Dipilih']);

            // Tolak rekomendasi lain untuk jadwal ini
            RekomendasiJadwal::where('schedule_id', $scheduleId)
                ->where('id', '!=', $rekomendasiId)
                ->where('status_pilihan', 'Menunggu')
                ->update(['status_pilihan' => 'Ditolak']);

            // Tandai konflik sebagai diselesaikan
            KonflikJadwal::where('schedule_id', $scheduleId)
                ->where('status_konflik', 'Terdeteksi')
                ->update(['status_konflik' => 'Diselesaikan']);

            Log::info("Greedy: Rekomendasi #{$rekomendasiId} diterapkan ke jadwal #{$scheduleId}. Skor: {$rekomendasi->skor}");

            return $schedule->fresh(['course', 'lecturer', 'room', 'semester']);
        });
    }

    // =========================================================================
    // PRIVATE: Conflict Checkers
    // =========================================================================

    private function checkRoomConflict(array $data, int|string|null $excludeId): ?Schedule
    {
        $query = Schedule::where('day', $data['day'])
            ->where('room_id', $data['room_id'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                  ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                  ->orWhere(function ($q2) use ($data) {
                      $q2->where('start_time', '<=', $data['start_time'])
                         ->where('end_time', '>=', $data['end_time']);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->with(['course', 'lecturer', 'room'])->first();
    }

    private function checkLecturerConflict(array $data, int|string|null $excludeId): ?Schedule
    {
        $query = Schedule::where('day', $data['day'])
            ->where('lecturer_id', $data['lecturer_id'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                  ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                  ->orWhere(function ($q2) use ($data) {
                      $q2->where('start_time', '<=', $data['start_time'])
                         ->where('end_time', '>=', $data['end_time']);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->with(['course', 'lecturer', 'room'])->first();
    }

    private function isSlotFree(int|string $roomId, string $day, string $startTime, string $endTime, int|string|null $excludeId = null): bool
    {
        $query = Schedule::where('room_id', $roomId)
            ->where('day', $day)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($q2) use ($startTime, $endTime) {
                      $q2->where('start_time', '<=', $startTime)
                         ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->doesntExist();
    }

    private function isLecturerFree(int|string $lecturerId, string $day, string $startTime, string $endTime, int|string|null $excludeId = null): bool
    {
        $query = Schedule::where('lecturer_id', $lecturerId)
            ->where('day', $day)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($q2) use ($startTime, $endTime) {
                      $q2->where('start_time', '<=', $startTime)
                         ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->doesntExist();
    }

    // =========================================================================
    // PRIVATE: Candidate Generators
    // =========================================================================

    /** Strategi A: Cari ruangan lain, hari & jam sama */
    private function candidatesByOtherRoom(array $data, int $semesterId): array
    {
        $candidates = [];
        $rooms = Room::where('is_active', true)
            ->where('id', '!=', $data['room_id'])
            ->where('status', '!=', 'Maintenance')
            ->get();

        foreach ($rooms as $room) {
            if ($this->isSlotFree($room->id, $data['day'], $data['start_time'], $data['end_time'])
                && $this->isLecturerFree($data['lecturer_id'], $data['day'], $data['start_time'], $data['end_time'])
            ) {
                $candidates[] = [
                    'strategi'               => 'A',
                    'ruang_alternatif_id'    => $room->id,
                    'hari_alternatif'        => $data['day'],
                    'jam_mulai_alternatif'   => $data['start_time'],
                    'jam_selesai_alternatif' => $data['end_time'],
                    'room'                   => $room,
                ];
            }
        }

        return $candidates;
    }

    /** Strategi B: Jam lain, hari & ruangan sama */
    private function candidatesByOtherTime(array $data, int $semesterId): array
    {
        $candidates = [];
        $duration   = $this->calculateDurationMinutes($data['start_time'], $data['end_time']);
        $timeSlots  = $this->generateTimeSlots($duration);
        $room       = Room::find($data['room_id']);

        foreach ($timeSlots as $slot) {
            // Lewati jika jam sama dengan asal
            if ($slot['start'] === $data['start_time']) {
                continue;
            }

            if ($this->isSlotFree($data['room_id'], $data['day'], $slot['start'], $slot['end'])
                && $this->isLecturerFree($data['lecturer_id'], $data['day'], $slot['start'], $slot['end'])
            ) {
                $candidates[] = [
                    'strategi'               => 'B',
                    'ruang_alternatif_id'    => $data['room_id'],
                    'hari_alternatif'        => $data['day'],
                    'jam_mulai_alternatif'   => $slot['start'],
                    'jam_selesai_alternatif' => $slot['end'],
                    'room'                   => $room,
                ];
            }
        }

        return $candidates;
    }

    /** Strategi C: Hari lain */
    private function candidatesByOtherDay(array $data, int $semesterId): array
    {
        $candidates = [];
        $allDays    = array_keys(self::PREFERENSI_HARI);
        $room       = Room::find($data['room_id']);

        foreach ($allDays as $day) {
            if ($day === $data['day']) {
                continue;
            }

            if ($this->isSlotFree($data['room_id'], $day, $data['start_time'], $data['end_time'])
                && $this->isLecturerFree($data['lecturer_id'], $day, $data['start_time'], $data['end_time'])
            ) {
                $candidates[] = [
                    'strategi'               => 'C',
                    'ruang_alternatif_id'    => $data['room_id'],
                    'hari_alternatif'        => $day,
                    'jam_mulai_alternatif'   => $data['start_time'],
                    'jam_selesai_alternatif' => $data['end_time'],
                    'room'                   => $room,
                ];
            }
        }

        return $candidates;
    }

    // =========================================================================
    // PRIVATE: Greedy Scoring Functions
    // =========================================================================

    /**
     * Hitung skor detail per kriteria untuk satu kandidat.
     * Setiap nilai sudah terbobot sehingga total skor = 0..100.
     *
     * Parameter opsional dipakai oleh penyusunan otomatis (satu semester) agar
     * beban dosen & estimasi mahasiswa dapat dipasok dari memori tanpa query
     * berulang. Nilai default mempertahankan perilaku lama (query DB).
     */
    public function calculateDetailScore(
        array $candidate,
        array $data,
        ?int $lecturerScheduleCount = null,
        ?int $expectedStudents = null
    ): array {
        $course   = ($data['course'] ?? null) instanceof Course
            ? $data['course']
            : Course::find($data['course_id']);
        $room     = ($candidate['room'] ?? null) instanceof Room
            ? $candidate['room']
            : Room::find($candidate['ruang_alternatif_id']);

        // Kriteria 1 — Kapasitas Ruangan (35%)
        // Skor tinggi jika kapasitas ruang mendekati jumlah mahasiswa MK
        $expectedStudents ??= $this->estimateStudentCount($data);
        $roomCapacity     = $room?->capacity ?? 0;
        $kapasitasScore   = $roomCapacity > 0
            ? min(100, ($expectedStudents / $roomCapacity) * 100)
            : 0;
        // Hukum ruangan terlalu besar (pemborosan) atau terlalu kecil
        if ($roomCapacity > 0 && $roomCapacity < $expectedStudents) {
            $kapasitasScore = max(0, $kapasitasScore - 30); // penalti kapasitas kurang
        }
        $bobotKapasitas = ($kapasitasScore / 100) * self::BOBOT_KAPASITAS_RUANGAN;

        // Kriteria 2 — Efisiensi Waktu (25%)
        $jamMulaiHour   = (int) substr($candidate['jam_mulai_alternatif'], 0, 2);
        $jamKey         = str_pad((string) $jamMulaiHour, 2, '0', STR_PAD_LEFT);
        $jamScore       = self::PREFERENSI_JAM[$jamKey] ?? 30;
        $bobotWaktu     = ($jamScore / 100) * self::BOBOT_EFISIENSI_WAKTU;

        // Kriteria 3 — Beban Dosen (20%)
        // Semakin sedikit jadwal dosen = skor lebih tinggi
        $lecturerScheduleCount ??= Schedule::where('lecturer_id', $data['lecturer_id'])->count();
        $bebanScore   = max(0, 100 - ($lecturerScheduleCount * 10)); // -10 poin per jadwal
        $bobotBeban   = ($bebanScore / 100) * self::BOBOT_BEBAN_DOSEN;

        // Kriteria 4 — Tipe Ruangan sesuai MK (15%)
        $tipeScore  = $this->scoringRoomTypeMatch($room, $course);
        $bobotTipe  = ($tipeScore / 100) * self::BOBOT_TIPE_RUANGAN;

        // Kriteria 5 — Preferensi Hari (5%)
        $hariScore    = self::PREFERENSI_HARI[$candidate['hari_alternatif']] ?? 50;
        $bobotHari    = ($hariScore / 100) * self::BOBOT_PREFERENSI_HARI;

        return [
            'kapasitas_ruangan' => round($bobotKapasitas, 2),
            'efisiensi_waktu'   => round($bobotWaktu, 2),
            'beban_dosen'       => round($bobotBeban, 2),
            'tipe_ruangan'      => round($bobotTipe, 2),
            'preferensi_hari'   => round($bobotHari, 2),
        ];
    }

    /** Cocokkan tipe ruangan dengan jenis mata kuliah */
    private function scoringRoomTypeMatch(?Room $room, $course): float
    {
        if (!$room) {
            return 0;
        }

        // Jika ada informasi jenis MK (praktikum → lab, teori → kelas)
        $roomType   = strtolower($room->type ?? '');
        $courseName = strtolower($course?->name ?? '');
        $courseCode = strtolower($course?->code ?? '');

        $isPraktikum = str_contains($courseName, 'praktik')
            || str_contains($courseName, 'lab')
            || str_contains($courseCode, 'p');

        if ($isPraktikum && str_contains($roomType, 'lab')) {
            return 100; // Perfect match
        }
        if (!$isPraktikum && str_contains($roomType, 'kelas')) {
            return 100; // Perfect match
        }
        if (str_contains($roomType, 'kelas') || str_contains($roomType, 'lab')) {
            return 50;  // Tidak ideal tapi bisa
        }

        return 30; // Ruangan umum/aula
    }

    /**
     * Estimasi jumlah mahasiswa mata kuliah untuk kriteria kapasitas ruangan (35%).
     *
     * Prioritas data:
     * 1. Mahasiswa yang benar-benar terdaftar pada jadwal MK ini (relasi schedule_student).
     *    Dihitung dari baris jadwal MK dengan jumlah mahasiswa terbesar — satu MK bisa punya
     *    beberapa baris jadwal (sesi/kelas berbeda), penjumlahan akan menggandakan jumlah.
     * 2. Mahasiswa aktif program studi + semester yang sama dengan MK (angkatan pengambil).
     * 3. Default 30 bila sama sekali tidak ada data.
     */
    private function estimateStudentCount(array $data): int
    {
        $course = Course::find($data['course_id'] ?? 0);

        return $course ? $this->estimateCourseStudentCount($course) : 30;
    }

    /**
     * Estimasi jumlah mahasiswa untuk satu mata kuliah (dipakai juga oleh
     * penyusunan jadwal otomatis satu semester).
     */
    public function estimateCourseStudentCount(Course $course): int
    {
        $enrolled = $course->schedules()
            ->withCount('students')
            ->get()
            ->max('students_count');

        if ($enrolled > 0) {
            return (int) $enrolled;
        }

        $cohort = Student::where('study_program_id', $course->study_program_id)
            ->where('semester', $course->semester_number)
            ->where('is_active', true)
            ->count();

        if ($cohort > 0) {
            return $cohort;
        }

        return 30; // default estimasi 30 mahasiswa
    }

    /** Buat kalimat alasan yang dapat dibaca manusia */
    private function buildReason(array $candidate, array $detailScore): string
    {
        $room     = $candidate['room'];
        $strategi = $candidate['strategi'] ?? 'A';

        $strategiLabel = match($strategi) {
            'A' => 'Ganti ruangan',
            'B' => 'Geser jam',
            'C' => 'Ganti hari',
            default => 'Alternatif',
        };

        $reasons = [];
        if ($detailScore['kapasitas_ruangan'] >= 10) {
            $reasons[] = "kapasitas ruangan sesuai ({$room?->capacity} kursi)";
        }
        if ($detailScore['efisiensi_waktu'] >= 15) {
            $reasons[] = "waktu {$candidate['jam_mulai_alternatif']} lebih produktif";
        }
        if ($detailScore['beban_dosen'] >= 10) {
            $reasons[] = "beban dosen masih ringan";
        }
        if ($detailScore['tipe_ruangan'] >= 10) {
            $reasons[] = "tipe ruangan sesuai mata kuliah";
        }

        $reasonText = !empty($reasons)
            ? implode(', ', $reasons)
            : 'slot ini tersedia tanpa konflik';

        return "{$strategiLabel} ke {$room?->name} — {$candidate['hari_alternatif']} "
            . "{$candidate['jam_mulai_alternatif']}–{$candidate['jam_selesai_alternatif']}. "
            . "Alasan: {$reasonText}.";
    }

    // =========================================================================
    // PRIVATE: Utilities
    // =========================================================================

    /** Hitung durasi dalam menit antara dua waktu */
    private function calculateDurationMinutes(string $start, string $end): int
    {
        [$sh, $sm] = array_map('intval', explode(':', $start));
        [$eh, $em] = array_map('intval', explode(':', $end));
        return ($eh * 60 + $em) - ($sh * 60 + $sm);
    }

    /**
     * Hasilkan slot waktu standar berdasarkan durasi MK.
     * Slot pagi: 07:00–12:00, Slot siang: 13:00–17:00
     */
    public function generateTimeSlots(int $durationMinutes): array
    {
        $slots      = [];
        // Slot pagi
        $starts = ['07:00', '08:00', '09:00', '10:00', '11:00'];
        // Slot siang
        $starts = array_merge($starts, ['13:00', '14:00', '15:00', '16:00']);

        foreach ($starts as $start) {
            [$h, $m] = array_map('intval', explode(':', $start));
            $endMinutes = $h * 60 + $m + $durationMinutes;
            $endHour    = intdiv($endMinutes, 60);
            $endMin     = $endMinutes % 60;

            if ($endHour <= 18) { // Tidak melewati jam 18:00
                $slots[] = [
                    'start' => $start,
                    'end'   => sprintf('%02d:%02d', $endHour, $endMin),
                ];
            }
        }

        return $slots;
    }

    // =========================================================================
    // PUBLIC: Utility — Statistik Konflik (untuk Laporan/Dashboard)
    // =========================================================================

    /** Hitung total konflik aktif hari ini */
    public function countActiveConflicts(): int
    {
        return KonflikJadwal::where('status_konflik', 'Terdeteksi')->count();
    }

    /** Hitung total rekomendasi yang masih menunggu konfirmasi */
    public function countPendingRecommendations(): int
    {
        return RekomendasiJadwal::where('status_pilihan', 'Menunggu')->count();
    }

    /** Ambil daftar konflik aktif dengan relasi */
    public function getActiveConflicts(): Collection
    {
        return KonflikJadwal::with([
            'schedule.course',
            'schedule.lecturer',
            'schedule.room',
            'conflictingSchedule.course',
        ])->where('status_konflik', 'Terdeteksi')
          ->orderByDesc('created_at')
          ->get();
    }

    /** Rata-rata skor rekomendasi yang dipilih (untuk evaluasi performa Greedy) */
    public function averageAcceptedScore(): float
    {
        return (float) RekomendasiJadwal::where('status_pilihan', 'Dipilih')->avg('skor');
    }
}
