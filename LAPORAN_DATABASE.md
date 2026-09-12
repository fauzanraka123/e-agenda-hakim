# Laporan Implementasi Database (Revisi 2)
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 8 Juli 2026
**Framework:** Laravel 10.50.2 | PHP 8.3.28 | MySQL

---

## 1. Migrations

| No | File Migration | Tabel | Status |
|----|---------------|-------|--------|
| 1 | `2014_10_12_000000_create_users_table.php` | `users` | Tidak berubah |
| 2 | `2026_07_08_000001_create_hakim_table.php` | `hakim` | Tidak berubah |
| 3 | `2026_07_08_000002_create_perkara_table.php` | `perkara` | Tidak berubah |
| 4 | `2026_07_08_000003_create_kriteria_table.php` | `kriteria` | Tidak berubah |
| 5 | `2026_07_08_000004_create_hasil_perhitungan_table.php` | `hasil_perhitungan` | Dibuat awal |
| 6 | `2026_07_08_000005_create_jadwal_sidang_table.php` | `jadwal_sidang` | Tidak berubah |
| 7 | `2026_07_08_000006_revise_hasil_perhitungan_table.php` | `hasil_perhitungan` | **REVISI** |

---

## 2. Perubahan Migration (Revisi 6)

### Dihapus dari `hasil_perhitungan`
| Kolom | Alasan |
|-------|--------|
| `id_kriteria` (FK) | Detail per-kriteria tidak disimpan — SAW hanya membaca bobot dari tabel `kriteria` |
| `nilai_saw` | Nilai normalisasi per-kriteria tidak perlu disimpan |

### Ditambahkan ke `hasil_perhitungan`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `ranking` | `integer` default 0 | Peringkat akhir perkara (1 = prioritas tertinggi) |

### Ditambahkan Constraint
| Constraint | Kolom | Keterangan |
|-----------|-------|------------|
| `UNIQUE` | `id_perkara` | Memastikan satu perkara hanya punya SATU hasil perhitungan |

---

## 3. Struktur Tabel `hasil_perhitungan` (Final)

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id_hasil` | bigint unsigned PK | Auto increment |
| `id_perkara` | bigint unsigned FK UNIQUE | → `perkara.id_perkara` CASCADE |
| `nilai_fc` | double | Nilai urgensi dari Forward Chaining |
| `nilai_prioritas` | double | Nilai akhir SAW (Σ bobot × nilai ternormalisasi) |
| `ranking` | integer | Peringkat perkara (1 = tertinggi) |
| `created_at` | timestamp NULL | - |
| `updated_at` | timestamp NULL | - |

---

## 4. Models (Final)

### `HasilPerhitungan`
```php
// Relasi yang ADA:
public function perkara(): BelongsTo      // belongsTo Perkara
public function jadwalSidang(): HasOne    // hasOne JadwalSidang

// Relasi yang DIHAPUS:
// public function kriteria(): BelongsTo  // ← DIHAPUS
```

### `Perkara`
```php
// Relasi yang DIUBAH:
public function hasilPerhitungan(): HasOne  // hasOne (sebelumnya hasMany)
public function jadwalSidang(): HasMany     // tidak berubah
```

### `Kriteria`
```php
// Relasi yang DIHAPUS:
// public function hasilPerhitungan(): HasMany  // ← DIHAPUS

// Tidak memiliki relasi.
// Berfungsi sebagai master data bobot SAW.
// Hanya dibaca oleh service saat proses perhitungan.
```

---

## 5. Ringkasan Relasi Eloquent (Final)

| Model | Relasi | Target | Keterangan |
|-------|--------|--------|------------|
| `User` | `hasOne` | `Hakim` | - |
| `Hakim` | `belongsTo` | `User` | - |
| `Hakim` | `hasMany` | `JadwalSidang` | - |
| `Perkara` | `hasOne` | `HasilPerhitungan` | **Diubah dari hasMany** |
| `Perkara` | `hasMany` | `JadwalSidang` | - |
| `HasilPerhitungan` | `belongsTo` | `Perkara` | - |
| `HasilPerhitungan` | `hasOne` | `JadwalSidang` | - |
| `JadwalSidang` | `belongsTo` | `Hakim` | - |
| `JadwalSidang` | `belongsTo` | `Perkara` | - |
| `JadwalSidang` | `belongsTo` | `HasilPerhitungan` | - |
| `Kriteria` | *(tidak ada)* | - | Master data saja |

---

## 6. Foreign Keys Aktif (Final)

| No | Tabel | Kolom | Referensi | ON DELETE | ON UPDATE |
|----|-------|-------|-----------|-----------|-----------|
| 1 | `hakim` | `id_user` | `users.id` | CASCADE | CASCADE |
| 2 | `hasil_perhitungan` | `id_perkara` | `perkara.id_perkara` | CASCADE | CASCADE |
| 3 | `jadwal_sidang` | `id_hakim` | `hakim.id_hakim` | RESTRICT | CASCADE |
| 4 | `jadwal_sidang` | `id_perkara` | `perkara.id_perkara` | CASCADE | CASCADE |
| 5 | `jadwal_sidang` | `id_hasil` | `hasil_perhitungan.id_hasil` | CASCADE | CASCADE |

> FK `hasil_perhitungan.id_kriteria` telah **dihapus**.

---

## 7. Alur Perhitungan Sistem (Sesuai Revisi)

```
Input Perkara
     ↓
Forward Chaining
(baca aturan dari kode, hasilkan tingkat_urgensi)
     ↓
Tingkat Urgensi disimpan di perkara.tingkat_urgensi
     ↓
Baca bobot dari tabel kriteria (READ ONLY)
     ↓
SAW Calculation
(normalisasi + Σ bobot × nilai)
     ↓
nilai_prioritas + ranking dihitung
     ↓
Simpan SATU record ke hasil_perhitungan
(UNIQUE constraint mencegah duplikasi)
     ↓
Penjadwalan Sidang
```

---

## 8. Commands yang Dieksekusi (Revisi)

```bash
# Jalankan migration revisi
php artisan migrate --force

# Output:
# 2026_07_08_000006_revise_hasil_perhitungan_table  971ms DONE
```

---

## 9. Konfirmasi

| Syarat | Status |
|--------|--------|
| Kolom `id_kriteria` dihapus dari `hasil_perhitungan` | ✅ |
| Kolom `nilai_saw` dihapus dari `hasil_perhitungan` | ✅ |
| Kolom `ranking` ditambahkan | ✅ |
| UNIQUE constraint pada `id_perkara` | ✅ |
| FK `hasil_perhitungan → kriteria` dihapus | ✅ |
| FK `hasil_perhitungan → perkara` tetap aktif | ✅ |
| `Perkara::hasilPerhitungan()` adalah `hasOne` | ✅ |
| `HasilPerhitungan::kriteria()` dihapus | ✅ |
| `Kriteria` tidak punya relasi ke `hasil_perhitungan` | ✅ |
| Satu perkara = tepat satu hasil_perhitungan | ✅ |
| Tabel `kriteria` tetap ada sebagai master data | ✅ |

---

*Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean pada E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon Menggunakan Metode Forward Chaining dan SAW*
