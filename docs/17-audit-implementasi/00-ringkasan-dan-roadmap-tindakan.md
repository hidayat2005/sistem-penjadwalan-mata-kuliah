 # 00 — Ringkasan Hasil Audit & Roadmap Tindakan

## Audit Implementasi — Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Hasil Audit Implementasi Kode (Read-Only) |
|---|---|
| **Project** | Smart Academic — ITICM |
| **Tanggal Audit** | 20 Oktober 2026 |
| **Metode** | Pembacaan langsung seluruh file sumber terkait + eksekusi nyata: `php artisan route:list`, resolusi container DI, `php artisan test`, `php artisan migrate:status` |
| **Sifat Audit** | **Tanpa perubahan kode apa pun** (read-only) |
| **Prinsip** | Tidak menganggap dokumentasi sesuai; semua kesimpulan diverifikasi dari kode aktual |

### Daftar Isi Dokumen Audit

| File | Isi |
|---|---|
| [00-ringkasan-dan-roadmap-tindakan.md](00-ringkasan-dan-roadmap-tindakan.md) | (ini) Ringkasan kondisi + daftar tindakan berurutan |
| [01-daftar-temuan.md](01-daftar-temuan.md) | Seluruh temuan: prioritas, bukti file:line, dampak |
| [02-rencana-perbaikan-dan-pengujian.md](02-rencana-perbaikan-dan-pengujian.md) | Urutan perbaikan berdasarkan dependensi, daftar pengujian, daftar konfirmasi |
| [03-uji-manual-e2e.md](03-uji-manual-e2e.md) | Skenario uji manual end-to-end (V4): 13 langkah + checklist hasil |
| [04-catatan-progres-penyusunan-jadwal-otomatis.md](04-catatan-progres-penyusunan-jadwal-otomatis.md) | Worklog kronologis pengerjaan fitur Penyusunan Jadwal Otomatis (keputusan, berkas, test, commit) |
| [../18-landasan-teori-algoritma-greedy.md](../18-landasan-teori-algoritma-greedy.md) | Landasan teori algoritma Greedy (pemetaan teori-ke-implementasi, MRV, skoring berbobot, batasan, kompleksitas, verifikasi) |

---

## 1. Ringkasan Kondisi Sistem (Terverifikasi)

| Aspek | Kondisi | Status |
|---|---|---|
| Aplikasi boot | `route:list` sukses; Laravel v13.21.1 / PHP 8.3.32 | ✅ |
| Dependency Injection | `RepositoryServiceProvider` & `AuthServiceProvider` **termuat** via `config/app.php:168-169`; seluruh interface service & repository **berhasil di-resolve** (diuji langsung) | ✅ |
| Algoritma Greedy | Terimplementasi utuh di `GreedySchedulingService.php` (662 baris): deteksi konflik → 3 strategi kandidat → skoring 5 kriteria (35/25/20/15/5%) → top-3 → penerapan rekomendasi | ✅ |
| Pipeline jadwal | Create/update → deteksi konflik → Draft+rekomendasi ATAU Final → histori berversi → publikasi (`Draft→Final→Dipublikasi`) — alur inti berfungsi | ✅ |
| UI rekomendasi | Halaman konflik menampilkan skor, bar, detail per kriteria, alasan; kasus tanpa kandidat punya escape hatch "Edit Manual" | ✅ |
| Test suite | **25 test: 23 lulus, 2 gagal** (dijalankan saat audit) — 2 kegagalan = ekspektasi test usang, bukan kerusakan sistem | ⚠️ |
| Environment DB | `.env` menunjuk **MySQL 127.0.0.1:3306 `smart_academic`** — **koneksi ditolak saat audit** (MySQL mati); `database/database.sqlite` (98 KB) ada tetapi tidak dipakai `.env` | ⚠️ |
| Version control | **Bukan git repo** — tidak ada riwayat perubahan kode | ⚠️ |

**Kesimpulan:** Fitur inti penelitian (deteksi konflik + rekomendasi Greedy) **berfungsi dan terhubung penuh** ke controller/UI/database. Namun ada **1 bug yang merusak validitas kriteria skor terbesar (35%)**, beberapa celah otorisasi, dan beberapa bug konsistensi data yang perlu diperbaiki **bertahap dan terukur**.

---

## 2. Peta Temuan Prioritas (Ringkas)

| Prioritas | Jumlah | ID Temuan | Inti Masalah |
|---|---|---|---|
| 🔴 **Kritis** | 1 | K1 | `estimateStudentCount()` salah query → kriteria kapasitas (35% bobot) tidak pernah pakai data aktual |
| 🟠 **Tinggi** | 5 | T1–T5 | Konflik basi tidak dibersihkan; rekomendasi lintas-jadwal diterima; route penjadwalan tanpa role; user seeder tak terverifikasi (dashboard terkunci); nol test untuk Greedy |
| 🟡 **Sedang** | 8 | S1–S8 | Jadwal berdempetan dianggap konflik; route notifikasi rusak; `markAsRead` tanpa cek pemilik; registrasi tanpa role; typo enum histori; beban dosen lintas semester; 2 test gagal |
| 🟢 **Rendah** | 6 | R1–R6 | Relasi `role()` rusak (tak dipakai); parameter `semesterId` tak terpakai; publish tanpa cek konflik; N+1 skoring; filter mahasiswa; dokumentasi perlu revisi |
| ⚪ **Belum diverifikasi** | 4 | V1–V4 | Isi DB MySQL, status seeding, riwayat git, alur end-to-end (semua terhambat environment) |

> Rincian lengkap setiap temuan: [01-daftar-temuan.md](01-daftar-temuan.md)

---

## 3. ⭐ Langkah Selanjutnya yang Bisa Anda Ambil

### Tahap 0 — Konfirmasi & Environment (ANDA, ~10 menit)

- [x] **G1.** ✅ *Diverifikasi 20 Okt 2026:* MySQL aktif, `php artisan migrate:status` → semua 26 migrasi `Ran`.
- [x] **G2.** ✅ *Diverifikasi:* DB resmi = **MySQL `smart_academic`** (terisi: 19 user, 27 jadwal, 10 mahasiswa, 3 rekomendasi, 2 konflik).
- [x] **G3.** ✅ *Keputusan Anda (20 Okt 2026, revisi):* **Jadwal berdempetan (`…–10:00` lalu `10:00–…`) TETAP dianggap konflik** — aturan ketat, tanpa jeda khusus ITICM. Predikat `whereBetween` inklusif di kode saat ini **sudah sesuai kebijakan ini** → **S1 dibatalkan** (tidak perlu diubah; justru jangan diubah jadi strict).
- [x] **G4.** ✅ *Keputusan Anda:* **Registrasi publik ditutup** → kerjakan pada langkah **S4** (hapus/disable route register + link di view login).
- [x] **G5.** ✅ *Keputusan Anda:* Gunakan **`role:admin`** (bukan permission per-aksi) untuk membatasi operasi pengelolaan jadwal & master data → kerjakan pada langkah **T3**.
- [x] **Catatan baru:** admin sudah ada tetapi `verified=0` (19 user, 0 terverifikasi) → T4 terkonfirmasi perlu diperbaiki.

### Tahap 1 — Perbaikan Pertama (saya kerjakan, satu perubahan + satu test)

- [x] **K1 — Perbaiki `estimateStudentCount()`** di `app/Services/Academic/GreedySchedulingService.php`:
  - ~~Salah saat ini: `Schedule::find($data['course_id'])` (mencari Jadwal pakai ID mata kuliah → hampir selalu null → default 30).~~ **SELESAI (20 Okt 2026):** prioritas sekarang (1) jumlah mahasiswa riil via relasi `schedule_student` per MK, (2) fallback cohort prodi+semester aktif, (3) default 30.
  - **Test:** `tests/Unit/Services/GreedySchedulingServiceTest.php` — 4 test baru (enrollment riil, cohort fallback, default 30, rentang skor) — **semua lulus**.
- [x] Verifikasi: `php artisan test` — **36 test, 34 lulus** (2 gagal = 2 test usang lama S8, bukan regresi).

### Tahap 2 — T4: Email verifikasi akun seeder (SELESAI 20 Okt 2026)

- [x] **Perubahan seeder** (`AdminSeeder.php`, `DataSeeder.php`): method `markVerified()` — isi `email_verified_at` via `forceFill` **hanya bila masih null** (akun lama: nama, password, data lain tidak disentuh; akun terverifikasi tidak diubah).
- [x] **Temuan baru yang ditemukan & diperbaiki saat T4:** `User` **tidak mengimplementasikan `MustVerifyEmail`** → middleware `verified` di `/dashboard` sebelumnya **no-op** (siapa pun lolos tanpa verifikasi). Diperbaiki: `app/Models/User.php` kini `implements MustVerifyEmail` — middleware `verified` benar-benar berlaku.
- [x] **Backfill DB existing (tanpa migrate:fresh):** `php artisan db:seed --class=AdminSeeder` (idempoten) + backfill `email_verified_at` 16 user demo lain → **19/19 user terverifikasi**; password & role admin tidak berubah.
- [x] **Test:** `tests/Feature/Database/AdminSeederTest.php` — 7 test (seeder admin terverifikasi+role, backfill akun lama tanpa timpa data, akun terverifikasi tidak diubah, dosen/mahasiswa sample, full DatabaseSeeder, admin akses dashboard 200, user unverified → redirect `verification.notice`) — **semua lulus**.
- [x] Catatan: setelah `MustVerifyEmail` aktif, **registrasi publik (route masih terbuka, S4)** akan menghasilkan akun yang terkunci dari dashboard sampai verifikasi — salah satu alasan G4 menutup registrasi; kerjakan S4 di langkah berikutnya.

### Urutan sisa pekerjaan (per keputusan G3–G5)

- [x] **S4 — Tutup registrasi publik (SELESAI 20 Okt 2026):**
  - Route GET/POST `register` dihapus dari `routes/auth.php` (dengan komentar catatan kebijakan G4).
  - Link "Register" di `welcome.blade.php` otomatis hilang (sudah di-guard `Route::has('register')`); view login tidak punya tautan register.
  - `RegisteredUserController` & `resources/views/auth/register.blade.php` tidak lagi direferensikan route (dead code — boleh dihapus terpisah bila diinginkan).
  - Test dirombak: `RegistrationTest` (3 test) kini menguji `/register` → 404, POST register ditolak + tidak membuat user, halaman login tidak menawarkan registrasi — **semua lulus**.
- [x] **T1+S5 — Pembersihan state konflik basi (SELESAI 20 Okt 2026):**
  - `ScheduleController::update()` kini memanggil `clearPendingConflictState()` **sebelum percabangan** → berlaku di cabang berkonflik (hapus lama → simpan baru) maupun cabang bersih (hapus total).
  - Test: `tests/Feature/Academic/ScheduleConflictCleanupTest.php` (2 test: update konflik→bersih menghapus semua konflik `Terdeteksi`/rekomendasi `Menunggu` + status Final; update konflik→konflik lain mengganti record lama, tidak menumpuk) — **lulus**.
  - Catatan: `FacultyFactory` diperbaiki agar `code` unik (sebelumnya flaky, `UNIQUE constraint failed` pada test yang membuat banyak fakultas).
- [x] **T2 — Validasi kepemilikan rekomendasi (SELESAI 20 Okt 2026):**
  - `ScheduleController::applyRecommendation()` memakai `Rule::exists('rekomendasi_jadwal','id')->where(schedule_id = ...)` → 422 bila rekomendasi milik jadwal lain.
  - `GreedySchedulingService::applyRecommendation()` juga memakai `RekomendasiJadwal::where('schedule_id', ...)->findOrFail()` → 404 (pertahanan berlapis untuk pemanggil selain controller).
  - Test: `tests/Feature/Academic/ApplyRecommendationTest.php` (3 test: lintas jadwal ditolak & state tidak berubah; rekomendasi sendiri berhasil → Final/Dipilih/konflik Diselesaikan; service menolak via `ModelNotFoundException`) — **lulus**.
  - Catatan: `BuildingFactory`/`StudyProgramFactory`/`RoomFactory` diperbaiki agar kode unik & tidak flaky.
- [x] **T3 — `role:admin` pada master data & operasi tulis jadwal (SELESAI 20 Okt 2026):**
  - `routes/web.php`: grup `['auth','role:admin']` didaftarkan **sebelum** route baca agar `schedules/create` tidak tertangkap `schedules/{schedule}`; master data seluruhnya admin-only; `schedules` tulis + `conflict`/`apply-recommendation`/`publish` admin-only; `index`/`show` tetap untuk semua user terautentikasi.
  - Test: `tests/Feature/Academic/ScheduleAuthorizationTest.php` (6 test: dosen & mahasiswa → 403 pada semua operasi tulis/master data; admin bisa create/master; admin bisa delete; tamu → login; semua user tetap bisa melihat daftar) — **lulus**.
- [ ] ~~**S1**~~ — **DIBATALKAN** (G3 revisi): predikat inklusif saat ini adalah kebijakan yang diinginkan.
- [x] **S2, S3, R1, R3 — Paket cleanup (SELESAI 20 Okt 2026):**
  - **S2:** route `notifications.destroy` dihapus (controller memang tidak punya `destroy`); kini hanya `index` + `mark-read` + `mark-all-read`.
  - **S3:** `markAsRead()` di-scope ke `user_id` di repository/service/interface/controller → user tidak bisa menandai notifikasi orang lain.
  - **R1:** relasi `User::role()` rusak (`App\Models\Role` tidak ada) dihapus beserta import `BelongsTo` yang tak terpakai.
  - **R3:** `publish()` menolak (403) bila masih ada `KonflikJadwal` berstatus `Terdeteksi`, bukan hanya saat status `Draft`.
  - Test: `tests/Feature/Notification/NotificationTest.php` (5) + `tests/Feature/Academic/PublishScheduleTest.php` (4) — **lulus**.
- [x] **S6 — Perbaiki typo enum `histori_jadwal` (SELESAI 20 Okt 2026, G7 disetujui):**
  - Migrasi baru `2026_10_20_000001_fix_aksi_enum_on_histori_jadwal_table.php`: perluas enum (agar nilai baru valid di MySQL strict) → migrasi data `RekomEnditsi` → `Rekomendasi` → persempit enum. `down()` mengembalikan skema lama tanpa mengubah data.
  - Dijalankan di MySQL resmi: enum kini `Dibuat, Diubah, Dihapus, Dipublikasi, Rekomendasi`; tidak ada baris typo (0) dan data lama tetap utuh.
  - Test: `tests/Feature/Database/HistoriJadwalEnumTest.php` (3 test: nilai benar diterima, nilai lama tetap diterima, typo ditolak) — **lulus**.
  - Catatan: `AcademicYearFactory` juga dibuat unik (flaky `UNIQUE constraint failed: academic_years.name`).
- [x] **S8 — Perbaiki 2 test usang (SELESAI 20 Okt 2026):**
  - `ExampleTest`: `/` diekspektasikan redirect ke `login` (302).
  - `ProfileTest`: penghapusan akun diuji dengan `assertSoftDeleted('users', ...)`.
  - Hasil: `php artisan test` → **68 test, 68 lulus** (suite hijau penuh, 329 assertions).
- [x] **T5 — Test Greedy lengkap (SELESAI 20 Okt 2026):**
  - `tests/Unit/Services/GreedySchedulingServiceTest.php` ditambah 5 test: predikat overlap (berdempetan/partial/containment/terpisah), jenis konflik (Ruangan/Dosen/keduanya/none), 3 strategi kandidat bebas konflik + batas 18:00 + jam asal tidak ditawarkan strategi B, top-N terurut tanpa duplikat + 5 detail skor, dan efek samping `applyRecommendation`.
  - `tests/Feature/Academic/SchedulePipelineTest.php` (3 test): store bersih → `Final` + histori versi 1; store konflik → `Draft` + konflik + tepat 3 rekomendasi `Menunggu`; apply via HTTP → jadwal berpindah + histori versi 2.
  - Catatan: sesuai keputusan **G3**, jadwal berdempetan tetap diuji sebagai konflik.
- [x] **R6 — Revisi `docs/16-*` sesuai kode final (SELESAI 20 Okt 2026):**
  - `01-tech-stack.md`: registrasi publik ditutup, 27 migrasi, jumlah route diperbarui.
  - `04-modul-dan-fitur.md`: baris Register → 404; matriks akses memakai `role:admin` untuk master data + operasi tulis jadwal; notifikasi tanpa route destroy.
  - `05-algoritma-greedy.md`: `estimateStudentCount()` (enrollment → cohort → default 30, riwayat K1), predikat overlap inklusif/G3, validasi kepemilikan rekomendasi (T2), pembersihan konflik saat update (T1/S5), publish menolak konflik aktif (R3).
  - `06-autentikasi-dan-otorisasi.md`: 13 route auth tanpa register, `MustVerifyEmail`, matriks `role:admin`, rekomendasi penguatan diperbarui.
  - `03-rincian-database.md`: enum `aksi` final + catatan migrasi S6, jumlah migrasi 27.
  - `07-antarmuka-dan-pengujian.md`: 18 file test / 68 test / 329 assertions + status rekomendasi pengujian.
  - `00-indeks-dokumen.md`, `02-arsitektur-sistem.md`: statistik migrasi, route, test, dan ukuran service disinkronkan.

### Tahap 2 — Setelah K1 Disetujui (berurutan, satu per satu) — *arsip, semua selesai*

- [x] **T4** — Tambah `email_verified_at => now()` di `AdminSeeder` + user `DataSeeder` (agar admin bisa langsung pakai dashboard).
- [x] **T1+S5** — Pembersihan konflik `Terdeteksi` + rekomendasi `Menunggu` juga dijalankan saat update **berakhir tanpa konflik** (jadwal Final bersih) + feature test.
- [x] **T2** — Validasi `rekomendasi_id` harus milik `schedule_id` terkait + test penolakan lintas jadwal.
- [x] ~~**S1**~~ — **DIBATALKAN** (G3 revisi).
- [x] **T3** — Terapkan `role:admin`/`permission` pada route tulisan penjadwalan & master data.
- [x] **S2, S3, S4, S6, R1** — Paket cleanup kecil.
- [x] **S8** — Perbaiki 2 test usang agar suite hijau penuh.
- [x] **T5** — Tulis test Greedy lengkap (daftar di [02](02-rencana-perbaikan-dan-pengujian.md)).
- [x] **R6** — Revisi `docs/16-*` agar sesuai kode final.

### Prinsip Kerja

> Perbaiki **satu temuan → tulis/uji → berhenti untuk review → lanjut**. Setiap perubahan harus bisa diuji dan dibatalkan secara independen. Jangan gabungkan perbaikan dalam satu "commit besar".

### Tahap 3 — Fitur Tambahan: Penyusunan Jadwal Otomatis (SELESAI 21 Okt 2026)

- [x] **Fitur baru:** penyusunan jadwal satu semester dengan Greedy (fitur tambahan, tidak mengganti penjadwalan manual/deteksi konflik/rekomendasi Top-3) — alur **preview → persetujuan admin**.
  - Kode: `AutoScheduleService`, `GreedySchedulingService` (helper publik: `generateTimeSlots`, `calculateDetailScore`, `estimateCourseStudentCount`), controller/request/route grup `role:admin`, migrasi `auto_schedule_runs`/`auto_schedule_items`, model, enum, contract + binding, dua halaman Blade, item menu.
  - Aturan G6: paritas semester (Ganjil 1,3,5,7 / Genap 2,4,6,8); 1 SKS = 50 menit; konflik koort hard constraint; dosen riwayat→aktif prodi; jadwal existing terkunci (ganti hanya `Draft`).
  - Bug yang ditemukan & diperbaiki saat implementasi: presedensi `!$course->status === 'Aktif'` → `$course->status !== 'Aktif'`; `use ($runId, $userId)` pada transaksi `approve()`.
  - Optimasi (R4): `calculateDetailScore` memakai instance model dari memori → smoke test MySQL ±24,9 s → ±1,5 s, hasil identik.
  - Test baru: `AutoScheduleServiceTest` (12) + `AutoScheduleTest` (12) → semua lulus.
  - Dokumentasi: `docs/16-teknologi-dan-rincian-sistem/08-penyusunan-jadwal-otomatis.md` + penyelarasan `00`–`07`.

#### Penyempurnaan penyusunan otomatis (21 Okt 2026)

- [x] **Ekspor CSV hasil preview** — `AutoScheduleServiceInterface::exportCsv(int $runId): string` (header + seluruh item preview, item dilewati berstatus `Dilewati`), controller `export()` (`text/csv` + `Content-Disposition: attachment`, `404` bila run tak dikenal), route `GET /auto-schedule/{run}/export` (grup `role:admin`), tombol "Unduh CSV" pada halaman tinjauan.
  - Test: `AutoScheduleServiceTest` +3 (unit ekspor), `AutoScheduleTest` +3 (403 dosen, CSV + baris dilewati, 404) → **`php artisan test` 101 test / 455 assertions, semua lulus**.
- [x] **Pesan kegagalan lebih ramah** — setiap MK gagal menyimpan alasan dua baris (masalah + saran tindakan) pada `alasan_gagal`; halaman tinjauan menampilkan saran dengan label "Saran:", CSV memakai pemisah ` | Saran: `. Pesan teknis ("slot bebas konflik", "hard constraint") diganti bahasa sehari-hari.
  - Test: `AutoScheduleTest` +1 (tampilan alasan gagal + saran) → **`php artisan test` 102 test / 460 assertions, semua lulus**.
- [x] **Pilihan tingkat MK (semester 1–8)** — halaman index menampilkan kotak centang "Tingkat MK yang disusun" sesuai paritas periode terpilih (Ganjil 1/3/5/7, Genap 2/4/6/8); admin dapat mempersempit ke satu/beberapa tingkat. `RunAutoScheduleRequest` memvalidasi `semester_numbers[]` (1–8); `run()`/`getReadiness()` menerima parameter opsional; angka di luar paritas diabaikan, fallback ke seluruh paritas. Pemilihan disimpan di `summary['selected_numbers']`.
  - Test: `AutoScheduleServiceTest` +5 (tingkat satu/beberapa/di luar paritas/fallback + readiness), `AutoScheduleTest` +3 (run hanya tingkat terpilih, validasi tingkat 9, pilihan tingkat tampil) → **`php artisan test` 110 test / 482 assertions, semua lulus**.

### Tahap 4 — Paket temuan rendah (SELESAI 21 Okt 2026)

- [x] **R5 — Filter jadwal mahasiswa** (`ScheduleController::index()`): pencocokan keliru `course->semester_number == student->semester` diganti **paritas semester** — `schedule->semester->number` (Ganjil/Genap) dibanding `student->semester`, tetap dibatasi `study_program_id`. Keputusan: varian (i). Test: `tests/Feature/Academic/StudentScheduleFilterTest.php` (3 test: ganjil/genap, lintas prodi, Draft tersembunyi).
- [x] **R4 — N+1 skoring** (`calculateDetailScore`): pakai instance `course`/`room` yang sudah dimuat bila tersedia; fallback query untuk pemanggil lama (rekomendasi Top-3). Terverifikasi smoke test MySQL hasil identik & jauh lebih cepat.
- [x] **R2 — parameter `$semesterId`**: dipertahankan (kompatibilitas signature publik) dan didokumentasikan sebagai penanda semester aktif yang tidak mengubah hasil saat ini.
- [ ] **V4** — uji manual end-to-end HTTP (login → bentrok → rekomendasi → publish, termasuk alur penyusunan otomatis) — masih tertunda; perlu sesi browser. **Skrip langkah-langkah SIAP:** [03-uji-manual-e2e.md](03-uji-manual-e2e.md) (13 skenario + checklist); eksekusi browser menunggu Anda.
- [x] **D — `git init` + commit baseline (SELESAI 21 Okt 2026):** repo git dibuat cabang `main`, identitas **lokal repo** (`Smart Academic <dev@smartacademic.local>`), `.gitignore` standar Laravel (`.env`, `vendor`, `node_modules`, `public/build` ter-ignore), commit pertama `afcdb62` — 367 file / 58.186 baris, **tanpa** file rahasia (`.env`/`.key`/`auth.json`/`.pem` tidak ter-stage). Tidak ada remote/push.

---

## 4. Ringkasan Dampak terhadap Penelitian/Skripsi

| Temuan | Dampak terhadap Klaim Penelitian |
|---|---|
| **K1** | ⚠️ **Paling serius** — kriteria dengan bobot terbesar (35%) tidak memakai data nyata; angka skor & evaluasi performa algoritma dalam skripsi bisa dipersoalkan penguji |
| **S1** | False positive konflik pada jadwal berdempetan memengaruhi akurasi deteksi (inti fitur penelitian) |
| **T5** | Tidak ada bukti pengujian otomatis algoritma — lemah dari sisi metodologi |
| **T1, T2** | Konsistensi data hasil pipeline rekomendasi — memengaruhi tampilan & metrik pendukung |
| **T3, T4, S3, S4** | Keamanan & kesiapan demo — bukan inti teori tetapi sering ditanyakan |
| Sisanya | Kualitas kode & kelengkapan — berdampak pada penilaian ketelitian |

---

## 5. Referensi

- `app/Services/Academic/GreedySchedulingService.php` — inti algoritma
- `app/Http/Controllers/Academic/ScheduleController.php` — pipeline jadwal
- `routes/web.php` — peta route & middleware
- `database/seeders/AdminSeeder.php` — seeding user
- Hasil audit: `php artisan test` → 23/25 lulus; `migrate:status` → MySQL connection refused
