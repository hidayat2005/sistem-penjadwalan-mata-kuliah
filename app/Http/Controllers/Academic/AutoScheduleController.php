<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Contracts\Repositories\AutoScheduleRepositoryInterface;
use App\Contracts\Services\AutoScheduleServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\RunAutoScheduleRequest;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AutoScheduleController extends Controller
{
    public function __construct(
        protected AutoScheduleServiceInterface $autoScheduleService,
        protected AutoScheduleRepositoryInterface $autoScheduleRepository,
    ) {}

    public function index(Request $request): View
    {
        $semesters = Semester::with('academicYear')
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $semester = $semesters->firstWhere('id', (int) $request->query('semester_id'))
            ?? $semesters->firstWhere('is_active', true)
            ?? $semesters->first();

        $selectedNumbers = array_map('intval', (array) $request->query('semester_numbers', []));

        return view('academic.auto-schedule.index', [
            'semesters' => $semesters,
            'semester' => $semester,
            'selectedNumbers' => $selectedNumbers,
            'readiness' => $semester ? $this->autoScheduleService->getReadiness($semester, $selectedNumbers) : null,
            'runs' => $this->autoScheduleRepository->latestRuns(8),
        ]);
    }

    public function run(RunAutoScheduleRequest $request): RedirectResponse
    {
        $semester = Semester::findOrFail((int) $request->validated('semester_id'));
        $numbers = array_map('intval', (array) $request->validated('semester_numbers', []));

        $run = $this->autoScheduleService->run(
            $semester,
            $request->boolean('replace_existing'),
            (int) Auth::id(),
            $numbers,
        );

        return redirect()
            ->route('auto-schedule.show', $run->id)
            ->with('success', "Preview penyusunan #{$run->id} berhasil dibuat. Tinjau hasil sebelum menyetujui.");
    }

    public function show(int $run): View
    {
        $run = $this->autoScheduleRepository->findRunWithItems($run);

        abort_if($run === null, 404);

        return view('academic.auto-schedule.show', compact('run'));
    }

    public function approve(int $run): RedirectResponse
    {
        try {
            $result = $this->autoScheduleService->approve($run, (int) Auth::id());
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->with('error', 'Preview tidak dapat disetujui karena data jadwal berubah.');
        }

        return redirect()
            ->route('auto-schedule.index')
            ->with('success', "{$result['saved']} jadwal berhasil disimpan; {$result['replaced']} jadwal Draft diganti.");
    }

    public function discard(int $run): RedirectResponse
    {
        try {
            $this->autoScheduleService->discard($run);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->with('error', 'Preview tidak dapat dibatalkan.');
        }

        return redirect()
            ->route('auto-schedule.index')
            ->with('success', 'Preview dibatalkan. Jadwal resmi tidak berubah.');
    }

    public function export(int $run): Response
    {
        try {
            $csv = $this->autoScheduleService->exportCsv($run);
        } catch (ValidationException $e) {
            abort(404);
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"penyusunan-jadwal-{$run}.csv\"",
        ]);
    }
}
