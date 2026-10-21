<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\HistoriJadwal;
use App\Models\Schedule;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoriJadwalEnumTest extends TestCase
{
    use RefreshDatabase;

    private function makeHistory(string $aksi): HistoriJadwal
    {
        return HistoriJadwal::create([
            'schedule_id' => Schedule::factory()->create()->id,
            'versi'       => 1,
            'aksi'        => $aksi,
            'keterangan'  => 'Pengujian enum',
        ]);
    }

    public function test_nilai_rekomendasi_yang_benar_diterima(): void
    {
        $histori = $this->makeHistory('Rekomendasi');

        $this->assertSame('Rekomendasi', $histori->fresh()->aksi);
    }

    public function test_nilai_enum_lama_lainnya_tetap_diterima(): void
    {
        foreach (['Dibuat', 'Diubah', 'Dihapus', 'Dipublikasi'] as $aksi) {
            $this->assertSame($aksi, $this->makeHistory($aksi)->fresh()->aksi);
        }
    }

    public function test_nilai_typo_ditolak_oleh_enum(): void
    {
        $this->expectException(QueryException::class);

        $this->makeHistory('RekomEnditsi');
    }
}
