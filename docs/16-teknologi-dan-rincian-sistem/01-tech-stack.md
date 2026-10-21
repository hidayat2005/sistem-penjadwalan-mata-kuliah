# 01 — Tech Stack (Teknologi yang Digunakan)

## Smart Academic Scheduling & Classroom Management System

Dokumen ini menjelaskan **seluruh teknologi** yang digunakan dalam pembangunan sistem Smart Academic, peran masing-masing teknologi, versi yang digunakan, dan alasan pemilihannya.

---

## 1. Ringkasan Tech Stack

| Lapisan | Teknologi | Versi | Peran |
|---|---|---|---|
| Bahasa Backend | **PHP** | 8.3 | Bahasa pemrograman utama server |
| Framework Backend | **Laravel** | 13 (v13.21.1) | Framework MVC, routing, ORM, autentikasi, queue, validasi |
| Manajemen Dependensi Backend | **Composer** | — | Install & manajemen paket PHP |
| ORM | **Eloquent** (bawaan Laravel) | — | Object-Relational Mapping untuk 20 model |
| Autentikasi | **Laravel Breeze** | ^2.4 | Scaffolding login, reset password, verifikasi email (registrasi publik ditutup) |
| Otorisasi (RBAC) | **spatie/laravel-permission** | 8.3.0 | Manajemen role & permission (3 role, ±53 izin) |
| Database | **SQLite** (default) / MySQL (konfigurasi Laragon) | — | Penyimpanan data relasional (28 tabel dari 28 migrasi) |
| Frontend — CSS | **Tailwind CSS** | ^3.1 | Utility-first styling & sistem desain UI |
| Frontend — JS | **Alpine.js** | ^3.4 | Interaktivitas ringan di sisi klien (sidebar, state) |
| Charting | **Chart.js** | 4.4.0 (CDN) | Visualisasi grafik dashboard |
| Build Tool | **Vite** + laravel-vite-plugin | ^8.0 | Bundling & hot-reload aset CSS/JS |
| PostCSS | **Autoprefixer** + Tailwind plugin | — | Proses CSS |
| Pengujian | **PHPUnit** | ^12.5 | Unit & feature testing |
| Code Style | **Laravel Pint** | ^1.27 | Format & standar kode PHP |
| Debug/Dev Tool | Laravel Tinker, Pail, Pao | — | REPL, live log, tools pengembangan |
| Server Dev | `php artisan serve` (PHP built-in) | — | Server pengembangan lokal |
| IDE/Locale | Laragon (Windows) | — | Environment lokal (Apache/Nginx + PHP + DB) |

---

## 2. Rincian & Alasan Pemilihan Teknologi

### 2.1 PHP 8.3

Sistem ditulis dalam **PHP 8.3** (`"php": "^8.3"` di `composer.json`). PHP 8.3 dipilih karena:

- Mendukung fitur modern: **typed class constants**, **readonly classes**, string `#[\Override]`, dan peningkatan performa JIT.
- Kompatibel penuh dengan Laravel 13.
- Merupakan bahasa backend standar industri untuk aplikasi web akademik/enterprise dengan ekosistem pustaka yang matang.

### 2.2 Laravel 13 (v13.21.1)

**Laravel** adalah tulang punggung sistem. Fitur Laravel yang dimanfaatkan langsung oleh sistem:

| Fitur Laravel | Pemanfaatan di Sistem |
|---|---|
| **Routing** (`routes/web.php`, `routes/auth.php`) | ±63 URI web (90 entri route termasuk variasi method) untuk seluruh modul |
| **Eloquent ORM** | 20 model dengan relasi (HasOne, HasMany, BelongsTo, BelongsToMany) |
| **Migrasi & Seeder** | 28 migrasi database + 4 seeder |
| **Form Request Validation** | 26 kelas validasi deklaratif per endpoint |
| **Middleware** | `auth`, `verified`, custom `role`/`permission` |
| **Dependency Injection Container** | Binding interface→implementasi di `RepositoryServiceProvider` |
| **Soft Deletes** | Penghapusan lunak pada 13 model (users, rooms, schedules, dll.) |
| **Blade Template** | Templating server-side untuk seluruh halaman |
| **Database Transaction** | `DB::transaction` pada pipeline algoritma Greedy |
| **Auth (Breeze)** | Sesi login, reset password, verifikasi email (registrasi publik ditutup) |
| **Queue & Cache Table** | Tabel `jobs`, `cache` tersedia (arsitektur siap berkembang) |
| **Logging** | Channel `stack`/`single` + `Log::info` pada penerapan rekomendasi jadwal |
| **Rate Limiting** | Proteksi endpoint login (5 percobaan via `RateLimiter`) |

### 2.3 Laravel Breeze ^2.4

**Breeze** menyediakan *scaffolding* autentikasi yang bersih dan ringkas:

- Halaman: login, lupa password, reset password, konfirmasi password, verifikasi email. Halaman registrasi tidak lagi dirutekan (404).
- Controller auth lengkap di `app/Http/Controllers/Auth/` (9 controller; `RegisteredUserController` tidak lagi dirutekan).
- `LoginRequest` dengan rate limiting bawaan.
- Sesi auth standar Laravel (driver `database`, lifetime 120 menit).

Breeze dipilih daripada Jetstream/Fortify karena paling ringan — sistem tidak memerlukan fitur tim/API tokens, hanya autentikasi berbasis sesi web.

### 2.4 spatie/laravel-permission 8.3.0

Paket standar industri untuk **Role-Based Access Control (RBAC)** di Laravel:

- Mendukung banyak role & permission per user via tabel pivot.
- Menyediakan trait `HasRoles` (diterapkan pada model `User`), metode `hasRole()`, `hasAnyRole()`, `hasAnyPermission()`, `assignRole()`.
- Menyediakan middleware `role` & `permission` yang didaftarkan di `bootstrap/app.php`.
- Tabel bawaan: `permissions`, `roles`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`.

### 2.5 Database: SQLite / MySQL

Konfigurasi default `.env.example` menggunakan **SQLite** (`DB_CONNECTION=sqlite`) untuk kemudahan setup, sedangkan konfigurasi MySQL (`DB_HOST`, `DB_PORT=3306`, `DB_USERNAME`, `DB_PASSWORD`) sudah tersedia dan dapat diaktifkan — sesuai environment **Laragon** yang menyediakan MySQL/MariaDB. Struktur skema database bersifat portabel (tidak ada fitur khusus satu DBMS), sehingga mudah dipindahkan antara SQLite dan MySQL.

Karakteristik skema:

- 28 tabel (termasuk 5 tabel Spatie Permission, tabel `sessions`, `cache`, `jobs`).
- Menggunakan **foreign key dengan `cascadeOnDelete`** untuk integritas relasional.
- Kolom JSON untuk data semi-terstruktur (`facilities`, `detail_skor`, `data_lama`/`data_baru`, `target_audience`).
- Enum database untuk nilai status (contoh: `day` = `Senin…Sabtu`, `publikasi_status` = `Draft|Final|Dipublikasi`).

### 2.6 Tailwind CSS ^3.1

Framework CSS **utility-first** yang dipakai untuk membangun seluruh antarmuka tanpa tulisan CSS tradisional panjang:

- Mempercepat pengembangan UI konsisten (jarak, warna, tipografi seragam).
- Konfigurasi kustom di `tailwind.config.js`: palet warna brand (ink navy, institute blue, cendekia gold), font Inter/Fraunces/IBM Plex Mono.
- Plugin `@tailwindcss/forms` untuk styling form yang rapi.
- CSS kustom tambahan di `resources/css/app.css` (±400 baris) untuk komponen premium: folder card, stat card, hero banner, pulse timeline.

### 2.7 Alpine.js ^3.4

Library JavaScript ringan (±15 KB) untuk interaktivitas *server-rendered*:

- State management sidebar (buka/tutup, persist ke `localStorage`) via `Alpine.store('sidebar')`.
- Menu navigasi collapsible, toggle dropdown.
- Dipilih karena **tidak memerlukan bundler SPA berat** — halaman tetap dirender server-side oleh Blade, Alpine hanya menambah perilaku.

### 2.8 Vite 8 + laravel-vite-plugin

- **Vite** sebagai build tool modern (pengganti Webpack/Mix) dengan performa bundling & HMR (Hot Module Replacement) yang cepat.
- Konfigurasi entry: `resources/css/app.css` dan `resources/js/app.js`.
- Perintah: `npm run dev` (development + hot reload), `npm run build` (produksi).

### 2.9 Chart.js 4.4.0 (CDN)

- Memvisualisasikan data dashboard: grafik okupansi ruangan, distribusi SKS per hari, utilisasi gedung.
- Dimuat via CDN dengan atribut `defer` agar tidak memblokir rendering halaman.

### 2.10 PHPUnit ^12.5

- Framework pengujian standar PHP/Laravel.
- File konfigurasi: `phpunit.xml`.
- Saat ini menguji 8 file pada jalur autentikasi & profil (lihat [07-antarmuka-dan-pengujian.md](07-antarmuka-dan-pengujian.md)).

### 2.11 Laravel Pint ^1.27

- Tool format kode otomatis (based on PHP-CS-Fixer) untuk menjaga konsistensi gaya kode tim.

---

## 3. Konfigurasi Lingkungan (`.env`)

| Konfigurasi | Nilai Default | Keterangan |
|---|---|---|
| `APP_ENV` | `local` | Lingkungan pengembangan |
| `APP_DEBUG` | `true` | Tampilan error detail (dimatikan di produksi) |
| `APP_LOCALE` | `en` (sistem memakai label Indonesia manual) | Locale aplikasi |
| `DB_CONNECTION` | `sqlite` | Dapat diganti MySQL untuk Laragon |
| `SESSION_DRIVER` | `database` | Sesi disimpan di tabel `sessions` |
| `SESSION_LIFETIME` | `120` | Sesi aktif 120 menit |
| `CACHE_STORE` | `database` | Cache disimpan di database |
| `QUEUE_CONNECTION` | `database` | Antrean pekerjaan berbasis tabel |
| `MAIL_MAILER` | `log` | Email (verifikasi/reset) dicatat ke log saat pengembangan |
| `BCRYPT_ROUNDS` | `12` | Rounds hashing password (keamanan) |
| `LOG_CHANNEL` | `stack` | Kanal logging |

---

## 4. Arsitektur Aset Frontend

```
resources/
├── css/
│   └── app.css              # CSS kustom: variabel warna, komponen premium (folder card, stat card, dll.)
├── js/
│   └── app.js               # Alpine.js + store sidebar (localStorage persistence)
└── views/                   # Template Blade (lihat modul antarmuka)

vite.config.js               # Konfigurasi Vite (input: app.css, app.js; refresh: true)
tailwind.config.js           # Palet warna brand, font, plugin forms
postcss.config.js            # Tailwind + Autoprefixer
```

---

## 5. Pustaka Eksternal Tambahan (Non-PHP)

| Pustaka | Sumber | Versi | Kegunaan |
|---|---|---|---|
| Google Fonts (Inter, Fraunces, IBM Plex Mono) | CDN | — | Tipografi UI: sans, serif heading, monospace |
| Chart.js | jsDelivr CDN | 4.4.0 | Grafik dashboard |
| Logo institusi | Lokal (`public/images/`) | — | Branding ITICM pada sidebar & halaman login |

---

## 6. Keputusan Desain Teknis (Summary)

| Keputusan | Pilihan | Alternatif yang Dipertimbangkan | Alasan |
|---|---|---|---|
| Arsitektur pola | Repository + Service + Contract (Interface) | Active Record saja (model langsung) | Loose coupling, testable, sesuai Clean Architecture |
| Otorisasi | Spatie Permission (role+permission) | Policy/Gate manual | Cepat, standar industri, mendukung banyak role |
| Frontend | Blade + Alpine.js + Tailwind | SPA (Vue/React) | Rendah kompleksitas, SEO-friendly, SEO & performa render server |
| Algoritma penjadwalan | **Greedy (heuristik lokal terbaik)** | Brute force / Genetic Algorithm | Greedy cepat & interpretable; cocok untuk rekomendasi real-time saat admin membuat jadwal |
| Bentuk output algoritma | Top-3 rekomendasi berskor | Satu solusi otomatis penuh | Admin tetap memegang kendali (human-in-the-loop), transparansi skor |
| Audit perubahan | Tabel histori berversi (`histori_jadwal`) + audit log model-event | Log file saja | Dapat ditampilkan di UI sebagai timeline & bahan analisis skripsi |
| Build tool | Vite | Laravel Mix / Webpack | Lebih cepat, HMR, standar Laravel modern |

---

## 7. Statistik Versi Terpasang (dari `composer.lock` / lingkungan)

| Komponen | Versi Terpasang |
|---|---|
| PHP (CLI lingkungan dev) | 8.3.32 |
| laravel/framework | v13.21.1 |
| spatie/laravel-permission | 8.3.0 |
| phpunit/phpunit | ^12.5.12 |
| laravel/breeze | ^2.4 |
| laravel/pint | ^1.27 |
| Node.js (lingkungan build) | v24.17.0 |

---

## Referensi

- `composer.json` — daftar dependensi PHP
- `composer.lock` — versi pasti paket terpasang
- `package.json` / `package-lock.json` — dependensi frontend
- `.env.example` — konfigurasi lingkungan bawaan
- `vite.config.js`, `tailwind.config.js`, `postcss.config.js` — konfigurasi aset
