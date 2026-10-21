# 04 — Catatan Progres Pekerjaan: Penyusunan Jadwal Otomatis

Dokumen ini adalah **worklog (catatan progres)** pengerjaan fitur **Penyusunan Jadwal Otomatis**
satu semester pada Smart Academic. Isinya kronologis: apa yang dikerjakan, keputusan teknis,
berkas yang disentuh (sampai penamaan metode & baris), hasil pengujian aktual, dan commit git.

- **Ruang lingkup:** fitur tambahan penyusunan jadwal otomatis (bukan penjadwalan manual, bukan
  deteksi konflik, bukan rekomendasi Top-3 — ketiganya tidak diubah).
- **Rentang:** 20–21 Oktober 2026.
- **Ringkasan dokumentasi teknis fitur:** [../16-teknologi-dan-rincian-sistem/08-penyusunan-jadwal-otomatis.md](../16-teknologi-dan-rincian-sistem/08-penyusunan-jadwal-otomatis.md)
- **Roadmap audit:** [00-ringkasan-dan-roadmap-tindakan.md](00-ringkasan-dan-roadmap-tindakan.md)

---

## 1. Ringkasan Capaian

| # | Pekerjaan | Status | Commit |
|---|---|---|---|
| 1 | Fitur dasar penyusunan otomatis (preview → persetujuan admin) | Selesai | (sebelum baseline git) |
| 2 | Optimasi N+1 skoring (R4) | Selesai | (sebelum baseline git) |
| 3 | Filter jadwal mahasiswa paritas (R5) | Selesai | (sebelum baseline git) |
| 4 | Dokumentasi teknis fitur (`16/08`) + penyelarasan `16/00`–`16/07` | Selesai | `afcdb62`, `e6723cb` |
| 5 | Ekspor CSV hasil preview | Selesai | `50e03d5` |
| 6 | Pesan kegagalan lebih ramah (masalah + saran) | Selesai | `07fd7a5` |
| 7 | Pilihan tingkat MK (semester 1–8) sesuai paritas periode | Selesai | `f658624` |
| 8 | Audit celah bentrok jadwal dosen | Selesai (tidak ada celah; tidak ada perubahan kode) | — |

**Status pengujian terakhir:** `php artisan test` → **110 test, 110 lulus, 482 assertions** (21 berkas test).

---

## 2. Keputusan Desain (Aturan G6)

| Aspek | Keputusan | Konsekuensi teknis |
|---|---|---|
| Target MK | MK `Aktif` dengan `semester_number` berparitas sama dengan semester terpilih | Ganjil → 1,3,5,7; Genap → 2,4,6,8 (`parityNumbers()`, `AutoScheduleService.php:548`) |
| Durasi | 1 SKS = 50 menit, satu blok tunggal, cap 6 SKS | `MENIT_PER_SKS = 50`, `MAX_SKS = 6`, `durationFor():564` |
| Jam operasional | 07:00–18:00, slot dari helper Greedy | memakai ulang `GreedySchedulingService::generateTimeSlots()` |
| Hard constraint | Ruang, dosen, kelompok (prodi + semester MK), kapasitas, durasi | `candidateIsFree():630` |
| Predikat bentrok | **Inklusif** (`start <= end && end >= start`) — jadwal berdempetan dianggap bentrok | `isBusy():780`, konsisten dengan kebijakan G3 |
| Dosen pengampu | Riwayat mengampu terbanyak → dosen aktif prodi sama → jika tak ada, MK **gagal** | `resolveLecturer():578` |
| Jadwal existing | Selalu terkunci sebagai occupancy; mode ganti hanya mengganti `Draft` | `run():73`, `buildOccupancy():744` |
| Otorisasi | Seluruh route di grup `role:admin` | `routes/web.php:41-57` |
| Penyimpanan | Preview di `auto_schedule_runs` + `auto_schedule_items`; **tidak** menyentuh `schedules` saat preview | `run()` transaksi, `approve()` baru membuat `schedules` |

---

## 3. Kronologi Pekerjaan

### 3.1 Fitur dasar penyusunan otomatis (sebelum baseline git)

Yang dibangun:

- **Migrasi:** `database/migrations/2026_10_21_000001_create_auto_schedule_tables.php`
  (tabel `auto_schedule_runs` dan `auto_schedule_items`).
- **Model:** `app/Models/AutoScheduleRun.php`, `app/Models/AutoScheduleItem.php`.
- **Enum:** `app/Enums/AutoScheduleStatus.php` (Preview/Saved/Discarded),
  `app/Enums/AutoScheduleItemStatus.php` (Terjadwal/Gagal).
- **Contract:** `app/Contracts/Repositories/AutoScheduleRepositoryInterface.php`,
  `app/Contracts/Services/AutoScheduleServiceInterface.php`; binding di
  `app/Providers/RepositoryServiceProvider.php:96`.
- **Repository:** `app/Repositories/Eloquent/EloquentAutoScheduleRepository.php`
  (`createRun`, `addItem`, `findRun`, `findRunWithItems`, `updateRun`, `latestRuns`).
- **Service:** `app/Services/Academic/AutoScheduleService.php` (±806 baris) — inti algoritma.
  Metode publik: `getReadiness`, `run`, `approve`, `discard`, `exportCsv`.
- **Controller:** `app/Http/Controllers/Academic/AutoScheduleController.php`
  (`index`, `run`, `show`, `approve`, `discard`, `export`).
- **Request:** `app/Http/Requests/Schedule/RunAutoScheduleRequest.php`.
- **Route:** `routes/web.php:41-57` (grup `role:admin`).
- **View:** `resources/views/academic/auto-schedule/index.blade.php`,
  `resources/views/academic/auto-schedule/show.blade.php`; item menu navigasi.
- **Test:** `tests/Unit/Services/AutoScheduleServiceTest.php`,
  `tests/Feature/Academic/AutoScheduleTest.php`.

**Bug ditemukan & diperbaiki saat implementasi awal:**

1. Presedensi operator pada cek status MK: `!$course->status === 'Aktif'` (salah) →
   `$course->status !== 'Aktif'` (benar). `!$x === 'y'` diparse sebagai `(!$x) === 'y'`.
2. `approve()` memakai `DB::transaction` tetapi closure-nya belum `use ($runId, $userId)`,
   sehingga variabel tidak terlihat di dalam transaksi.

**Hasil uji awal:** 24 test fitur lulus; uji asap MySQL menunjukkan 0 bentrok ruang/dosen/kelompok
dan rollback bersih.

### 3.2 Optimasi N+1 skoring (temuan R4)

- **Masalah:** `calculateDetailScore()` di `GreedySchedulingService` melakukan query per kandidat
  (memuat ulang `course`/`room`), membuat penyusunan lambat pada data besar.
- **Perbaikan:** memakai instance model yang sudah dimuat di memori bila tersedia; fallback query
  hanya untuk pemanggil lama (rekomendasi Top-3).
- **Bukti:** uji asap MySQL **±24.861 ms → ±1.491 ms** dengan hasil skor **identik**.
- **Catatan:** predikat overlap inklusif (G3) **tidak diubah**.

### 3.3 Filter jadwal mahasiswa paritas (temuan R5)

- **Masalah:** `ScheduleController::index()` mencocokkan `course->semester_number == student->semester`
  secara keliru.
- **Perbaikan:** memakai **paritas** `schedule->semester->number` (Ganjil/Genap) dibanding
  `student->semester`, tetap dibatasi `study_program_id` (`app/Http/Controllers/Academic/ScheduleController.php:44-56`).
- **Test:** `tests/Feature/Academic/StudentScheduleFilterTest.php` (3 test: ganjil/genap, lintas prodi,
  Draft tersembunyi) — semua lulus.
- **Keputusan R2:** parameter `$semesterId` dipertahankan (kompatibilitas signature) dan
  didokumentasikan di `16/05-algoritma-greedy.md`.

### 3.4 Dokumentasi teknis fitur (Tahap F)

- **Baru:** `docs/16-teknologi-dan-rincian-sistem/08-penyusunan-jadwal-otomatis.md`.
- **Diperbarui:** `16/00-indeks-dokumen.md`, `16/01-tech-stack.md`, `16/02-arsitektur-sistem.md`,
  `16/03-rincian-database.md` (section 3.10), `16/04-modul-dan-fitur.md` (modul 4.7),
  `16/05-algoritma-greedy.md`, `16/07-antarmuka-dan-pengujian.md`.
- Commit: `afcdb62` (baseline), `e6723cb` (tandai R2/R4/R5 + git).

### 3.5 Ekspor CSV hasil preview (commit `50e03d5`)

**Tujuan:** admin dapat mengunduh hasil preview sebagai CSV (dibuka di Excel).

Berkas & perubahan:

- `app/Contracts/Services/AutoScheduleServiceInterface.php` — tambah
  `exportCsv(int $runId): string`.
- `app/Services/Academic/AutoScheduleService.php:462` — `exportCsv()`:
  - Header: `hari,jam_mulai,jam_selesai,kode_mk,nama_mk,dosen,ruangan,kelas,status,skor,keterangan`.
  - Baris item preview via `fputcsv` ke `php://temp`; baris `summary['skipped']` berstatus `Dilewati`.
  - `ValidationException` bila run tidak ditemukan.
- `app/Http/Controllers/Academic/AutoScheduleController.php:104` — `export(int $run): Response`
  (`text/csv; charset=UTF-8`, `Content-Disposition: attachment`, `404` bila tidak ada).
- `routes/web.php` — `GET auto-schedule/{run}/export` (`->whereNumber('run')`, nama `auto-schedule.export`).
- `resources/views/academic/auto-schedule/show.blade.php` — tombol "Unduh CSV" (2 lokasi).
- Test baru: 3 unit (`AutoScheduleServiceTest`) + 3 feature (`AutoScheduleTest`).

**Kendala saat implementasi (dan solusinya):**

- Awalnya `AutoScheduleItem` di-cast `'day' => Day::class`. Ini membuat `isBusy()`/`addBusy()`
  menerima enum padahal signature-nya `?string`, memicu
  `TypeError: Argument #3 ($day) must be of type ?string, App\Enums\Day given` → 5 test gagal.
  **Solusi:** cast `Day` **dibatalkan**; `day` tetap string, `exportCsv` memakai `$item->day` apa adanya.
- Test ekspor memakai `streamedContent()` padahal respons bukan streamed → diganti `getContent()`.

**Hasil:** `AutoScheduleTest` 15/15 lulus, `AutoScheduleServiceTest` 15/15 lulus; suite penuh
**101 test / 455 assertions**.

### 3.6 Pesan kegagalan lebih ramah (commit `07fd7a5`)

**Tujuan:** pesan gagal tidak teknis dan memberi saran tindakan (format dua baris: masalah + saran).

Berkas & perubahan:

- `app/Services/Academic/AutoScheduleService.php:660` — `failureReason()` kini mengembalikan
  `['problem' => ..., 'advice' => ...]` (bukan string tunggal).
- `...:721` — `failedItem(Course $course, int $urutan, string $problem, string $advice = '')`
  menyimpan dua baris pada `alasan_gagal`, dipisah `"\n"`.
- Pesan "belum punya dosen pengampu" dipindah ke pemanggil di `run():132`.
- `...:462` `exportCsv()` — pemisah baris diganti ` | Saran: ` agar CSV tetap satu baris.
- `resources/views/academic/auto-schedule/show.blade.php:204` — menampilkan paragraf masalah (merah)
  + paragraf saran (label "Saran:").
- Test: `AutoScheduleTest::test_show_menampilkan_alasan_gagal_beserta_saran` (+1) dan penyesuaian
  2 assertion unit.

**Contoh pesan:** "Mata kuliah ini belum punya dosen pengampu." + "Tambahkan dosen aktif pada
program studi yang sama, atau isi riwayat mengampu MK ini."

**Hasil:** suite penuh **102 test / 460 assertions**.

### 3.7 Pilihan tingkat MK semester 1–8 (commit `f658624`)

**Tujuan:** admin dapat mempersempit penyusunan ke satu/beberapa tingkat sesuai paritas periode,
bukan selalu semua tingkat.

Berkas & perubahan:

- `app/Contracts/Services/AutoScheduleServiceInterface.php` — `getReadiness()` dan `run()` menerima
  parameter opsional `array $semesterNumbers = []`.
- `app/Services/Academic/AutoScheduleService.php`:
  - `run():73` dan `getReadiness():50` menerima & menurunkan `$semesterNumbers`.
  - `resolveSemesterNumbers():529` — menyaring angka agar hanya yang sesuai paritas; bila kosong
    atau tidak ada yang valid → kembali ke seluruh paritas.
  - `targetCourses():513` — memfilter `whereIn('semester_number', $numbers)`.
  - `summary['selected_numbers']` mencatat tingkat terpilih.
- `app/Http/Controllers/Academic/AutoScheduleController.php:26` — ambil `semester_numbers` dari
  query (readiness) dan dari `validated()` (`run`).
- `app/Http/Requests/Schedule/RunAutoScheduleRequest.php` — validasi `semester_numbers[]` (`array`,
  tiap item `integer` 1–8).
- `resources/views/academic/auto-schedule/index.blade.php` — kotak centang "Tingkat MK yang disusun"
  yang isinya menyesuaikan paritas periode; pilihan diteruskan ke form POST via hidden input.
- Test baru: 5 unit + 3 feature.

**Bukti uji nyata (MySQL, transaksi di-rollback):**

| Pilihan | MK diproses | `selected_numbers` |
|---|---|---|
| Semua (default) | 16 MK | 1, 3, 5, 7 |
| Hanya semester 3 | 6 MK | 3 |
| Semester 1 & 5 | 10 MK | 1, 5 |

**Hasil:** suite penuh **110 test / 482 assertions**.

### 3.8 Audit celah bentrok jadwal dosen (tanpa perubahan kode)

- **Dugaan:** jadwal MK lain tidak ikut dihitung, sehingga dosen bisa dikira kosong lalu bentrok.
- **Temuan:** sistem sudah memuat **seluruh** `schedules` (`Schedule::with('course')->get()` di
  `run():79`), bukan hanya semester terpilih. Jadi jadwal dosen dari MK apa pun tetap terhitung.
- **Uji celah "hari/jam kosong":** database **menolak** baris tanpa `day`/`start_time`/`end_time`
  karena kolomnya **NOT NULL** (`database/migrations/2026_07_23_010010_create_schedules_table.php:19-21`).
  Artinya skenario ini mustahil; rencana menambah peringatan **dibatalkan** dan seluruh perubahan
  dikembalikan.
- **Kesimpulan:** tidak ada celah; **tidak ada perubahan kode** pada penyusunan otomatis.

---

## 4. Ringkasan Perubahan Berkas (fitur otomatis)

| Lapisan | Berkas |
|---|---|
| Migrasi | `database/migrations/2026_10_21_000001_create_auto_schedule_tables.php` |
| Model | `app/Models/AutoScheduleRun.php`, `app/Models/AutoScheduleItem.php` |
| Enum | `app/Enums/AutoScheduleStatus.php`, `app/Enums/AutoScheduleItemStatus.php` |
| Contract | `app/Contracts/Repositories/AutoScheduleRepositoryInterface.php`, `app/Contracts/Services/AutoScheduleServiceInterface.php` |
| Repository | `app/Repositories/Eloquent/EloquentAutoScheduleRepository.php` |
| Service | `app/Services/Academic/AutoScheduleService.php` |
| Controller | `app/Http/Controllers/Academic/AutoScheduleController.php` |
| Request | `app/Http/Requests/Schedule/RunAutoScheduleRequest.php` |
| Route | `routes/web.php` (grup `role:admin`) |
| View | `resources/views/academic/auto-schedule/index.blade.php`, `.../show.blade.php` |
| Test | `tests/Unit/Services/AutoScheduleServiceTest.php` (20), `tests/Feature/Academic/AutoScheduleTest.php` (19) |

---

## 5. Catatan Aktivitas Git

| Commit | Tanggal | Pesan |
|---|---|---|
| `afcdb62` | 2026-10-21 12:14 | chore: baseline Smart Academic (kode + docs) |
| `e6723cb` | 2026-10-21 12:14 | docs: tandai R2/R4/R5 & git init selesai di audit |
| `5d354be` | 2026-10-21 12:16 | docs: tambah skenario uji manual E2E (V4) |
| `50e03d5` | 2026-10-21 12:26 | feat(auto-schedule): ekspor CSV hasil preview + 6 test |
| `07fd7a5` | 2026-10-21 12:49 | feat(auto-schedule): pesan kegagalan lebih ramah (masalah + saran) |
| `f658624` | 2026-10-21 13:18 | feat(auto-schedule): pilih tingkat MK (semester 1-8) sesuai paritas periode |

Repo git lokal (cabang `main`), identitas lokal repo `Smart Academic <dev@smartacademic.local>`,
tanpa remote/push.

---

## 6. Hal yang Belum / Catatan Terbuka

- **Uji manual end-to-end (V4)** lewat browser sungguhan belum dieksekusi oleh pengembang;
  langkah-langkahnya sudah disiapkan di [03-uji-manual-e2e.md](03-uji-manual-e2e.md).
- **Estimasi jumlah mahasiswa** masih berbasis aturan K1 (enrollment → koort → default 30),
  bukan daftar pengambil aktual per MK — skor kapasitas bersifat perkiraan.
- **Belum ada tabel ketersediaan dosen / kelompok angkatan**; ketersediaan dosen hanya aktif/tidak aktif,
  kelompok disimpulkan dari prodi + `semester_number` MK.
- **Nama kelas** hasil penyusunan otomatis selalu `A` (skema saat ini hanya string bebas).
