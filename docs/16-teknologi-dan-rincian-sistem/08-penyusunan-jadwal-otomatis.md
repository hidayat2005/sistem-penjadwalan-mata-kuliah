# 08 — Penyusunan Jadwal Otomatis (Satu Semester)

Dokumen ini menjelaskan **fitur Penyusunan Jadwal Otomatis**: penyusunan seluruh mata kuliah
satu semester dengan algoritma Greedy, disajikan sebagai **preview** yang harus disetujui admin
sebelum menjadi jadwal resmi. Fitur ini adalah **tambahan**, bukan pengganti: penjadwalan manual,
deteksi konflik, dan rekomendasi Top-3 pada [05-algoritma-greedy.md](05-algoritma-greedy.md)
tetap berfungsi seperti sebelumnya.

---

## 1. Ruang Lingkup & Keputusan Desain

| Aspek | Keputusan |
|---|---|
| Pemicu | Admin memilih semester lalu menekan **Jalankan Greedy**; hasil berupa preview, belum menyentuh `schedules` |
| Target MK | MK `Aktif` dengan `semester_number` berparitas sama dengan semester terpilih: Ganjil → 1, 3, 5, 7; Genap → 2, 4, 6, 8. Admin dapat **mempersempit** ke satu/beberapa tingkat melalui pilihan "Tingkat MK yang disusun"; pilihan di luar paritas diabaikan, dan bila tidak ada yang valid sistem kembali ke seluruh paritas |
| Durasi | 1 SKS = 50 menit, satu blok tunggal; `credit` di-cap 6 SKS (maks 300 menit) |
| Jam operasional | 07:00–18:00, slot dari `GreedySchedulingService::generateTimeSlots()` |
| Hard constraint | Ruangan, dosen, dan **kelompok mahasiswa (prodi + semester MK)** tidak boleh tumpang tindih; kapasitas ruang ≥ estimasi mahasiswa; durasi sesuai SKS |
| Predikat bentrok | **Inklusif** (`start <= end && end >= start`), sama dengan kebijakan G3 pada deteksi konflik manual (jadwal berdempetan dianggap bentrok) |
| Soft constraint | Bobot identik rekomendasi: kapasitas 35%, efisiensi waktu 25%, beban dosen 20%, tipe ruangan 15%, preferensi hari 5% |
| Dosen pengampu | Riwayat mengampu MK terbanyak → dosen **aktif** pada prodi yang sama → bila tidak ada, MK dilaporkan **gagal** dengan alasan diagnostik (tidak ada fallback lintas prodi; `courses` memang tidak punya `lecturer_id`) |
| Jadwal existing | Selalu terkunci sebagai occupancy; opsi **ganti** hanya mengganti jadwal `Draft` pada semester terpilih; `Final`/`Dipublikasi` tidak tersentuh |
| Urutan greedy | MRV: kandidat valid paling sedikit diproses dahulu; tie-break: `credit` besar → estimasi mahasiswa besar → kode MK |
| Penyimpanan | Preview disimpan di tabel `auto_schedule_runs` + `auto_schedule_items`; **tidak ada baris `schedules` yang dibuat/dihapus saat preview** |
| Otorisasi | Seluruh route di dalam grup **`role:admin`** (keputusan G5); dosen/mahasiswa mendapat 403 |
| Estimasi mahasiswa | Mengikuti K1: enrollment (jumlah terbesar per MK) → mahasiswa aktif prodi+semester → default 30 |

---

## 2. Alur Fitur

```
auto-schedule.index (GET)
  └─ pilih semester → tampilkan kesiapan data (readiness)
       └─ POST auto-schedule.run
            └─ AutoScheduleService::run() → preview (status Preview)
                 └─ auto-schedule.show (GET {run})
                      ├─ POST auto-schedule.approve → jadwal Final + hapus Draft pengganti
                      └─ POST auto-schedule.discard → run Discarded, jadwal resmi tak berubah
```

1. **Readiness** (`getReadiness()`): jumlah MK sasaran, MK sudah/belum berjadwal, MK tanpa dosen,
   ruangan layak, jumlah Draft/Final/Dipublikasi, paritas semester.
2. **Run** (`run()`): membangun occupancy in-memory dari seluruh `schedules` (ruang/dosen/kort),
   menentukan pengganti `Draft` bila mode ganti aktif, lalu greedy MRV + skor terbaik per MK.
   Item gagal tetap disimpan dengan `alasan_gagal`.
3. **Show**: tabel usulan per hari, daftar MK gagal + alasan, daftar MK dilewati (terkunci).
4. **Approve** (`approve()`): `DB::transaction` + `lockForUpdate`, validasi ulang seluruh proposal
   (durasi, kapasitas, ruang/dosen/kort, status Draft pengganti, status MK aktif). Bila ada pelanggaran
   → `ValidationException` key `proposal`, transaksi dibatalkan, jadwal resmi tidak berubah.
   Bila lolos: hapus rekomendasi `Menunggu` + konflik `Terdeteksi` milik jadwal yang diganti,
   soft-delete jadwal Draft pengganti, buat `schedules` baru (`publikasi_status = Final`,
   `notes = "Disusun otomatis (run #id)"`), catat `histori_jadwal` aksi `Dibuat` versi 1.
5. **Discard**: mengubah status run menjadi `Discarded` saja.

---

## 3. Komponen Implementasi

| Jenis | Berkas |
|---|---|
| Migrasi | `database/migrations/2026_10_21_000001_create_auto_schedule_tables.php` |
| Enum | `app/Enums/AutoScheduleStatus.php` (Preview/Saved/Discarded), `app/Enums/AutoScheduleItemStatus.php` (Terjadwal/Gagal) |
| Model | `app/Models/AutoScheduleRun.php`, `app/Models/AutoScheduleItem.php` |
| Contract | `app/Contracts/Repositories/AutoScheduleRepositoryInterface.php`, `app/Contracts/Services/AutoScheduleServiceInterface.php` |
| Repository | `app/Repositories/Eloquent/EloquentAutoScheduleRepository.php` |
| Service | `app/Services/Academic/AutoScheduleService.php` (±806 baris) |
| Controller | `app/Http/Controllers/Academic/AutoScheduleController.php` |
| Form Request | `app/Http/Requests/Schedule/RunAutoScheduleRequest.php` |
| View | `resources/views/academic/auto-schedule/index.blade.php`, `show.blade.php` |
| Menu | item `Penyusunan Otomatis` di `resources/views/layouts/navigation.blade.php` (roles: admin) |
| Binding | `app/Providers/RepositoryServiceProvider.php` (repository + service) |

### Reuse pada `GreedySchedulingService`

Metode berikut diubah menjadi `public` **tanpa mengubah perilaku**:

- `generateTimeSlots(int $durationMinutes)` — daftar slot jam.
- `calculateDetailScore($candidate, $data, ?int $lecturerScheduleCount, ?int $expectedStudents)` —
  parameter opsional dipasok dari memori oleh `AutoScheduleService` (menghindari query N+1);
  pemanggilan lama (rekomendasi Top-3) tetap memakai 2 argumen dan menyerahkan query ke DB.
- `estimateCourseStudentCount(Course $course)` — estimasi K1 per MK; `estimateStudentCount()` lama mendelegasikan ke sini.

---

## 4. Tabel Baru

### `auto_schedule_runs`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | |
| `semester_id` | FK `semesters` | semester yang disusun |
| `user_id` | FK `users` | admin pelaku |
| `status` | enum(Preview, Saved, Discarded) | status alur persetujuan |
| `replace_existing` | boolean | mode ganti Draft aktif/tidak |
| `total_courses` | int | MK sasaran |
| `scheduled_count` | int | MK berhasil ditempatkan |
| `failed_count` | int | MK gagal (alasan tersimpan di item) |
| `replaced_count` | int | jadwal Draft yang akan diganti |
| `duration_ms` | int | durasi proses greedy |
| `summary` | json | paritas, jam, `replaced_schedule_ids`, `skipped`, `rules`, info persetujuan |

### `auto_schedule_items`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `auto_schedule_run_id` | FK `auto_schedule_runs` cascade | |
| `course_id` | FK `courses` | |
| `lecturer_id` / `room_id` | FK nullable | `null` bila gagal |
| `status` | enum(Terjadwal, Gagal) | |
| `day`, `start_time`, `end_time` | enum hari, time | `null` bila gagal |
| `class_name` | varchar(10) | default `A` |
| `skor` | decimal(5,2) | total skor kandidat terpilih |
| `detail_skor` | json | rincian 5 kriteria |
| `alasan_gagal` | text nullable | alasan diagnostik |
| `urutan` | int | urutan pemrosesan (MRV) |

---

## 5. Route

| URI | Method | Nama | Fungsi |
|---|---|---|---|
| `/auto-schedule` | GET | `auto-schedule.index` | Pilih semester + readiness + riwayat run |
| `/auto-schedule` | POST | `auto-schedule.run` | Jalankan greedy → preview |
| `/auto-schedule/{run}` | GET | `auto-schedule.show` | Tinjau hasil per hari + gagal/dilewati |
| `/auto-schedule/{run}/approve` | POST | `auto-schedule.approve` | Setujui → jadwal Final |
| `/auto-schedule/{run}/discard` | POST | `auto-schedule.discard` | Batalkan preview |
| `/auto-schedule/{run}/export` | GET | `auto-schedule.export` | Unduh preview sebagai CSV |

Seluruh route memakai middleware `['auth', 'role:admin']`.

### Ekspor CSV

`exportCsv(int $runId): string` menghasilkan CSV berheader
`hari,jam_mulai,jam_selesai,kode_mk,nama_mk,dosen,ruangan,kelas,status,skor,keterangan`.
Baris berisi seluruh item preview; item yang dilewati ditulis dengan status `Dilewati`.
Controller mengembalikan `text/csv; charset=UTF-8` dengan `Content-Disposition: attachment`
(`penyusunan-jadwal-{run}.csv`) dan `404` bila run tidak dikenal.

### Pesan kegagalan yang mudah dipahami

Setiap MK yang gagal dijadwalkan menyimpan alasan dua baris pada `alasan_gagal`: baris pertama
**masalah** (bahasa sehari-hari), baris kedua **saran tindakan**. Halaman tinjauan menampilkannya
sebagai dua paragraf (baris saran diberi label "Saran:"). Pada ekspor CSV, pemisah baris diganti
` | Saran: ` agar tetap satu baris.

| Kondisi | Masalah | Saran |
|---|---|---|
| Dosen tidak ditemukan | "Mata kuliah ini belum punya dosen pengampu." | Tambahkan dosen aktif se-prodi / isi riwayat mengampu |
| Ruangan tak cukup | "Tidak ada ruangan yang cukup menampung sekitar N mahasiswa." | Tambah ruangan lebih besar / pecah kelas |
| Durasi terlalu panjang | "Durasi kuliah N menit tidak muat dalam jam operasional 07:00–18:00." | Kurangi SKS MK |
| Semua slot terpakai | "Semua waktu dan ruangan yang mungkin sudah terpakai (…)." | Jalankan ulang dengan "Ganti jadwal Draft" / longgarkan jadwal |

### Pilihan tingkat MK (semester 1–8)

Halaman index menampilkan kotak centang **"Tingkat MK yang disusun"** yang isinya menyesuaikan
paritas periode terpilih: Ganjil → 1, 3, 5, 7; Genap → 2, 4, 6, 8. Admin dapat mencentang satu
tingkat (mis. hanya semester 3) atau beberapa sekaligus.

- Parameter `semester_numbers[]` dikirim via GET (readiness) dan POST (`run`), divalidasi `integer`
  antara 1–8 (`RunAutoScheduleRequest`).
- Service menerima parameter opsional `array $semesterNumbers` pada `run()` dan `getReadiness()`.
  Angka di luar paritas periode **diabaikan**; bila tidak ada yang valid, sistem kembali ke seluruh
  paritas (perilaku lama). Tingkat terpilih disimpan pada `summary['selected_numbers']`.

---

## 6. Pengujian

| Berkas | Isi | Skenario utama |
|---|---|---|
| `tests/Unit/Services/AutoScheduleServiceTest.php` | 20 test | readiness (+hormati tingkat terpilih), preview tanpa mengubah jadwal, seleksi paritas, seleksi tingkat (satu/beberapa/di luar paritas/fallback), mode tanpa ganti/ganti terkunci, MK tanpa dosen, kapasitas tak mencukupi, invarian no-bentrok (ruang/dosen/kort), approve Final + histori, approve ganda, approve saat Draft hilang, discard, ekspor CSV (header + baris terjadwal + baris dilewati + run tak dikenal) |
| `tests/Feature/Academic/AutoScheduleTest.php` | 19 test | 403 tanpa role admin & untuk dosen (termasuk ekspor), halaman index (+pilihan tingkat), validasi `semester_id`, validasi tingkat di luar 1–8, run → show, run hanya tingkat terpilih, mode ganti, show 404, approve via HTTP, approve ganda, discard, discard setelah approve, unduh CSV, CSV baris dilewati, ekspor 404, tampilan alasan gagal + saran |

`php artisan test` → **110 test, 110 lulus, 482 assertions** (68 test lama tetap hijau: penjadwalan
manual, deteksi konflik, rekomendasi Top-3, otorisasi, publikasi tidak berubah).

### Uji asap pada data nyata (MySQL `smart_academic`, dijalankan dalam transaksi lalu di-rollback)

| Metrik | Hasil |
|---|---|
| Semester | Ganjil 2026/2027, 16 MK aktif (sem 1/3/5), 11 ruangan layak, 8 dosen aktif |
| Mode tanpa ganti | 16/16 MK dilewati (sudah berjadwal) sesuai G6e |
| Mode ganti Draft | 15 MK terjadwal, 1 MK terkunci (punya jadwal Dipublikasi), 0 gagal, ±1,5 detik (setelah optimasi skoring in-memory; sebelumnya ±25 detik karena query per kandidat) |
| Setelah approve | 15 jadwal Final dibuat, 23 jadwal Draft diganti (soft-delete), run `Saved` |
| Pemeriksaan bentrok | 0 bentrok ruangan, 0 bentrok dosen, 0 bentrok kelompok mahasiswa |
| Kebersihan data | seluruh transaksi uji di-rollback: jumlah `schedules` tetap 27, `auto_schedule_runs` tetap 0 |

---

## 7. Batasan yang Diketahui

- Belum ada tabel ketersediaan dosen dan tabel kelompok angkatan; ketersediaan dosen hanya
  "aktif/tidak aktif", kelompok disimpulkan dari prodi + `semester_number` MK.
- Estimasi jumlah mahasiswa masih berbasis K1 (enrollment → koort → default 30), bukan daftar
  pengambil aktual per MK, sehingga skor kapasitas bersifat perkiraan.
- Konflik deteksi manual (`konflik_jadwal`) tidak dibuat otomatis untuk hasil approve; approve
  menjamin proposal lolos seluruh hard constraint pada saat disimpan.
- Penjadwalan otomatis tidak menentukan nama kelas (selalu `A`) karena `class_name` memang hanya
  string bebas pada skema saat ini.

---

## Referensi

- `app/Services/Academic/AutoScheduleService.php` — logika preview/approve/discard/ekspor CSV
- `app/Services/Academic/GreedySchedulingService.php` — helper skoring & slot yang dipakai ulang
- `database/migrations/2026_10_21_000001_create_auto_schedule_tables.php`
- `routes/web.php` (grup `role:admin`), `resources/views/academic/auto-schedule/*`
- `docs/16-teknologi-dan-rincian-sistem/05-algoritma-greedy.md` — bobot skor & predikat G3
- `docs/17-audit-implementasi/04-catatan-progres-penyusunan-jadwal-otomatis.md` — worklog pengerjaan fitur
