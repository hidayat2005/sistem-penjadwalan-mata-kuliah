# 01 — Daftar Temuan Lengkap (Audit)

Seluruh temuan di bawah **terverifikasi langsung dari kode** pada 20 Oktober 2026. Label kepastian:

- **TERBUKTI** — diverifikasi lewat pembacaan kode dan/atau eksekusi (test, container, artisan).
- **POTENSI** — logika kode menunjukkan masalah, tetapi dampak runtime penuh perlu pengujian manual.
- **BELUM DIVERIFIKASI** — terhambat environment (DB mati, bukan git repo).

---

## 🔴 KRITIS

### K1 — `estimateStudentCount()` salah query (kriteria bobot 35% tidak pakai data aktual)

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `app/Services/Academic/GreedySchedulingService.php:541-549` |
| **Kode bermasalah** | `$count = Schedule::find($data['course_id'] ?? 0)?->students()->count() ?? 0;` |
| **Penjelasan** | Mencari model **Schedule** menggunakan **ID mata kuliah** (`course_id`). Query ini hampir selalu menghasilkan `null` → sistem jatuh ke **default 30 mahasiswa**. Lebih berbahaya: bila kebetulan ada baris `schedules` dengan `id` = `course_id` yang dimaksud, yang terbaca adalah jumlah mahasiswa jadwal **yang salah**. |
| **Dampak fungsional** | Kriteria **Kapasitas Ruangan (bobot 35% — terbesar)** dihitung dari asumsi statis 30, bukan data riil. Seluruh skor rekomendasi menjadi kurang representatif. |
| **Dampak penelitian** | **Kredibilitas hasil evaluasi algoritma** — klaim performa/akurasi rekomendasi dalam skripsi dapat dipersoalkan karena input kriteria utama tidak valid. |
| **Rencana perbaikan** | Hitung lewat jalur benar, mis. `Course::find($data['course_id'])?->schedules()->latest()->first()?->students()->count()`, atau fallback jumlah mahasiswa program studi + semester, baru fallback 30. Sertai unit test regresi. |

---

## 🟠 TINGGI

### T1 — Update yang menyelesaikan konflik tidak membersihkan record konflik/rekomendasi lama

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `app/Http/Controllers/Academic/ScheduleController.php:146-171` |
| **Penjelasan** | Pembersihan `KonflikJadwal` (status `Terdeteksi`) dan `RekomendasiJadwal` (status `Menunggu`) hanya dilakukan di **dalam blok `if (!empty($conflicts))`** (baris 156-157). Bila update berikutnya ternyata **tanpa konflik** (baris 166-171), jadwal di-set `Final` tetapi record konflik lama tetap `Terdeteksi` dan rekomendasi tetap `Menunggu`. |
| **Dampak** | Jadwal "bersih" tetap menampilkan badge konflik aktif; halaman konflik menampilkan data basi; `countActiveConflicts()` dan metrik dashboard/laporan menjadi tidak akurat; jadwal tetap bisa dipublikasi (R3 memperpanjang). |
| **Rencana perbaikan** | Jalankan pembersihan di **kedua cabang** update (atau taruh di helper bersama sebelum percabangan). Sertai feature test: update bercabang-konflik → kondisi bersih → pastikan tidak ada konflik `Terdeteksi` / rekomendasi `Menunggu` tersisa. |

### T2 — `applyRecommendation()` tidak memverifikasi kepemilikan rekomendasi

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `ScheduleController.php:215-231`; `GreedySchedulingService.php:245-258` |
| **Penjelasan** | Validasi hanya `exists:rekomendasi_jadwal,id`. `applyRecommendation()` lalu `findOrFail` tanpa syarat `schedule_id = $scheduleId`. ID rekomendasi milik **jadwal lain** bisa dipakai untuk mengubah jadwal mana pun — lengkap dengan slot (ruang/hari/jam) milik jadwal lain. |
| **Dampak** | Pelanggaran integritas data & histori; memungkinkan "tabrakan" slot antar jadwal lewat request manual. |
| **Rencana perbaikan** | Resolve rekomendasi dengan `where('schedule_id', $scheduleId)`; tolak bila tidak cocok (404/422). Test: kirim rekomendasi_id milik jadwal lain → ditolak. |

### T3 — Route penjadwalan (dan master data) hanya dilindungi `auth`, tanpa role/permission

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `routes/web.php:27-43` (resource master + `schedules` + route greedy: conflict/apply/publish) |
| **Penjelasan** | Hanya `/reports` dan `/settings` yang memakai `role:admin` (baris 57-68). Route `store/update/destroy/publish/apply-recommendation` serta seluruh resource master data **hanya `auth`**. Middleware `permission` terdaftar di `bootstrap/app.php:16-17` tetapi **tidak dipakai di route mana pun**; ±53 permission dari seeder tidak dieksekusi di level HTTP. Filter visibilitas di `ScheduleController::index()` (baris 37-52) bersifat **tampilan saja**. |
| **Dampak** | Dosen/mahasiswa dapat mengubah/menghapus/jadi mempublikasikan jadwal lewat POST/DELETE langsung ke URL. RBAC tidak konsisten — sorotan umum penguji skripsi. |
| **Rencana perbaikan** | Tambahkan `role:admin` (atau `permission:schedule.*` sesuai keputusan G5) pada route tulisan penjadwalan & master data. Pertahankan filter visibilitas di `index()`. |

### T4 — User seeder tidak punya `email_verified_at` — dashboard terkunci middleware `verified`

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `database/seeders/AdminSeeder.php:16-46` (tanpa `email_verified_at`); `routes/web.php:12-14` (`/dashboard` → `['auth','verified']`); `DataSeeder` juga tidak mengisinya (grep: nihil) |
| **Penjelasan** | Setelah login, `verified` middleware melempar ke halaman verifikasi. `MAIL_MAILER=log`, jadi tautan verifikasi hanya ada di `storage/logs/laravel.log`. |
| **Dampak** | **Demo/pengujian manual terhambat** — admin baru tidak bisa membuka dashboard sampai verifikasi manual. |
| **Rencana perbaikan** | Set `'email_verified_at' => now()` pada user di `AdminSeeder` & `DataSeeder`. |

### T5 — Nol test untuk algoritma Greedy & alur jadwal

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI (struktur `tests/` kosong; `php artisan test` hanya menjalankan 25 test auth/profil/smoke) |
| **Lokasi** | `tests/Feature/Academic/`, `tests/Unit/Services/` — direktori ada, file test kosong |
| **Dampak** | Klaim performal algoritma dalam skripsi **tidak didukung bukti pengujian otomatis**; regresi tak terdeteksi saat perbaikan. |
| **Rencana perbaikan** | Tulis unit test Greedy + feature test pipeline (daftar lengkap di `02-rencana-perbaikan-dan-pengujian.md` bagian F). |

---

## 🟡 SEDANG

### S1 — Predikat tumpang tindih inklusif: jadwal berdempetan dianggap konflik

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI (logika kode); keputusan kebijakan menunggu konfirmasi G3 |
| **Lokasi** | `GreedySchedulingService.php:288-294, 308-314, 328-334, 348-354`; `EloquentScheduleRepository.php:56-63` (5 tempat, pola sama) |
| **Penjelasan** | `whereBetween('start_time', [start,end])` **inklusif** — jadwal lama yang mulai tepat di `end_time` baru (mis. `…–10:00` vs `10:00–…`) dianggap tumpang tindih. |
| **Dampak** | **False positive konflik** pada pemakaian nyata; admin menerima rekomendasi tidak perlu; memengaruhi akurasi evaluasi deteksi (inti penelitian). |
| **Rencana perbaikan** | Ubah ke predikat ketat: `start_a < end_b AND end_a > start_b` di seluruh 5 lokasi. Tunggu jawaban G3 sebelum dieksekusi. |

### S2 — Route `notifications.destroy` terdaftar tanpa metode controller

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `routes/web.php:49` (`->only(['index','destroy'])`); `NotificationController.php` hanya punya `index`, `markAsRead`, `markAllAsRead` |
| **Dampak** | `DELETE /notifications/{id}` → **500** (`BadMethodCallException`). Tidak ada view yang memakai route ini (grep: nihil) — rusak tetapi tak terlihat dari UI. |
| **Rencana perbaikan** | Hapus `destroy` dari `only()`, **atau** tambahkan metode `destroy` ter-scope user. |

### S3 — `markAsRead` tidak membatasi kepemilikan notifikasi (IDOR ringan)

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `EloquentNotificationRepository.php:33-41`; `NotificationController.php:23-31` |
| **Penjelasan** | `markAsRead($id)` meng-update notifikasi apa pun tanpa cek `user_id = auth()->id()`. |
| **Dampak** | User mana pun bisa menandai notifikasi user lain sudah dibaca dengan menebak ID. |
| **Rencana perbaikan** | Scope query ke `where('user_id', auth()->id())`. |

### S4 — Registrasi tidak memberi role apa pun

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `app/Http/Controllers/Auth/RegisteredUserController.php:39-49` (tanpa `assignRole`) |
| **Dampak** | User baru lolos `auth` tetapi tanpa role → menu kosong, `getRoleNames()->first()` null, tidak bisa memakai fitur bertebaran role. |
| **Rencana perbaikan** | Sesuai keputusan G4: nonaktifkan registrasi publik, **atau** beri role default (`mahasiswa`). |

### S5 — (Penyebab teknis T1) Cleanup hanya di cabang bercabang-konflik

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `ScheduleController.php:156-157` (ada) vs `166-171` (tidak ada) |
| **Catatan** | Dipisahkan dari T1 agar referensi lintas dokumen jelas; perbaikan digabung dengan T1. |

### S6 — Typo enum DB: `histori_jadwal.aksi` = `'RekomEnditsi'`

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI |
| **Lokasi** | `database/migrations/2026_10_06_000003_create_histori_jadwal_table.php:20` |
| **Penjelasan** | Nilai enum `'RekomEnditsi'` (kemungkinan maksud `Rekomendasi`). Kode **tidak pernah menulis** nilai ini (aksi yang dipakai: `Dibuat/Diubah/Dihapus/Dipublikasi` — semua valid) → tidak error runtime. |
| **Dampak** | Skema kotor permanen; merepotkan bila nanti ingin mencatat aksi rekomendasi eksplisit. |
| **Rencana perbaikan** | Migrasi perbaikan enum (SQLite/MySQL menuntut pendekatan berbeda untuk ubah enum — bahas saat eksekusi). |

### S7 — Bias skor: beban dosen lintas semester + deteksi praktikum terlalu longgar

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI (sebagai perilaku kode); dampak kuantitatif POTENSI |
| **Lokasi** | `GreedySchedulingService.php:490-491` (`Schedule::where('lecturer_id')` tanpa filter semester); `523-525` (`str_contains($courseCode, 'p')`) |
| **Dampak** | Kriteria Beban Dosen (20%) menghitung semua semester; kode MK apa pun mengandung huruf "p" dianggap praktikum (kriteria Tipe Ruangan 15%). Memengaruhi validitas skor. |
| **Rencana perbaikan** | (Opsional, diskusikan) filter semester pada hitungan beban; deteksi praktikum berbasis kata kunci nama MK / field eksplisit. |

### S8 — Test suite tidak hijau (2 kegagalan = ekspektasi usang)

| Item | Detail |
|---|---|
| **Kepastian** | TERBUKTI (dijalankan: 25 test, 23 lulus, 2 gagal) |
| **Detail kegagalan** | (1) `Tests\Feature\ExampleTest` — GET `/` expected 200, dapat **302** (route `/` memang redirect ke login — by design). (2) `Tests\Feature\ProfileTest::test_user_can_delete_their_account` — assert user `null`, tetapi `User` memakai **SoftDeletes** (`deleted_at` terisi, baris tetap ada). |
| **Dampak** | Tidak bisa klaim "suite hijau" sebagai bukti kualitas. |
| **Rencana perbaikan** | ExampleTest: expect redirect ke login. ProfileTest: pakai `assertSoftDeleted`. |

---

## 🟢 RENDAH

| ID | Temuan | Lokasi | Dampak / Catatan |
|---|---|---|---|
| **R1** | `User::role()` — `belongsTo(Role::class)` merujuk `App\Models\Role` yang **tidak ada** (role nyata via Spatie `HasRoles`). Grep: **tidak dipanggil di mana pun** — bug laten. | `app/Models/User.php:49-52` | Akan `Class not found` bila suatu saat dipakai. Hapus relasi. **SELESAI 21 Okt 2026** (relasi & import dihapus). |
| **R2** | Parameter `$semesterId` diterima `generateCandidates()` + 3 strategi tetapi **tidak pernah dipakai**. | `GreedySchedulingService.php:116-130, 369, 396, 427` | Menyesatkan secara API; tidak memengaruhi hasil (ruangan bersifat global). **KEPUTUSAN:** parameter dipertahankan demi kompatibilitas signature publik & pemanggil existing; langsung didokumentasikan sebagai penanda semester aktif yang saat ini tidak mengubah hasil (dicatat di `05-algoritma-greedy.md`). |
| **R3** | `publish()` hanya cek `publikasi_status === 'Draft'` → 403; **tidak cek** sisa konflik `Terdeteksi` (memperpanjang dampak T1). | `ScheduleController.php:236-245` | Jadwal Final dengan konflik basi tetap bisa dipublikasi. **SELESAI 20 Okt 2026** (lihat paket S2/S3/R1/R3). |
| **R4** | Skoring per kandidat melakukan `Course::find`, `Room::find`, `Lecturer::find`, `Schedule::count` — pola N+1. | `GreedySchedulingService.php:463-508` | Performa; tidak signifikan pada skala skripsi. **SELESAI 21 Okt 2026** (pakai instance dari memori bila tersedia; smoke test MySQL 24.861 ms → 1.491 ms, hasil identik). |
| **R5** | Filter mahasiswa di `index()` mencocokkan `course->semester_number == student->semester` (nomor mata kuliah), bukan semester jadwal. | `ScheduleController.php:45-49` | Perilaku tampilan — pastikan sesuai maksud desain. **SELESAI 21 Okt 2026:** filter memakai **paritas** (`schedule->semester->number` Ganjil/Genap vs `student->semester`), tetap dibatasi program studi; test `StudentScheduleFilterTest` (3 test). |
| **R6** | Dokumentasi `docs/16-*` (bagian 7.5 algoritma) menjelaskan estimasi mahasiswa tanpa menyebut bug K1. | `docs/16-teknologi-dan-rincian-sistem/05-algoritma-greedy.md` | Revisi setelah K1 diperbaiki. **SELESAI 20 Okt 2026.** |

---

## ⚪ BELUM DAPAT DIVERIFIKASI

| ID | Item | Alasan / Cara Mengonfirmasi |
|---|---|---|
| **V1** | Isi & status migrasi MySQL `smart_academic` | `php artisan migrate:status` gagal: connection refused (MySQL mati). Nyalakan Laragon MySQL lalu ulangi. |
| **V2** | Apakah seeding pernah dijalankan di MySQL itu | Bergantung V1; cek `SELECT COUNT(*) FROM users;` atau login admin. |
| **V3** | Riwayat perubahan kode | Folder bukan git repo — tidak ada riwayat untuk diperiksa. **SELESAI 21 Okt 2026:** `git init` + commit baseline `afcdb62` (cabang `main`). |
| **V4** | Alur end-to-end HTTP (login → jadwal bentrok → rekomendasi → publish) | Butuh DB aktif; sengaja tidak dijalankan agar audit tanpa perubahan. Rencanakan sebagai pengujian manual pasca Tahap 0. |
