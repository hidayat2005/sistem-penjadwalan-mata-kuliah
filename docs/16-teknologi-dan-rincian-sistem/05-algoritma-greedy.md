# 05 — Algoritma Greedy untuk Penjadwalan Perkuliahan

Dokumen ini menjelaskan secara mendalam **algoritma Greedy** yang menjadi fitur inti skripsi: deteksi konflik jadwal, generasi kandidat alternatif, formula penilaian (skoring), pemilihan rekomendasi terbaik, dan penerapannya. Seluruh penjelasan berdasarkan implementasi aktual di `app/Services/Academic/GreedySchedulingService.php` (±709 baris kode).

---

## 1. Latar Belakang & Ruang Lingkup

### 1.1 Masalah

Penjadwalan perkuliahan manual di perguruan tinggi rawan terhadap:

- **Bentrok ruangan** — dua kelas dijadwalkan di ruangan yang sama pada waktu bersamaan.
- **Bentrok dosen** — satu dosen dijadwalkan mengajar dua kelas secara bersamaan.
- **Ketidakseimbangan beban** — dosen terlalu padat atau ruangan tidak optimal (kapasitas kurang, tipe ruangan tidak cocok).

### 1.2 Solusi

Sistem menerapkan **algoritma Greedy (serakah)** — algoritma heuristik yang pada setiap langkah memilih opsi **lokal terbaik** (kandidat dengan skor tertinggi) tanpa mengeksplorasi seluruh ruang pencarian. Keunggulan Greedy untuk konteks ini:

| Keunggulan | Keterangan |
|---|---|
| **Cepat** | Kompleksitas rendah; menghasilkan rekomendasi secara real-time saat admin mengisi form |
| **Interpretable (transparan)** | Setiap rekomendasi disertai skor, rincian skor per kriteria, dan alasan dalam bahasa manusia |
| **Human-in-the-loop** | Sistem merekomendasikan **top-3 pilihan**, admin yang memutuskan akhir — bukan solusi otomatis penuh |
| **Mudah dievaluasi** | Skor 0–100 memungkinkan analisis kuantitatif (KPI: rerata skor rekomendasi yang diterima) |

> Penting: algoritma ini **bukan optimizer jadwal global** (seperti Genetic Algorithm untuk membuat seluruh tabel jadwal sekaligus), melainkan **rekomendator perbaikan (conflict-repair) per jadwal** — ketika sebuah jadwal baru menyebabkan bentrok, sistem menawarkan slot alternatif terbaik.

---

## 2. Posisi dalam Sistem

| Komponen | Lokasi | Peran |
|---|---|---|
| Inti algoritma | `app/Services/Academic/GreedySchedulingService.php` | Deteksi konflik, generasi kandidat, skoring, penerapan rekomendasi |
| Orkestrator | `app/Http/Controllers/Academic/ScheduleController.php` | `store()`, `update()`, `conflict()`, `applyRecommendation()`, `publish()` |
| Tabel output | `konflik_jadwal`, `rekomendasi_jadwal` | Penyimpanan hasil deteksi & rekomendasi |
| Tabel audit | `histori_jadwal` | Riwayat versi setiap perubahan jadwal |
| Registrasi DI | `RepositoryServiceProvider` | `singleton(GreedySchedulingService::class, ...)` |
| UI | `resources/views/academic/conflict.blade.php` | Halaman konflik & pemilihan rekomendasi |

---

## 3. Input Algoritma

Data masukan berasal dari form validasi (`StoreScheduleRequest` / `UpdateScheduleRequest`):

| Field | Tipe | Nilai |
|---|---|---|
| `course_id` | int | ID mata kuliah |
| `lecturer_id` | int | ID dosen pengampu |
| `room_id` | int | ID ruangan |
| `semester_id` | int | ID semester |
| `day` | enum | `Senin` … `Sabtu` |
| `start_time` | time (H:i) | Jam mulai (contoh `08:00`) |
| `end_time` | time (H:i) | Jam selesai (wajib setelah `start_time`) |
| `class_name` | varchar(10) | Nama kelas |
| `status` | enum | `Aktif` / `Dipesan` |
| `notes` | text | opsional |

Tambahan saat **update**: `$excludeId` (ID jadwal yang sedang diedit — agar tidak dianggap bentrok dengan dirinya sendiri).

---

## 4. Tahapan Algoritma

Algoritma berjalan dalam **5 tahap berurutan**:

```
┌──────────────────────────────────────────────────────────┐
│ TAHAP 1: DETEKSI KONFLIK (detectConflicts)               │
│   → 0, 1, atau 2 konflik (Ruangan / Dosen)               │
└────────────────────────┬─────────────────────────────────┘
                         ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 2: GENERASI KANDIDAT (generateCandidates)          │
│   → Strategi A (ganti ruangan), B (geser jam),           │
│     C (ganti hari) — semua slot yang LOLOS feasibility   │
└────────────────────────┬─────────────────────────────────┘
                         ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 3: EVALUASI & SKORING (evaluateCandidates)         │
│   → Skor 0–100 per kandidat (5 kriteria berbobot)        │
│   → Urut descending (greedy) → de-duplikasi → TOP-3     │
└────────────────────────┬─────────────────────────────────┘
                         ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 4: PENYIMPANAN (saveConflictsAndRecommendations)   │
│   → DB::transaction → tabel konflik_jadwal &             │
│     rekomendasi_jadwal (status 'Menunggu')               │
└────────────────────────┬─────────────────────────────────┘
                         ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 5: PENERAPAN (applyRecommendation) — oleh admin    │
│   → Jadwal diperbarui, konflik 'Diselesaikan',           │
│     histori versi dicatat                                │
└──────────────────────────────────────────────────────────┘
```

---

## 5. Tahap 1 — Deteksi Konflik

**Metode:** `detectConflicts(array $data, ?int $excludeId = null): array`

Dua pemeriksa independen dijalankan, masing-masing mengembalikan **konflik pertama** yang ditemukan (dengan eager loading `course`, `lecturer`, `room`):

### 5.1 Pemeriksa Ruangan (`checkRoomConflict`)

Kondisi bentrok: **hari sama** + **`room_id` sama** + **rentang waktu tumpang tindih**.

### 5.2 Pemeriksa Dosen (`checkLecturerConflict`)

Kondisi bentrok: **hari sama** + **`lecturer_id` sama** + **rentang waktu tumpang tindih**.

### 5.3 Predikat Tumpang Tindih Waktu

Berlaku sama untuk semua pemeriksa. Kandidat `[start, end]` dianggap tumpang tindih dengan jadwal eksis bila:

```
start_time BETWEEN [start, end]
OR end_time   BETWEEN [start, end]
OR (start_time <= start AND end_time >= end)   -- penelusanuran penuh (containment)
```

> Catatan: operator `BETWEEN` bersifat **inklusif**, sehingga kelas berdempetan (misal `…–10:00` lalu `10:00–…`) dianggap tumpang tindih pada detik pergantian. Parameter pengecualian `$excludeId` memastikan jadwal yang sedang diedit tidak dibandingkan dengan dirinya sendiri.

### 5.4 Output Tahap 1

Array berisi 0–2 entri berbentuk:

```php
[
    'type'               => 'Ruangan' | 'Dosen',
    'description'        => '<kalimat penjelasan Bahasa Indonesia>',
    'conflicting_schedule' => Schedule | null,
]
```

---

## 6. Tahap 2 — Generasi Kandidat (Strategi Greedy)

**Metode:** `generateCandidates(array $data, int $semesterId): array`

Sistem menghasilkan kandidat slot alternatif dari **tiga strategi saling eksklusif**, digabung menjadi satu himpunan kandidat:

| Strategi | Dimensi yang Diubah | Deskripsi |
|---|---|---|
| **A — Ganti Ruangan** (`candidatesByOtherRoom`) | Ruangan | Setiap ruangan **aktif** selain ruangan asal, **bukan** `Maintenance`, pada **hari & jam yang sama** |
| **B — Geser Jam** (`candidatesByOtherTime`) | Waktu | Ruangan & hari tetap; mulai dari slot jam baku yang dihasilkan `generateTimeSlots()` (lihat 6.1), kecuali jam mulai asal |
| **C — Ganti Hari** | Hari | Ruangan & jam tetap, dipindah ke hari lain `Senin…Sabtu` |

> Catatan parameter `$semesterId` (temuan R2): diteruskan ke ketiga strategi namun **belum mengubah hasil** karena ruangan bersifat global (tidak difilter per semester). Parameter dipertahankan demi kompatibilitas signature publik dan menjadi penanda semester aktif yang dipakai bila nanti ruangan perlu dibatasi per semester.

### 6.1 Slot Jam Baku (`generateTimeSlots`)

Jam mulai kanonik yang diizinkan:

| Blok Pagi | Blok Siang |
|---|---|
| 07:00, 08:00, 09:00, 10:00, 11:00 | 13:00, 14:00, 15:00, 16:00 |

Aturan: `jam_selesai = jam_mulai + durasi`; kandidat **dibuang** bila jam selesai melebihi **18:00**. Durasi dihitung dari `calculateDurationMinutes()` (selisih `end_time − start_time` dalam menit).

### 6.2 Pemeriksaan Kelayakan (Feasibility)

Setiap kandidat **wajib lolos** dua cek sebelum masuk himpunan:

- `isSlotFree()` — ruangan tersebut tidak punya jadwal lain yang tumpang tindih pada slot tersebut (query `doesntExist` dengan predikat overlap).
- `isLecturerFree()` — dosen tersebut tidak punya jadwal lain yang tumpang tindih pada slot tersebut.

Kandidat yang gagal salah satu cek **dibuang** (tidak pernah dievaluasi). Dengan demikian, semua kandidat yang sampai ke Tahap 3 sudah pasti **bebas konflik**.

### 6.3 Bentuk Kandidat

```php
[
    'strategi'               => 'A' | 'B' | 'C',
    'ruang_alternatif_id'    => ?int,
    'hari_alternatif'        => string,   // 'Senin'…'Sabtu'
    'jam_mulai_alternatif'   => string,   // 'H:i'
    'jam_selesai_alternatif' => string,
    'room'                   => Room,
]
```

> Observasi desain: karena Strategi A mempertahankan waktu yang sama, konflik **dosen** tidak dapat diselesaikan oleh Strategi A (cek `isLecturerFree` selalu gagal) — hanya Strategi B atau C yang mampu. Hal ini konsisten secara logis: mengganti ruangan tidak mengubah ketersediaan dosen.

---

## 7. Tahap 3 — Evaluasi & Penilaian (Skoring)

**Metode:** `evaluateCandidates(array $candidates, array $data, int $topN = 3): array`

### 7.1 Lima Kriteria Berbobot

Setiap kandidat dinilai dengan **5 kriteria** yang sudah dikalikan bobotnya (masing-masing dibulatkan 2 desimal), dijumlahkan menjadi skor akhir **0–100**:

| No | Kriteria | Bobot | Rumus / Logika Nilai Mentah |
|---|---|---|---|
| 1 | **Kapasitas Ruangan** (`kapasitas_ruangan`) | **35%** | `min(100, (perkiraan_mahasiswa / kapasitas_ruangan) × 100)`; **dikurangi 30** bila kapasitas ruangan < jumlah mahasiswa; 0 bila kapasitas 0 |
| 2 | **Efisiensi Waktu** (`efisiensi_waktu`) | **25%** | Tabel preferensi jam mulai (lihat 7.2) |
| 3 | **Beban Dosen** (`beban_dosen`) | **20%** | `max(0, 100 − 10 × (jumlah jadwal dosen tersebut))` — makin sedikit jadwal eksis, makin tinggi skornya |
| 4 | **Tipe Ruangan** (`tipe_ruangan`) | **15%** | Lihat 7.3 |
| 5 | **Preferensi Hari** (`preferensi_hari`) | **5%** | Lihat 7.4 |
| | **Total** | **100%** | `skor = Σ (5 kriteria terbobot)` |

### 7.2 Tabel Preferensi Jam (`PREFERENSI_JAM`)

Nilai mentah efisiensi waktu berdasarkan jam mulai (pagi lebih unggul daripada sore):

| Jam Mulai | 07:00 | 08:00 | 09:00 | 10:00 | 11:00 | 12:00 | 13:00 | 14:00 | 15:00 | 16:00 | 17:00 | 18:00 | Lainnya |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| Nilai | 100 | 100 | 95 | 90 | 85 | 60 | 75 | 70 | 65 | 50 | 40 | 30 | 30 |

### 7.3 Logika Tipe Ruangan (`scoringRoomTypeMatch`)

| Kondisi | Nilai |
|---|---|
| Mata kuliah **praktikum** (nama mengandung `praktik`/`lab` atau kode mengandung `p`) + ruangan **lab** | 100 |
| Mata kuliah **bukan praktikum** + ruangan **kelas** | 100 |
| Ruangan `kelas`/`lab` (kecocokan tidak ideal) | 50 |
| Ruangan lainnya (aula/umum) | 30 |
| Ruangan null | 0 |

### 7.4 Tabel Preferensi Hari (`PREFERENSI_HARI`)

| Hari | Senin | Selasa | Rabu | Kamis | Jumat | Sabtu | Lainnya |
|---|---|---|---|---|---|---|---|
| Nilai | 100 | 90 | 85 | 80 | 60 | 40 | 50 |

### 7.5 Perkiraan Jumlah Mahasiswa (`estimateStudentCount`)

Digunakan pada kriteria kapasitas (35%). Urutan prioritas data:

1. **Mahasiswa yang benar-benar terdaftar** pada jadwal mata kuliah melalui relasi `schedule_student` (`withCount('students')`). Bila satu MK punya beberapa baris jadwal (kelas/sesi berbeda), diambil **nilai maksimum** — bukan penjumlahan — agar tidak menggandakan jumlah.
2. **Fallback cohort**: jumlah mahasiswa aktif (`is_active = true`) dengan `study_program_id` dan `semester` yang sama dengan `semester_number` MK.
3. **Default 30** hanya bila kedua sumber di atas kosong.

> Catatan revisi: implementasi lama keliru memakai `Schedule::find($data['course_id'])` (ID mata kuliah dipakai sebagai ID jadwal) sehingga hampir selalu jatuh ke default 30 dan membuat kriteria kapasitas tidak valid. Bug ini diperbaiki dan diuji pada `SmartAcademic` (temuan **K1**, lihat `tests/Unit/Services/GreedySchedulingServiceTest.php`).

### 7.6 Seleksi Greedy: Urut → De-duplikasi → Top-3

```php
usort($scored, fn($a, $b) => $b['skor'] <=> $a['skor']);  // 1. Urut descending (lokal terbaik dulu)
// 2. De-duplikasi berdasarkan kunci "ruang-hari-jamMulai"
// 3. array_slice($scored, 0, 3)  → ambil 3 teratas
```

Proses **greedy** terletak pada langkah 1–3: dari seluruh kandidat valid, sistem **hanya mempertahankan kandidat dengan skor tertinggi** (pilihan serakah lokal terbaik), tanpa meninjau kombinasi kandidat lain secara global.

### 7.7 Alasan Rekomendasi (`buildReason`)

Setiap rekomendasi diberi **alasan** berupa kalimat Bahasa Indonesia yang menyebutkan strategi, ruangan, hari, dan jam, ditambah poin pendukung untuk kriteria yang melampaui ambang:

| Kriteria | Ambang Poin Pendukung |
|---|---|
| Kapasitas ruangan | ≥ 10 |
| Efisiensi waktu | ≥ 15 |
| Beban dosen | ≥ 10 |
| Tipe ruangan | ≥ 10 |

Fallback bila tidak ada poin pendukung: *"slot ini tersedia tanpa konflik"*.

---

## 8. Tahap 4 — Penyimpanan Hasil

**Metode:** `saveConflictsAndRecommendations(int $scheduleId, array $conflicts, array $candidates): array` — dibungkus **`DB::transaction`** (atomis).

1. Setiap konflik → dibuat baris `konflik_jadwal` dengan `status_konflik = 'Terdeteksi'`, `jenis_konflik` (`Dosen`/`Ruangan`), `deskripsi`, dan `conflicting_schedule_id`.
2. Setiap kandidat berperingkat → dibuat baris `rekomendasi_jadwal`:
   - `skor` (desimal), `detail_skor` (JSON 5 komponen), `alasan`, `urutan` (1, 2, 3), `status_pilihan = 'Menunggu'`.
   - Terkait ke `schedule_id` dan konflik pertama (`konflik_id`).
3. Mengembalikan ID konflik & rekomendasi yang tersimpan.

### Status yang Mungkin

| Tabel | Kolom Status | Nilai |
|---|---|---|
| `konflik_jadwal` | `status_konflik` | `Terdeteksi` → `Diselesaikan` (setelah rekomendasi diterapkan) / `Diabaikan` |
| `rekomendasi_jadwal` | `status_pilihan` | `Menunggu` → `Dipilih` (rekomendasi terpilih) atau `Ditolak` (rekomendasi lain) |

---

## 9. Tahap 5 — Penerapan Rekomendasi

**Metode:** `applyRecommendation(int $scheduleId, int $rekomendasiId): Schedule` — dalam `DB::transaction`:

0. **Validasi kepemilikan**: rekomendasi diambil dengan `RekomendasiJadwal::where('schedule_id', $scheduleId)->findOrFail($rekomendasiId)` — rekomendasi milik jadwal lain ditolak (404). Controller juga memvalidasi hal yang sama lebih awal (`Rule::exists(...)->where(schedule_id ...)` → 422).
1. **Perbarui jadwal**: `room_id`, `day`, `start_time`, `end_time` diambil dari rekomendasi terpilih (dengan fallback `??` bila kolom alternatif null — artinya dimensi tersebut tidak diubah); `publikasi_status` diset `'Final'`.
2. **Tandai rekomendasi terpilih** → `status_pilihan = 'Dipilih'`.
3. **Tolak rekomendasi lain** yang masih `Menunggu` untuk jadwal yang sama → `status_pilihan = 'Ditolak'`.
4. **Selesaikan konflik** jadwal tersebut → semua `konflik_jadwal` berstatus `Terdeteksi` menjadi `'Diselesaikan'`.
5. **Catat log** (`Log::info`) dan kembalikan jadwal segar dengan relasi.

### Alur Lengkap dari Sisi Controller (`ScheduleController`)

```
store()/update()
  ├─ detectConflicts()
  │    ├─ Tanpa konflik → jadwal 'Final' → recordHistory → redirect index
  │    └─ Ada konflik  → jadwal 'Draft' → recordHistory
  │                       → generateCandidates() → evaluateCandidates(3)
  │                       → (update: bersihkan konflik 'Terdeteksi' &
  │                          rekomendasi 'Menunggu' lama di KEDUA cabang)
  │                       → saveConflictsAndRecommendations()
  │                       → redirect halaman conflict
  ├─ conflict($id)            → menampilkan daftar konflik + rekomendasi (urut)
  ├─ applyRecommendation()    → menerapkan pilihan admin → recordHistory
  └─ publish($id)             → 403 bila masih 'Draft' ATAU masih ada konflik
                                 'Terdeteksi'; else 'Dipublikasi'
                                 + published_by/at + recordHistory('Dipublikasi')
```

---

## 10. Histori Perubahan Jadwal (Versioning)

Setiap aksi pada jadwal ditulis ke tabel `histori_jadwal` melalui `ScheduleController::recordHistory()`:

| Aksi | Nilai `aksi` |
|---|---|
| Pembuatan jadwal | `Dibuat` |
| Perubahan jadwal | `Diubah` |
| Penghapusan jadwal | `Dihapus` |
| Publikasi jadwal | `Dipublikasi` |
| Penerapan rekomendasi | tercatat sebagai versi lanjutan dengan keterangan |

Setiap baris berisi `versi` (auto-naik per jadwal: 1, 2, 3, …), `data_lama` & `data_baru` (snapshot JSON), `user_id`, dan `keterangan`. Timeline histori ditampilkan pada halaman detail jadwal (`schedules/show`).

---

## 11. Metrik & Dukungan Analisis (API Baca)

`GreedySchedulingService` menyediakan metode pembantu untuk dashboard/analisis:

| Metode | Fungsi |
|---|---|
| `countActiveConflicts()` | Jumlah konflik aktif (`Terdeteksi`) |
| `countPendingRecommendations()` | Jumlah rekomendasi berstatus `Menunggu` |
| `getActiveConflicts()` | Daftar konflik aktif + relasi, urut terbaru |
| `averageAcceptedScore()` | **Rerata skor rekomendasi yang diterima (`Dipilih`)** — KPI tingkat penerimaan algoritma |
| `calculateDurationMinutes()` | Durasi jadwal dalam menit |
| `generateTimeSlots()` | Slot jam kandidat |
| `calculateDetailScore()` | Skor 5 kriteria (kini `public`, dipakai ulang oleh `AutoScheduleService` dengan nilai dari memori agar tanpa query per kandidat) |
| `estimateCourseStudentCount()` | Estimasi jumlah mahasiswa per MK (K1, kini `public`) |

Metode `generateTimeSlots()`, `calculateDetailScore()`, dan `estimateCourseStudentCount()` dijadikan
`public` untuk dipakai oleh fitur penyusunan jadwal otomatis **tanpa mengubah perilaku** pemanggil lama
(rekomendasi Top-3 tetap memakai 2 argumen dan menyerahkan query ke DB). Rincian fitur tersebut ada di
[08-penyusunan-jadwal-otomatis.md](08-penyusunan-jadwal-otomatis.md).

---

## 12. Contoh Ilustratif Alur

> Sebuah kelas **Pemrograman Web (IF201)** dijadwalkan **Senin 08:00–10:00 di Ruang A-1**. Ruang A-1 ternyata sudah dipakai jadwal lain Senin 08:00–09:30.

1. **Tahap 1** → terdeteksi konflik `Ruangan` (deskripsi: "*Ruangan A-1 sudah digunakan pada hari Senin pukul 08:00–09:30*").
2. **Tahap 2** → kandidat dihasilkan: mis. Strategi A (ruang B-2, C-3, dst. pada jam sama), Strategi B (ruang A-1 pindah ke 09:00/10:00/…/15:00), Strategi C (ruang A-1 pindah hari Selasa/Rabu/…).
3. **Tahap 3** → tiap kandidat dinilai. Contoh hasil:
   | Peringkat | Kandidat | Skor | Alasan (ringkas) |
   |---|---|---|---|
   | 1 | Ruang B-2, Senin 08:00 | 92,50 | Kapasitas memadai, jam pagi optimal, beban dosen rendah |
   | 2 | Ruang C-1, Senin 08:00 | 85,00 | Kapasitas besar, jam pagi optimal |
   | 3 | Ruang A-1, Selasa 08:00 | 78,75 | Slot bebas, hari Selasa cukup baik |
4. **Tahap 4** → 1 baris `konflik_jadwal` + 3 baris `rekomendasi_jadwal` (status `Menunggu`) tersimpan; jadwal status `Draft`; admin dibuka ke halaman konflik.
5. **Tahap 5** → admin memilih peringkat 1 → jadwal menjadi Ruang B-2 Senin 08:00–10:00 (`Final`), konflik `Diselesaikan`, rekomendasi 2 & 3 `Ditolak`, histori versi baru tercatat. Setelah diperiksa, admin menekan **Publikasi** → `Dipublikasi` dan terlihat oleh dosen/mahasiswa.

---

## 13. Kompleksitas & Kinerja

| Aspek | Keterangan |
|---|---|
| Kompleksitas deteksi konflik | O(n) terhadap jadwal pada hari/ruangan/dosen tersebut |
| Jumlah kandidat | ~(#ruangan aktif) + (#slot jam − 1) + 5 hari lain |
| Skoring per kandidat | Beberapa query (`Course`, `Room`, `Lecturer`, `count` jadwal dosen) |
| Hasil | Top-3 deterministik, cepat (< detik) untuk skala ratusan jadwal |

---

## Referensi

- `app/Services/Academic/GreedySchedulingService.php` — implementasi lengkap (±709 baris)
- `app/Services/Academic/AutoScheduleService.php` — penyusunan otomatis satu semester yang memakai ulang helper di atas (±703 baris, lihat [08-penyusunan-jadwal-otomatis.md](08-penyusunan-jadwal-otomatis.md))
- `app/Http/Controllers/Academic/ScheduleController.php` — orkestrasi pipeline
- `app/Models/{KonflikJadwal, RekomendasiJadwal, HistoriJadwal, Schedule}.php`
- `database/migrations/2026_10_06_00000{1,2,3,4}_*.php` — tabel mesin penjadwalan
- `docs/15-dokumen belajar/analisis_sistem_greedy.md` & `panduan_belajar_greedy.md` — dokumen analisis & pembelajaran awal
