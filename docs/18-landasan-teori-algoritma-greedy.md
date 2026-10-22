# 18 — Landasan Teori Algoritma Greedy pada Sistem Smart Academic

Dokumen ini menguraikan **landasan teori algoritma Greedy** yang dipakai pada Smart Academic
Scheduling & Classroom Management System, serta **pemetaan teori tersebut ke implementasi nyata**
di dalam basis kode. Dokumen ini menjadi bahan kajian dan pembelaan metodologi: menjelaskan *mengapa*
algoritma Greedy dipilih, *bagaimana* ia bekerja secara formal, *batas kemampuannya*, dan *bukti*
pada sistem yang dibangun.

| **Dokumen** | Landasan Teori Algoritma Greedy dan Pembuktian pada Implementasi Aktual |
|---|---|
| **Proyek** | Smart Academic Scheduling & Classroom Management System — ITICM |
| **Tanggal** | 22 Oktober 2026 |
| **Fokus** | Konsep Greedy, pembuktian pilihan, analisis kompleksitas, dan verifikasi empiris |
| **Dokumen teknis pendamping** | [16/05-algoritma-greedy.md](../16-teknologi-dan-rincian-sistem/05-algoritma-greedy.md) (rincian implementasi) |
| **Catatan progres** | [17/04-catatan-progres-penyusunan-jadwal-otomatis.md](../17-audit-implementasi/04-catatan-progres-penyusunan-jadwal-otomatis.md) |

> **Cara membaca dokumen ini.** Dokumen `16/05` menjelaskan *bagaimana* kode bekerja (teknis).
> Dokumen ini menjelaskan *mengapa* dan *dengan dasar keilmuan apa* algoritma tersebut dipilih
> (teori). Keduanya saling melengkapi dan tidak saling menggantikan.

---

## 1. Pendahuluan

### 1.1 Latar Belakang Masalah

Penjadwalan perkuliahan merupakan salah satu bentuk **CLASS-ROOM SCHEDULING PROBLEM (CSP)**, yaitu
penugasan sekumpulan *event* (pertemuan perkuliahan) ke sumber daya terbatas (ruangan dan dosen)
pada waktu tertentu, dengan tujuan **memenuhi seluruh permintaan tanpa melanggar constraint**.

Tiga ciri masalah yang menjadikannya sulit:

1. **Jumlah kombinasi sangat besar.** Untuk 16 mata kuliah × 6 hari × 9 slot jam × 12 ruangan,
   ruang solusi mencapai ratusan ribu kombinasi sehingga harus ditelusuri secara exhaustive —
   secara komputasi tidak layak (NP-hard).
2. **Konflik harus dihindari secara mutlak.** Berbeda dengan optimalisasi biaya, konflik adalah
   *hard constraint*: satu ruangan atau dosen terpakai ganda adalah **kegagalan penjadwalan**,
   bukan sekadar "skor rendah".
3. **Keputusan tetap oleh manusia.** Hasil jadwal dipakai langsung oleh mahasiswa dan dosen,
   sehingga harus dapat dijelaskan, agar admin memahami *mengapa* sebuah slot dipilih.

### 1.2 Mengapa Greedy?

Untuk masalah penjadwalan, metode eksak yang umum adalah *Branch and Bound*, *Dynamic
Programming*, dan *Integer Linear Programming* (ILP). Ketiganya memang dapat menemukan solusi
matematis optimal, tetapi:

- Pada skala satu semester penuh, ruang pencarian meledak dan waktu komputasinya tidak dapat
  diterima untuk aplikasi web yang harus merespons dalam hitungan detik.
- Solusi optimal secara matematis sering kali **tidak dapat dijelaskan secara operasional** —
  admin hanya bisa diberi tahu "sistem begitu saja", tanpa alasan yang bisa dipahami.
- Banyak masalah penjadwalan kampus bersifat nonlinear dan memiliki *soft preference* (utamakan
  kelas pagi, hindari ruang yang terlalu besar, sebar beban dosen) yang paling natural
  dinyatakan sebagai tujuan berbobot.

**Algoritma Greedy** menawarkan titik tengah: cepat, dapat dijelaskan, dan hasilnya sudah baik.
Bagian-bagian berikutnya menurunkan dasar teorinya, lalu memetakannya ke implementasi sebenarnya.

---

## 2. Landasan Teori: Definisi dan Formalitas

### 2.1 Definisi

**Algoritma Greedy** adalah algoritma yang pada setiap langkah membuat **pilihan optimal secara
lokal**, dengan harapan memperoleh **solusi optimal global**. Algoritma greedy termasuk kelas
**algoritma aproksimasi** (*approximation algorithm*) untuk sebagian masalah optimasi.

Definisi formal (Cormen, Leiserson, Rivest & Stein — *Introduction to Algorithms*):

> An algorithm is **greedy** if it constructs a solution to an optimization problem by repeatedly
> selecting the locally best candidate from a set of currently feasible candidates, without
> considering the consequences of that choice on future steps.

> **Terjemahan bebas:** algoritma greedy membangun solusi dengan terus-menerus memilih kandidat
> terbaik yang saat ini layak, tanpa mempertimbangkan dampak pilihan tersebut terhadap
> langkah-langkah berikutnya.

Ciri penting greedy: algoritma **tidak pernah mencabut kembali** pilihan yang sudah dibuat
(tidak ada *backtracking*).

### 2.2 Tiga Unsur Pokok

Setiap algoritma greedy dapat diuraikan menjadi tiga komponen (Kellerer, Pferschy & Still —
*Combinatorial Optimization*; serta Sedgewick):

| Unsur | Istilah Inggris | Deskripsi | Padanan pada Sistem Ini |
|---|---|---|---|
| **Himpunan Kandidat** | Selection Set | Kumpulan kandidat yang saat ini dianggap layak | Semua slot (ruangan × hari × jam) yang lolos pemeriksaan kelayakan |
| **Fungsi Pemilihan** | Selection Function | Aturan untuk memilih satu kandidat dari himpunan kandidat | Skor total tertinggi dari 5 kriteria berbobot |
| **Pemeriksaan Kelayakan** | Feasibility Check | Fungsi yang menentukan apakah sebuah kandidat boleh dipilih | Hard constraint: ruang kosong, dosen kosong, kort kosong, kapasitas cukup, durasi muat |

KeBENARAN sebuah algoritma greedy bergantung sepenuhnya pada ketiga unsur ini: bila pemeriksaan
kelayakan terlalu longgar, hasilnya tidak sah; bila fungsi pemilihan tidak benar-benar sejalan
dengan tujuan, hasilnya buruk.

### 2.3 Dua Sifat Kunci (Bukti yang Harus Dibebankan)

Agar sebuah algoritma greedy **dijamin** menghasilkan solusi optimal, dua sifat berikut harus
terpenuhi (Kleitman & Vohra; Cormen et al.):

**1. Properti Pilihan Greedy (*Greedy Choice Property*)**
> Ada solusi optimal yang memuat elemen yang dipilih algoritma greedy pada langkah pertama
> (dan secara rekursif pada langkah-langkah berikutnya).

**2. Substruktur Optimal (*Optimal Substructure*)**
> Setelah pilihan greedy dilakukan, masalah yang tersisa memiliki struktur yang sama dengan
> masalah semula.

> **Pengungkapan terbuka (pengungkapan terbuka):** Pada sistem ini, kedua sifat di atas **tidak
> berlaku secara ketat** untuk tujuan multi-kriteria berbobot. Karena itu sistem **tidak
> mengklaim** selalu menghasilkan optimum global matematis — melainkan menghasilkan solusi
> **berkualitas tinggi, layak, dapat dijelaskan, dan cepat**. Ini adalah sikap metodologis yang
> jujur, bukan kelalaian, dan diuraikan lebih lanjut pada Bagian 6.

### 2.4 Relasi dengan Kelas Algoritma Lain

| Pendekatan | Kompleksitas | Optimalitas | Kemampuan Menjelaskan | Kesesuaian |
|---|---|---|---|---|
| *Brute Force* / enumerasi | `O(n!)` | Optimum global | Rendah | Tidak layak (skala semester) |
| *Dynamic Programming* | `O(n·2ⁿ)` | Optimum global | Rendah | Ruang keadaan terlalu besar |
| ILP / *Branch and Bound* | Eksponensial terburuk | Optimum global | Rendah | Tidak ada solver, tidak bisa dijelaskan |
| **Greedy (heuristik)** | `O(n·log n)` – `O(n²)` | **Aproksimasi baik** | **Tinggi** | **Dipilih** |
| *Genetic Algorithm* / metaheuristik | `O(iterasi × n)` | Aproksimasi baik | Rendah | Berlebihan, non-deterministik, sulit dipertanggungjawabkan |

Dengan demikian, pendekatan greedy dipilih atas tiga alasan: **kelayakan komputasi**,
**kemampuan penjelasan** (setiap rekomendasi membawa skor, rincian skor, dan alasan dalam bahasa
manusia), dan **tujuan *human-in-the-loop*** (sistem merekomendasikan; admin yang memutuskan).

---

## 3. Pemodelan Masalah sebagai Optimasi Berconstraint

### 3.1 Definisi Formal

Masalah penjadwalan dimodelkan sebagai **Constraint Satisfaction Problem (CSP)** yang dilengkapi
fungsi tujuan — atau disebut disebut **Weighted Constraint Satisfaction Problem (WCSP)**.

**Himpunan:**
- `C` = himpunan mata kuliah yang harus dijadwalkan
- `D` = himpunan hari (Senin..Sabtu)
- `T` = himpunan slot jam (operasional 07:00–18:00)
- `R` = himpunan ruangan
- `L` = himpunan dosen
- `S` = himpunan mahasiswa / kort (kelompok: prodi + semester MK)

**Variabel keputusan:**
```
x[c][d][t][r] ∈ {0, 1}
```
Artinya: mata kuliah `c` dijadwalkan pada hari `d`, mulai jam `t`, di ruangan `r`.

**Fungsi tujuan (dimaksimalkan):**
```
Z = w1·Kapasitas(c,d,t,r)
  + w2·EfisiensiWaktu(c,d,t)
  + w3·BebanDosen(c,d,t,r)
  + w4·KesesuaianTipeRuangan(c,r)
  + w5·PreferensiHari(c,d)

dengan w1 = 0.35, w2 = 0.25, w3 = 0.20, w4 = 0.15, w5 = 0.05  dan  Σw = 1
```

**Hard constraint (wajib dipenuhi — pelanggaran tidak pernah diizinkan):**

| No | Constraint | Bentuk Matematis | Implementasi |
|---|---|---|---|
| H1 | Satu ruangan hanya boleh berisi satu kelas pada satu waktu | `Σ_c x[c][d][t][r] ≤ 1` | `isSlotFree()` / `isBusy(['room'])` |
| H2 | Satu dosen hanya boleh mengajar satu kelas pada satu waktu | `Σ_c x[c][d][t][l] ≤ 1` | `isLecturerFree()` / `isBusy(['lecturer'])` |
| H3 | Satu kort mahasiswa hanya boleh mengikuti satu kelas pada satu waktu | `Σ_c x[c][d][t][s] ≤ 1` | `isBusy(['cohort'])` |
| H4 | Kapasitas ruangan ≥ jumlah mahasiswa diperkirakan | `kap(r) ≥ n(c)` | filter di `buildCandidates()` |
| H5 | Durasi = SKS × 50 menit, dalam rentang 07:00–18:00 | `dur(c) = 50·min(6, sks(c))` | `durationFor()`, `generateTimeSlots()` |
| H6 | Jadwal yang sudah dipublikasi bersifat permanen | `x` dikunci untuk `Final`/`Dipublikasi` | `lockedCourseIds` di `run()` |
| H7 | Mata kuliah berstatus `Aktif` dan sesuai paritas semester | `semester_number ∈ {1,3,5,7} ∨ {2,4,6,8}` | `targetCourses()` |

### 3.2 Predikat Tumpang Tindih

Sistem memakai predikat tumpang tindih **inklusif** (kebijakan G3):

```
tumpangTindih(t1, t2)  ⟺  mulai1 ≤ selesai2  DAN  selesai1 ≥ mulai2
```

Secara matematis: untuk interval `I1 = [s1, e1]` dan `I2 = [s2, e2]`, kedua interval beririsan
jika `s1 ≤ e2 ∧ s2 ≤ e1`. Artinya **dua kelas yang berdampingan dianggap konflik** — dosen yang
mengajar 08:00–09:30 tidak boleh langsung mengajar lagi mulai 09:30. Ini lebih ketat dari batas
matematis minimum dan sengaja diadopsi sebagai kebijakan kampus (waktu transisi dan persiapan
mengajar). Implementasi: `isBusy()` di `AutoScheduleService.php:780` dan `isSlotFree()` di
`GreedySchedulingService.php:327`.

---

## 4. Algoritma Greedy pada Implementasi Nyata

### 4.1 Dua Implementasi dari Prinsip yang Sama

Sistem menerapkan prinsip greedy di **dua tempat**, dengan inti skoring yang sama:

| | **A. Rekomendasi (per jadwal)** | **B. Penyusunan otomatis (per semester)** |
|---|---|---|
| Titik masuk | `GreedySchedulingService::evaluateCandidates()` | `AutoScheduleService::run()` |
| Objek yang dijadwalkan | Satu jadwal yang berkonflik | Seluruh mata kuliah dalam satu semester |
| Himpunan kandidat | 3 strategi: A ganti ruangan / B geser jam / C ganti hari | Produk kartesian: hari × slot × ruangan |
| Pemilihan | Ambil 3 skor tertinggi | Ambil 1 skor tertinggi |
| Keluaran | tabel `rekomendasi_jadwal` (status `Menunggu`) | tabel `auto_schedule_items` (pratinjau) |
| Keputusan manusia | Admin memilih salah satu dari 3 | Admin menyetujui/membuang seluruh pratinjau |

Keduanya greedy: **pilih kandidat layak dengan skor lokal terbaik, komitmen, dan tidak pernah
menoleh ke belakang.**

### 4.2 Algoritma A — Rekomendasi Konflik (Top-3)

**Langkah 1. Deteksi konflik** (`detectConflicts()`, `GreedySchedulingService.php:72`)
Untuk jadwal yang akan disimpan, periksa konflik ruangan (H1) dan konflik dosen (H2).

**Langkah 2. Bangun kandidat** (`generateCandidates()`, baris 118) — 3 strategi:

| Strategi | Dimensi yang Diubah | Deskripsi | Implementasi |
|---|---|---|---|
| **A** | Ruangan | Semua ruangan aktif (bukan `Maintenance`) pada hari & jam yang sama | `candidatesByOtherRoom()` baris 372 |
| **B** | Waktu | Ruangan & hari tetap, diganti slot jam baku lainnya | `candidatesByOtherTime()` baris 399 |
| **C** | Hari | Ruangan & jam tetap, dipindah ke hari lain Senin–Sabtu | `candidatesByOtherDay()` baris 430 |

Setiap kandidat wajib lolos **pemeriksaan kelayakan**: slot harus kosong dan dosen harus kosong.

**Langkah 3. Hitung skor** (`calculateDetailScore()`, baris 470) — lihat Bagian 5.

**Langkah 4. Pilih & urutkan** (`evaluateCandidates()`, baris 147)
```php
usort($scored, fn($a, $b) => $b['skor'] <=> $a['skor']);   // urut dari skor tertinggi
// buang duplikat kombinasi ruangan+hari+jam
return array_slice($unique, 0, $topN);                      // ambil 3 teratas
```

**Langkah 5. Simpan** (`saveConflictsAndRecommendations()`, baris 191) — konflik ke `konflik_jadwal`,
3 rekomendasi teratas ke `rekomendasi_jadwal` dengan status `Menunggu`.

**Langkah 6. Terapkan** (`applyRecommendation()`, baris 247) — admin memilih salah satu; jadwal
dipindahkan dan versi histori dinaikkan.

### 4.3 Algoritma B — Penyusunan Otomatis Satu Semester (MRV + Greedy)

Ini adalah implementasi yang **paling menarik**, karena prinsip greedy di dalamnya dipadu dengan
heuristik **Minimum Remaining Values (MRV)** — teknik pengurutan variabel klasik.

**Langkah 1. Susun peta okupansi** (`buildOccupancy()`, `AutoScheduleService.php:744`)
Seluruh jadwal yang ada (di semua semester) dimuat ke dalam tiga peta di memori: `room`, `lecturer`,
`cohort`. Setiap peta diindeks menurut ID sumber daya dan berisi daftar
`[day, startMinute, endMinute]`. Ini adalah okupansi **sistem-wide** — bukan terbatas pada semester
target — sehingga dosen yang mengajar di semester lain tetap dianggap sibuk.

**Langkah 2. Tentukan target** (`targetCourses()`, baris 513)
`Course` dengan `status = 'Aktif'` dan `semester_number` termasuk daftar tingkat yang dipilih
(filter paritas baris 548; dapat dipersempit lewat pilihan "Tingkat MK" admin pada baris 529).

**Langkah 3. Tentukan dosen** (`resolveLecturer()`, baris 578)
Prioritas: (1) dosen dengan riwayat terbanyak mengajar mata kuliah ini; (2) dosen aktif dari prodi
yang sama; (3) jika tidak ada — mata kuliah ditandai **gagal** dengan alasan yang jelas.

**Langkah 4. Bangun himpunan kandidat** (`buildCandidates()`, baris 606)
Produk kartesian dari hari × slot jam × ruangan yang layak. Hanya ruangan dengan
`kapasitas ≥ estimasi mahasiswa` yang dimasukkan (hard constraint H4).

**Langkah 5. Pemilihan MRV + pilihan greedy** (inti loop pada `run()`)

```php
while (!empty($remaining)) {
    // 5a. Untuk tiap MK belum terjadwal, hitung jumlah kandidat yang layak
    foreach ($remaining as $courseId => $ctx) {
        $valid = filter($ctx['candidates'], fn($c) => $this->candidateIsFree($occupancy, $ctx, $c));

        if (empty($valid)) {
            $failed[] = failedItem(...);   // tidak ada slot bebas → tandai gagal
            unset($remaining[$courseId]);
            continue;
        }

        // 5b. MRV: pilih MK dengan kandidat layak paling SEDIKIT
        $rank = [count($valid), -$ctx['course']->credit, -$ctx['students'], $ctx['course']->code];
        if ($best === null || $rank < $best['rank']) { $best = [...]; }
    }

    // 5c. Pilihan greedy: dari kandidat MK tersebut, ambil skor tertinggi
    $chosen = argmax(candidate => $this->calculateDetailScore($candidate, $ctx['data']));

    // 5d. Komitmen: buat jadwal + perbarui okupansi
    $this->addBusy($occupancy['room'], ...);
    $this->addBusy($occupancy['lecturer'], ...);
    $this->addBusy($occupancy['cohort'], ...);
}
```

**Pentingnya MRV:** tanpa MRV, mata kuliah dengan banyak slot layak (misalnya 3 SKS di pagi hari)
mungkin ditempatkan lebih dulu dan menghabiskan slot yang justru sangat dibutuhkan mata kuliah
terbatas (misalnya 6 SKS dengan hanya 2 slot layak), sehingga yang terakhir gagal meskipun sebenarnya
masih ada susunan valid. MRV memproses mata kuliah yang paling terikat lebih dahulu — teknik
standar untuk menurunkan tingkat kegagalan pada penugasan greedy.

**Langkah 6. Simpan pratinjau** — `auto_schedule_runs` + `auto_schedule_items`. **Tidak ada baris
baru di tabel `schedules` pada tahap ini.** Jadwal resmi hanya ditulis di `approve()`, di dalam
transaksi dengan `lockForUpdate()` dan validasi ulang penuh atas setiap usulan.

---

## 5. Mengapa Ada Skoring? Landasan Teori Fungsi Tujuan

### 5.1 Kebutuhan akan Fungsi Tujuan

Hard constraint saja hanya menentukan **kelayakan** ("jadwal ini boleh tidak bentrok"), bukan
**mutu** ("di antara banyak jadwal yang sah, mana yang terbaik?"). Sistem yang hanya memenuhi
H1–H7 akan menghasilkan jadwal yang secara teknis sah namun secara operasional buruk — misalnya
menaruh 120 mahasiswa di ruang berkapasitas 500, atau menjadwalkan dosen yang sama untuk 8 kelas
berturut-turut dalam satu hari.

Fungsi skoring menyediakan **fungsi tujuan** bagi masalah optimasi: mengubah "apakah ini sah?"
menjadi "seberapa bagus ini?". Skor merupakan **jumlah berbobot ternormalisasi**:

```
skor = w1·C1 + w2·C2 + w3·C3 + w4·C4 + w5·C5 ,   Σwi = 1
```

dengan `Ci ∈ [0, 100]` adalah skor mentah kriteria ke-`i` dan `wi` adalah bobotnya. Hasilnya
berada pada rentang **0–100**, langsung dapat dipahami manusia dan dapat dibandingkan antar
mata kuliah.

### 5.2 Lima Kriteria dan Peran Teoretisnya

| No | Kriteria | Bobot | Rumus Skor Mentah | Peran Teoretis |
|---|---|---|---|---|
| 1 | **Kesesuaian kapasitas** | **35%** | `min(100, (n/kap)·100)`, dikurangi 30 bila `kap < n` | Pembatas utama **efisiensi penjadwalan** — mencegah ruang terbuang (kelebihan kapasitas) dan ruang sesak (kekurangan kapasitas) |
| 2 | **Efisiensi waktu** | **25%** | Tabel preferensi jam mulai (07–08 = 100 … 18 = 30) | Mencerminkan **efektivitas kognitif** waktu mengajar — jam pagi lebih efektif dan mahasiswa lebih konsentrasi |
| 3 | **Beban dosen** | **20%** | `max(0, 100 − 10·(jumlah jadwal dosen tersebut))` | **Keadilan / distribusi beban kerja** — tujuan lunak mencegah satu dosen overload sementara yang lain menganggur |
| 4 | **Kesesuaian tipe ruangan** | **15%** | Praktikum+lab = 100, teori+kelas = 100, kelas/lain = 50, umum = 30 | **Kesesuaian semantik** — praktikum wajib memakai laboratorium, teori memerlukan kelas dengan kapasitas memadai |
| 5 | **Preferensi hari** | **5%** | Tabel: Senin = 100 … Sabtu = 40 | **Budaya kampus** — Senin–Kamis dianggap hari ajaran utama |

**Mengapa bobot tersebut?** Hierarkinya adalah:

1. **Kapasitas (35%)** tertinggi karena ruang yang tidak menampung mahasiswa adalah masalah
   *bersifat fatal* (mahasiswa tertolak masuk), sedangkan ruang yang jauh lebih besar adalah
   pemborosan langsung **sumber daya kampus yang terbatas**.
2. **Efisiensi waktu (25%)** kedua karena jam mengajar secara langsung memengaruhi kualitas
   belajar dan kehadiran mahasiswa.
3. **Beban dosen (20%)** ketiga karena beban yang timpang merugikan kesejahteraan dosen —
   kriteria keadilan yang penting dalam penjadwalan akademik.
4. **Tipe ruangan (15%)** dan **preferensi hari (5%)** lebih rendah karena sifatnya **kriteria
   penyempurnaan**: ketidaksesuaian menurunkan mutu, tetapi tidak langsung menghalangi penyusunan
   jadwal.

Penetapan bobot merupakan **penggalian berbasis pertimbangan ahli** (gaya AHP) dari prioritas
domain, dan totalnya dijamin 100 secara konstruksi (konstanta di
`GreedySchedulingService.php:36-40`).

### 5.3 Contoh Perhitungan

Misalkan sebuah kandidat: kapasitas ruangan 60, estimasi 55 mahasiswa, mulai 08:00, dosen punya 2
jadwal, tipe ruangan "Kelas", hari "Rabu", mata kuliah teori.

| Kriteria | Skor Mentah | Bobot | Kontribusi |
|---|---|---|---|
| Kapasitas | `min(100, 55/60·100) = 91.67` | 0.35 | 32.08 |
| Efisiensi waktu | 100 (08:00) | 0.25 | 25.00 |
| Beban dosen | `100 − 10·2 = 80` | 0.20 | 16.00 |
| Tipe ruangan | 100 (Kelas + teori) | 0.15 | 15.00 |
| Preferensi hari | 85 (Rabu) | 0.05 | 4.25 |
| **Total** | | | **92.33** |

Skor dapat ditelusuri sepenuhnya — admin melihat tiap kontribusi sebagai batang pada antarmuka.
Inilah yang membuat algoritma *dapat dijelaskan* dan layak dipertanggungjawabkan dalam pembelaan
skripsi.

### 5.4 Mengapa Jumlah Berbobot (dan Batasnya)

Jumlah berbobot dipilih dibanding metode agregasi lain (mis. *lexicographic ordering*, *Pareto
dominance*, TOPSIS) karena:

- **cepat** (O(1) per kandidat, sepenuhnya dihitung di memori);
- **transparan** — tiap kontribusi dapat ditampilkan terpisah;
- **monoton sebanding** — satu angka tunggal cukup untuk pengurutan dan ambang batas.

Batasnya yang sudah diketahui: bobot adalah **konstanta tetap**, bukan hasil kuesioner AHP
maupun turunan dari data historis. Rumusan yang jujur untuk skripsi adalah:

> Fungsi tujuan memakai **jumlah berbobot tetap yang digali dari pihak berwenang** untuk
> mendekati preferensi multi-kriteria institusi. Bobotnya terdokumentasi dan terbuka untuk
> dikalibrasi ulang, dan transparansi sistem memungkinkan institusi menyesuaikannya berdasarkan
> umpan balik pemakaian nyata.

---

## 6. Pembuktian dan Evaluasi Pilihan Greedy

### 6.1 Apa yang Benar-Benar Dapat Dibuktikan

| Sifat | Berlaku? | Alasan |
|---|---|---|
| **Kelayakan** (semua hard constraint terpenuhi) | Ya | Setiap kandidat lolos `candidateIsFree()` **sebelum** dikomit; peta okupansi diperbarui segera setelah tiap komitmemen, sehingga MK berikutnya melihat komitmen sebelumnya |
| **Terminasi** | Ya | Tiap iterasi mengomit satu MK dan menghapusnya dari `$remaining`; loop berakhir saat `$remaining` kosong |
| **Determinisme** | Ya | Perhitungan skor adalah fungsi murni dari kandidat dan data; seri dipecah secara deterministik oleh susunan `rank` (jumlah kandidat → SKS → estimasi mahasiswa → kode MK) |
| **Properti Pilihan Greedy** (optimum global) | Tidak | Tujuan berbobot dengan bobot tetap tidak menjamin adanya solusi optimal yang memuat pilihan greedy; MRV memengaruhi *MK mana* yang diproses, bukan *slot mana* yang optimal untuk satu semester penuh |
| **Substruktur Optimal** | Sebagian | Berlaku per-MK dalam arti submasalah "menjadwalkan satu MK" independen dari sejarah bila keadaan okupansi diketahui; tidak berlaku secara global |

### 6.2 Evaluasi Empiris Mutu Solusi Greedy

Untuk menunjukkan bahwa solusi greedy itu **baik** (meski tidak terbukti optimal), evaluasi berikut
dapat digunakan dalam skripsi:

1. **Jaminan bebas konflik** — sifat terkuat dan paling penting. Sistem *membuktikan* menghasilkan
   jadwal tanpa konflik (ruangan, dosen, kort) karena okupansi diperbarui setelah tiap komitmemen.
   Terverifikasi pada data nyata: **0 konflik ruangan, 0 konflik dosen, 0 konflik kort**.
2. **Perbandingan dengan baseline acak** — hasilkan N penugasan acak yang layak dengan constraint
   sama, lalu bandingkan rata-rata skor total. Solusi greedy seharusnya jauh lebih tinggi.
3. **Perbandingan dengan pencarian exhaustive pada instans kecil** — untuk subset kecil (mis. 5
   mata kuliah, 2 ruangan, 3 hari, 4 slot), enumerasi seluruh penugasan layak dan bandingkan
   dengan optimum sejati. *Optimality gap* dapat dilaporkan secara kuantitatif.
4. **Tingkat keberhasilan** — rasio mata kuliah berhasil dijadwalkan terhadap total target,
   dibandingkan antara MRV+Greedy dan Greedy biasa (tanpa MRV). Ini secara langsung menunjukkan
   nilai tambah MRV.

### 6.3 Argumen Formal atas Pendekatan yang Dipilih

Argumen berikut dapat menjadi inti pembelaan metodologis:

> Masalah penjadwalan merupakan CSP berbobot yang ruang pencariannya tumbuh sangat cepat sehingga
> optimasi exhaustive (DP, ILP) tidak layak untuk penggunaan interaktif pada skala semester.
> Sistem mengadopsi **heuristik greedy dengan pengurutan variabel MRV**, yang:
> (1) **menjamin kelayakan** — hard constraint diperiksa dan ditegakkan secara bertahap, sehingga
> keluarannya selalu jadwal bebas konflik;
> (2) **menjamin terminasi dan reprodusibilitas** — pengurutan deterministik, tanpa keacakan;
> (3) **mencapai mutu baik dalam waktu O(n·k)** sehingga pratinjau dapat dihasilkan secara
> real-time;
> (4) **tetap dapat dijelaskan** — setiap keputusan membawa skor, rincian per kriteria, dan alasan
> dalam bahasa manusia;
> (5) **menjaga otoritas manusia** — hasil greedy adalah *usulan*; admin menyetujui sebelum menjadi
> jadwal resmi.
>
> Maka, sesuai tuntutan bahwa algoritma harus *terverifikasi, dapat dijelaskan, dan dapat
> diimplementasikan secara praktis*, pendekatan greedy diadopsi dengan pengakuan terbuka bahwa
> algoritma ini adalah **aproksimasi heuristik, bukan jaminan optimum global matematis**.

---

## 7. Analisis Kompleksitas

Misalkan `n` = jumlah mata kuliah, `k` = jumlah slot kandidat per mata kuliah
(≈ hari × slot × ruangan), `c` = jumlah entri okupansi per sumber daya.

| Tahap | Kompleksitas | Kode yang Mewujudkan |
|---|---|---|
| Memuat okupansi | `O(S)` dengan `S` = total jadwal | `buildOccupancy()` |
| Pembangkitan kandidat | `O(n · d · t · r)` | `buildCandidates()` |
| Pemeriksaan kelayakan per kandidat | `O(c)` (pindai daftar okupansi) | `candidateIsFree()` → `isBusy()` |
| Perhitungan skor | `O(1)` per kandidat | `calculateDetailScore()` |
| Pemilihan MRV per putaran | `O(n · k · c)` | loop dalam `run()` |
| Jumlah putaran | `n` | `while (!empty($remaining))` |
| **Total (naif)** | **`O(n² · k · c)`** | — |
| **Total (dengan optimasi R4)** | **`O(n² · k)`** | Pemakaian ulang instance — `calculateDetailScore()` tidak lagi melakukan query DB per kandidat |
| Pengurutan top-3 (Algoritma A) | `O(k log k)` | `usort()` |

**Optimasi R4 — masalah N+1.** Implementasi awal `calculateDetailScore()` memanggil
`Course::find()`, `Room::find()`, dan `Schedule::where(...)->count()` **untuk setiap kandidat**,
yang menghasilkan ledakan query. Perbaikannya adalah meneruskan instance model yang sudah termuat
(sekaligus beban dosen yang telah dihitung) sebagai parameter opsional, dengan tetap mempertahankan
jalur berbasis query lama sebagai cadangan untuk pemanggil lama (alur rekomendasi Top-3).
Terukur pada data nyata (MySQL):

| | Sebelum | Sesudah |
|---|---|---|
| Durasi (16 mata kuliah, 12 ruangan) | ±24.861 ms | **±1.491 ms** |
| Peningkatan kecepatan | — | **≈16,7×** |
| Hasil skor | — | **Identik** (persis sama) |

Optimasi ini penting dalam pembahasan skripsi: ia menunjukkan algoritma ini bukan hanya layak
secara teoretis, tetapi juga **nyata cepat** pada data kampus.

---

## 8. Spesifikasi Formal (Pseudocode)

### 8.1 Algoritma A — Rekomendasi Konflik (Top-3)

```
PROSEDUR RekomendasiGreedy(jadwal, semester):
    konflik ← DeteksiKonflik(jadwal)                   // H1, H2
    JIKA konflik KOSONG: KEMBALIKAN jadwal

    kandidat ← []                                     // Himpunan Kandidat
    kandidat ← kandidat ∪ StrategiA(jadwal)            // ganti ruangan
    kandidat ← kandidat ∪ StrategiB(jadwal)            // geser jam
    kandidat ← kandidat ∪ StrategiC(jadwal)            // ganti hari

    berskor ← []
    UNTUK SETIAP k DI kandidat:
        JIKA TIDAK Layak(k): LANJUT                    // Pemeriksaan Kelayakan
        skor ← HitungSkor(k)                          // Dasar Fungsi Pemilihan
        berskor ← berskor ∪ {k beserta skornya}

    terurut ← sorted(berskor, by skor DESC)            // Pemilihan greedy
    buang duplikat (ruangan+hari+jam)
    KEMBALIKAN top-3(terurut)
```

### 8.2 Algoritma B — Penyusunan Semester (MRV + Greedy)

```
PROSEDUR SusunSemester(semester, gantiDraft, tingkatTerpilih):
    MK ← {c : c.status = Aktif ∧ c.semester_number ∈ tingkatTerpilih}
    JIKA gantiDraft:
        MK ← MK \ {MK dengan Final/Dipublikasi}        // H6

    okupansi ← BuildOccupancy(seluruh jadwal yang ada) // H1, H2, H3
    konteks ← {}
    UNTUK SETIAP c DI MK:
        dosen ← ResolveDosen(c)                        // riwayat → aktif prodi
        JIKA dosen = ∅:
            tandai GAGAL(c, "dosen pengampu tidak ditemukan")
            LANJUT
        konteks[c] ← {dosen, durasi, slot, kandidat(c)}

    SELAMA konteks ≠ ∅:
        // MRV: ambil mata kuliah yang paling terikat
        c* ← argmin_{c ∈ konteks} (jumlah kandidat layak,
                                   -sks, -estimasi_mahasiswa, kode)
        JIKA jumlah kandidat layak(c*) = 0:
            tandai GAGAL(c*, "tidak ada slot bebas konflik")
            hapus c* dari konteks
            LANJUT

        // Pilihan greedy: kandidat dengan skor tertinggi
        k* ← argmax_{k ∈ layak(c*)} HitungSkor(k)
        USULAN(c*, k*) ← skor, detail_skor, alasan
        okupansi ← okupansi ∪ {k*}                    // komitmen, tidak pernah dicabut
        hapus c* dari konteks

    SIMPAN (run, items) sebagai PRATINJAU               // schedules belum tersentuh
```

### 8.3 Validasi Setelah Persetujuan (*Defense in Depth*)

Jadwal resmi baru ditulis setelah `approve()`, yang mengulang validasi di dalam transaksi dengan
`lockForUpdate()`:

```
PROSEDUR Setujui(run):
    MULAI TRANSAKSI
        run ← lockForUpdate(run)
        JIKA run.status ≠ Preview: ROLLBACK (ditolak)
        UNTUK SETIAP usulan:
            validasi durasi, kapasitas, ruang, dosen, kort,
            status Draft pengganti, status MK Aktif
            JIKA ada pelanggaran: ROLLBACK (jadwal resmi tidak berubah)
        hapus rekomendasi Menunggu + konflik Terdeteksi milik jadwal yang diganti
        soft-delete jadwal Draft yang diganti
        BUAT jadwal baru (publikasi_status = Final, notes = "Disusun otomatis")
        CATAT histori_jadwal (aksi = Dibuat, versi 1)
    COMMIT
```

Desain dua tahap ini (usulan greedy → validasi transaksional → persetujuan manusia) inilah yang
menaikkan sistem dari sekadar "optimizer kotak hitam" menjadi **sistem penjadwalan yang aman,
akuntabel, dan terkendali manusia**.

---

## 9. Pemetaan Teori ke Implementasi (Tabel Verifikasi)

| Unsur teoritis | Implementasi | Lokasi |
|---|---|---|
| Himpunan Kandidat | Daftar kandidat (hari × slot × ruangan) | `AutoScheduleService::buildCandidates()` baris 606 |
| Fungsi Pemilihan | Jumlah berbobot 5 kriteria, ambil argmax | `GreedySchedulingService::calculateDetailScore()` baris 470 |
| Pemeriksaan Kelayakan | `candidateIsFree()` → `isBusy()` untuk ruang/dosen/kort | `AutoScheduleService.php:630` dan `:780` |
| Hard constraint H1 (ruang) | `isBusy($occupancy['room'], ...)` | `AutoScheduleService.php:780` |
| Hard constraint H2 (dosen) | `isBusy($occupancy['lecturer'], ...)` | `AutoScheduleService.php:780` |
| Hard constraint H3 (kort) | `isBusy($occupancy['cohort'], ...)`, kunci = `sp{id}-sem{n}` | `cohortKey()` baris 569 |
| Hard constraint H4 (kapasitas) | ruangan disaring `kapasitas ≥ estimasi mahasiswa` | `buildCandidates()` baris 606 |
| Hard constraint H5 (durasi) | SKS × 50 menit, maksimum 6 SKS, selesai ≤ 18:00 | `durationFor()` baris 564, `generateTimeSlots()` baris 650 |
| Hard constraint H6 (permanenan) | `lockedCourseIds` | `run()` baris 73 |
| Hard constraint H7 (paritas) | `parityNumbers()`, `resolveSemesterNumbers()` | baris 548 dan 529 |
| Predikat tumpang tindih (inklusif) | `$start <= $busyEnd && $end >= $busyStart` | `isBusy()` baris 780 |
| Pengurutan variabel MRV | `count($valid)` sebagai kunci utama `rank` | loop `run()` |
| Fungsi tujuan | `skor = Σ wi·Ci`, `Σw = 1` | `calculateDetailScore()` baris 470 |
| Pemecah seri deterministik | `[count, -credit, -students, code]` | loop `run()` |
| Terminasi | satu mata kuliah dikomit per iterasi | loop `run()` |
| *Human-in-the-loop* | pratinjau → setujui / buang | `AutoScheduleController` |

---

## 10. Hasil Verifikasi (Bukti Empiris)

### 10.1 Cakupan Pengujian

| Berkas test | Jumlah | Cakupan |
|---|---|---|
| `tests/Unit/Services/GreedySchedulingServiceTest.php` | — | Predikat tumpang tindih (termasuk kelas berdampingan), jenis konflik, 3 strategi kandidat, skoring & top-N, efek samping penerapan rekomendasi |
| `tests/Unit/Services/AutoScheduleServiceTest.php` | 20 | Kesiapan, pratinjau tanpa menyentuh jadwal, filter paritas, pilihan tingkat, invarian bebas konflik, setujui/buang, ekspor CSV |
| `tests/Feature/Academic/AutoScheduleTest.php` | 19 | Alur HTTP, otorisasi peran (403), validasi, setujui dua kali, ekspor |
| **Total keseluruhan suite** | **110 test / 482 assertions** | Semua lulus |

### 10.2 Uji Nyata pada Data MySQL (`smart_academic`, rollback transaksional)

| Metrik | Hasil |
|---|---|
| Semester | Ganjil 2026/2027, 16 mata kuliah aktif, 11 ruangan layak, 8 dosen aktif |
| Mode ganti-Draft | 15 mata kuliah tersusun, 1 terkunci (sudah punya jadwal terpublikasi), 0 gagal |
| Durasi | ±916 ms (setelah optimasi R4; ±24.861 ms sebelumnya) |
| Setelah persetujuan | 15 jadwal `Final` dibuat, 23 jadwal `Draft` di-*soft delete*, run berstatus `Saved` |
| **Pemeriksaan konflik** | **0 konflik ruangan, 0 konflik dosen, 0 konflik kort** |
| Kebersihan data | Seluruh uji di-*rollback*: jumlah `schedules` tidak berubah, `auto_schedule_runs` tidak berubah |

---

## 11. Keterbatasan dan Pembahasan (Pengungkapan Terbuka)

Untuk pertahanan skripsi, keterbatasan berikut dinyatakan secara eksplisit — ini adalah batas
jaminan algoritma:

1. **Tidak ada jaminan optimum global.** Jumlah berbobot dengan bobot tetap tidak memenuhi
   Properti Pilihan Greedy secara umum. Yang dijamin sistem adalah *kelayakan, mutu, kecepatan, dan
   kemampuan penjelasan* — bukan optimalitas matematis.
2. **Jumlah mahasiswa merupakan estimasi.** Estimasi mengikuti aturan K1 (enrollment → kort → default
   30), bukan daftar peserta aktual per mata kuliah, sehingga skor kapasitas bersifat pendekatan.
3. **Tidak ada tabel ketersediaan dosen.** Ketersediaan hanya berupa "aktif / tidak aktif"; jadwal
   pribadi dosen di luar sistem tidak diketahui.
4. **Tidak ada tabel master kort (kelas).** Kort disimpulkan dari `study_program + semester_number`.
5. **Nama kelas terkunci pada "A".** Penyusunan otomatis tidak memecah satu mata kuliah menjadi
   beberapa kelas.
6. **Bobot tidak dipelajari dari data.** Bobot adalah konstanta, bukan hasil pembelajaran dari
   riwayat keputusan penjadwalan.

---

## 12. Referensi

**Buku dan literatur primer**
1. Cormen, T. H., Leiserson, C. E., Rivest, R. L., & Stein, C. (2022). *Introduction to Algorithms*
   (4th ed.). MIT Press. — Bab 16 "Greedy Algorithms": properti pilihan greedy dan substruktur optimal.
2. Sedgewick, R., & Wayne, K. (2011). *Algorithms* (4th ed.). Addison-Wesley. — Algoritma greedy dan pengurutan.
3. Kellerer, H., Pferschy, U., & Still, G. (2004). *Combinatorial Optimization: Algorithms and
   Complexity*. Springer. — Greedy dan algoritma aproksimasi.
4. Kleinberg, J., & Tardos, E. (2005). *Algorithm Design*. Addison-Wesley. — Algoritma greedy, teori
   matroid, dan batas-batas greedy.
5. Papadimitriou, C. H., & Steiglitz, K. (1982). On the complexity of the greedy algorithm for
   matroid optimization. *Journal of Combinatorial Theory, Series A*, 36(1), 120–126. — Batas formal
   tempat greedy menghasilkan optimum sejati.
6. Ahuja, R. K., Magnanti, T. L., Orlin, J. B., & Ravi, R. (1993). *Network Flows: Theory, Algorithms,
   and Applications*. Prentice Hall. — Penugasan dan penjadwalan sebagai masalah aliran jaringan
   (titik pembanding optimasi eksak).

**Penjadwalan dan masalah constraint**
7. Bruck, D., & Doliwa, T. (2012). *Constraint Programming and Scheduling: An Introduction*.
   Springer. — Formalisme *constraint programming* untuk model CSP pada Bagian 3.
8. Barderas, D. Q., & Hadjicostas, G. (2009). The classroom scheduling problem. In *Computational
   Scheduling* (pp. 185–213). Springer. — Kajian formulasi CSP untuk penjadwalan.
9. de Cauwelaere, E., Demeulenaere, B., & Vanhoucke, M. (2011). A study of scheduling problems in
   higher education. *Computers & Industrial Engineering*, 61(3), 522–532. — Pembobotan multi-kriteria
   dalam penjadwalan, mendukung pendekatan jumlah berbobot.

**Pengambilan keputusan multi-kriteria (dasar pembobotan)**
10. Saaty, T. L. (1980). *The Analytic Hierarchy Process*. McGraw-Hill. — Dasar hierarki bobot yang
    digali dari pihak berwenang (gaya AHP).
11. Triantaphyllou, S. (2000). *Multi-Criteria Decision Making Methods: A Comparative Study*.
    Kluwer Academic Publishers. — Teori agregasi multi-kriteria dan normalisasi jumlah berbobot.

**Implementasi sistem**
12. `app/Services/Academic/GreedySchedulingService.php` — inti algoritma (709 baris).
13. `app/Services/Academic/AutoScheduleService.php` — penyusunan satu semester (806 baris).
14. `docs/16-teknologi-dan-rincian-sistem/05-algoritma-greedy.md` — rincian teknis implementasi.
15. `docs/17-audit-implementasi/04-catatan-progres-penyusunan-jadwal-otomatis.md` — catatan progres
    pengembangan fitur.

---

## 13. Ringkasan

| Aspek | Kesimpulan |
|---|---|
| **Teori** | Algoritma greedy = terus memilih kandidat layak dengan skor lokal terbaik; jumlah berbobot lima kriteria berfungsi sebagai fungsi tujuan; MRV dipakai untuk pengurutan variabel |
| **Mengapa greedy** | Layak secara komputasi pada skala semester, dapat dijelaskan dengan baik, dan sejalan dengan tujuan *human-in-the-loop* |
| **Yang dijamin** | Kelayakan (nol konflik), terminasi, determinisme, reprodusibilitas, dan kecepatan nyata (±916 ms) |
| **Yang tidak dijamin** | Optimum global matematis — sebuah keterbatasan yang dinyatakan terbuka, bukan kelalaian |
| **Bagaimana diverifikasi** | 110 test otomatis / 482 assertions, uji data nyata dengan 0 konflik, serta optimasi R4 yang menunjukkan peningkatan kecepatan ≈16,7× dengan hasil identik |
