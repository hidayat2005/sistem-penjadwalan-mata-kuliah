# 04 — Modul dan Fitur Sistem

Dokumen ini merinci **setiap modul fungsional** Smart Academic: fitur yang tersedia, route (URL), controller, service yang dipakai, serta hak akses per peran pengguna — sesuai implementasi aktual di `routes/web.php` dan `app/Http/Controllers/`.

---

## 1. Peta Modul Sistem

```
SMART ACADEMIC
├── 1. Autentikasi & Profil
├── 2. Dashboard
├── 3. Master Data
│     ├── 3.1 Fakultas
│     ├── 3.2 Program Studi
│     ├── 3.3 Tahun Akademik
│     ├── 3.4 Gedung
│     ├── 3.5 Ruangan
│     └── 3.6 Mata Kuliah
├── 4. Penjadwalan Perkuliahan ★ (fitur inti skripsi)
│     ├── 4.1 CRUD Jadwal
│     ├── 4.2 Deteksi Konflik
│     ├── 4.3 Rekomendasi Algoritma Greedy
│     ├── 4.4 Penerapan Rekomendasi
│     ├── 4.5 Publikasi Jadwal
│     ├── 4.6 Histori Perubahan Jadwal
│     └── 4.7 Penyusunan Jadwal Otomatis (preview → persetujuan admin)
├── 5. Kalender Akademik
├── 6. Pengumuman
├── 7. Notifikasi
├── 8. Pencarian Global
├── 9. Pelaporan (admin)
└── 10. Pengaturan Sistem (admin)
```

---

## 2. Rincian Per Modul

### 2.1 Autentikasi & Profil

**Sumber:** `routes/auth.php` (Laravel Breeze) + `ProfileController`.

| Fitur | Route | Method | Keterangan |
|---|---|---|---|
| Login | `/login` | GET/POST | Form + proses login (rate limit 5 percobaan) |
| Register | `/register` | — | **Ditutup (404)** — registrasi publik dihapus; akun dibuat oleh admin/seeder |
| Logout | `/logout` | POST | Keluar & invalidasi sesi |
| Lupa Password | `/forgot-password` | GET/POST | Kirim tautan reset (via mail driver) |
| Reset Password | `/reset-password/{token}` | GET/POST | Form reset password baru |
| Verifikasi Email | `/verify-email` | GET | Halaman prompt verifikasi |
| Konfirmasi Password | `/confirm-password` | GET/POST | Konfirmasi password sebelum aksi sensitif |
| Ganti Password | `/password` | PUT | Ganti password (validasi `current_password`) |
| Profil | `/profile` | GET | Halaman edit profil |
| Perbarui Profil | `/profile` | PATCH | Ubah nama, email, unggah avatar (jpeg/png/jpg/webp, maks 2 MB) |
| Hapus Avatar | `/profile/avatar` | DELETE | — |
| Hapus Akun | `/profile` | DELETE | Hapus akun (validasi password saat ini) |

**Controller:** `Auth/*` (9 controller Breeze) + `ProfileController`.

**Layanan terkait:** `ProfileService` (`changePassword()` dengan `Hash::check` + `Hash::make`), `AuthService` (login dengan cek `is_active`, pencatatan `last_login_at`).

---

### 2.2 Dashboard

| Fitur | Route | Method |
|---|---|---|
| Dashboard | `/dashboard` | GET |

**Controller:** `Dashboard\DashboardController` — memanggil `DashboardService` (11 metode read-model):

| Widget / Data | Sumber Metode |
|---|---|
| Statistik (jumlah mata kuliah aktif, dosen, mahasiswa, ruangan, ruangan maintenance, pertumbuhan mahasiswa) | `getStatistics()` |
| Ringkasan status ruangan | `getRoomStatusSummary()` |
| Jadwal hari ini + status live (Berlangsung / Akan Datang / Selesai) | `getTodaySchedule()` |
| Aktivitas akademik | `getAcademicActivities()` |
| Okupansi ruangan mingguan (%) | `getWeeklyRoomUsage()` |
| Pengumuman terbaru | `getLatestAnnouncements()` |
| Aktivitas terakhir (dari `audit_logs`) | `getRecentActivity()` |
| Statistik semester (distribusi SKS per hari, beban mengajar per fakultas, utilisasi gedung) | `getSemesterStatistics()` |
| Mini kalender | `getMiniCalendar()` |
| Pulse ruangan (timeline okupansi 07:00–21:00) | `getRoomPulses()` |
| Info semester aktif + minggu akademik | `getActiveSemesterInfo()` |

Tampilan dilengkapi **hero banner** (sapaan dinamis berdasarkan jam), jam berjalan, kartu statistik, grafik Chart.js, dan timeline pulse ruangan.

---

### 2.3 Master Data

Semua modul master bersifat **Resource CRUD** (index, create, store, edit, update, destroy — route `show` dikecualikan kecuali jadwal). Seluruh route master data dilindungi **middleware `role:admin`**.

#### 2.3.1 Fakultas

| Route | Method | Nama Route |
|---|---|---|
| `/faculties` | GET | `faculties.index` |
| `/faculties/create` | GET | `faculties.create` |
| `/faculties` | POST | `faculties.store` |
| `/faculties/{faculty}/edit` | GET | `faculties.edit` |
| `/faculties/{faculty}` | PUT/PATCH | `faculties.update` |
| `/faculties/{faculty}` | DELETE | `faculties.destroy` |

**Validasi (FormRequest):** kode unik, nama, deskripsi opsional, `is_active`. **Service:** `FacultyService`.

#### 2.3.2 Program Studi

Route prefix `/study-programs` (resource). Validasi: `faculty_id` exists, kode unik, nama, `degree` ∈ `S1/S2/S3`, deskripsi, `is_active`. **Service:** `StudyProgramService` (+ `FacultyService` untuk dropdown fakultas aktif).

#### 2.3.3 Tahun Akademik

Route prefix `/academic-years`. Validasi: nama unik, `start_date`, `end_date` setelah `start_date`, `is_active`. **Service:** `AcademicYearService`.

#### 2.3.4 Gedung

Route prefix `/buildings`. Validasi: nama & kode unik, alamat, jumlah lantai ≥ 1, `is_active`. **Service:** `BuildingService`.

#### 2.3.5 Ruangan

Route prefix `/rooms`. Validasi: `building_id` exists, nama, kode unik, lantai, kapasitas, `type` ∈ `Kelas/Laboratorium/Auditorium`, `facilities` (array), `status` ∈ `Tersedia/Dipakai/Maintenance`, `is_active`. **Service:** `RoomService` (+ `BuildingService` untuk dropdown).

#### 2.3.6 Mata Kuliah

Route prefix `/courses`. Validasi: kode unik, nama, `study_program_id` exists, `semester_number` 1–8, `credit` 1–6, `status` ∈ `Aktif/Nonaktif`. **Service:** `CourseService` (+ `StudyProgramService`).

---

### 2.4 Penjadwalan Perkuliahan ★ — MODUL INTI SKRIPSI

**Controller:** `Academic\ScheduleController` (controller terkompleks).
**Service:** `ScheduleServiceInterface` + `GreedySchedulingService` (konkret).

#### 2.4.1 Daftar Route

| Route | Method | Nama Route | Keterangan |
|---|---|---|---|
| `/schedules` | GET | `schedules.index` | Daftar jadwal (filter-aware per peran) |
| `/schedules/create` | GET | `schedules.create` | Form buat jadwal |
| `/schedules` | POST | `schedules.store` | Simpan jadwal (**pipeline Greedy**) |
| `/schedules/{schedule}` | GET | `schedules.show` | Detail jadwal + relasi + histori |
| `/schedules/{schedule}/edit` | GET | `schedules.edit` | Form ubah jadwal |
| `/schedules/{schedule}` | PUT/PATCH | `schedules.update` | Perbarui jadwal (**pipeline Greedy**) |
| `/schedules/{schedule}` | DELETE | `schedules.destroy` | Hapus jadwal (tercatat di histori) |
| `/schedules/{schedule}/conflict` | GET | `schedules.conflict` | **Halaman konflik & rekomendasi Greedy** |
| `/schedules/{schedule}/apply-recommendation` | POST | `schedules.apply-recommendation` | **Terapkan rekomendasi terpilih** |
| `/schedules/{schedule}/publish` | POST | `schedules.publish` | Publikasikan jadwal (Draft/Final → Dipublikasi) |

#### 2.4.2 Fitur

1. **Filter daftar jadwal sesuai peran**
   - Admin: melihat semua jadwal.
   - Dosen/mahasiswa: hanya melihat jadwal berstatus `Dipublikasikan`; dosen difilter ke jadwal mengajarnya sendiri, mahasiswa ke jadwal **program studi** mereka yang berada pada **paritas semester yang sama** (Ganjil/Genap, dibandingkan dari `schedule->semester->number` dengan `student->semester`). Parameter `?filter=my` menyaring "jadwal saya".

2. **Pipeline Greedy saat create/update** (detail di [05-algoritma-greedy.md](05-algoritma-greedy.md)):
   - Deteksi konflik ruangan & dosen.
   - Tanpa konflik → jadwal disimpan sebagai `Final`.
   - Dengan konflik → jadwal disimpan sebagai `Draft`, rekomendasi top-3 dihasilkan & disimpan, user dialihkan ke halaman konflik.

3. **Halaman konflik** (`conflict.blade.php`): daftar konflik terdeteksi + daftar rekomendasi berperingkat (skor, bintang, alasan, detail skor).

4. **Penerapan rekomendasi** (`applyRecommendation`): memperbarui ruangan/hari/jam jadwal sesuai pilihan, menandai konflik `Diselesaikan`, mencatat histori versi.

5. **Publikasi jadwal** (`publish`): alur status `Draft → Final → Dipublikasi`; jadwal `Draft` tidak dapat dipublikasikan (403). Saat dipublikasi, `published_by` & `published_at` dicatat.

6. **Histori perubahan berversi** (`recordHistory` private method): setiap aksi buat/ubah/hapus/publikasi/terapkan rekomendasi menulis baris `histori_jadwal` dengan `versi` berurutan, snapshot `data_lama`/`data_baru` (JSON), ditampilkan di halaman `show` jadwal sebagai timeline.

#### 2.4.3 Model Pendukung

- `Schedule` — entitas inti + relasi `konflikJadwal()`, `rekomendasiJadwal()`, `historiJadwal()`, `students()`.
- `KonflikJadwal` — record konflik.
- `RekomendasiJadwal` — record rekomendasi berskor.
- `HistoriJadwal` — riwayat versi.

#### 2.4.4 Penyusunan Jadwal Otomatis (fitur tambahan, admin)

**Controller:** `Academic\AutoScheduleController`.
**Service:** `AutoScheduleServiceInterface` + `AutoScheduleService` (memakai ulang helper `GreedySchedulingService`).

| Route | Method | Nama Route | Keterangan |
|---|---|---|---|
| `/auto-schedule` | GET | `auto-schedule.index` | Pilih semester, kesiapan data, riwayat run |
| `/auto-schedule` | POST | `auto-schedule.run` | Jalankan greedy → hasil **preview** (belum menyentuh `schedules`) |
| `/auto-schedule/{run}` | GET | `auto-schedule.show` | Tinjau usulan per hari + MK gagal/dilewati |
| `/auto-schedule/{run}/approve` | POST | `auto-schedule.approve` | Setujui: buat jadwal `Final`, ganti jadwal `Draft`, catat histori |
| `/auto-schedule/{run}/discard` | POST | `auto-schedule.discard` | Batalkan preview |

1. **Readiness** menampilkan jumlah MK sasaran (paritas ganjil/genap), MK belum berjadwal, dosen tanpa pengampu, ruangan layak, dan mode ganti `Draft`.
2. **Mode ganti** (`replace_existing`): hanya jadwal `Draft` pada semester terpilih yang ditandai diganti; `Final`/`Dipublikasi` selalu terkunci.
3. **Persetujuan** memvalidasi ulang seluruh proposal dalam satu transaksi ber-`lock`; ada pelanggaran → proposal ditolak tanpa mengubah jadwal apa pun.
4. Otorisasi penuh di middleware `role:admin` (dosen/mahasiswa 403).

Rincian aturan, tabel, dan hasil pengujian: [08-penyusunan-jadwal-otomatis.md](08-penyusunan-jadwal-otomatis.md).

---

### 2.5 Kalender Akademik

**Controller:** `Calendar\CalendarController` — **Service:** `AcademicCalendarService`.

| Route | Method | Keterangan |
|---|---|---|
| `/calendar` | GET | Kalender (filter parameter `?academic_year=`) |
| `/calendar` | POST | Tambah event (admin) |
| `/calendar/{calendar}` | PUT/PATCH | Ubah event (admin) |
| `/calendar/{calendar}` | DELETE | Hapus event (admin) |

Jenis event: Awal Semester, Akhir Semester, UTS, UAS, Wisuda, Libur, Umum, Registrasi (masing-masing punya warna badge via enum `AcademicEventType::color()`).

---

### 2.6 Pengumuman

**Controller:** `Announcement\AnnouncementController` — **Service:** `AnnouncementService`.

Route resource prefix `/announcements` (kecuali `show`). Fitur:

- CRUD pengumuman (admin).
- Field: judul, konten, kategori (`Perubahan Jadwal`, `Perubahan Ruangan`, `Libur`, `Agenda`, `Akademik`), prioritas (`Normal`, `Penting`, `Mendesak`), target audiens (array: mahasiswa/dosen/admin), status (`Draft`/`Published`).
- Saat status `Published`, `published_at` diisi otomatis dan `created_by` = user yang membuat.
- Pengumuman tampil di widget dashboard.

---

### 2.7 Notifikasi

**Controller:** `Notification\NotificationController` — **Service:** `NotificationService` + repository.

| Route | Method | Keterangan |
|---|---|---|
| `/notifications` | GET | Daftar notifikasi user + jumlah belum dibaca |
| `/notifications/{notification}/mark-read` | POST | Tandai satu notifikasi sudah dibaca (mendukung AJAX JSON) |
| `/notifications/mark-all-read` | POST | Tandai semua sudah dibaca |

- Model `Notification` kustom (bukan tabel bawaan Laravel): `title`, `message`, `type` (`Jadwal`, `Ruangan`, `Pengingat`, `Umum`), `data` (json), `read_at`.
- Jumlah notifikasi belum dibaca dibagikan ke seluruh halaman layout via **view composer** di `AppServiceProvider` (badge lonceng di topbar, cap 99+).

---

### 2.8 Pencarian Global

**Controller:** `SearchController` — Route: `/search` (GET, parameter `?q=`).

Mencari kata kunci pada **Mata Kuliah, Ruangan, Dosen, dan Gedung** (maksimal 5 hasil per jenis) dan menampilkannya sebagai daftar hasil bertipe (`type`, `name`, `url`).

---

### 2.9 Pelaporan (Admin)

**Controller:** `Reporting\ReportingController` — **Service:** `ReportingService` — Route: `/reports` (middleware `role:admin`).

| Bagian | Isi |
|---|---|
| Statistik umum | Jumlah dosen aktif, mahasiswa aktif, mata kuliah aktif, jadwal aktif |
| Statistik jadwal | Jumlah & persentase jadwal per hari (Senin–Sabtu) |
| Okupansi ruangan | Total ruangan, tersedia, dipakai, maintenance, persentase ketersediaan |
| Beban mengajar | Total mata kuliah, jadwal, dosen, mahasiswa aktif |

---

### 2.10 Pengaturan Sistem (Admin)

**Controller:** `Settings\SettingsController` — Route: `/settings` GET + `PUT` (middleware `role:admin`).

- Menampilkan seluruh `system_settings` dikelompokkan per key.
- `UpdateSettingsRequest` — **satu-satunya FormRequest yang melakukan pengecekan otorisasi nyata** (`hasRole('admin')`).
- Pengaturan yang dapat diubah: `app_name`, `active_semester`, `session_start`, `session_end`.
- `SettingsService::set()` menggunakan `updateOrCreate` berbasis key unik.

---

## 3. Matriks Hak Akses Route (Aktual)

| Modul / Route | admin | dosen | mahasiswa | Mekanisme |
|---|---|---|---|---|
| `/dashboard` | ✅ | ✅ | ✅ | `auth` + `verified` |
| Master data (`/faculties` … `/courses`) | ✅ | ❌ 403 | ❌ 403 | **middleware `role:admin`** |
| `/schedules` (index/show) | ✅ semua | ✅ hanya `Dipublikasi` miliknya | ✅ hanya `Dipublikasi` prodi/semesternya | `auth` + filter di `ScheduleController::index()` |
| `/schedules` (create/store/edit/update/destroy) + conflict/apply/publish | ✅ | ❌ 403 | ❌ 403 | **middleware `role:admin`** |
| `/auto-schedule` (index/run/show/approve/discard) | ✅ | ❌ 403 | ❌ 403 | **middleware `role:admin`** |
| `/calendar` | ✅ kelola | ✅ lihat | ✅ lihat | `auth` |
| `/announcements` | ✅ kelola | ✅ lihat | ✅ lihat | `auth` |
| `/notifications` | ✅ | ✅ | ✅ | `auth` (scope per user; hanya index + mark-read/mark-all-read) |
| `/search` | ✅ | ✅ | ✅ | `auth` |
| **`/reports`** | ✅ | ❌ 403 | ❌ 403 | **middleware `role:admin`** |
| **`/settings`** | ✅ | ❌ 403 | ❌ 403 | **middleware `role:admin`** + FormRequest |

> Catatan: sejak perbaikan T3 (keputusan G5), master data dan seluruh operasi tulis penjadwalan dilindungi **`role:admin` di level HTTP**, bukan lagi sekadar filter tampilan. Middleware `permission` tetap terdaftar di `bootstrap/app.php` namun belum diterapkan pada route. Rincian keamanan dibahas di [06-autentikasi-dan-otorisasi.md](06-autentikasi-dan-otorisasi.md).

---

## 4. Ringkasan Route

| Kategori | Jumlah (perkiraan) |
|---|---|
| Route autentikasi (Breeze) | 13 |
| Route dashboard, search, profile | 6 |
| Route master data (6 resource × 6) | 36 |
| Route penjadwalan (resource + 3 custom) | 11 |
| Route penyusunan jadwal otomatis | 5 |
| Route kalender | 4 |
| Route pengumuman | 6 |
| Route notifikasi | 4 |
| Route reports & settings | 3 |
| **Total** | **±88 route** |

---

## Referensi

- `routes/web.php` & `routes/auth.php` — peta route lengkap
- `app/Http/Controllers/**` — 25+ controller
- `app/Http/Requests/**` — 22 FormRequest
- `app/Services/**` — 17 service
