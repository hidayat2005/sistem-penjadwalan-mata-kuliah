# 📚 Rangkuman & Panduan Belajar
## Implementasi Algoritma Greedy — Sistem Penjadwalan Akademik

> Dokumen ini menjelaskan **setiap perubahan** yang dibuat, **mengapa** dilakukan, dan **bagaimana cara kerjanya** agar Anda bisa memahami dan mengembangkannya sendiri.

---

## 🗂️ Daftar File yang Dibuat/Diubah

| No | File | Aksi | Keterangan |
|---|---|---|---|
| 1 | `database/migrations/2026_10_06_000001_create_konflik_jadwal_table.php` | **BARU** | Tabel menyimpan konflik |
| 2 | `database/migrations/2026_10_06_000002_create_rekomendasi_jadwal_table.php` | **BARU** | Tabel output Greedy |
| 3 | `database/migrations/2026_10_06_000003_create_histori_jadwal_table.php` | **BARU** | Tabel audit trail |
| 4 | `database/migrations/2026_10_06_000004_add_publikasi_columns_to_schedules.php` | **BARU** | Kolom baru di schedules |
| 5 | `app/Models/KonflikJadwal.php` | **BARU** | Model Eloquent |
| 6 | `app/Models/RekomendasiJadwal.php` | **BARU** | Model Eloquent |
| 7 | `app/Models/HistoriJadwal.php` | **BARU** | Model Eloquent |
| 8 | `app/Models/Schedule.php` | **DIUBAH** | Tambah relasi & kolom baru |
| 9 | `app/Services/Academic/GreedySchedulingService.php` | **BARU** | ⭐ INTI ALGORITMA GREEDY |
| 10 | `app/Http/Controllers/Academic/ScheduleController.php` | **DIUBAH** | Integrasi Greedy |
| 11 | `app/Providers/RepositoryServiceProvider.php` | **DIUBAH** | Daftarkan service baru |
| 12 | `routes/web.php` | **DIUBAH** | 3 route baru |
| 13 | `resources/views/academic/conflict.blade.php` | **BARU** | UI halaman rekomendasi |

---

## 📦 BAGIAN 1: Database — Migration

### Apa itu Migration?

Migration adalah cara Laravel mengelola struktur database menggunakan kode PHP, bukan SQL langsung. Keuntungannya:
- Bisa di-*rollback* (dibatalkan) jika ada kesalahan
- Semua anggota tim punya database yang sama
- Tercatat dalam version control (Git)

**Cara membuat migration baru:**
```bash
php artisan make:migration create_nama_tabel_table
```

**Cara menjalankan migration:**
```bash
php artisan migrate
```

**Cara membatalkan migration terakhir:**
```bash
php artisan migrate:rollback
```

---

### File 1: `create_konflik_jadwal_table.php`

**Tujuan:** Menyimpan setiap konflik yang ditemukan saat jadwal ditambah/diedit.

```php
Schema::create('konflik_jadwal', function (Blueprint $table) {
    $table->id();                          // Primary key auto-increment
    $table->foreignId('schedule_id')       // FK ke tabel schedules
          ->constrained('schedules')
          ->cascadeOnDelete();             // Jika jadwal dihapus, konfliknya ikut terhapus
    
    $table->enum('jenis_konflik', ['Dosen', 'Ruangan', 'Waktu']);
    // enum = kolom dengan pilihan terbatas, mirip dropdown
    
    $table->text('deskripsi');             // Penjelasan konfliknya apa
    
    $table->enum('status_konflik', ['Terdeteksi', 'Diselesaikan', 'Diabaikan'])
          ->default('Terdeteksi');         // Status awal selalu "Terdeteksi"
    
    $table->foreignId('conflicting_schedule_id')
          ->nullable()                     // Boleh kosong
          ->constrained('schedules')
          ->nullOnDelete();               // Jika jadwal yg konflik dihapus, set null (bukan cascade)
    
    $table->timestamps();                  // created_at & updated_at otomatis
});
```

> **Yang perlu dipahami:**
> - `foreignId` = shortcut untuk kolom `BIGINT UNSIGNED` yang menjadi FK
> - `constrained()` = otomatis buat constraint ke tabel yang sesuai
> - `cascadeOnDelete` vs `nullOnDelete` = perbedaan perilaku saat data induk dihapus

---

### File 2: `create_rekomendasi_jadwal_table.php`

**Tujuan:** Menyimpan **output Algoritma Greedy** — daftar alternatif jadwal beserta skornya.

```php
Schema::create('rekomendasi_jadwal', function (Blueprint $table) {
    $table->id();
    $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
    $table->foreignId('konflik_id')->nullable()->constrained('konflik_jadwal')->nullOnDelete();
    
    // Alternatif yang direkomendasikan:
    $table->foreignId('ruang_alternatif_id')->nullable()->constrained('rooms')->nullOnDelete();
    $table->enum('hari_alternatif', ['Senin', 'Selasa', ...])->nullable();
    $table->time('jam_mulai_alternatif')->nullable();
    $table->time('jam_selesai_alternatif')->nullable();
    
    // Hasil Greedy:
    $table->decimal('skor', 5, 2)->default(0);
    // decimal(5,2) = maksimal 999.99 — cukup untuk skor 0-100
    
    $table->json('detail_skor')->nullable();
    // JSON = menyimpan object/array, contoh:
    // {"kapasitas_ruangan": 28.5, "efisiensi_waktu": 20.0, ...}
    
    $table->text('alasan');                // Penjelasan readable untuk admin
    $table->unsignedTinyInteger('urutan'); // 1 = terbaik, 2 = kedua, dst.
    $table->enum('status_pilihan', ['Menunggu', 'Dipilih', 'Ditolak'])->default('Menunggu');
    $table->timestamps();
});
```

> **Yang perlu dipahami:**
> - `json()` di Laravel otomatis cast ke array/object PHP jika kita set `$casts` di Model
> - `decimal(5, 2)` = 5 digit total, 2 di belakang koma
> - `unsignedTinyInteger` = angka 0-255, cocok untuk urutan yang tidak butuh angka besar

---

### File 3: `create_histori_jadwal_table.php`

**Tujuan:** Audit trail — mencatat setiap perubahan jadwal (siapa, kapan, apa yang berubah).

```php
Schema::create('histori_jadwal', function (Blueprint $table) {
    $table->id();
    $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
    $table->unsignedSmallInteger('versi')->default(1); // versi 1, 2, 3, ...
    $table->json('data_lama')->nullable();  // snapshot data SEBELUM diubah
    $table->json('data_baru')->nullable();  // snapshot data SESUDAH diubah
    $table->enum('aksi', ['Dibuat', 'Diubah', 'Dihapus', 'Dipublikasi', ...]);
    $table->text('keterangan')->nullable();
    $table->timestamps();
});
```

> **Yang perlu dipahami:**
> - Pola ini disebut **Audit Log Pattern** — sangat umum di sistem enterprise
> - Menyimpan snapshot JSON lengkap memungkinkan kita melihat *state* data di masa lalu

---

### File 4: `add_publikasi_columns_to_schedules.php`

**Tujuan:** Menambah kolom ke tabel yang sudah ada (bukan membuat tabel baru).

```php
// Pola: Schema::table (bukan Schema::create)
Schema::table('schedules', function (Blueprint $table) {
    $table->enum('publikasi_status', ['Draft', 'Final', 'Dipublikasi'])
          ->default('Draft')
          ->after('status');      // Posisikan setelah kolom 'status'
    
    $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete()
          ->after('publikasi_status');
    
    $table->timestamp('published_at')->nullable()->after('published_by');
});
```

> **Yang perlu dipahami:**
> - `Schema::table` = *alter* tabel yang sudah ada
> - `Schema::create` = membuat tabel baru
> - Tiga status ini mengikuti **Activity Diagram**: Draft → Final → Dipublikasi

---

## 🏗️ BAGIAN 2: Model Eloquent

### Apa itu Model Eloquent?

Model adalah kelas PHP yang merepresentasikan satu tabel di database. Dengan Eloquent ORM, Anda bisa berinteraksi dengan database menggunakan PHP biasa tanpa nulis SQL.

```bash
# Cara membuat model:
php artisan make:model NamaModel

# Sekalian dengan migration:
php artisan make:model NamaModel -m
```

---

### Perubahan di `app/Models/Schedule.php`

Tambahan yang dilakukan:

```php
// Tambah ke $fillable:
'publikasi_status', 'published_by', 'published_at'

// Tambah ke $casts:
'published_at' => 'datetime'

// Tambah relasi baru:
public function konflikJadwal()
{
    return $this->hasMany(KonflikJadwal::class, 'schedule_id');
}

// Tambah computed property (Accessor):
public function getHasActiveConflictAttribute(): bool
{
    return $this->konflikJadwal()
        ->where('status_konflik', 'Terdeteksi')
        ->exists();
}
// Cara pakai: if ($schedule->has_active_conflict) { ... }
```

---

## ⚙️ BAGIAN 3: Algoritma Greedy — Service

### File: `GreedySchedulingService.php`

**Ini adalah file terpenting dalam skripsi Anda.** Berikut penjelasan setiap bagian:

### Konstanta Bobot

```php
private const BOBOT_KAPASITAS_RUANGAN  = 35.0;  // 35%
private const BOBOT_EFISIENSI_WAKTU    = 25.0;  // 25%
private const BOBOT_BEBAN_DOSEN        = 20.0;  // 20%
private const BOBOT_TIPE_RUANGAN       = 15.0;  // 15%
private const BOBOT_PREFERENSI_HARI    = 5.0;   // 5%
// Total = 100%
```

### Step 1 — Deteksi Konflik

```php
public function detectConflicts(array $data, ?int $excludeId = null): array
```

**Logika overlap waktu:**
```
Jadwal A: 08:00 - 10:00
Jadwal B: 09:00 - 11:00  → OVERLAP
Jadwal B: 10:00 - 12:00  → TIDAK overlap

Query SQL:
- start_time B di dalam range A
- end_time B di dalam range A
- A sepenuhnya di dalam B
```

### Step 2 — Generate Kandidat (3 Strategi)

| Strategi | Yang Diubah | Contoh |
|---|---|---|
| **A** | Ganti Ruangan | Tetap Senin 08:00, pindah ke Ruang B203 |
| **B** | Geser Jam | Tetap Senin di A101, tapi jam 10:00-12:00 |
| **C** | Ganti Hari | Tetap 08:00 di A101, tapi hari Rabu |

### Step 3 — Greedy Scoring

```
Skor = Σ (nilai_kriteria / 100) × bobot

Kapasitas Ruangan: min(100, mahasiswa/kapasitas × 100) × 0.35
Efisiensi Waktu:   lookup tabel jam × 0.25
Beban Dosen:       (100 - jumlah_jadwal × 10) × 0.20
Tipe Ruangan:      match MK vs tipe ruang × 0.15
Preferensi Hari:   lookup tabel hari × 0.05

Total max = 35 + 25 + 20 + 15 + 5 = 100
```

### Step 4 — Simpan & Terapkan

```php
// Simpan ke DB
$this->greedyService->saveConflictsAndRecommendations($scheduleId, $conflicts, $ranked);

// Terapkan pilihan admin
$this->greedyService->applyRecommendation($scheduleId, $rekomendasiId);
```

---

## 🎮 BAGIAN 4: Alur Controller (Flow Diagram)

```
Admin Input Jadwal → store()
         ↓
  detectConflicts()
         ↓
  Ada konflik?
   /          \
  YA           TIDAK
  ↓              ↓
create(Draft)  create(Final)
  ↓              ↓
generateCandidates()  redirect index ✓
  ↓
evaluateCandidates()  ← GREEDY
  ↓
saveConflictsAndRecommendations()
  ↓
redirect conflict.blade.php
  ↓
Admin pilih rekomendasi
  ↓
applyRecommendation()
  ↓
Jadwal jadi Final → Admin publish → Dipublikasi ✓
```

---

## 🛣️ BAGIAN 5: Routes Baru

```php
// 3 route tambahan untuk Greedy pipeline:

GET  /schedules/{id}/conflict
     → Tampilkan halaman konflik + rekomendasi
     → route('schedules.conflict', $id)

POST /schedules/{id}/apply-recommendation
     → Terapkan rekomendasi yang dipilih admin
     → route('schedules.apply-recommendation', $id)

POST /schedules/{id}/publish
     → Publikasikan jadwal (Final → Dipublikasi)
     → route('schedules.publish', $id)
```

---

## 📖 Istilah Teknis untuk Skripsi

| Istilah | Penjelasan |
|---|---|
| **Algoritma Greedy** | Algoritma yang memilih solusi optimal lokal di setiap langkah tanpa backtracking |
| **Fungsi Objektif** | Fungsi yang dihitung untuk menilai kualitas solusi (skor multi-kriteria) |
| **Feasibility Check** | Verifikasi bahwa kandidat tidak melanggar constraint (tidak ada konflik) |
| **Weighted Scoring** | Penilaian dengan bobot berbeda untuk setiap kriteria |
| **Repository Pattern** | Memisahkan logika akses database dari logika bisnis |
| **Service Layer** | Lapisan berisi logika bisnis aplikasi |
| **Dependency Injection** | Menyuntikkan dependensi ke dalam kelas dari luar (otomatis oleh Laravel) |
| **Singleton** | Satu instance kelas dipakai untuk seluruh request |
| **Eloquent ORM** | Library Laravel untuk database menggunakan PHP object |
| **Audit Log** | Pencatatan setiap perubahan data untuk keperluan tracking |
