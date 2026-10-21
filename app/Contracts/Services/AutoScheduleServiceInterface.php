<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\AutoScheduleRun;
use App\Models\Semester;

interface AutoScheduleServiceInterface
{
    /**
     * Ringkasan kesiapan data sebelum penyusunan dijalankan.
     */
    public function getReadiness(Semester $semester): array;

    /**
     * Jalankan algoritma Greedy untuk satu semester dan simpan hasil sebagai preview.
     */
    public function run(Semester $semester, bool $replaceExisting, int $userId): AutoScheduleRun;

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
