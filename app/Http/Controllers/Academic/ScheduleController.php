<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Contracts\Services\ScheduleServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\StoreScheduleRequest;
use App\Http\Requests\Schedule\UpdateScheduleRequest;
use App\Models\Course;
use App\Models\HistoriJadwal;
use App\Models\KonflikJadwal;
use App\Models\Lecturer;
use App\Models\RekomendasiJadwal;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use App\Services\Academic\GreedySchedulingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function __construct(
        protected ScheduleServiceInterface $scheduleService,
        protected GreedySchedulingService  $greedyService,
    ) {}

    public function index(Request $request)
    {
        $schedules = $this->scheduleService->getAllSchedules();
        
        $user = Auth::user();
        $filter = $request->query('filter', 'my');

        if (!$user->hasRole('admin')) {
            $schedules = $schedules->where('publikasi_status', 'Dipublikasi');
            
            if ($filter === 'my') {
                if ($user->isLecturer()) {
                    $schedules = $schedules->where('lecturer_id', $user->lecturer->id);
                } elseif ($user->isStudent()) {
                    $student = $user->student;
                    $studentParity = ((int) $student->semester) % 2;
                    $schedules = $schedules->filter(function ($schedule) use ($student, $studentParity) {
                        if (!$schedule->course || !$schedule->semester) {
                            return false;
                        }

                        return $schedule->course->study_program_id == $student->study_program_id
                            && ((int) $schedule->semester->number) % 2 === $studentParity;
                    });
                }
            }
        }

        return view('academic.index', compact('schedules', 'filter'));
    }

    public function create()
    {
        $courses   = Course::where('status', 'Aktif')->orderBy('name')->get();
        $lecturers = Lecturer::where('is_active', true)->orderBy('name')->get();
        $rooms     = Room::where('is_active', true)->where('status', '!=', 'Maintenance')->orderBy('name')->get();
        $semesters = Semester::where('is_active', true)->get();
        $days      = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('academic.create', compact('courses', 'lecturers', 'rooms', 'semesters', 'days'));
    }

    public function store(StoreScheduleRequest $request)
    {
        $data = $request->validated();

        // === GREEDY PIPELINE ===
        // Step 1: Deteksi semua jenis konflik (Ruangan + Dosen)
        $conflicts = $this->greedyService->detectConflicts($data);

        if (!empty($conflicts)) {
            // Step 2: Simpan jadwal dengan status Draft
            $schedule = $this->scheduleService->create(array_merge($data, [
                'publikasi_status' => 'Draft',
            ]));

            // Catat ke histori
            $this->recordHistory($schedule->id, null, $schedule->toArray(), 'Dibuat');

            // Step 3: Generate kandidat alternatif
            $semesterId  = (int) ($data['semester_id'] ?? Semester::where('is_active', true)->value('id'));
            $candidates  = $this->greedyService->generateCandidates($data, $semesterId);

            // Step 4: Evaluasi dengan Greedy → ambil top-3
            $ranked = $this->greedyService->evaluateCandidates($candidates, $data, 3);

            // Step 5: Simpan konflik & rekomendasi ke DB
            $this->greedyService->saveConflictsAndRecommendations($schedule->id, $conflicts, $ranked);

            // Step 6: Redirect ke halaman pilih rekomendasi
            return redirect()
                ->route('schedules.conflict', $schedule->id)
                ->with('warning', 'Konflik terdeteksi! Silakan pilih jadwal alternatif di bawah ini.');
        }

        // Tidak ada konflik → simpan langsung sebagai Final
        $schedule = $this->scheduleService->create(array_merge($data, [
            'publikasi_status' => 'Final',
        ]));

        $this->recordHistory($schedule->id, null, $schedule->toArray(), 'Dibuat');

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan tanpa konflik.');
    }

    public function show(int $id)
    {
        $schedule = Schedule::with(['course', 'lecturer', 'room.building', 'semester.academicYear', 'historiJadwal.user' => function($q) {
            $q->orderBy('created_at', 'desc');
        }])->findOrFail($id);
        return view('academic.show', compact('schedule'));
    }

    public function edit(int $id)
    {
        $schedule  = $this->scheduleService->findById($id);
        abort_if(!$schedule, 404);

        $courses   = Course::where('status', 'Aktif')->orderBy('name')->get();
        $lecturers = Lecturer::where('is_active', true)->orderBy('name')->get();
        $rooms     = Room::where('is_active', true)->where('status', '!=', 'Maintenance')->orderBy('name')->get();
        $semesters = Semester::where('is_active', true)->get();
        $days      = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('academic.edit', compact('schedule', 'courses', 'lecturers', 'rooms', 'semesters', 'days'));
    }

    public function update(UpdateScheduleRequest $request, int $id)
    {
        $data     = $request->validated();
        $schedule = $this->scheduleService->findById($id);
        abort_if(!$schedule, 404);

        $dataLama = $schedule->toArray();

        // === GREEDY PIPELINE (update) ===
        $conflicts = $this->greedyService->detectConflicts($data, $id);

        // T1+S5: Bersihkan state konflik/rekomendasi lama di KEDUA cabang —
        // jadwal yang kembali bersih tidak boleh meninggalkan record basi
        // (badge konflik aktif / rekomendasi Menunggu yang kedaluwarsa).
        $this->clearPendingConflictState($id);

        if (!empty($conflicts)) {
            // Update ke Draft dulu
            $this->scheduleService->update($id, array_merge($data, ['publikasi_status' => 'Draft']));
            $this->recordHistory($id, $dataLama, $data, 'Diubah');

            $semesterId = (int) ($data['semester_id'] ?? Semester::where('is_active', true)->value('id'));
            $candidates = $this->greedyService->generateCandidates($data, $semesterId);
            $ranked     = $this->greedyService->evaluateCandidates($candidates, $data, 3);

            $this->greedyService->saveConflictsAndRecommendations($id, $conflicts, $ranked);

            return redirect()
                ->route('schedules.conflict', $id)
                ->with('warning', 'Konflik terdeteksi saat update! Silakan pilih jadwal alternatif.');
        }

        $this->scheduleService->update($id, array_merge($data, ['publikasi_status' => 'Final']));
        $this->recordHistory($id, $dataLama, $data, 'Diubah');

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $schedule = $this->scheduleService->findById($id);
        abort_if(!$schedule, 404);

        $this->recordHistory($id, $schedule->toArray(), null, 'Dihapus');
        $this->scheduleService->delete($id);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    // =========================================================================
    // Halaman Konflik & Rekomendasi Greedy
    // =========================================================================

    /**
     * Tampilkan halaman konflik beserta rekomendasi Greedy.
     */
    public function conflict(int $id)
    {
        $schedule = Schedule::with(['course', 'lecturer', 'room', 'semester'])->findOrFail($id);

        $konflikList = KonflikJadwal::with(['conflictingSchedule.course', 'conflictingSchedule.room'])
            ->where('schedule_id', $id)
            ->where('status_konflik', 'Terdeteksi')
            ->get();

        $rekomendasi = RekomendasiJadwal::with('ruangAlternatif')
            ->where('schedule_id', $id)
            ->where('status_pilihan', 'Menunggu')
            ->orderBy('urutan')
            ->get();

        return view('academic.conflict', compact('schedule', 'konflikList', 'rekomendasi'));
    }

    /**
     * Admin memilih salah satu rekomendasi Greedy.
     */
    public function applyRecommendation(Request $request, int $scheduleId)
    {
        $request->validate([
            'rekomendasi_id' => [
                'required',
                'integer',
                Rule::exists('rekomendasi_jadwal', 'id')
                    ->where(fn ($q) => $q->where('schedule_id', $scheduleId)),
            ],
        ]);

        $schedule = $this->greedyService->applyRecommendation(
            $scheduleId,
            (int) $request->rekomendasi_id
        );

        $this->recordHistory($schedule->id, null, $schedule->toArray(), 'Diubah');

        return redirect()
            ->route('schedules.index')
            ->with('success', "✅ Rekomendasi Greedy berhasil diterapkan! Jadwal {$schedule->course->name} telah diperbarui.");
    }

    /**
     * Admin mempublikasikan jadwal (Draft → Dipublikasi).
     */
    public function publish(int $id)
    {
        $schedule = Schedule::findOrFail($id);

        $hasActiveConflict = KonflikJadwal::where('schedule_id', $id)
            ->where('status_konflik', 'Terdeteksi')
            ->exists();

        abort_if(
            $schedule->publikasi_status === 'Draft' || $hasActiveConflict,
            403,
            'Selesaikan konflik terlebih dahulu.'
        );

        $schedule->update([
            'publikasi_status' => 'Dipublikasi',
            'published_by'     => Auth::id(),
            'published_at'     => now(),
        ]);

        $this->recordHistory($id, null, $schedule->toArray(), 'Dipublikasi');

        return redirect()
            ->route('schedules.index')
            ->with('success', "📢 Jadwal {$schedule->course->name} berhasil dipublikasi!");
    }

    // =========================================================================
    // Private Helpers
    // =========================================================================

    /**
     * Hapus konflik yang masih 'Terdeteksi' dan rekomendasi yang masih 'Menunggu'
     * untuk satu jadwal — dipanggil sebelum pipeline update menyimpan state baru
     * ATAU saat update berakhir bersih agar tidak ada record basi tersisa (T1+S5).
     */
    private function clearPendingConflictState(int $scheduleId): void
    {
        RekomendasiJadwal::where('schedule_id', $scheduleId)
            ->where('status_pilihan', 'Menunggu')
            ->delete();

        KonflikJadwal::where('schedule_id', $scheduleId)
            ->where('status_konflik', 'Terdeteksi')
            ->delete();
    }

    private function recordHistory(int $scheduleId, ?array $dataLama, ?array $dataBaru, string $aksi): void
    {
        $latestVersi = HistoriJadwal::where('schedule_id', $scheduleId)->max('versi') ?? 0;

        HistoriJadwal::create([
            'schedule_id' => $scheduleId,
            'user_id'     => Auth::id(),
            'versi'       => $latestVersi + 1,
            'data_lama'   => $dataLama,
            'data_baru'   => $dataBaru,
            'aksi'        => $aksi,
            'keterangan'  => "Dilakukan oleh " . (Auth::user()?->name ?? 'Sistem'),
        ]);
    }
}