<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\AutoScheduleRun;
use App\Models\Semester;

interface AutoScheduleServiceInterface
{
    /**
     * Ringkasan kesiapan data sebelum penyusunan dijalankan.
     *
     * @param  array<int, int>  $semesterNumbers  Tingkat MK yang dipilih (kosong = semua sesuai paritas).
     */
    public function getReadiness(Semester $semester, array $semesterNumbers = []): array;

    /**
     * Jalankan algoritma Greedy untuk satu semester dan simpan hasil sebagai preview.
     *
     * @param  array<int, int>  $semesterNumbers  Tingkat MK yang dipilih (kosong = semua sesuai paritas).
     */
    public function run(Semester $semester, bool $replaceExisting, int $userId, array $semesterNumbers = []): AutoScheduleRun;

    /**
     * Setujui preview dan simpan hasil sebagai jadwal resmi.
     *
     * @return array{saved: int, replaced: int}
     */
    public function approve(int $runId, int $userId): array;

    /**
     * Batalkan preview tanpa menyentuh jadwal resmi.
     */
    public function discard(int $runId): void;

    /**
     * Hasilkan konten CSV dari hasil penyusunan (usulan + gagal + dilewati).
     */
    public function exportCsv(int $runId): string;
}
