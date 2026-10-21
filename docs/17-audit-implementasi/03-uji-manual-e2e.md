# 03 — Skenario Uji Manual End-to-End (V4)

Dokumen ini adalah **panduan langkah demi langkah** untuk memverifikasi alur aplikasi secara
nyata di browser (temuan **V4**). Uji ini **tidak mengubah kode** — hanya membaca/menjalankan
aplikasi. Gunakan data seeder yang sudah ada; **jangan** hapus/timpa data nyata.

> Catatan lingkungan saat dokumen dibuat: `.env` menunjuk MySQL `smart_academic`
> (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`), seluruh migrasi berstatus **Ran** (28 file),
> termasuk `2026_10_21_000001_create_auto_schedule_tables` dan `2026_10_20_000001_fix_aksi_enum_on_histori_jadwal_table`.

---

## 0. Persiapan

| Item | Nilai |
|---|---|
| Base URL | `http://smart-academic.test` (sesuai `APP_URL`) — atau `http://127.0.0.1:8000` bila memakai `php artisan serve` |
| DB | MySQL `smart_academic` (`DB_CONNECTION=mysql`) |
| Mail | `MAIL_MAILER=log` (tautan email hanya muncul di `storage/logs/laravel.log`) |

Aktifkan Laragon (Apache/Nginx + MySQL). Bila perlu jalankan `php artisan serve` dari
`D:\laragon\www\smart-academic`.

### Akun uji (semua password: `password`)

| Peran | Email |
|---|---|
| Admin | `admin@smartacademic.id` |
| Dosen | `andi.wijaya@smartacademic.id` |
| Mahasiswa (semester 5, Teknik Informatika) | `ahmad.rizky@smartacademic.id` |

### Data referensi (dari seeder)

- Semester aktif: **Ganjil 2026/2027** (`number=1`), 16 MK aktif, 8 dosen, 12 ruangan (11 layak —
  `GDC-101` Maintenance), 21 jadwal contoh, 10 mahasiswa.
- Contoh MK bentrok untuk uji: jadwal `IF101` (Algoritma & Pemrograman) Senin 08:00–10:00 dan
  `IF102` (Basis Data) Senin 10:00–12:00.

---

## 1. Login & Dashboard (T4, middleware `verified`)

1. Buka `/login`, masuk sebagai **admin**.
2. **Harapan:** dashboard terbuka (tidak diarahkan ke halaman verifikasi email — semua akun seeder
   sudah `email_verified_at` terisi).
3. Ulangi login untuk **dosen** dan **mahasiswa** — keduanya juga mencapai dashboard.

---

## 2. Otorisasi `role:admin` (T3)

Dengan login sebagai **dosen** (atau mahasiswa):

1. Buka `/schedules/create` → **Harapan:** 403.
2. Buka `/faculties` (master data) → **Harapan:** 403.
3. Buka `/auto-schedule` → **Harapan:** 403.
4. Buka `/schedules` (index) → **Harapan:** 200, hanya jadwal `Dipublikasi` yang tampil.

Dengan login sebagai **admin**, `/schedules/create`, `/faculties`, `/auto-schedule` → **Harapan:** 200.

---

## 3. Pipeline konflik → rekomendasi → terapkan (inti Greedy)

Login sebagai **admin**.

1. Buka `/schedules/create`.
2. Isi jadwal yang **sengaja bentrok**: pilih MK `SI101` (Pengantar Sistem Informasi), dosen
   `Dr. Andi Wijaya`, ruangan sama seperti `IF101` pada hari sama & jam yang tumpang tindih
   (mis. Senin 08:00–10:00) — atau cukup pilih slot yang sudah dipakai. Simpan.
3. **Harapan:** jadwal tersimpan berstatus **`Draft`**, halaman **konflik** muncul, dan tampil
   **tepat 3 rekomendasi** berperingkat (skor 0–100, bar, alasan, detail 5 kriteria).
4. Periksa **skor kapasitas** rekomendasi — harus berbasis estimasi mahasiswa nyata (K1), bukan
   selalu 30 bila data tersedia.
5. Terapkan rekomendasi **peringkat 1** (klik "Terapkan").
6. **Harapan:** jadwal berpindah ke slot rekomendasi, berstatus **`Final`**, konflik menjadi
   `Diselesaikan`, rekomendasi lain `Ditolak`, dan **histori versi 2** tercatat di halaman detail.
7. Buka detail jadwal → cek timeline histori.

---

## 4. Pembersihan konflik basi (T1/S5)

1. Dari jadwal pada langkah 3, klik **Edit**.
2. Ubah slot menjadi **bersih** (tidak bentrok), simpan.
3. **Harapan:** jadwal berstatus `Final`, **badge konflik hilang** dari daftar, tidak ada
   `konflik_jadwal` `Terdeteksi` / `rekomendasi_jadwal` `Menunggu` yang tersisa.

---

## 5. Publikasi (R3)

1. Buka detail jadwal `Final` tanpa konflik → klik **Publikasikan**.
2. **Harapan:** status menjadi **`Dipublikasi`**, `published_by` & `published_at` terisi.
3. **Harapan negatif:** jadwal `Draft` atau jadwal yang masih punya konflik `Terdeteksi` →
   publikasi ditolak **403**.

---

## 6. Filter per peran (R5)

Login sebagai **dosen** (`andi.wijaya@smartacademic.id`) → `/schedules`:

- **Harapan:** hanya jadwal mengajar miliknya yang berstatus `Dipublikasi`.

Login sebagai **mahasiswa** (`ahmad.rizky@smartacademic.id`, semester 5, Teknik Informatika) → `/schedules`:

- **Harapan:** hanya jadwal `Dipublikasi` pada program studi **Teknik Informatika** dengan
  **paritas semester ganjil** (semester 1,3,5,7) yang tampil — termasuk IF101/IF301 dsb.
- Jadwal semester **genap** atau prodi lain **tidak** tampil.

---

## 7. Penyusunan Jadwal Otomatis (fitur tambahan)

Login sebagai **admin** → menu **Penyusunan Otomatis** (`/auto-schedule`).

1. Pilih semester **Ganjil 2026/2027**. Periksa **kartu kesiapan**:
   - Jumlah MK sasaran (paritas ganjil 1,3,5,7), MK sudah/belum berjadwal, MK tanpa dosen,
     ruangan layak (11), jumlah Draft/Final/Dipublikasi.
2. Jalankan mode **tanpa ganti** (default).
   - **Harapan:** seluruh MK yang sudah punya jadwal **dilewati (terkunci)**; MK belum berjadwal
     ditempatkan. Hasil berupa **Preview** — jumlah `schedules` **tidak berubah**.
3. Jalankan mode **ganti Draft** (centang opsi ganti).
   - **Harapan:** jadwal `Draft` pada semester ini akan diganti; `Final`/`Dipublikasi` terkunci.
     Hasil **Preview**; belum menyentuh `schedules`.
4. Buka halaman hasil (`/auto-schedule/{run}`):
   - **Harapan:** ringkasan (terjadwal / gagal / diganti, durasi ms), tabel usulan **per hari**,
     daftar MK **gagal** + alasan, daftar MK **dilewati**, tombol **Setujui & Simpan** dan
     **Batalkan** (hanya untuk status `Preview`).
5. Klik **Setujui & Simpan**.
   - **Harapan:** jadwal baru dibuat berstatus **`Final`** (`notes` = "Disusun otomatis (run #id)"),
     jadwal `Draft` pengganti di-soft-delete, histori versi 1 tercatat, run menjadi **`Saved`**,
     halaman berpindah/beri umpan balik sukses.
6. Jalankan lagi dan klik **Batalkan** pada preview lain → **Harapan:** run menjadi `Discarded`,
   jadwal resmi **tidak** berubah.
7. Coba **Setujui** pada run yang sudah `Saved` → **Harapan:** ditolak (pesan error pada key
   `proposal`).

> Seluruh langkah 7 sebaiknya dilakukan pada **data uji/pilot**; bila di DB nyata, catat jumlah
> `schedules` sebelum & sesudah dan gunakan mode yang dapat Anda pulihkan. (Uji asap otomatis
> di transaksi MySQL sudah membuktikan 0 bentrok ruang/dosen/koort dan rollback bersih.)

---

## 8. Notifikasi & pencarian (S2/S3)

1. Buka `/notifications` → tandai satu notifikasi sudah dibaca.
   - **Harapan:** hanya notifikasi milik user yang berubah; `DELETE /notifications/{id}` **tidak
     tersedia** (route dihapus) — tidak ada 500.
2. Buka `/search?q=...` cari MK/ruangan/dosen/gedung → hasil bertipe tampil.

---

## 9. Registrasi ditutup (S4)

1. Buka `/register` (GET) dan kirim POST ke `/register`.
2. **Harapan:** **404** (route dihapus), tidak ada tautan "Register" di halaman login.

---

## Checklist Hasil

| # | Skenario | Harapan | Hasil (✓/✗) | Catatan |
|---|---|---|---|---|
| 1 | Login 3 peran → dashboard | Terbuka tanpa verifikasi | | |
| 2 | Dosen/mahasiswa akses route admin | 403 | | |
| 3 | Store jadwal bentrok | Draft + 3 rekomendasi | | |
| 4 | Terapkan rekomendasi #1 | Final + histori v2 | | |
| 5 | Edit ke slot bersih | Badge konflik hilang | | |
| 6 | Publikasi | Dipublikasi / Draft ditolak | | |
| 7 | Filter dosen & mahasiswa | Sesuai peran + paritas | | |
| 8 | Auto-schedule tanpa ganti | Preview, schedules tetap | | |
| 9 | Auto-schedule ganti Draft | Draft diganti saat approve | | |
| 10 | Auto-schedule approve | Final + run Saved | | |
| 11 | Auto-schedule approve ganda | Ditolak | | |
| 12 | Notifikasi mark-read | Scoped ke user | | |
| 13 | `/register` | 404 | | |

---

## Referensi

- `docs/17-audit-implementasi/01-daftar-temuan.md` — V1–V4 & temuan terkait
- `docs/16-teknologi-dan-rincian-sistem/08-penyusunan-jadwal-otomatis.md` — alur auto-schedule
- `database/seeders/AdminSeeder.php`, `database/seeders/DataSeeder.php` — akun & data uji
