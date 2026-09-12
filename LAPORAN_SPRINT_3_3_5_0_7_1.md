# Laporan Sprint 3.3 + 5.0 + 7.1
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 8 Juli 2026 | Laravel 10.50.2 | PHP 8.3.28

---

# SPRINT 3.3 — Blade Views Modul Hakim

## Status
✅ **SUDAH SELESAI SEBELUMNYA** — Semua 4 views sudah ada dan complete.

## Files (sudah ada)

| File | Isi |
|------|-----|
| `resources/views/admin/hakim/index.blade.php` | Tabel hakim + search + filter + dropdown aksi + modal hapus + empty state + pagination |
| `resources/views/admin/hakim/create.blade.php` | Form tambah hakim + validasi error + old input + info password default |
| `resources/views/admin/hakim/edit.blade.php` | Form edit hakim + data auto-terisi + validasi error |
| `resources/views/admin/hakim/show.blade.php` | Card detail hakim + profile header + list field + tombol Kembali & Edit |

## UI Framework
Menggunakan **Bootstrap 5.3.3 + Bootstrap Icons** via CDN (dimuat per-halaman via `@push('styles')` dan `@push('scripts')`). Layout utama tetap Tailwind — kedua sistem berjalan berdampingan via `@stack`.

## Flow Halaman

```
/admin/hakim (index)
  ├── [Tambah] → /admin/hakim/create → POST /admin/hakim → index
  ├── [Detail] → /admin/hakim/{id}
  ├── [Edit]   → /admin/hakim/{id}/edit → PUT /admin/hakim/{id} → index
  ├── [Ubah Status] → PATCH /admin/hakim/{id}/status → index
  └── [Hapus]  → Modal konfirmasi → DELETE /admin/hakim/{id} → index
```

## Fitur Lengkap

| Fitur | Status |
|-------|--------|
| Search (nama, NIP, email) | ✅ |
| Filter status (Semua/Aktif/Nonaktif) | ✅ |
| Badge status (hijau/merah) | ✅ |
| Dropdown aksi (Detail/Edit/Ubah Status/Hapus) | ✅ |
| Bootstrap Modal konfirmasi hapus | ✅ |
| Pagination Laravel (10/halaman) | ✅ |
| Empty state dengan ilustrasi | ✅ |
| Flash message success/error | ✅ (via layout partial) |
| Validation error per field | ✅ |
| Old input saat gagal validasi | ✅ |
| Nomor urut mengikuti pagination | ✅ |

---

# SPRINT 5.0 — Forward Chaining Engine

## Status
✅ **SUDAH SELESAI SEBELUMNYA** — `ForwardChainingService` sudah lengkap dan teruji.

## File
`app/Services/ForwardChainingService.php`

## Rules yang Diimplementasikan

| Rule | Kondisi | Output |
|------|---------|--------|
| R1 | `lama_perkara >= 365` | tinggi |
| R2 | `jumlah_pihak >= 6` | tinggi |
| R3 | `(jenis = perceraian ATAU hak asuh anak) AND lama_perkara >= 180` | tinggi |
| R4 | `jenis_perkara = perceraian` | sedang |
| R5 | `lama_perkara >= 180` | sedang |
| R6 | `jumlah_pihak >= 4` | sedang |
| R7 | *(else)* | rendah |

## Unit Test
`tests/Unit/ForwardChainingServiceTest.php` — **4/4 PASS**

---

# SPRINT 7.1 — SAW Engine

## 1. Ringkasan Pekerjaan

Mengimplementasikan **Simple Additive Weighting (SAW) Engine** sebagai tahap kedua SPK.
SAW membaca bobot dari konfigurasi terisolasi, menggunakan hasil Forward Chaining (`tingkat_urgensi`),
dan menyimpan satu record hasil per perkara ke tabel `hasil_perhitungan`.

---

## 2. File Dibuat

| File | Keterangan |
|------|------------|
| `app/Services/SAWService.php` | SAW engine lengkap (6 method publik) |
| `tests/Unit/SAWServiceTest.php` | 12 unit test — semua PASS |

## 3. File Diubah / Diperbaiki

| File | Perubahan |
|------|-----------|
| `app/Http/Controllers/Admin/JadwalController.php` | **Bug fix** — file mengandung 2 class definition, dibersihkan menjadi 1 class saja |

---

## 4. Struktur Kriteria SAW

| Kode | Nama Kriteria | Jenis | Bobot |
|------|--------------|-------|-------|
| C1 | Jenis Perkara | Benefit | 0.20 |
| C2 | Lama Perkara | Benefit | 0.25 |
| C3 | Tingkat Urgensi | Benefit | 0.30 |
| C4 | Jumlah Pihak | Benefit | 0.15 |
| C5 | Ketersediaan Hakim | Cost | 0.10 |
| | **Total** | | **1.00** |

---

## 5. Mapping Nilai Kriteria

### Jenis Perkara → Numerik (C1)
| Jenis | Nilai |
|-------|-------|
| Perceraian, Cerai Talak, Cerai Gugat, Hak Asuh Anak | 5 |
| Harta Bersama, Nafkah, Sengketa Tanah | 4 |
| Waris, Hibah, Dispensasi Kawin | 3 |
| Wakaf, Isbat Nikah | 2 |
| Lainnya | 1 |

### Tingkat Urgensi → Numerik (C3)
| Urgensi | Nilai |
|---------|-------|
| rendah | 1 |
| sedang | 2 |
| tinggi | 3 |

> **Mapping terisolasi** di dalam `SAWService` sebagai `private array` — mudah disesuaikan tanpa mengubah logika.

---

## 6. Rumus Normalisasi

**Benefit:** `rij = xij / max(xij)`  
**Cost:** `rij = min(xij) / xij`

Penanganan pembagian dengan nol:
- Benefit: jika `max = 0` → `rij = 0`
- Cost: jika `xij = 0` → `rij = 0`

---

## 7. Perhitungan Nilai Preferensi

`Vi = Σ(wj × rij)`

Contoh: `Vi = (0.20 × r_C1) + (0.25 × r_C2) + (0.30 × r_C3) + (0.15 × r_C4) + (0.10 × r_C5)`

---

## 8. Mekanisme Ranking

- Nilai preferensi diurutkan **DESC**
- Ranking 1 = nilai preferensi terbesar
- **Tie-breaker (FIFO):** jika nilai sama, `id_perkara` lebih kecil (lebih dulu masuk) mendapat ranking lebih tinggi — sesuai prinsip antrean judul penelitian

---

## 9. Integrasi Forward Chaining

```
Perkara
  ↓
ForwardChainingService::determineUrgency()
  ↓
perkara.tingkat_urgensi (disimpan di tabel perkara)
  ↓
SAWService::buildMatrix()  ← membaca tingkat_urgensi, TIDAK menduplikasi logika FC
  ↓
normalize() → calculateWeightedValue() → rank()
  ↓
HasilPerhitungan::updateOrCreate()  ← satu record per perkara (UNIQUE constraint)
```

Jika `tingkat_urgensi` masih null saat `calculateForPerkara()` dipanggil, SAW otomatis menjalankan FC terlebih dahulu.

---

## 10. Penyimpanan Hasil Perhitungan

Menggunakan model `HasilPerhitungan` yang sudah ada:

| Kolom | Nilai yang Disimpan |
|-------|---------------------|
| `id_perkara` | FK ke perkara (UNIQUE — 1 perkara = 1 hasil) |
| `nilai_fc` | Nilai numerik tingkat urgensi (1/2/3) |
| `nilai_prioritas` | Nilai preferensi SAW (Vi) |
| `ranking` | Peringkat akhir |

Operasi: `HasilPerhitungan::updateOrCreate(['id_perkara' => $id], [...])`  
Semua dalam satu `DB::transaction()`.

---

## 11. Method SAWService

| Method | Signature | Keterangan |
|--------|-----------|------------|
| `calculate` | `calculate(Collection $perkara): Collection` | Entry point utama — proses + simpan + return ranked |
| `buildMatrix` | `buildMatrix(Collection, int): array` | Bentuk matriks nilai mentah |
| `normalize` | `normalize(array): array` | Normalisasi benefit/cost |
| `calculateWeightedValue` | `calculateWeightedValue(array): array` | Hitung Vi |
| `rank` | `rank(array): array` | Beri ranking + tie-breaker FIFO |
| `calculateForPerkara` | `calculateForPerkara(Perkara): array` | Hitung satu perkara tanpa save |
| `getBobot` | `getBobot(): array` | Expose konfigurasi bobot |
| `getJenis` | `getJenis(): array` | Expose konfigurasi jenis kriteria |

---

## 12. Unit Test

**File:** `tests/Unit/SAWServiceTest.php`

| No | Test | Status |
|----|------|--------|
| 1 | `test_saw_normalization_benefit` | ✅ PASS |
| 2 | `test_saw_normalization_cost` | ✅ PASS |
| 3 | `test_normalization_max_value_equals_one` | ✅ PASS |
| 4 | `test_saw_weighted_calculation` | ✅ PASS |
| 5 | `test_ranking_prioritas` | ✅ PASS |
| 6 | `test_tiebreaker_fifo_smaller_id_gets_higher_rank` | ✅ PASS |
| 7 | `test_empty_data_returns_empty_collection` | ✅ PASS |
| 8 | `test_zero_division_handling_benefit` | ✅ PASS |
| 9 | `test_zero_division_handling_cost` | ✅ PASS |
| 10 | `test_high_urgency_receives_higher_priority_when_other_factors_equal` | ✅ PASS |
| 11 | `test_total_bobot_equals_one` | ✅ PASS |
| 12 | `test_build_matrix_contains_all_five_criteria` | ✅ PASS |

**Result: 12/12 PASS — 26 assertions — 4.56s**

---

## 13. Verifikasi

```bash
php -l app/Services/SAWService.php
# No syntax errors detected

php -l tests/Unit/SAWServiceTest.php
# No syntax errors detected

php artisan test --filter=SAWServiceTest
# Tests: 12 passed (26 assertions)

php artisan test --filter=ForwardChaining
# Tests: 4 passed (4 assertions)

php -l app/Http/Controllers/Admin/JadwalController.php
# No syntax errors detected (bug fix class duplikat)
```

---

## 14. Yang Tidak Diubah

- ✅ Authentication / Breeze / Spatie Permission
- ✅ Semua migration & model
- ✅ HakimService, PerkaraService, JadwalService, ForwardChainingService
- ✅ Semua views yang sudah ada
- ✅ Routes (tidak ada route baru)
- ✅ Dashboard & layout

---

## 15. Status Sprint Berikutnya

| Komponen | Status |
|----------|--------|
| ForwardChainingService | ✅ Complete + tested |
| SAWService | ✅ Complete + tested |
| HasilPerhitungan model | ✅ Sudah digunakan SAW |
| PerhitunganController | ⏳ Masih stub — perlu disambungkan ke SAW |
| Blade perhitungan (ranking) | ⏳ Belum ada |
| DashboardController stats | ⏳ Masih hardcode 0 |

**Sprint berikutnya:** Sambungkan SAW ke `PerhitunganController`, buat halaman ranking, dan update stats dashboard.

---

*Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean pada E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon Menggunakan Metode Forward Chaining dan SAW*
