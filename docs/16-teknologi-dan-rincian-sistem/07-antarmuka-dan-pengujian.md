# 07 — Antarmuka Pengguna dan Pengujian

Dokumen ini menjelaskan **lapisan antarmuka (UI/UX)** Smart Academic — sistem desain, layout, komponen Blade, perilaku interaktif — serta **strategi pengujian** yang diterapkan.

---

## 1. Filosofi Desain

Antarmuka dibangun sebagai **dashboard akademik modern** dengan karakter:

- **Institusional & profesional** — menggunakan warna brand perguruan tinggi (navy institusional + emas cendekia) yang tercermin di logo ITICM.
- **Informasi padat namun terorganisir** — dashboard padat data (statistik, jadwal, grafik) dengan hierarki visual jelas.
- **Bahasa Indonesia** — seluruh label, tombol, pesan validasi, dan isi algoritma (deskripsi konflik & alasan rekomendasi) menggunakan Bahasa Indonesia.

---

## 2. Sistem Desain (Design System)

### 2.1 Palet Warna (Tailwind Config)

| Token Warna | Hex | Penggunaan |
|---|---|---|
| `ink.navy` | `#062B66` | Warna utama (teks heading, sidebar) |
| `institute.blue` | `#0347B2` | Aksen biru institusi (link, tombol primer) |
| `blue.soft` | `#E7EFFD` | Latar biru lembut |
| `cendekia.gold` / `gold.bright` | `#D9720A` / `#F1850D` | Aksen emas — sidebar aktif, highlight |
| `gold.pale` | `#FDE6CE` | Latar emas lembut |
| `parchment` | `#F5F7FC` | Latar utama halaman |
| `paper` | `#FFFFFF` | Latar kartu |
| `line` | `#DFE5F2` | Garis pemisah |
| Semantik | emerald, terracotta, green, red, amber (+ varian pale/bg) | Status: sukses, peringatan, bahaya, dsb. |

### 2.2 Tipografi

| Font | Peran |
|---|---|
| **Inter** | Teks body & UI (sans-serif) |
| **Fraunces** | Heading (serif — kesan akademik/keliteran) |
| **IBM Plex Mono** | Teks monospace (kode, data teknis) |

Sumber: Google Fonts (dimuat di layout).

### 2.3 Komponen CSS Kustom (`resources/css/app.css`, ±400 baris)

| Komponen | Deskripsi |
|---|---|
| `.btn-gold`, `.btn-ghost`, `.btn-primary` | Varian tombol brand |
| `.hero-banner` | Banner dashboard: gradien, watermark logo, sapaan dinamis |
| `.stat-card` | Kartu statistik dengan bar aksen warna + animasi hover |
| **`.folder-card`** | **Elemen desain khas** — kartu bergaya map kertas dengan tab & efek "paper peek"; varian warna: blue, green, amber, red, violet, emerald, sunset, amethyst, rose |
| `.db-sched-*`, `.db-stat-*` | Elemen dashboard (jadwal, statistik) |
| Pulse timeline | Garis waktu okupansi ruangan 07:00–21:00 |
| `.fin-card` | Gaya kartu ringkas dengan ikon & tren |
| Scrollbar sidebar kustom | Scrollbar premium pada navigasi |
| Animasi transisi halaman | `page-content-enter` untuk transisi halus antar halaman |
| Responsif | Media query breakpoint 1180px untuk tata letak dashboard |

---

## 3. Layout Aplikasi

### 3.1 Layout Utama (`layouts/app.blade.php`) — Area Terautentikasi

Struktur halaman:

```
┌────────────┬──────────────────────────────────────────────┐
│            │  TOPBAR (sticky)                             │
│  SIDEBAR   │  [pencarian] [badge semester] [tanggal]      │
│  (fixed)   │  [lonceng notifikasi + badge] [avatar user]  │
│            ├──────────────────────────────────────────────┤
│  • Brand   │  HEADER (slot $header)                       │
│  • Menu    ├──────────────────────────────────────────────┤
│  • Profil  │  KONTEN HALAMAN (transisi halus)             │
│  • Logout  │                                              │
│            │  [Modal CRUD AJAX mengambang]                 │
└────────────┴──────────────────────────────────────────────┘
```

Fitur layout:

- **Sidebar collapsible** (lebar 16rem ↔ 5rem) dengan state persist ke `localStorage` (script awal mencegah "flash of unstyled content").
- **Topbar**: pencarian global (→ `/search`), badge semester aktif (dinamis via view composer), tanggal (`now()->translatedFormat('d M Y')`), ikon notifikasi dengan badge hitung belum dibaca (cap 99+), avatar/inisial user.
- **View composer** (`AppServiceProvider`): `unreadNotificationCount` & `activeSemester` dibagikan otomatis ke seluruh halaman layout.
- **Modal CRUD AJAX**: intercept klik `[data-crud-modal]`, ambil form via fetch (header `X-Requested-With`), tampilkan loading, tutup dengan ESC/backdrop.
- **Transisi halaman**: animasi CSS `page-content-enter`.

### 3.2 Layout Tamu (`layouts/guest.blade.php`)

Layout terpusat untuk halaman auth: branding logo ITICM + nama institusi, kartu form (`bg-white shadow-md sm:rounded-lg`).

### 3.3 View Components

| Komponen PHP | View |
|---|---|
| `App\View\Components\AppLayout` | `layouts.app` |
| `App\View\Components\GuestLayout` | `layouts.guest` |

Komponen Blade (`resources/views/components/`): `application-logo`, `auth-session-status`, `danger-button`, `primary-button`, `secondary-button`, `dropdown`, `dropdown-link`, `input-error`, `input-label`, `text-input`, `modal`, `nav-link`, `responsive-nav-link`.

---

## 4. Navigasi (Sidebar)

`resources/views/layouts/navigation.blade.php` — navigasi berjenjang dengan:

- **Collapsible sections** (Alpine.js), indikator tree-line untuk item bersarang.
- **Highlight rute aktif** dengan bar aksen emas.
- **Pengendalian per-peran** (`hasRole`/`hasAnyRole`) menyembunyikan menu admin dari dosen/mahasiswa.
- Bagian profil user di bawah (avatar, nama, email, tautan profil, logout).

**Struktur menu:**

| Bagian | Item | Peran yang Melihat |
|---|---|---|
| **Utama** | Dashboard, Kalender, Notifikasi | Semua |
| | Jadwal (bersarang: "Jadwal Saya" / "Semua Jadwal") | Semua (isi berbeda per peran) |
| | Mata Kuliah, Gedung, Ruangan, Fakultas, Pengumuman, Laporan, Penyusunan Otomatis | Admin |
| **Sistem** | Pengaturan | Admin |

---

## 5. Halaman per Modul

| Modul | Halaman (view) | Keterangan |
|---|---|---|
| Dashboard | `dashboard/index` + widget `stat-card` | Hero banner, jam live, kalender mini, grafik Chart.js, pulse ruangan |
| Penjadwalan | `academic/index`, `create`, `edit`, `show`, **`conflict`** | Halaman konflik menampilkan daftar konflik + rekomendasi top-3 (skor, bintang, alasan, detail skor) |
| Penyusunan otomatis | `academic/auto-schedule/index`, **`show`** | Pilih semester + kesiapan data, riwayat run; halaman hasil: usulan per hari, MK gagal/dilewati, tombol Setujui & Simpan / Batalkan |
| Master data | `faculty|study-program|academic-year|building|room|course` × `index/create/edit` | Pola CRUD konsisten |
| Kalender | `calendar/index` | Event akademik berwarna per jenis |
| Pengumuman | `announcement/index/create/edit` | Badge kategori & prioritas |
| Notifikasi | `notification/index` | Tandai sudah dibaca (AJAX) |
| Pencarian | `search/index` | Hasil bertipe (mata kuliah/ruangan/dosen/gedung) |
| Laporan | `reporting/index` | Statistik admin |
| Pengaturan | `settings/index` | Form key-value |
| Profil | `profile/edit` + partials | 3 bagian: profil, ganti password, hapus akun |
| Auth | 6 halaman `auth/*` | Login, reset, konfirmasi, verifikasi (registrasi ditutup) |
| Error | `errors/*` | Halaman error kustom |

---

## 6. Interaktivitas Klien (Alpine.js & JavaScript)

### 6.1 Alpine Store Sidebar

```js
Alpine.store('sidebar', {
    open: localStorage.getItem('sbOpen') !== 'false',
    toggle() {
        this.open = !this.open;
        localStorage.setItem('sbOpen', this.open);
    }
});
```

### 6.2 Perilaku Inline di Blade

- **Dashboard**: jam berjalan (`setInterval`), sapaan dinamis berdasarkan jam (Selamat pagi/siang/sore/malam), render grid kalender via JS, grafik Chart.js (okupansi, utilisasi).
- **Layout**: inisialisasi variabel CSS sidebar lebih awal (sebelum render), logika modal CRUD AJAX (fetch → inject → loading/error handling).
- **Form**: interaksi form standar HTML + validasi server-side (FormRequest).

### 6.3 Chart.js (CDN, v4.4.0)

Digunakan pada dashboard untuk visualisasi:

- Grafik okupansi/utilisasi ruangan.
- Distribusi SKS per hari & beban mengajar per fakultas.

---

## 7. Pengujian (Testing)

### 7.1 Kerangka Pengujian

| Aspek | Detail |
|---|---|
| Framework | **PHPUnit ^12.5** (`phpunit.xml`) |
| Perintah | `php artisan test` atau `composer test` |
| Feature tests | `tests/Feature/` — menguji endpoint HTTP + interaksi DB |
| Unit tests | `tests/Unit/` |

### 7.2 Test yang Sudah Diimplementasikan (21 file, 102 test, 460 assertions)

| File | Cakupan |
|---|---|
| `tests/Feature/Auth/AuthenticationTest.php` | Render layar login, login berhasil/gagal, logout |
| `tests/Feature/Auth/RegistrationTest.php` | Registrasi publik **ditutup** (GET/POST `/register` → 404) |
| `tests/Feature/Auth/PasswordResetTest.php` | Alur lupa & reset password |
| `tests/Feature/Auth/PasswordConfirmationTest.php` | Konfirmasi password |
| `tests/Feature/Auth/PasswordUpdateTest.php` | Perubahan password |
| `tests/Feature/Auth/EmailVerificationTest.php` | Verifikasi email |
| `tests/Feature/ProfileTest.php` | Lihat/edit profil, hapus akun (soft delete) |
| `tests/Feature/ExampleTest.php` | Smoke test (GET `/` → redirect login) |
| `tests/Unit/ExampleTest.php` | Contoh unit test bawaan |
| `tests/Unit/Services/GreedySchedulingServiceTest.php` | Predikat overlap (termasuk jadwal berdempetan), jenis konflik, generasi kandidat 3 strategi, skoring & top-N, efek samping penerapan rekomendasi |
| `tests/Feature/Academic/SchedulePipelineTest.php` | Pipeline store: bersih → `Final` + histori v1; konflik → `Draft` + 3 rekomendasi; apply → pindah slot + histori v2 |
| `tests/Feature/Academic/ScheduleConflictCleanupTest.php` | Pembersihan konflik/rekomendasi lama saat update (kedua cabang) |
| `tests/Feature/Academic/ApplyRecommendationTest.php` | Validasi kepemilikan rekomendasi (HTTP 422 & `ModelNotFoundException`) |
| `tests/Feature/Academic/ScheduleAuthorizationTest.php` | Matriks `role:admin` untuk master data & operasi tulis jadwal |
| `tests/Feature/Academic/PublishScheduleTest.php` | Publikasi ditolak saat `Draft` atau masih ada konflik `Terdeteksi` |
| `tests/Feature/Notification/NotificationTest.php` | Notifikasi: scope per user, mark-as-read, route destroy dihapus |
| `tests/Feature/Database/AdminSeederTest.php` | Seeder admin & `email_verified_at` |
| `tests/Feature/Database/HistoriJadwalEnumTest.php` | Enum `aksi` histori jadwal (`Rekomendasi`) |
| `tests/Unit/Services/AutoScheduleServiceTest.php` | Penyusunan otomatis: readiness, preview tanpa mengubah jadwal, paritas semester, mode terkunci/ganti Draft, MK tanpa dosen & kapasitas, invarian no-bentrok, approve/discard, ekspor CSV |
| `tests/Feature/Academic/AutoScheduleTest.php` | Endpoint `auto-schedule`: 403 non-admin & dosen, validasi, run → show, mode ganti, approve ganda, discard, unduh CSV |
| `tests/Feature/Academic/StudentScheduleFilterTest.php` | Filter "jadwal saya" mahasiswa memakai paritas semester (Ganjil/Genap) + prodi; Draft tidak tampil |

### 7.3 Struktur Direktori Test

```
tests/Feature/
├── Academic/       ← pipeline jadwal, konflik, rekomendasi, otorisasi, publikasi
├── Auth/           ← login, reset/konfirmasi/ubah password, verifikasi email, registrasi tertutup
├── Database/       ← seeder admin, enum histori
├── Notification/   ← scope & mark-as-read
├── Announcement/   ├── Calendar/    ├── Course/
├── Dashboard/      ├── Reporting/
├── Room/           ├── RoomStatus/  └── Settings/   ← masih scaffolding
tests/Unit/
├── Models/         ├── Policies/    ├── Repositories/
└── Services/       ← unit test GreedySchedulingService & AutoScheduleService
```

### 7.4 Rekomendasi Pengujian untuk Fitur Skripsi (Status)

| No | Test yang Direkomendasikan | Status |
|---|---|---|
| 1 | Unit test `GreedySchedulingService::detectConflicts()` | ✅ `GreedySchedulingServiceTest` (overlap, containment, berdempetan, jenis konflik) |
| 2 | Unit test `generateCandidates()` | ✅ 3 strategi, batas 18:00, kandidat bebas konflik |
| 3 | Unit test `calculateDetailScore()` | ✅ top-N terurut, tanpa duplikat, 5 kunci detail skor |
| 4 | Feature test `POST /schedules` dengan data bentrok | ✅ `SchedulePipelineTest` (Draft + 3 rekomendasi `Menunggu`) |
| 5 | Feature test `POST /schedules/{id}/apply-recommendation` | ✅ pipeline + `ApplyRecommendationTest` (kepemilikan) |
| 6 | Feature test `POST /schedules/{id}/publish` | ✅ `PublishScheduleTest` (Draft/konflik aktif ditolak) |
| 7 | Feature test otorisasi `/reports` per peran | ✅ `ScheduleAuthorizationTest` + matrix `role:admin` |
| 8 | Unit test `AutoScheduleService::run()` (invarian no-bentrok, paritas, mode) | ✅ `AutoScheduleServiceTest` (12 test) |
| 9 | Feature test alur preview → approve → jadwal `Final` | ✅ `AutoScheduleTest` (termasuk approve ganda & discard) |
| 10 | Feature test otorisasi `/auto-schedule` per peran | ✅ 403 untuk tanpa login, dosen, dan mahasiswa |
| 11 | Feature test filter "jadwal saya" mahasiswa (paritas semester + prodi) | ✅ `StudentScheduleFilterTest` (3 test) |

---

## 8. Aset & Branding

| Aset | Lokasi |
|---|---|
| Logo ITICM (warna) | `public/images/LOGO ITICM.png` |
| Siluet logo | `public/images/SILUET LOGO ITICM.png` |
| Favicon | `public/favicon.ico` |
| Gambar default | `public/images/` |

---

## 9. Ringkasan Teknis Frontend

| Aspek | Tekologi/Nilai |
|---|---|
| Templating | Blade (server-side rendering) |
| CSS | Tailwind CSS ^3.1 + CSS kustom 400+ baris |
| JS interaktif | Alpine.js ^3.4 (store sidebar, toggle) |
| Charting | Chart.js 4.4.0 (CDN) |
| Build | Vite 8 + laravel-vite-plugin (HMR saat dev) |
| Font | Inter, Fraunces, IBM Plex Mono (Google Fonts) |
| Responsif | Ya (breakpoint kustom 1180px + Tailwind responsive) |
| Aksesibilitas | Label form (`input-label`), navigasi keyboard (ESC modal), alt text logo |

---

## Referensi

- `resources/views/**` — seluruh template Blade
- `resources/css/app.css`, `resources/js/app.js` — aset kustom
- `tailwind.config.js`, `vite.config.js`, `postcss.config.js` — konfigurasi
- `app/View/Components/` — komponen layout PHP
- `tests/**` — 21 file test aktif
- `docs/14-ui-design-system/ui-design-system.md` — dokumen desain UI awal
