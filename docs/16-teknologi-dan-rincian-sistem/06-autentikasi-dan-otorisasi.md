# 06 — Autentikasi, Otorisasi, dan Tata Kelola Keamanan

Dokumen ini menjelaskan implementasi **keamanan sistem** Smart Academic: proses autentikasi pengguna, pembagian peran (RBAC), mekanisme otorisasi, serta audit trail — sesuai kode aktual.

---

## 1. Autentikasi (Laravel Breeze)

Sistem menggunakan **Laravel Breeze** untuk autentikasi berbasis sesi web.

### 1.1 Komponen Autentikasi

| Komponen | Lokasi | Fungsi |
|---|---|---|
| Route auth | `routes/auth.php` | 13 route login/password/verifikasi (**registrasi publik ditutup**) |
| Controller auth | `app/Http/Controllers/Auth/` (9 controller; `RegisteredUserController` tidak lagi dirutekan) | Logika halaman & proses auth |
| `LoginRequest` | `app/Http/Requests/Auth/LoginRequest.php` | Validasi + attempt login + rate limiting |
| Middleware | `auth`, `verified`, `password.confirm`, `signed`, `role`, `permission` | Penjaga route |
| Tabel | `users`, `sessions`, `password_reset_tokens` | Penyimpanan akun & sesi |

### 1.2 Alur Login

```
GET /login  →  form login
POST /login →  LoginRequest::authenticate()
               1. Validasi email & password
               2. RateLimiter: maksimal 5 percobaan per email/IP
                  (event Lockout saat terlampaui)
               3. Auth::attempt() → verifikasi hash bcrypt
               4. Regenerasi session token (anti session fixation)
               5. Redirect ke URL intended atau /dashboard
```

Fitur tambahan login pada `AuthService` (layanan kustom):

- Pengecekan `is_active` user — akun nonaktif ditolak meski password benar.
- Pencatatan `last_login_at` setiap login berhasil.

### 1.3 Fitur Sesi & Password

| Fitur | Implementasi |
|---|---|
| Driver sesi | `database` (tabel `sessions`), lifetime 120 menit |
| "Ingat saya" | Cookie `remember_token` bawaan Laravel |
| Hash password | **Bcrypt** 12 rounds (`BCRYPT_ROUNDS=12`) |
| Lupa password | Broker `Password` → email tautan reset (`MAIL_MAILER=log` saat pengembangan) |
| Reset password | Token di `password_reset_tokens` + rotasi `remember_token` |
| Ganti password | Validasi `current_password` sebelum update |
| Hapus akun | Validasi password terlebih dahulu (`userDeletion` error bag) → hapus user + invalidasi sesi |
| Verifikasi email | Alur signed URL (`signed` + `throttle:6,1`) |

### 1.4 Proteksi Sisi Server

- **Rate limiting login**: 5 percobaan → lockout (mencegah brute force).
- **Rate limiting verifikasi email**: 6 permintaan per menit.
- **Session regeneration** saat login/logout (mencegah session fixation).
- **Soft delete** pada `users` — akun terhapus secara lunak.

---

## 2. Otorisasi Berbasis Peran (RBAC) — Spatie Permission

### 2.1 Tiga Peran Pengguna

| Peran (`role`) | Deskripsi | Representasi UI |
|---|---|---|
| `admin` | Administrator akademik — akses penuh | Menu "Sistem", semua menu master |
| `dosen` | Dosen pengampu | Menu jadwal miliknya |
| `mahasiswa` | Mahasiswa aktif | Menu jadwal program studinya |

Role didefinisikan di `database/seeders/RolePermissionSeeder.php` dan ditempel ke user melalui tabel pivot `model_has_roles` (trait `HasRoles` pada model `User`).

### 2.2 Daftar Permission (±53 Izin)

Izin dinamai pola `modul.aksi`:

| Modul | Permission |
|---|---|
| Dashboard | `dashboard.view`, `dashboard.export` |
| Jadwal | `schedule.view-any`, `schedule.view`, `schedule.create`, `schedule.update`, `schedule.delete`, `schedule.export` |
| Kalender | `calendar.view-any`, `calendar.view`, `calendar.create`, `calendar.update`, `calendar.delete` |
| Ujian | `exam.view-any`, `exam.view`, `exam.create`, `exam.update`, `exam.delete`, `exam.export` |
| Jadwal Dosen/Mahasiswa | `lecturer-schedule.view-any`, `lecturer-schedule.view`, `student-schedule.view` |
| Mata Kuliah | `course.view-any`, `course.view`, `course.create`, `course.update`, `course.delete`, `course.import`, `course.export` |
| Ruangan | `room.view-any`, `room.view`, `room.create`, `room.update`, `room.delete`, `room.export`, `room-status.view`, `room-status.finder` |
| Pengumuman | `announcement.view-any`, `announcement.view`, `announcement.create`, `announcement.update`, `announcement.delete`, `announcement.publish` |
| Notifikasi | `notification.view`, `notification.read`, `notification.delete` |
| Laporan | `report.view`, `report.export` |
| Profil | `profile.view`, `profile.update`, `profile.change-password` |
| Pengaturan | `settings.view`, `settings.update`, `settings.backup`, `settings.restore` |
| Pengguna | `user.view-any`, `user.view`, `user.create`, `user.update`, `user.delete`, `user.assign-role`, `user.remove-role` |
| Log Audit | `audit-log.view` |

### 2.3 Pemberian Izin per Peran

| Peran | Jumlah Permission | Cakupan |
|---|---|---|
| `admin` | Seluruh izin (±53) | Penuh |
| `dosen` | ±20 | Cakupan lihat (view) + profil |
| `mahasiswa` | ±13 | Cakupan lihat (view) + profil |

---

## 3. Mekanisme Penerapan Otorisasi (Aktual)

Sistem menerapkan otorisasi melalui **tiga lapis**:

### 3.1 Middleware Route

Didaftarkan di `bootstrap/app.php`:

```php
$middleware->alias([
    'role'       => \App\Http\Middleware\RoleMiddleware::class,
    'permission' => \App\Http\Middleware\PermissionMiddleware::class,
]);
```

| Middleware | Logika | Penerapan Aktual |
|---|---|---|
| `RoleMiddleware` (`role:admin`) | 403 bila user tidak punya role yang disebutkan | **Master data** (faculties, study-programs, academic-years, buildings, rooms, courses), **operasi tulis jadwal** (create/store/edit/update/destroy, conflict, apply-recommendation, publish), **`/reports`**, **`/settings`** |
| `PermissionMiddleware` (`permission:x`) | 403 bila user tidak punya izin | Terdaftar, **siap dipakai** (belum diterapkan pada route) |

Kedua middleware juga melakukan redirect `login` bila belum autentik, lalu `abort(403)` bila cek gagal.

> Catatan: grup route admin didaftarkan **sebelum** route baca `schedules/{schedule}` agar `schedules/create` tidak tertangkap sebagai parameter `show`. Route baca `schedules.index`/`schedules.show` tetap terbuka untuk semua user terautentikasi (filter visibilitas di controller).

### 1.3 Verifikasi Email

Model `User` meng-`implement` `Illuminate\Contracts\Auth\MustVerifyEmail`, sehingga middleware `verified` benar-benar aktif. Seeder (`AdminSeeder`, `DataSeeder`) mengisi `email_verified_at` untuk akun contoh agar dapat langsung mengakses dashboard.

### 1.4 Registrasi Publik

Registrasi publik **ditutup** (keputusan kebijakan): route GET/POST `/register` dihapus dari `routes/auth.php` → keduanya mengembalikan **404**. Akun dibuat oleh admin melalui seeder/panel internal.

### 3.2 Pengecekan di FormRequest

Satu-satunya FormRequest dengan otorisasi nyata:

```php
// app/Http/Requests/Settings/UpdateSettingsRequest.php
public function authorize(): bool
{
    return $this->user()->hasRole('admin');
}
```

### 3.3 Pengecekan di Controller & Blade (Tampilan)

- `ScheduleController::index()` — menggunakan `$user->hasRole('admin')` untuk menentukan cakupan visibilitas jadwal (admin melihat semua; dosen/mahasiswa hanya `Dipublikasi` milik mereka).
- Operasi tulis jadwal dan seluruh master data dilindungi `role:admin` di level route (bukan hanya tampilan).
- `resources/views/layouts/navigation.blade.php` — `hasRole('admin')` / `hasAnyRole()` untuk menyembunyikan menu master data, laporan, dan pengaturan dari peran lain.
- Halaman akademik (`academic/index`, `academic/show`) — tombol aksi (edit, hapus, publikasi, histori) hanya dirender untuk admin.

---

## 4. Matriks Izin Aktual per Peran

| Kemampuan | admin | dosen | mahasiswa |
|---|---|---|---|
| Lihat dashboard | ✅ | ✅ | ✅ |
| Kelola master data (fakultas, prodi, ruangan, gedung, mata kuliah, tahun akademik) | ✅ | ❌ 403 | ❌ 403 |
| Lihat semua jadwal | ✅ | ❌ (hanya miliknya, `Dipublikasi`) | ❌ (hanya prodi/semesternya, `Dipublikasi`) |
| Buat/ubah/hapus jadwal | ✅ | ❌ 403 | ❌ 403 |
| Tangani konflik & terapkan rekomendasi Greedy | ✅ | ❌ 403 | ❌ 403 |
| Publikasikan jadwal | ✅ | ❌ 403 | ❌ 403 |
| Kelola kalender akademik | ✅ | Lihat saja | Lihat saja |
| Kelola pengumuman | ✅ | Lihat saja | Lihat saja |
| Lihat notifikasi sendiri | ✅ | ✅ | ✅ |
| Pencarian global | ✅ | ✅ | ✅ |
| **Lihat laporan** (`/reports`) | ✅ | ❌ 403 | ❌ 403 |
| **Pengaturan sistem** (`/settings`) | ✅ | ❌ 403 | ❌ 403 |

> Catatan: sejak perbaikan T3 (keputusan G5), otorisasi penjadwalan bersifat **ketat di level HTTP** memakai `role:admin`, tidak lagi hanya filter tampilan. Middleware `permission` tetap tersedia untuk penguatan granular di masa depan.

---

## 5. Visibilitas Data Jadwal per Peran (Detail)

Implementasi di `ScheduleController::index()`:

```
IF user adalah admin:
    tampilkan semua jadwal (opsional filter ?filter=my)
ELSE IF user dosen:
    tampilkan jadwal publikasi_status = 'Dipublikasi'
    AND lecturer_id = milik dosen tersebut
ELSE IF user mahasiswa:
    tampilkan jadwal publikasi_status = 'Dipublikasi'
    AND semester program studi & semester mahasiswa
```

Mekanisme ini memastikan **mahasiswa tidak melihat jadwal lain program studi/semester mereka**, dan **dosen hanya melihat jadwal mengajarnya**.

---

## 6. Audit Trail & Tata Kelola

Sistem memiliki **dua mekanisme audit**:

### 6.1 Audit Log Umum (`audit_logs`)

Dipasang otomatis di `AppServiceProvider::boot()` melalui *model-event closure* pada model:

`Schedule`, `Room`, `Course`, `Announcement`, `Building`, `Faculty` — event `created`, `updated`, `deleted`:

| Kolom yang Diisi | Nilai |
|---|---|
| `user_id` | Pelaku (`auth()->id()`) |
| `action` | `menambahkan` / `memperbarui` / `menghapus` |
| `entity_type` | Label: `Jadwal`, `Ruangan`, `Mata Kuliah`, `Pengumuman`, `Gedung`, `Fakultas` |
| `entity_id` | ID entitas |
| `new_values` | Nama/ID data |

Log ditampilkan sebagai widget "Aktivitas Terakhir" di dashboard (`DashboardService::getRecentActivity()`).

### 6.2 Histori Jadwal Berversi (`histori_jadwal`)

Khusus domain penjadwalan — setiap aksi pada jadwal dicatat lengkap dengan snapshot JSON (`data_lama`/`data_baru`), nomor versi, dan pelaku. Ditampilkan sebagai timeline di halaman detail jadwal. Rincian pada [05-algoritma-greedy.md](05-algoritma-greedy.md) bagian 10.

---

## 7. Rekomendasi Penguatan (Untuk Produksi)

| No | Rekomendasi | Alasan |
|---|---|---|
| 1 | Terapkan middleware `permission` granular (mis. `permission:schedule.create`) | Saat ini route sudah `role:admin`; permission granular menambah fleksibilitas |
| 2 | Tambahkan Laravel Policy per resource (`SchedulePolicy`, dll.) | Otorisasi granular per-model sesuai blueprint (docs/11) |
| 3 | ~~Role default saat registrasi~~ **Selesai (S4):** registrasi publik ditutup | Akun hanya dibuat oleh admin/seeder, tidak ada user tanpa role |
| 4 | ~~Pindahkan pengecekan `publish()` ke middleware~~ **Selesai (T3):** route publish memakai `role:admin`; `publish()` juga menolak bila masih ada konflik `Terdeteksi` (R3) | Pertahanan berlapis |
| 5 | Aktifkan `permission` middleware & uji dengan PHPUnit feature test | Test `role:admin` sudah ada (`ScheduleAuthorizationTest`); permission granular opsional |

---

## Referensi

- `routes/auth.php`, `routes/web.php` — route auth & route terproteksi
- `app/Http/Middleware/RoleMiddleware.php`, `PermissionMiddleware.php`
- `database/seeders/RolePermissionSeeder.php` — definisi role & permission
- `app/Providers/AppServiceProvider.php` — model-event audit logging
- `app/Services/Auth/AuthService.php` — logika login kustom
- `docs/13-authentication/authentication-authorization-blueprint.md` — blueprint awal
