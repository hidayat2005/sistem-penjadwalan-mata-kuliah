<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Contracts\Repositories\AutoScheduleRepositoryInterface;
use App\Contracts\Services\AutoScheduleServiceInterface;
use App\Enums\AutoScheduleItemStatus;
use App\Enums\AutoScheduleStatus;
use App\Enums\Day;
use App\Models\AutoScheduleRun;
use App\Models\Course;
use App\Models\HistoriJadwal;
use App\Models\KonflikJadwal;
use App\Models\Lecturer;
use App\Models\RekomendasiJadwal;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Penyusunan Jadwal Otomatis satu semester dengan algoritma Greedy.
 *
 * Hard constraints:
 *  - dosen tidak mengajar pada waktu bertumpang tindih;
 *  - ruangan tidak dipakai dua kelas pada waktu bertumpang tindih;
 *  - kelompok mahasiswa (prodi + semester MK) tidak mendapat dua MK bertumpang tindih;
 *  - kapasitas ruangan mencukupi estimasi jumlah mahasiswa;
 *  - jadwal berada pada hari & jam operasional (07:00–18:00) dan durasi = SKS x 50 menit;
 *  - hanya MK aktif dengan nomor semester sesuai paritas semester terpilih.
 *
 * Soft constraints (bobot sama dengan rekomendasi Greedy yang sudah ada):
 *  kapasitas 35%, efisiensi waktu 25%, beban dosen 20%, tipe ruangan 15%, preferensi hari 5%.
 */
class AutoScheduleService implements AutoScheduleServiceInterface
{
    private const MENIT_PER_SKS = 50;
    private const MAX_SKS = 6;

    public function __construct(
        protected AutoScheduleRepositoryInterface $repository,
        protected GreedySchedulingService $greedyService,
    ) {}

    public function getReadiness(Semester $semester, array $semesterNumbers = []): array
    {
        $numbers = $this->resolveSemesterNumbers($semester, $semesterNumbers);
        $courses = $this->targetCourses($semester, $numbers);
        $existing = Schedule::where('semester_id', $semester->id)->get();
        $byCourse = $existing->groupBy('course_id');

        $withoutLecturer = $courses->filter(fn (Course $course) => $this->resolveLecturer($course) === null)->count();

        return [
            'semester' => $semester,
            'parity_numbers' => $this->parityNumbers($semester),
            'selected_numbers' => $numbers,
            'course_total' => $courses->count(),
            'course_with_schedule' => $courses->filter(fn (Course $c) => $byCourse->has($c->id))->count(),
            'course_without_schedule' => $courses->filter(fn (Course $c) => !$byCourse->has($c->id))->count(),
            'courses_without_lecturer' => $withoutLecturer,
            'eligible_rooms' => $this->eligibleRooms()->count(),
            'draft_schedules' => $existing->where('publikasi_status', 'Draft')->count(),
            'published_schedules' => $existing->whereIn('publikasi_status', ['Final', 'Dipublikasi'])->count(),
        ];
    }

    public function run(Semester $semester, bool $replaceExisting, int $userId, array $semesterNumbers = []): AutoScheduleRun
    {
        $startedAt = microtime(true);

        $numbers = $this->resolveSemesterNumbers($semester, $semesterNumbers);
        $courses = $this->targetCourses($semester, $numbers);
        $targetIds = $courses->pluck('id')->all();
        $rooms = $this->eligibleRooms();

        $allSchedules = Schedule::with('course')->get();
        $semesterSchedules = $allSchedules->where('semester_id', $semester->id);

        $replacedIds = [];
        $lockedCourseIds = [];

        if ($replaceExisting) {
            foreach ($semesterSchedules->whereIn('course_id', $targetIds) as $schedule) {
                if ($schedule->publikasi_status === 'Draft') {
                    $replacedIds[] = $schedule->id;
                } else {
                    $lockedCourseIds[] = $schedule->course_id;
                }
            }
        }

        $occupiedSchedules = $allSchedules->reject(fn (Schedule $s) => in_array($s->id, $replacedIds, true));
        $occupancy = $this->buildOccupancy($occupiedSchedules);
        $lecturerLoads = $occupiedSchedules
            ->filter(fn (Schedule $s) => $s->lecturer_id !== null)
            ->countBy('lecturer_id')
            ->all();

        $remaining = [];
        $items = [];
        $skipped = [];
        $failed = [];
        $urutan = 0;

        foreach ($courses as $course) {
            if (in_array($course->id, $lockedCourseIds, true)) {
                $skipped[] = [
                    'course_id' => $course->id,
                    'code' => $course->code,
                    'name' => $course->name,
                    'reason' => 'Sudah memiliki jadwal Final/Dipublikasi pada semester ini (terkunci).',
                ];
                continue;
            }

            if (!$replaceExisting && $semesterSchedules->where('course_id', $course->id)->isNotEmpty()) {
                $skipped[] = [
                    'course_id' => $course->id,
                    'code' => $course->code,
                    'name' => $course->name,
                    'reason' => 'Sudah memiliki jadwal pada semester ini (mode terkunci).',
                ];
                continue;
            }

            $lecturer = $this->resolveLecturer($course);

            if ($lecturer === null) {
                $items[] = $this->failedItem(
                    $course,
                    $urutan++,
                    'Mata kuliah ini belum punya dosen pengampu.',
                    'Tambahkan dosen aktif pada program studi yang sama, atau isi riwayat mengampu MK ini.'
                );
                continue;
            }

            $students = $this->greedyService->estimateCourseStudentCount($course);
            $duration = $this->durationFor($course);
            $slots = $this->greedyService->generateTimeSlots($duration);

            $remaining[$course->id] = [
                'course' => $course,
                'lecturer' => $lecturer,
                'students' => $students,
                'duration' => $duration,
                'slots' => $slots,
                'cohort' => $this->cohortKey($course),
                'data' => [
                    'course_id' => $course->id,
                    'lecturer_id' => $lecturer->id,
                    'course' => $course,
                    'lecturer' => $lecturer,
                ],
                'candidates' => $this->buildCandidates($course, $lecturer, $students, $slots, $rooms),
            ];
        }

        $dayOrder = array_flip(Day::values());

        while (!empty($remaining)) {
            $best = null;

            foreach ($remaining as $courseId => $ctx) {
                $valid = array_values(array_filter(
                    $ctx['candidates'],
                    fn (array $candidate) => $this->candidateIsFree($occupancy, $ctx, $candidate)
                ));

                if (empty($valid)) {
                    $reason = $this->failureReason($ctx, $occupancy, $rooms);
                    $failed[] = $this->failedItem(
                        $ctx['course'],
                        $urutan++,
                        $reason['problem'],
                        $reason['advice']
                    );
                    unset($remaining[$courseId]);
                    continue;
                }

                $rank = [count($valid), -$ctx['course']->credit, -$ctx['students'], (string) $ctx['course']->code];

                if ($best === null || $rank < $best['rank']) {
                    $best = ['course_id' => $courseId, 'rank' => $rank, 'valid' => $valid];
                }
            }

            if ($best === null) {
                break;
            }

            $ctx = $remaining[$best['course_id']];
            $load = (int) ($lecturerLoads[$ctx['lecturer']->id] ?? 0);
            $chosen = null;
            $chosenScore = null;
            $chosenDetail = null;

            foreach ($best['valid'] as $candidate) {
                $detail = $this->greedyService->calculateDetailScore(
                    $candidate,
                    $ctx['data'],
                    $load,
                    $ctx['students']
                );
                $score = round(array_sum($detail), 2);

                if ($chosen === null
                    || $score > $chosenScore
                    || ($score === $chosenScore && $this->candidateComesFirst($candidate, $chosen, $dayOrder))
                ) {
                    $chosen = $candidate;
                    $chosenScore = $score;
                    $chosenDetail = $detail;
                }
            }

            $start = $this->minutes($chosen['jam_mulai_alternatif']);
            $end = $this->minutes($chosen['jam_selesai_alternatif']);

            $this->addBusy($occupancy['room'], $chosen['ruang_alternatif_id'], $chosen['hari_alternatif'], $start, $end);
            $this->addBusy($occupancy['lecturer'], $ctx['lecturer']->id, $chosen['hari_alternatif'], $start, $end);
            $this->addBusy($occupancy['cohort'], $ctx['cohort'], $chosen['hari_alternatif'], $start, $end);
            $lecturerLoads[$ctx['lecturer']->id] = $load + 1;

            $items[] = [
                'course_id' => $ctx['course']->id,
                'lecturer_id' => $ctx['lecturer']->id,
                'room_id' => $chosen['ruang_alternatif_id'],
                'status' => AutoScheduleItemStatus::TERJADWAL->value,
                'day' => $chosen['hari_alternatif'],
                'start_time' => $chosen['jam_mulai_alternatif'],
                'end_time' => $chosen['jam_selesai_alternatif'],
                'class_name' => 'A',
                'skor' => $chosenScore,
                'detail_skor' => $chosenDetail,
                'alasan_gagal' => null,
                'urutan' => $urutan++,
            ];

            unset($remaining[$best['course_id']]);
        }

        $items = array_merge($items, $failed);
        $scheduledCount = count(array_filter(
            $items,
            fn (array $item) => $item['status'] === AutoScheduleItemStatus::TERJADWAL->value
        ));

        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

        $summary = [
            'parity_numbers' => $this->parityNumbers($semester),
            'selected_numbers' => $numbers,
            'hours' => ['start' => '07:00', 'end' => '18:00'],
            'minutes_per_sks' => self::MENIT_PER_SKS,
            'replaced_schedule_ids' => array_values($replacedIds),
            'skipped' => $skipped,
            'rules' => [
                'dosen_tidak_bentrok' => true,
                'ruang_tidak_bentrok' => true,
                'kelompok_tidak_bentrok' => true,
                'kapasitas_ruangan' => true,
            ],
        ];

        return DB::transaction(function () use ($semester, $userId, $replaceExisting, $items, $summary, $courses, $scheduledCount, $replacedIds, $durationMs) {
            $run = $this->repository->createRun([
                'semester_id' => $semester->id,
                'user_id' => $userId,
                'status' => AutoScheduleStatus::PREVIEW->value,
                'replace_existing' => $replaceExisting,
                'total_courses' => $courses->count(),
                'scheduled_count' => $scheduledCount,
                'failed_count' => count($items) - $scheduledCount,
                'replaced_count' => count($replacedIds),
                'duration_ms' => $durationMs,
                'summary' => $summary,
            ]);

            foreach ($items as $item) {
                $this->repository->addItem($run, $item);
            }

            return $run->load('items');
        });
    }

    public function approve(int $runId, int $userId): array
    {
        return DB::transaction(function () use ($runId, $userId) {
            /** @var AutoScheduleRun $run */
            $run = AutoScheduleRun::with(['items.course', 'items.lecturer', 'items.room'])
                ->lockForUpdate()
                ->findOrFail($runId);

            if ($run->status !== AutoScheduleStatus::PREVIEW) {
                throw ValidationException::withMessages([
                    'proposal' => 'Hasil penyusunan ini sudah diproses dan tidak dapat disetujui ulang.',
                ]);
            }

            $proposal = $run->items->filter(
                fn ($item) => $item->status === AutoScheduleItemStatus::TERJADWAL
            );

            if ($proposal->isEmpty()) {
                throw ValidationException::withMessages([
                    'proposal' => 'Tidak ada mata kuliah yang berhasil dijadwalkan pada preview ini.',
                ]);
            }

            $replacedIds = $run->summary['replaced_schedule_ids'] ?? [];
            $errors = [];

            $toReplace = Schedule::whereIn('id', $replacedIds)->get();

            if ($toReplace->count() !== count($replacedIds)) {
                $errors[] = 'Sebagian jadwal Draft yang akan diganti sudah berubah atau dihapus. Jalankan ulang penyusunan.';
            }

            foreach ($toReplace as $schedule) {
                if ($schedule->semester_id !== $run->semester_id) {
                    $errors[] = "Jadwal #{$schedule->id} bukan milik semester yang dipilih.";
                }
                if ($schedule->publikasi_status !== 'Draft') {
                    $errors[] = "Jadwal #{$schedule->id} sudah berstatus {$schedule->publikasi_status} dan tidak boleh diganti otomatis.";
                }
            }

            $existing = Schedule::with('course')->whereNotIn('id', $replacedIds)->get();
            $occupancy = $this->buildOccupancy($existing);
            $dayOrder = array_flip(Day::values());

            foreach ($proposal as $item) {
                $course = $item->course;
                $lecturer = $item->lecturer;
                $room = $item->room;

                if (!$course || !$lecturer || !$room) {
                    $errors[] = "Data {$item->course?->code} tidak lengkap (MK/dosen/ruangan hilang).";
                    continue;
                }

                if ($course->status !== 'Aktif') {
                    $errors[] = "Mata kuliah {$course->code} sudah tidak aktif.";
                }

                $students = $this->greedyService->estimateCourseStudentCount($course);
                $duration = $this->durationFor($course);
                $start = $this->minutes($item->start_time?->format('H:i') ?? '');
                $end = $this->minutes($item->end_time?->format('H:i') ?? '');
                $cohort = $this->cohortKey($course);

                if ($end - $start !== $duration) {
                    $errors[] = "Durasi {$course->code} tidak lagi sesuai (butuh {$duration} menit).";
                }

                if ($room->capacity > 0 && $room->capacity < $students) {
                    $errors[] = "Kapasitas ruang {$room->name} ({$room->capacity}) tidak lagi mencukupi {$course->code} ({$students} mahasiswa).";
                }

                if ($this->isBusy($occupancy['room'], $room->id, $item->day, $start, $end)) {
                    $errors[] = "Ruangan {$room->name} sudah terpakai pada {$item->day} {$item->start_time?->format('H:i')}–{$item->end_time?->format('H:i')}.";
                }

                if ($this->isBusy($occupancy['lecturer'], $lecturer->id, $item->day, $start, $end)) {
                    $errors[] = "Dosen {$lecturer->name} sudah mengajar pada {$item->day} {$item->start_time?->format('H:i')}–{$item->end_time?->format('H:i')}.";
                }

                if ($this->isBusy($occupancy['cohort'], $cohort, $item->day, $start, $end)) {
                    $errors[] = "Kelompok mahasiswa {$course->code} sudah memiliki jadwal lain pada slot yang sama.";
                }

                $this->addBusy($occupancy['room'], $room->id, $item->day, $start, $end);
                $this->addBusy($occupancy['lecturer'], $lecturer->id, $item->day, $start, $end);
                $this->addBusy($occupancy['cohort'], $cohort, $item->day, $start, $end);
            }

            if (!empty($errors)) {
                throw ValidationException::withMessages([
                    'proposal' => array_values(array_unique($errors)),
                ]);
            }

            foreach ($toReplace as $schedule) {
                RekomendasiJadwal::where('schedule_id', $schedule->id)
                    ->where('status_pilihan', 'Menunggu')
                    ->delete();
                KonflikJadwal::where('schedule_id', $schedule->id)
                    ->where('status_konflik', 'Terdeteksi')
                    ->delete();
                $schedule->delete();
            }

            $saved = 0;

            foreach ($proposal as $item) {
                $schedule = Schedule::create([
                    'course_id' => $item->course_id,
                    'lecturer_id' => $item->lecturer_id,
                    'room_id' => $item->room_id,
                    'semester_id' => $run->semester_id,
                    'day' => $item->day,
                    'start_time' => $item->start_time?->format('H:i'),
                    'end_time' => $item->end_time?->format('H:i'),
                    'class_name' => $item->class_name ?? 'A',
                    'status' => 'Aktif',
                    'notes' => "Disusun otomatis (run #{$run->id})",
                    'publikasi_status' => 'Final',
                ]);

                HistoriJadwal::create([
                    'schedule_id' => $schedule->id,
                    'user_id' => $userId,
                    'versi' => 1,
                    'data_lama' => null,
                    'data_baru' => $schedule->toArray(),
                    'aksi' => 'Dibuat',
                    'keterangan' => "Disusun otomatis oleh sistem (run #{$run->id})",
                ]);

                $saved++;
            }

            $summary = $run->summary ?? [];
            $summary['approved_at'] = now()->toIso8601String();
            $summary['approved_by'] = $userId;

            $this->repository->updateRun($run, [
                'status' => AutoScheduleStatus::SAVED->value,
                'scheduled_count' => $saved,
                'replaced_count' => count($replacedIds),
                'summary' => $summary,
            ]);

            return ['saved' => $saved, 'replaced' => count($replacedIds)];
        });
    }

    public function discard(int $runId): void
    {
        $run = $this->repository->findRun($runId);

        if ($run === null) {
            throw ValidationException::withMessages(['proposal' => 'Preview tidak ditemukan.']);
        }

        if ($run->status !== AutoScheduleStatus::PREVIEW) {
            throw ValidationException::withMessages(['proposal' => 'Hanya preview yang menunggu persetujuan yang dapat dibatalkan.']);
        }

        $this->repository->updateRun($run, ['status' => AutoScheduleStatus::DISCARDED->value]);
    }

    public function exportCsv(int $runId): string
    {
        $run = $this->repository->findRunWithItems($runId);

        if ($run === null) {
            throw ValidationException::withMessages(['proposal' => 'Preview tidak ditemukan.']);
        }

        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, [
            'hari', 'jam_mulai', 'jam_selesai', 'kode_mk', 'nama_mk',
            'dosen', 'ruangan', 'kelas', 'status', 'skor', 'keterangan',
        ]);

        foreach ($run->items as $item) {
            fputcsv($handle, [
                $item->day ?? '',
                $item->start_time?->format('H:i') ?? '',
                $item->end_time?->format('H:i') ?? '',
                $item->course->code ?? '',
                $item->course->name ?? '',
                $item->lecturer->name ?? '',
                $item->room->name ?? '',
                $item->class_name ?? '',
                $item->status->value,
                $item->skor !== null ? number_format((float) $item->skor, 2, '.', '') : '',
                $item->alasan_gagal !== null ? str_replace("\n", ' | Saran: ', $item->alasan_gagal) : '',
            ]);
        }

        foreach (($run->summary['skipped'] ?? []) as $skip) {
            fputcsv($handle, [
                '', '', '', $skip['code'] ?? '', $skip['name'] ?? '',
                '', '', '', 'Dilewati', '', $skip['reason'] ?? '',
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv === false ? '' : $csv;
    }

    /**
     * @return Collection<int, Course>
     */
    /**
     * @param  array<int, int>  $numbers
     */
    private function targetCourses(Semester $semester, array $numbers): Collection
    {
        return Course::where('status', 'Aktif')
            ->whereIn('semester_number', $numbers)
            ->with('studyProgram')
            ->orderBy('code')
            ->get();
    }

    /**
     * Tentukan tingkat MK yang diproses. Bila admin memilih tingkat tertentu,
     * hanya tingkat itu yang dipakai; bila kosong, seluruh tingkat sesuai paritas.
     *
     * @param  array<int, int|string>  $semesterNumbers
     * @return array<int, int>
     */
    private function resolveSemesterNumbers(Semester $semester, array $semesterNumbers): array
    {
        $parity = $this->parityNumbers($semester);
        $selected = collect($semesterNumbers)
            ->map(fn ($value) => (int) $value)
            ->filter(fn (int $value) => in_array($value, $parity, true))
            ->unique()
            ->sort()
            ->values()
            ->all();

        return $selected === [] ? $parity : $selected;
    }

    /**
     * Semester Ganjil (number=1) mencakup MK semester 1,3,5,7; Genap 2,4,6,8.
     *
     * @return array<int, int>
     */
    private function parityNumbers(Semester $semester): array
    {
        $start = ((int) $semester->number % 2 === 1) ? 1 : 2;

        return range($start, 8, 2);
    }

    private function eligibleRooms(): Collection
    {
        return Room::where('is_active', true)
            ->where('status', '!=', 'Maintenance')
            ->orderBy('capacity')
            ->orderBy('id')
            ->get();
    }

    private function durationFor(Course $course): int
    {
        return max(1, min(self::MAX_SKS, (int) $course->credit)) * self::MENIT_PER_SKS;
    }

    private function cohortKey(Course $course): string
    {
        return "sp{$course->study_program_id}-sem{$course->semester_number}";
    }

    /**
     * Dosen pengampu: riwayat mengampu MK (terbanyak), lalu dosen aktif pada
     * program studi yang sama. Tidak ada penugasan dosen pada tabel courses.
     */
    private function resolveLecturer(Course $course): ?Lecturer
    {
        $historyId = Schedule::where('course_id', $course->id)
            ->selectRaw('lecturer_id, COUNT(*) as total')
            ->whereNotNull('lecturer_id')
            ->groupBy('lecturer_id')
            ->orderByDesc('total')
            ->orderBy('lecturer_id')
            ->value('lecturer_id');

        if ($historyId !== null) {
            $lecturer = Lecturer::where('is_active', true)->find($historyId);

            if ($lecturer !== null) {
                return $lecturer;
            }
        }

        return Lecturer::where('is_active', true)
            ->where('study_program_id', $course->study_program_id)
            ->orderBy('name')
            ->first();
    }

    /**
     * @param  array<int, array{start: string, end: string}>  $slots
     * @return array<int, array<string, mixed>>
     */
    private function buildCandidates(Course $course, Lecturer $lecturer, int $students, array $slots, Collection $rooms): array
    {
        $candidates = [];
        $eligibleRooms = $rooms->filter(
            fn (Room $room) => $room->capacity <= 0 || $room->capacity >= $students
        );

        foreach (Day::values() as $day) {
            foreach ($slots as $slot) {
                foreach ($eligibleRooms as $room) {
                    $candidates[] = [
                        'ruang_alternatif_id' => $room->id,
                        'hari_alternatif' => $day,
                        'jam_mulai_alternatif' => $slot['start'],
                        'jam_selesai_alternatif' => $slot['end'],
                        'room' => $room,
                    ];
                }
            }
        }

        return $candidates;
    }

    private function candidateIsFree(array $occupancy, array $ctx, array $candidate): bool
    {
        $start = $this->minutes($candidate['jam_mulai_alternatif']);
        $end = $this->minutes($candidate['jam_selesai_alternatif']);
        $day = $candidate['hari_alternatif'];

        return !$this->isBusy($occupancy['room'], $candidate['ruang_alternatif_id'], $day, $start, $end)
            && !$this->isBusy($occupancy['lecturer'], $ctx['lecturer']->id, $day, $start, $end)
            && !$this->isBusy($occupancy['cohort'], $ctx['cohort'], $day, $start, $end);
    }

    private function candidateComesFirst(array $candidate, array $current, array $dayOrder): bool
    {
        $candidateRank = [
            $dayOrder[$candidate['hari_alternatif']] ?? 99,
            $this->minutes($candidate['jam_mulai_alternatif']),
            $candidate['ruang_alternatif_id'],
        ];
        $currentRank = [
            $dayOrder[$current['hari_alternatif']] ?? 99,
            $this->minutes($current['jam_mulai_alternatif']),
            $current['ruang_alternatif_id'],
        ];

        return $candidateRank < $currentRank;
    }

    /**
     * @return array{problem: string, advice: string}
     */
    private function failureReason(array $ctx, array $occupancy, Collection $rooms): array
    {
        $students = $ctx['students'];
        $capacityRooms = $rooms->filter(
            fn (Room $room) => $room->capacity <= 0 || $room->capacity >= $students
        );

        if ($capacityRooms->isEmpty()) {
            return [
                'problem' => "Tidak ada ruangan yang cukup menampung sekitar {$students} mahasiswa.",
                'advice' => 'Tambahkan ruangan berkapasitas lebih besar, atau pecah kelas menjadi beberapa kelompok.',
            ];
        }

        if (empty($ctx['slots'])) {
            return [
                'problem' => "Durasi kuliah {$ctx['duration']} menit tidak muat dalam jam operasional 07:00–18:00.",
                'advice' => 'Kurangi SKS mata kuliah ini, karena waktunya melebihi jam kuliah yang tersedia.',
            ];
        }

        $roomBlocked = 0;
        $lecturerBlocked = 0;
        $cohortBlocked = 0;

        foreach ($ctx['candidates'] as $candidate) {
            $start = $this->minutes($candidate['jam_mulai_alternatif']);
            $end = $this->minutes($candidate['jam_selesai_alternatif']);
            $day = $candidate['hari_alternatif'];

            if ($this->isBusy($occupancy['room'], $candidate['ruang_alternatif_id'], $day, $start, $end)) {
                $roomBlocked++;
            }
            if ($this->isBusy($occupancy['lecturer'], $ctx['lecturer']->id, $day, $start, $end)) {
                $lecturerBlocked++;
            }
            if ($this->isBusy($occupancy['cohort'], $ctx['cohort'], $day, $start, $end)) {
                $cohortBlocked++;
            }
        }

        $crowded = [];
        if ($cohortBlocked > 0) {
            $crowded[] = 'kelas yang sama sudah punya kuliah lain di waktu itu';
        }
        if ($lecturerBlocked > 0) {
            $crowded[] = 'dosen yang bersangkutan sudah mengajar di waktu itu';
        }
        if ($roomBlocked > 0) {
            $crowded[] = 'ruangan sudah dipakai kelas lain';
        }

        $problem = 'Semua waktu dan ruangan yang mungkin sudah terpakai'
            . (!empty($crowded) ? ' (' . implode('; ', $crowded) . ')' : '') . '.';

        return [
            'problem' => $problem,
            'advice' => 'Coba jalankan ulang dengan opsi "Ganti jadwal Draft", atau sesuaikan dulu jadwal yang sudah ada agar ada waktu kosong.',
        ];
    }

    private function failedItem(Course $course, int $urutan, string $problem, string $advice = ''): array
    {
        $reason = $advice !== '' ? $problem . "\n" . $advice : $problem;

        return [
            'course_id' => $course->id,
            'lecturer_id' => null,
            'room_id' => null,
            'status' => AutoScheduleItemStatus::GAGAL->value,
            'day' => null,
            'start_time' => null,
            'end_time' => null,
            'class_name' => null,
            'skor' => null,
            'detail_skor' => null,
            'alasan_gagal' => $reason,
            'urutan' => $urutan,
        ];
    }

    /**
     * @return array{room: array, lecturer: array, cohort: array}
     */
    private function buildOccupancy(SupportCollection $schedules): array
    {
        $occupancy = ['room' => [], 'lecturer' => [], 'cohort' => []];

        foreach ($schedules as $schedule) {
            if ($schedule->course === null) {
                continue;
            }

            $start = $this->minutes($schedule->start_time?->format('H:i') ?? '');
            $end = $this->minutes($schedule->end_time?->format('H:i') ?? '');
            $cohort = $this->cohortKey($schedule->course);

            $this->addBusy($occupancy['room'], $schedule->room_id, $schedule->day, $start, $end);
            $this->addBusy($occupancy['lecturer'], $schedule->lecturer_id, $schedule->day, $start, $end);
            $this->addBusy($occupancy['cohort'], $cohort, $schedule->day, $start, $end);
        }

        return $occupancy;
    }

    /**
     * @param  array<int|string, array<int, array{0: string, 1: int, 2: int}>>  $map
     */
    private function addBusy(array &$map, int|string|null $key, ?string $day, int $start, int $end): void
    {
        if ($key === null || $day === null) {
            return;
        }

        $map[$key][] = [$day, $start, $end];
    }

    /**
     * @param  array<int|string, array<int, array{0: string, 1: int, 2: int}>>  $map
     */
    private function isBusy(array $map, int|string|null $key, ?string $day, int $start, int $end): bool
    {
        if ($key === null || $day === null) {
            return false;
        }

        foreach ($map[$key] ?? [] as [$busyDay, $busyStart, $busyEnd]) {
            // Inklusif: jadwal berdempetan tetap dianggap bentrok (kebijakan G3).
            if ($busyDay === $day && $start <= $busyEnd && $end >= $busyStart) {
                return true;
            }
        }

        return false;
    }

    private function minutes(?string $time): int
    {
        if ($time === null || $time === '') {
            return 0;
        }

        [$hours, $minutes] = array_map('intval', explode(':', $time));

        return $hours * 60 + $minutes;
    }
}
