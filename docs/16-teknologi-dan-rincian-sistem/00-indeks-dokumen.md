# Dokumentasi Teknologi & Rincian Sistem

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Teknologi dan Rincian Sistem (Implementasi Aktual) |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Institusi** | Institut Teknologi Insan Cendekia Mandiri (ITICM) |
| **Framework** | Laravel 13 / PHP 8.3 |
| **Fitur Inti** | Penjadwalan Perkuliahan dengan **Algoritma Greedy** |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 18 Oktober 2026 |

---

## 1. Tujuan Dokumen

Dokumen ini merekonsiliasi (mendokumentasikan) **kondisi sistem sebenarnya yang telah diimplementasikan** di dalam basis kode, sebagai bahan acuan penulisan skripsi. Dokumen ini berbeda dari dokumen desain (PRD, SRS, ERD, dsb.) yang bersifat *rancangan*; dokumen ini menjelaskan **apa yang benar-benar ada di dalam kode** — teknologi, arsitektur, skema data, modul fitur, algoritma, keamanan, antarmuka, dan pengujian.

Dokumen ini menjawab pertanyaan:

1. **Teknologi apa saja** yang digunakan dan mengapa?
2. **Bagaimana arsitektur sistem** dirancang dan bekerja (alur request)?
3. **Seperti apa skema database** yang diimplementasikan?
4. **Fitur apa saja** yang tersedia di setiap modul dan peran pengguna?
5. **Bagaimana algoritma Greedy** untuk deteksi konflik dan rekomendasi jadwal bekerja?
6. **Bagaimana sistem keamanan** (autentikasi, otorisasi, audit) diterapkan?
7. **Bagaimana antarmuka dan pengujian** sistem?

---

## 2. Daftar Isi

| No | File | Isi |
|---|---|---|
| 1 | [01-tech-stack.md](01-tech-stack.md) | Teknologi, versi, peran, dan alasan pemilihan setiap komponen teknologi |
| 2 | [02-arsitektur-sistem.md](02-arsitektur-sistem.md) | Arsitektur berlapis, pola desain (Repository/Service/Contract), Dependency Injection, alur request, dan struktur folder |
| 3 | [03-rincian-database.md](03-rincian-database.md) | Skema database lengkap: 28 migrasi, seluruh tabel, kolom, tipe data, foreign key, dan relasi antar entitas |
| 4 | [04-modul-dan-fitur.md](04-modul-dan-fitur.md) | Rincian setiap modul fungsional: master data, penjadwalan, kalender, pengumuman, notifikasi, pelaporan, pengaturan — termasuk daftar route dan kontroler |
| 5 | [05-algoritma-greedy.md](05-algoritma-greedy.md) | Algoritma Greedy: deteksi konflik, generasi kandidat, formula penilaian (skoring), pemilihan top-3, penerapan rekomendasi, dan versi jadwal |
| 6 | [05a-landasan-teori-greedy.md](../../18-landasan-teori-algoritma-greedy.md) | Landasan teori algoritma Greedy: definisi, properti greedy, MRV, fungsi tujuan berbobot, pembuktian dan batasan, pemetaan teori-ke-implementasi, kompleksitas, serta verifikasi empiris |
| 7 | [06-autentikasi-dan-otorisasi.md](06-autentikasi-dan-otorisasi.md) | Autentikasi (Laravel Breeze), RBAC (Spatie Permission), 3 peran, ±53 izin, middleware, dan audit trail |
| 7 | [07-antarmuka-dan-pengujian.md](07-antarmuka-dan-pengujian.md) | Sistem desain UI (Tailwind CSS, Alpine.js, Chart.js), layout, komponen Blade, dan strategi pengujian (PHPUnit) |
| 8 | [08-penyusunan-jadwal-otomatis.md](08-penyusunan-jadwal-otomatis.md) | Fitur penyusunan jadwal otomatis satu semester: aturan G6, alur preview lalu persetujuan admin, tabel `auto_schedule_*`, route, dan hasil pengujian |

---

## 3. Ringkasan Eksekutif Sistem

**Smart Academic** adalah sistem informasi akademik berbasis web yang menangani perencanaan jadwal perkuliahan di perguruan tinggi. Masalah utama yang diselesaikan adalah **bentrok (konflik) jadwal** — baik bentrok ruangan, bentrok dosen, maupun kepadatan beban mengajar — yang secara manual sulit dihindari saat jumlah mata kuliah, dosen, dan ruangan bertambah banyak.

Solusi inti sistem ini adalah **mesin penjadwalan berbasis algoritma Greedy** yang:

1. **Mendeteksi konflik** secara otomatis saat admin membuat/mengubah jadwal (bentrok ruangan & bentrok dosen).
2. **Menghasilkan rekomendasi alternatif** berupa 3 pilihan slot jadwal terbaik (ganti ruangan / geser jam / ganti hari), dengan **skor kualitas 0–100** berdasarkan 5 kriteria berbobot.
3. **Menerapkan rekomendasi** yang dipilih admin dengan satu klik, serta mencatat **histori perubahan** berversi.
4. **Mengelola alur publikasi jadwal**: `Draft → Final → Dipublikasi`, sehingga jadwal hanya terlihat oleh dosen/mahasiswa setelah resmi dipublikasikan.
5. **Menyusun jadwal satu semester secara otomatis** (fitur tambahan): seluruh MK pada semester terpilih ditempatkan dengan Greedy, disajikan sebagai **preview** yang baru menjadi jadwal resmi setelah **disetujui admin**.

### Peran Pengguna

| Peran | Fungsi Utama |
|---|---|
| **Admin** | Kelola seluruh master data, buat/ubah/publikasikan jadwal, susun jadwal otomatis (preview lalu setujui), tangani konflik & rekomendasi, akses laporan & pengaturan sistem |
| **Dosen** | Melihat jadwal mengajar (yang sudah dipublikasikan), profil |
| **Mahasiswa** | Melihat jadwal kuliah program studi & semester mereka (yang sudah dipublikasikan), profil |

### Statistik Teknis Sistem

| Aspek | Jumlah |
|---|---|
| Model Eloquent | 22 model |
| Tabel database | 28 tabel (termasuk 5 tabel Spatie Permission) |
| Enum (PHP Backed Enum) | 20 enum |
| Interface (Contract) | 29 interface (13 repository + 16 service) |
| Implementasi Repository | 12 kelas Eloquent Repository |
| Implementasi Service | 17 kelas Service |
| Controller | 25+ controller |
| Form Request | 22 kelas validasi |
| Route web | ±63 URI (90 entri route termasuk variasi method) |
| Migrasi | 28 file migrasi |
| Seeder | 4 seeder (role/permission, admin, data contoh) |
| Ukuran inti algoritma Greedy | ±709 baris kode (`GreedySchedulingService`) |
| Ukuran service penyusunan otomatis | ±806 baris kode (`AutoScheduleService`) |

---

## 4. Peta Hubungan Dokumen dengan Dokumen Lain

Dokumen ini melengkapi rangkaian dokumen proyek yang sudah ada:

| Dokumen Desain | Hubungan dengan Dokumen Ini |
|---|---|
| `01-PRD` / `02-SRS` | Dokumen ini menjabarkan **implementasi nyata** dari kebutuhan yang dirancang di PRD/SRS |
| `09-erd` / `10-physical-database` | Dokumen ini menjabarkan **skema aktual migrasi**, termasuk penambahan tabel konflik/rekomendasi/histori |
| `11-architecture` | Dokumen ini merekonsiliasi blueprint arsitektur dengan **kode yang benar-benar ditulis** |
| `13-authentication` | Dokumen ini merangkum **implementasi nyata** Breeze + Spatie Permission |
| `15-dokumen belajar` | Dokumen analisis greedy menjadi referensi awal; dokumen ini adalah **dokumentasi final implementasinya** |

---

## 5. Cara Menjalankan Sistem

```bash
composer install          # install dependensi PHP
cp .env.example .env      # konfigurasi lingkungan
php artisan key:generate  # generate APP_KEY
php artisan migrate       # jalankan 28 migrasi
php artisan db:seed       # seed role, permission, admin, & data contoh
npm install && npm run build  # build aset (Tailwind + Vite)
php artisan serve         # jalankan server (http://127.0.0.1:8000)
```

Atau menggunakan script bawaan:

```bash
composer setup    # install + env + key + migrate + npm build
composer dev      # menjalankan server, queue, log, dan vite secara bersamaan
```

**Akun default hasil seeding** (password semua akun: `password`):

| Email | Nama | Peran |
|---|---|---|
| `admin@smartacademic.id` | Admin Akademik | admin |
| `andi.wijaya@smartacademic.id` | Dr. Andi Wijaya | dosen |
| `ahmad.rizky@smartacademic.id` | Ahmad Rizky | mahasiswa |
