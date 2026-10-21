<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Contracts\Services\AcademicYearServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicYear\StoreAcademicYearRequest;
use App\Http\Requests\AcademicYear\UpdateAcademicYearRequest;

class AcademicYearController extends Controller
{
    public function __construct(
        protected \App\Contracts\Services\AcademicYearServiceInterface $academicYearService,
    ) {}

    public function index()
    {
        $academicYears = app(\App\Contracts\Services\AcademicYearServiceInterface::class)->getAllYears();
        return view('academic-year.index', compact('academicYears'));
    }

    public function create()
    {
        return view('academic-year.create');
    }

    public function store(StoreAcademicYearRequest $request)
    {
        app(\App\Contracts\Services\AcademicYearServiceInterface::class)->create($request->validated());
        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $academicYear = app(\App\Contracts\Services\AcademicYearServiceInterface::class)->findById($id);
        abort_if(!$academicYear, 404);
        return view('academic-year.edit', compact('academicYear'));
    }

    public function update(UpdateAcademicYearRequest $request, int $id)
    {
        app(\App\Contracts\Services\AcademicYearServiceInterface::class)->update($id, $request->validated());
        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        app(\App\Contracts\Services\AcademicYearServiceInterface::class)->delete($id);
        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun ajaran berhasil dihapus');
    }
}