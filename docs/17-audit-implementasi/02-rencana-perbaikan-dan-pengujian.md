# 02 — Rencana Perbaikan, Pengujian, dan Konfirmasi

Dokumen ini menjabarkan **E** (urutan perbaikan berdasarkan dependensi), **F** (daftar pengujian yang perlu dibuat/dijalankan), dan **G** (informasi yang masih perlu dikonfirmasi) sebagai tindak lanjut hasil audit (`01-daftar-temuan.md`).

**Prinsip kerja:** satu temuan → satu perubahan kecil → satu/uji beberapa test → berhenti untuk review → lanjut. Jangan menggabungkan perbaikan besar.

---

## E. Urutan Perbaikan Berdasarkan Dependensi

| # | ID Temuan | Perubahan yang Dibuat | File yang Disentuh | Test Wajib Lulus Sebelum Lanjut | Alasan Urutan |
|---|---|---|---|---|---|
| **0** | V1, V2, V4 | *(Environment — oleh Anda)* Nyalakan MySQL, `migrate:status`, `db:seed`, pastikan login admin bisa masuk dashboard | `.env` (bila perlu), Laragon | `php artisan migrate:status` menunjukkan semua `Ran` | Prasyarat semua pengujian manual |
| **1** | **K1** | Perbaiki `estimateStudentCount()`: cari jumlah mahasiswa lewat jalur benar (Course → jadwal terkait → relasi `students`, atau prodi+semester), fallback 30 | `app/Services/Academic/GreedySchedulingService.php` | Unit test baru: skor kapasitas memakai jumlah mahasiswa nyata; seluruh test lama tetap lulus | Kriteria 35% harus valid dulu — semua pengukuran algoritma bergantung padanya |
| **2** | **T4** | Set `'email_verified_at' => now()` untuk user di seeder | `database/seeders/AdminSeeder.php`, `database/seeders/DataSeeder.php` | Test/verifikasi manual: login admin → dashboard terbuka | Membuka jalur demo & pengujian manual seluruh modul |
| **3** | **T1 + S5** | Jalankan pembersihan `KonflikJadwal(Terdeteksi)` + `RekomendasiJadwal(Menunggu)` juga saat update **berakhir tanpa konflik** (taruh sebelum percabangan) | `app/Http/Controllers/Academic/ScheduleController.php` | Feature test: update bercabang-konflik → kondisi bersih → 0 konflik aktif, 0 rekomendasi menunggu, status Final | Konsistensi state pipeline sebelum mengukur metrik |
| **4** | **T2** | Saat resolve `rekomendasi_id`, tambahkan `where('schedule_id', $scheduleId)`; tolak bila tidak cocok | `ScheduleController.php` dan/atau `GreedySchedulingService.php` | Test: apply rekomendasi milik jadwal lain → ditolak (404/422) | Integritas pipeline rekomendasi |
| **5** | **S1** | **Setelah jawaban G3** ubah predikat overlap ke strict (`start_a < end_b AND end_a > start_b`) di 5 lokasi | `GreedySchedulingService.php` (4 pemeriksa), `EloquentScheduleRepository.php` (1) | Test khusus: jadwal berdempetan **bukan** konflik; tumpang tindih parsial & penelusuran penuh **konflik** | Keputusan kebijakan akademik — memengaruhi seluruh hasil deteksi; butuh test regresi kuat |
| **6** | **T3** | Tambah `role:admin` (atau `permission:*` sesuai G5) pada route penjadwalan tulisan + master data | `routes/web.php` | Feature test: dosen/mahasiswa → 403 pada store/update/destroy/publish | Keamanan — setelah pipeline fungsional stabil |
| **7** | **S2, S3, S4, S6, R1, R3** | Paket cleanup: (a) hapus/tambah `notifications.destroy`; (b) scope `markAsRead` ke user; (c) role default saat registrasi atau tutup route; (d) migrasi perbaikan enum histori; (e) hapus `User::role()` rusak; (f) opsional: publish cek konflik aktif | `routes/web.php`, `NotificationController.php`, `EloquentNotificationRepository.php`, `RegisteredUserController.php`, migrasi baru, `User.php`, `ScheduleController.php` | Test terkait masing-masing; suite tetap hijau | Tidak saling bergantung; satu batch kecil |
| **8** | **S8** | Perbaiki 2 test usang: ExampleTest expect redirect; ProfileTest pakai `assertSoftDeleted` | `tests/Feature/ExampleTest.php`, `tests/Feature/ProfileTest.php` | `php artisan test` → **25/25 hijau** | Mengembalikan sinyal kualitas "suite hijau" |
| **9** | **T5** | Tulis unit test Greedy + feature test pipeline (daftar di bagian F bawah) | `tests/Unit/Services/`, `tests/Feature/Academic/` | Semua test baru lulus | Bukti metodologi untuk skripsi |
| **10** | **R6, R2, R4, R5, S7** | Revisi dokumentasi `docs/16-*` sesuai kode final; opsional: rapikan parameter `semesterId`, cache query skoring, dsb. | `docs/16-*`, opsional `GreedySchedulingService.php` | Dokumen = kode aktual | Terakhir agar dokumentasi final |

> **Checkpoint review:** setelah langkah 1, 3, 5, dan 9 — berhenti dan minta review sebelum lanjut. Empat titik itu mengubah perilaku inti algoritma/pipeline.

---

## F. Daftar Pengujian yang Perlu Dilakukan

### F.1 Unit Test — `tests/Unit/Services/GreedySchedulingServiceTest.php` (baru)

| No | Test | Melacak Temuan |
|---|---|---|
| 1 | Estimasi mahasiswa memakai jumlah riil (bukan selalu 30) saat data tersedia; fallback 30 saat kosong | **K1** |
| 2 | Predikat overlap: `08:00–10:00` vs `10:00–12:00` **bukan** konflik; `08:00–10:00` vs `09:00–11:00` **konflik**; `07:00–20:00` vs `08:00–10:00` **konflik** (containment) | **S1** |
| 3 | `detectConflicts` mengembalikan `['Ruangan']`, `['Dosen']`, keduanya, atau `[]` sesuai skenario | alur inti |
| 4 | `generateCandidates`: semua kandidat lolos `isSlotFree`+`isLecturerFree`; slot selesai > 18:00 tidak muncul; jam asal tidak ada di strategi B; strategi A/B/C menghasilkan bentuk data benar | alur inti |
| 5 | `evaluateCandidates`: total skor 0–100; urutan menurun; tepat ≤3 hasil; tanpa duplikat kunci `ruang-hari-jam`; `detail_skor` punya 5 kunci berbobot | alur inti |
| 6 | `applyRecommendation` menolak rekomendasi milik jadwal lain | **T2** |
| 7 | `applyRecommendation` sukses: jadwal berpindah slot, konflik `Diselesaikan`, rekomendasi lain `Ditolak` | alur inti |

### F.2 Feature Test — `tests/Feature/Academic/` (baru)

| No | Test | Melacak Temuan |
|---|---|---|
| 8 | `POST /schedules` tanpa konflik → `publikasi_status = 'Final'`, histori versi 1 | alur inti |
| 9 | `POST /schedules` dengan bentrok → `Draft` + ≥1 `konflik_jadwal` + tepat 3 `rekomendasi_jadwal` `Menunggu` + redirect ke `schedules.conflict` | alur inti |
| 10 | `PATCH /schedules/{id}` dari kondisi bercabang-konflik ke kondisi bersih → **0** konflik `Terdeteksi`, **0** rekomendasi `Menunggu`, status `Final` | **T1/S5** |
| 11 | `POST .../apply-recommendation` valid → jadwal sesuai slot, konflik `Diselesaikan`, histori bertambah | alur inti |
| 12 | `POST .../publish`: `Draft` → 403; `Final` → `Dipublikasi` + `published_by`/`published_at` terisi | alur inti |
| 13 | Otorisasi: user `dosen`/`mahasiswa` menerima **403** pada `store`/`update`/`destroy`/`publish` (setelah perbaikan T3) | **T3** |
| 14 | Seeder: user admin punya `email_verified_at` + role `admin` | **T4** |

### F.3 Perbaikan Test yang Sudah Ada

| No | Test | Perbaikan | Melacak Temuan |
|---|---|---|---|
| 15 | `Tests\Feature\ExampleTest` | Ekspektasi: redirect 302 ke `login` (bukan 200) | **S8** |
| 16 | `Tests\Feature\ProfileTest::test_user_can_delete_their_account` | Ganti assert null → `assertSoftDeleted('users', [...])` | **S8** |

### F.4 Pengujian Manual End-to-End (setelah Tahap 0 + langkah 1–4)

> **Versi terlengkap & terbaru:** [03-uji-manual-e2e.md](03-uji-manual-e2e.md) — 13 skenario
> (termasuk penyusunan jadwal otomatis, filter per peran R5, otorisasi, registrasi ditutup) + checklist hasil.

1. Login `admin@smartacademic.id` / `password` → dashboard terbuka tanpa halangan verifikasi.
2. Buat jadwal yang **sengaja bentrok** ruangan dengan jadwal seeder → halaman konflik muncul, 3 rekomendasi berskor.
3. Periksa **skor kapasitas** rekomendasi memakai jumlah mahasiswa masuk akal (bukan selalu berbasis 30 bila data ada) — verifikasi visual K1.
4. Pilih rekomendasi #1 → jadwal berpindah, konflik `Diselesaikan`, histori versi bertambah.
5. Edit jadwal menjadi slot bersih → pastikan **badge konflik hilang** (verifikasi T1).
6. Publish → login dosen & mahasiswa → jadwal tampil sesuai filter peran.
7. Coba `DELETE /notifications/1` → pastikan perilaku sesuai keputusan S2 (dihapus route-nya atau berfungsi).

---

## G. Informasi yang Perlu Dikonfirmasi (oleh Anda)

| No | Pertanyaan | Dampak ke Keputusan |
|---|---|---|
| **G1** | MySQL Laragon sengaja mati, atau DB `smart_academic` belum pernah dibuat? Jalankan `php artisan migrate:status` setelah nyala dan catat hasilnya. | Menentukan apakah langkah 0 cukup "nyalakan" atau perlu `migrate`+`seed` ulang |
| **G2** | Database resmi: **MySQL** (sesuai `.env` saat ini) atau **SQLite** (`database/database.sqlite` ada, 98 KB, tapi tidak dipakai)? | Menentukan `.env` & instruksi demo |
| **G3** | Jadwal berdempetan (`…–10:00` lalu `10:00–…`, ruangan/dosen sama): **sah** atau **konflik**? | Menentukan perbaikan S1 dieksekusi atau tidak |
| **G4** | Registrasi publik dipertahankan (perlu role default `mahasiswa`) atau route register ditutup? | Menentukan bentuk perbaikan S4 |
| **G5** | ±53 permission seeder dipakai penuh (middleware `permission:*`) atau cukup 3 role + `role:admin`? | Menentukan bentuk perbaikan T3 |
| **G6** | Apakah penguji menuntut pengujian otomatis algoritma sebagai bukti? | Menentukan bobot prioritas langkah 9 (T5) |
| **G7** | Bolehkah migrasi perbaikan untuk enum `histori_jadwal` (S6), atau skema dianggap frozen? | Menentukan apakah S6 dikerjakan atau dicatat sebagai keterbatasan |

---

## Ringkasan: Mulai Dari Mana?

```
ANDA  : Jawab G1–G3 (5–10 menit) + siapkan environment (langkah 0)
  ↓
SAYA  : Langkah 1 — perbaiki K1 + unit test   → STOP, review Anda
  ↓
SAYA  : Langkah 2 — T4 seeder verifikasi      → verifikasi manual login
  ↓
SAYA  : Langkah 3 — T1 cleanup konflik stale  → STOP, review Anda
  ↓
...lanjut sesuai tabel E, satu per satu...
```

Setiap langkah menghasilkan **diff kecil yang bisa diuji dan dibatalkan independen**. Bila di tengah jalan muncul temuan baru, catat dulu di `01-daftar-temuan.md` — jangan langsung dikodekan.
