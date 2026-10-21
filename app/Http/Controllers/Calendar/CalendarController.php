<?php

declare(strict_types=1);

namespace App\Http\Controllers\Calendar;

use App\Contracts\Services\AcademicCalendarServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Calendar\StoreCalendarEventRequest;
use App\Http\Requests\Calendar\UpdateCalendarEventRequest;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function __construct(protected AcademicCalendarServiceInterface $calendarService) {}

    public function index(Request $request)
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('name')->get();
        $requestedAcademicYearId = $request->integer('academic_year');
        $academicYear = $academicYears->firstWhere('id', $requestedAcademicYearId)
            ?? $academicYears->firstWhere('is_active', true)
            ?? $academicYears->first();
        $events = $academicYear
            ? $this->calendarService->findByYear($academicYear->id)
            : collect();

        return view('calendar.index', compact('events', 'academicYears', 'academicYear'));
    }

    public function store(StoreCalendarEventRequest $request)
    {
        $this->calendarService->create($request->validated());
        return redirect()->route('calendar.index')
            ->with('success', 'Event kalender berhasil ditambahkan');
    }

    public function update(UpdateCalendarEventRequest $request, int $id)
    {
        $this->calendarService->update($id, $request->validated());
        return redirect()->route('calendar.index')
            ->with('success', 'Event kalender berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->calendarService->delete($id);
        return redirect()->route('calendar.index')
            ->with('success', 'Event kalender berhasil dihapus');
    }
}
