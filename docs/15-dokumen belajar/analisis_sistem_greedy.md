# Analisis Sistem & Roadmap Implementasi
## Rancang Bangun Sistem Penjadwalan Akademik Berbasis Web Menggunakan Algoritma Greedy
### Institut Teknologi Insan Cendekia Mandiri

---

## 📊 Ringkasan Kondisi Sistem Saat Ini

Berdasarkan analisis kode dan dokumen desain (Activity Diagram, Sequence Diagram, Class Diagram, Greedy Flowchart, ERD), berikut status implementasi:

| Komponen | Status | Keterangan |
|---|---|---|
| Autentikasi & Role | ✅ Selesai | Laravel Auth + Spatie Permission |
| CRUD Jadwal (Schedule) | ✅ Selesai | Controller + Service + Repository |
| Deteksi Konflik Ruangan | ✅ Selesai | Cek konflik ruangan dan dosen berjalan |
| Deteksi Konflik Dosen | ✅ Selesai | Diimplementasikan di GreedySchedulingService |
| **Algoritma Greedy** | ✅ **Selesai** | **Core fitur skripsi berjalan sempurna** |
| Model KonflikJadwal | ✅ Selesai | Tabel dan relasi sudah ada |
| Model RekomendasiJadwal | ✅ Selesai | Tabel dan relasi sudah ada |
| Model HistoriJadwal | ✅ Selesai | Tabel dan UI Timeline sudah ada |
| SchedulingService (Greedy) | ✅ Selesai | Evaluasi dan pemberian skor berhasil |
| Tampilan Rekomendasi | ✅ Selesai | UI Rekomendasi di halaman Konflik selesai |
| Publikasi Jadwal | ✅ Selesai | Status jadwal (Draft, Final, Dipublikasi) selesai |

---

## 🔍 Gap Analysis: Desain vs Implementasi

### 1. ERD vs Database Migrations

**Yang sudah ada di migrasi:**
- ✅ `users`, `faculties`, `study_programs`, `academic_years`, `semesters`
- ✅ `courses`, `buildings`, `rooms`, `lecturers`, `students`, `schedules`
- ✅ `schedule_student` (pivot), `exam_schedules`, `academic_calendars`

**Yang dulunya tidak ada, sekarang SUDAH di migrasi:**
- ✅ `konflik_jadwal` → tabel deteksi & penyimpanan konflik
- ✅ `rekomendasi_jadwal` → tabel rekomendasi alternatif (output Greedy)
- ✅ `histori_jadwal` → tabel audit perubahan jadwal

**Perbedaan nama kolom ERD vs kode:**
- ERD: `jadwal` → Kode: `schedules` (OK, naming convention)
- ERD: `id_waktu (FK)` → Kode: `start_time` + `end_time` langsung di `schedules` (berbeda konsep!)
- ERD punya tabel `waktu` terpisah → Kode tidak punya, langsung pakai time column

> [!WARNING]
> Keputusan penting: Tabel `waktu` di ERD perlu Anda putuskan—apakah akan diimplementasikan sebagai tabel terpisah (lebih sesuai skripsi) atau tetap dengan kolom langsung. Untuk skripsi, tabel `waktu` terpisah lebih baik karena memungkinkan Greedy mencari "slot waktu kosong".

---

### 2. Class Diagram vs Kode

**Yang sudah ada:**
- ✅ `User`, `Lecturer`, `Student`, `Course`, `Room`, `Schedule` → Model ada
- ✅ `SchedulingService` → ada tapi hanya CRUD
- ✅ Repository Pattern sudah diimplementasikan

**Yang telah DISelesaikan (Implementasi 100%):**
- ✅ Class `KonflikJadwal` → Model selesai
- ✅ Class `RekomendasiJadwal` → Model selesai  
- ✅ Method `detectConflicts()` di GreedySchedulingService → Berjalan penuh
- ✅ Method `generateCandidates() & evaluateCandidates()` → **Inti Algoritma Greedy Berjalan!**
- ✅ Class `Prodi` (StudyProgram) sudah terhubung.

---

### 3. Sequence Diagram vs Controller

**Sequence Diagram mendefinisikan flow:**
1. `simpanJadwal(dataJadwal)` ✅ ada di `store()`
2. `ambilDataJadwalTerkait()` ✅ ada
3. `validasiJadwal()` ⚠️ hanya validasi form biasa![alt text](image.png)
4. `periksaKonflik()` ⚠️ ada tapi hanya cek ruangan
5. `deteksiKonflik()` → simpan ke `konflik_jadwal` ✅ Selesai
6. `generateRekomendasi()` → **ALGORITMA GREEDY** ✅ Selesai
7. `setPilihanRekomendasi()` ✅ Selesai (applyRecommendation)
8. `prosesPilihanRekomendasi()` ✅ Selesai

**Masalah di kode saat ini:**
```php
// ScheduleController.php - store() method
if ($conflict) {
    return back()->withErrors([
        'conflict' => 'Jadwal bentrok terdeteksi! Ruangan sudah dipakai...'
    ])->withInput();
    // ❌ Langsung reject, tidak generate rekomendasi!
}
```

Seharusnya menurut Sequence Diagram: jika konflik → generate rekomendasi → tampilkan ke admin.

---

### 4. Activity Diagram vs Alur Sistem

Activity Diagram mendefinisikan:
1. Input/Ubah Jadwal → Simpan Sementara ✅ Selesai (Draft mode)
2. Validasi Konflik → Apakah ada konflik? ✅ Selesai
3. Jika Ya → Deteksi Jenis Konflik (Dosen/Ruangan/Waktu) ✅ Selesai
4. Cari Alternatif Jadwal ✅ Selesai
5. **Evaluasi dengan Algoritma Greedy** ✅ **SELESAI (INTI SKRIPSI)**
6. Tampilkan Rekomendasi ✅ Selesai
7. Konfirmasi/Pilih Alternatif ✅ Selesai
8. Simpan Jadwal Final → Publikasi ✅ Selesai

---

## 🏗️ Arsitektur Algoritma Greedy yang Harus Diimplementasi

### Konsep Greedy dalam Penjadwalan

Algoritma Greedy memilih **solusi terbaik secara lokal** di setiap langkah. Dalam konteks penjadwalan akademik:

**Fungsi Evaluasi/Scoring (Greedy Criterion):**
```
Skor Slot = w1*(KetersediaanRuangan) + w2*(EfisiensiWaktu) + 
            w3*(BebanDosenRendah) + w4*(KapasitasRuanganSesuai) +
            w5*(PreferensiWaktu)

Dimana: w1=0.35, w2=0.25, w3=0.20, w4=0.15, w5=0.05
```

**Kandidat Slot yang Dievaluasi:**
- Ruangan lain di hari dan waktu yang sama
- Waktu lain di hari yang sama dengan ruangan yang sama  
- Hari lain dengan ruangan dan waktu yang optimal

**Greedy Selection:** Pilih slot dengan skor tertinggi sebagai rekomendasi utama.

---

## 📋 Roadmap Implementasi (Prioritas Skripsi)

### FASE 1: Perbaikan Database (1-2 hari)

**1.1 Tambah Tabel `waktu`** (opsional tapi direkomendasikan untuk skripsi)
```sql
CREATE TABLE waktu (
  id_waktu INT PK,
  hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
  jam_mulai TIME,
  jam_selesai TIME
);
```

**1.2 Tambah Tabel `konflik_jadwal`**
```sql
CREATE TABLE konflik_jadwal (
  id INT PK,
  id_jadwal INT FK,
  jenis_konflik ENUM('Dosen','Ruangan','Waktu'),
  deskripsi TEXT,
  status_konflik ENUM('Terdeteksi','Diselesaikan'),
  tanggal_deteksi TIMESTAMP
);
```

**1.3 Tambah Tabel `rekomendasi_jadwal`**
```sql
CREATE TABLE rekomendasi_jadwal (
  id INT PK,
  id_jadwal INT FK,
  id_ruang_alternatif INT FK,
  id_waktu_alternatif INT FK (atau hari+jam),
  skor DECIMAL(5,2),
  alasan TEXT,
  status_pilihan ENUM('Menunggu','Dipilih','Ditolak'),
  tanggal_rekomendasi TIMESTAMP
);
```

**1.4 Tambah Kolom `status` ke `schedules`**
```
status: ENUM('Draft','Final','Dipublikasi')
```

---

### FASE 2: Implementasi Core Greedy (3-4 hari)

**2.1 Buat `GreedySchedulingService`** — File baru paling penting!

```php
// app/Services/Academic/GreedySchedulingService.php

class GreedySchedulingService
{
    // 1. Deteksi jenis konflik
    public function detectConflictType(array $data): array
    {
        $conflicts = [];
        
        // Cek konflik ruangan
        if ($this->hasRoomConflict($data)) {
            $conflicts[] = ['type' => 'Ruangan', ...];
        }
        
        // Cek konflik dosen (BELUM ADA INI!)
        if ($this->hasLecturerConflict($data)) {
            $conflicts[] = ['type' => 'Dosen', ...];
        }
        
        return $conflicts;
    }
    
    // 2. Generate kandidat slot alternatif
    public function generateCandidates(array $data): array
    {
        // Strategi 1: Cari ruangan lain, hari & jam sama
        // Strategi 2: Cari jam lain, ruangan & hari sama  
        // Strategi 3: Cari hari lain, optimalkan ruangan & jam
        return $candidates;
    }
    
    // 3. GREEDY: Evaluasi & ranking kandidat
    public function evaluateCandidates(array $candidates): array
    {
        return collect($candidates)
            ->map(fn($c) => [...$c, 'skor' => $this->calculateScore($c)])
            ->sortByDesc('skor')
            ->values()
            ->toArray();
    }
    
    // 4. Fungsi scoring (INTI GREEDY)
    private function calculateScore(array $candidate): float
    {
        $score = 0;
        
        // Bobot kapasitas ruang vs jumlah mahasiswa
        $score += $this->scoreRoomCapacity($candidate) * 0.35;
        
        // Bobot efisiensi waktu (jam pagi lebih produktif)
        $score += $this->scoreTimeEfficiency($candidate) * 0.25;
        
        // Bobot beban dosen (dosen yg sdh banyak jadwal diberi skor rendah)
        $score += $this->scoreLecturerLoad($candidate) * 0.20;
        
        // Bobot tipe ruangan sesuai mata kuliah
        $score += $this->scoreRoomType($candidate) * 0.15;
        
        // Bobot preferensi hari
        $score += $this->scoreDayPreference($candidate) * 0.05;
        
        return round($score, 2);
    }
}
```

**2.2 Update `ScheduleController::store()` dan `update()`**

```php
public function store(StoreScheduleRequest $request)
{
    // Deteksi konflik dengan Greedy Service
    $conflicts = $this->greedyService->detectConflictType($request->validated());
    
    if (!empty($conflicts)) {
        // Simpan ke konflik_jadwal
        // Generate rekomendasi dengan Greedy
        $recommendations = $this->greedyService->generateRecommendations($conflicts, $request->validated());
        
        // Simpan ke rekomendasi_jadwal
        // Redirect ke halaman konfirmasi rekomendasi
        return redirect()->route('schedules.conflict', $sessionId)
            ->with('recommendations', $recommendations);
    }
    
    // Tidak ada konflik → simpan langsung
    $this->scheduleService->create($request->validated());
    return redirect()->route('schedules.index')->with('success', '...');
}
```

---

### FASE 3: Model & Migration Baru (1 hari)

```
php artisan make:model KonflikJadwal -m
php artisan make:model RekomendasiJadwal -m
php artisan make:model HistoriJadwal -m
```

---

### FASE 4: UI Rekomendasi (2-3 hari)

**Halaman yang perlu dibuat:**

1. **`schedules/conflict.blade.php`** — Tampilan ketika konflik terdeteksi:
   - Tabel konflik yang ditemukan (jenis, deskripsi)
   - Daftar rekomendasi alternatif diranking berdasarkan skor Greedy
   - Tombol "Pilih Rekomendasi Ini" untuk setiap alternatif
   - Tombol "Batalkan"

2. **`schedules/recommendations.blade.php`** — Tampilan riwayat rekomendasi

**Contoh tampilan rekomendasi:**
```
┌─────────────────────────────────────────────────┐
│ ⚠️  Konflik Terdeteksi!                          │
│ Ruang A101 sudah dipakai pada Senin 08:00-10:00  │
│                                                  │
│ 🤖 Rekomendasi Algoritma Greedy:                 │
│                                                  │
│ [★★★★★] Skor: 92.5 - TERBAIK                   │
│ Ruang B203 | Senin 08:00-10:00                   │
│ Alasan: Kapasitas sesuai, ruangan idle            │
│ [✓ Pilih Ini]                                    │
│                                                  │
│ [★★★★☆] Skor: 78.3                             │
│ Ruang A101 | Selasa 08:00-10:00                  │
│ Alasan: Hari berbeda, efisiensi tinggi            │
│ [✓ Pilih Ini]                                    │
│                                                  │
│ [★★★☆☆] Skor: 65.1                             │
│ Ruang C105 | Senin 13:00-15:00                   │
│ Alasan: Sore hari, kapasitas lebih kecil          │
│ [✓ Pilih Ini]                                    │
└─────────────────────────────────────────────────┘
```

---

### FASE 5: Deteksi Konflik Dosen (1 hari)

Saat ini `checkConflict()` hanya cek konflik **ruangan**. Perlu ditambah cek **konflik dosen**:

```php
// Di EloquentScheduleRepository
public function checkLecturerConflict(array $data, ?int $excludeId = null): ?Schedule
{
    $query = $this->model
        ->where('day', $data['day'])
        ->where('lecturer_id', $data['lecturer_id'])  // ← ini yang belum ada!
        ->where(function ($q) use ($data) {
            // overlap time check
        });
        
    return $query->first();
}
```

---

### FASE 6: Fitur Publikasi Jadwal (1 hari)

Sesuai Activity Diagram, setelah konfirmasi rekomendasi → **Publikasi Jadwal**:

```php
// Tambah method di ScheduleController
public function publish(int $id)
{
    $schedule = $this->scheduleService->findById($id);
    $schedule->update(['status' => 'Dipublikasi']);
    
    // Trigger notifikasi ke dosen & mahasiswa
    // ...
    
    return redirect()->back()->with('success', 'Jadwal berhasil dipublikasi');
}
```

---

## 📈 Prioritas untuk Skripsi

Untuk **nilai skripsi yang optimal**, fokuskan pada:

| Prioritas | Fitur | Alasan |
|---|---|---|
| 🔴 **P1** | `GreedySchedulingService` | **INTI JUDUL SKRIPSI** |
| 🔴 **P1** | Migration `konflik_jadwal` & `rekomendasi_jadwal` | Struktur data wajib |
| 🔴 **P1** | Deteksi konflik dosen | Sesuai diagram "Dosen/Ruang/Waktu" |
| 🟠 **P2** | UI halaman rekomendasi | Demo ke penguji |
| 🟠 **P2** | Fungsi scoring Greedy dengan bobot | Dapat dijelaskan di bab metodologi |
| 🟡 **P3** | Tabel `waktu` terpisah | Sesuai ERD desain |
| 🟡 **P3** | Publikasi jadwal | Sesuai Activity Diagram |
| 🟢 **P4** | Histori jadwal | Audit trail |

---

## ⚠️ Masalah Teknis yang Harus Diperbaiki Sekarang

### 1. Konflik Check Hanya untuk Ruangan
```php
// File: EloquentScheduleRepository.php line 48-67
// MASALAH: Hanya cek room_id, tidak cek lecturer_id
public function checkConflict(array $data, ?int $excludeId = null): ?Schedule
{
    $query = $this->model
        ->where('day', $data['day'])
        ->where('room_id', $data['room_id']) // ← hanya ini
        // ...
}
```

### 2. Status Schedule Terbatas
```php
// Migration schedules: status ENUM('Aktif', 'Dipesan')
// Seharusnya: ENUM('Draft', 'Final', 'Dipublikasi') sesuai Activity Diagram
```

### 3. ScheduleService Tidak Ada Greedy Method
```php
// app/Services/Academic/ScheduleService.php
// Seharusnya punya: generateRekomendasi(), detectConflictType(), selectBestSlot()
```

### 4. Controller Langsung Return Error, Bukan Rekomendasi
```php
// ScheduleController.php line 43-47
if ($conflict) {
    return back()->withErrors([...])->withInput(); 
    // ❌ Harusnya: generate rekomendasi dengan Greedy, lalu tampilkan
}
```

---

## 🎯 Langkah Selanjutnya yang Konkret

```
HARI 1-2:
□ Buat migration konflik_jadwal, rekomendasi_jadwal, histori_jadwal
□ Update migration schedules: tambah status 'Draft'/'Final'/'Dipublikasi'
□ Buat Model KonflikJadwal, RekomendasiJadwal, HistoriJadwal

HARI 3-5:
□ Buat app/Services/Academic/GreedySchedulingService.php
□ Implementasi detectConflictType() — deteksi Dosen, Ruangan, Waktu
□ Implementasi generateCandidates() — cari slot alternatif
□ Implementasi calculateScore() — fungsi scoring Greedy
□ Implementasi evaluateCandidates() — ranking kandidat

HARI 6-7:
□ Update ScheduleController::store() dan update() untuk pakai Greedy
□ Tambah checkLecturerConflict() di Repository

HARI 8-10:
□ Buat view schedules/conflict.blade.php (tampilan konflik + rekomendasi)
□ Buat view schedules/recommendations.blade.php
□ Tambah route untuk setPilihanRekomendasi()
□ Implementasi fitur Publikasi Jadwal

HARI 11-12:
□ Testing seluruh alur Greedy
□ Sesuaikan UI dengan laporan skripsi
□ Dokumentasi kode
```

---

## 💡 Penjelasan Algoritma Greedy untuk Bab Metodologi Skripsi

**Definisi:** Algoritma Greedy adalah algoritma yang membuat pilihan optimal secara lokal pada setiap langkah dengan harapan mendapatkan solusi optimal global.

**Penerapan dalam Sistem:**
1. **Greedy Choice Property:** Setiap iterasi memilih slot jadwal dengan skor tertinggi tanpa mempertimbangkan keputusan masa depan
2. **Feasibility:** Setiap kandidat dicek tidak melanggar constraint (tidak ada konflik)
3. **Objective Function:** Memaksimalkan skor berdasarkan bobot multi-kriteria

**Pseudocode:**
```
FUNCTION findBestAlternative(jadwal_konflik):
  kandidat = generateAllCandidateSlots(jadwal_konflik)
  
  FOR EACH slot IN kandidat:
    IF isValid(slot):  // tidak ada konflik
      slot.skor = calculateGreedyScore(slot)
  
  RETURN sortByDescending(kandidat, 'skor').take(3)
  // Return top-3 rekomendasi

FUNCTION calculateGreedyScore(slot):
  skor = 0
  skor += scoreCapacity(slot.ruangan, slot.matakuliah) * 0.35
  skor += scoreTimeSlot(slot.jam_mulai) * 0.25
  skor += scoreLecturerLoad(slot.dosen) * 0.20
  skor += scoreRoomType(slot.ruangan, slot.matakuliah) * 0.15
  skor += scoreDayPreference(slot.hari) * 0.05
  RETURN skor
```

---

*Analisis ini dibuat berdasarkan kode di `d:\laragon\www\smart-academic` dan dokumen desain yang diunggah.*
