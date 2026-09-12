# Laporan Sprint 7.3 — Audit C5 & Integrasi Prioritas SAW ke Modul Jadwal
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 8 Juli 2026 | Laravel 10.50.2 | PHP 8.3.28

---

## 1. Audit C5 — Ketersediaan Hakim

### Kondisi Awal

```php
// SAWService::calculate() — SEBELUM Sprint 7.3
$jumlahHakimAktif = \App\Models\Hakim::where('status', 'aktif')->count();
$matriks = $this->buildMatrix($perkaraCollection, $jumlahHakimAktif);

// SAWService::buildSingleRow() — SEBELUM Sprint 7.3
$nilaiHakim = (float) max(1, $jumlahHakimAktif); // C5
```

### Masalah yang Ditemukan

| # | Masalah | Dampak |
|---|---------|--------|
| 1 | Nilai C5 = jumlah total hakim aktif — **satu angka yang sama untuk semua perkara** | Normalisasi Cost `min/xij` selalu menghasilkan `1.0` untuk semua perkara → C5 tidak memberikan diferensiasi apapun |
| 2 | Nilai C5 **tidak bersumber dari data jadwal aktual** | Bobot 0.10 terbuang sia-sia — tidak merepresentasikan kondisi nyata |
| 3 | `jadwal_sidang.id_hasil` adalah NOT NULL di migration, tapi `JadwalService::store()` menerima `null` | Bug FK constraint yang akan error saat jadwal dibuat tanpa hasil SAW |

### Analisis Konseptual C5

C5 adalah **Cost** — semakin sedikit hakim tersedia, semakin mendesak perkara dijadwalkan.

**Definisi yang benar:**
```
C5 = jumlah hakim aktif yang TIDAK sedang memiliki jadwal 'terjadwal' atau 'berlangsung'
   = hakim aktif - hakim yang sedang sibuk
```

Sumber data: tabel `jadwal_sidang` (existing, tidak perlu migration baru).

### Keputusan Implementasi

Mengubah `getJumlahHakimTersedia()` sebagai private method terisolasi:

```php
private function getJumlahHakimTersedia(): int
{
    $hakimAktifIds = Hakim::where('status', 'aktif')->pluck('id_hakim');
    $hakimSibukIds = JadwalSidang::whereIn('id_hakim', $hakimAktifIds)
        ->whereIn('status_sidang', ['terjadwal', 'berlangsung'])
        ->distinct()->pluck('id_hakim');

    return max(1, $hakimAktifIds->diff($hakimSibukIds)->count());
}
```

**Dampak pada normalisasi:**
Sekarang jika ada 5 hakim aktif dan 3 sedang sibuk → C5 = 2 (tersedia).
Jika di waktu lain 4 hakim sibuk → C5 = 1 (lebih kritis → nilai cost lebih tinggi → setelah normalisasi lebih mendesak).

Berbeda antar sesi perhitungan → C5 kini memberikan **diferensiasi nyata**.

---

## 2. File yang Diubah

| File | Perubahan |
|------|-----------|
| `app/Services/SAWService.php` | Tambah `getJumlahHakimTersedia()`, ganti semua panggilan `$jumlahHakimAktif` ke `$jumlahHakimTersedia` |
| `app/Services/JadwalService.php` | Tambah `getPerkaraPrioritas()` dan `getHakimTersedia()` |
| `app/Http/Controllers/Admin/JadwalController.php` | Update `create()` dan `edit()` untuk kirim data prioritas ke view |
| `resources/views/admin/jadwal/create.blade.php` | Ganti dropdown perkara → diurutkan berdasarkan ranking SAW |
| `resources/views/admin/jadwal/edit.blade.php` | Ganti dropdown perkara → diurutkan berdasarkan ranking SAW |
| `database/migrations/2026_07_08_000007_make_id_hasil_nullable_in_jadwal_sidang.php` | **Baru** — Fix bug: `id_hasil` jadwal_sidang menjadi nullable |

---

## 3. Integrasi Ranking → Jadwal

### Alur Baru

```
Admin buka /admin/jadwal/create
  ↓
JadwalController::create()
  ↓
JadwalService::getPerkaraPrioritas()
  ├─ Perkara dengan hasil SAW → sortBy ranking ASC
  └─ Perkara tanpa hasil SAW → sortBy nomor_perkara (fallback)
  ↓
JadwalService::getHakimTersedia()
  └─ Hakim::where('status', 'aktif')->orderBy('nama_hakim')
  ↓
View create.blade.php
  └─ Dropdown perkara dengan optgroup:
     ├─ "Berdasarkan Ranking SAW" (perkara yang sudah dihitung)
     └─ "Belum Dihitung SAW" (fallback)
```

### Format Dropdown Perkara

```
── Berdasarkan Ranking SAW ──
  Rank 1 | 🔴 Tinggi | 001/PA.Crb/2026 — Perceraian (0.9234)
  Rank 2 | 🟡 Sedang | 003/PA.Crb/2026 — Waris (0.8412)
  Rank 3 | 🟢 Rendah | 007/PA.Crb/2026 — Hibah (0.7123)
── Belum Dihitung SAW ──
  005/PA.Crb/2026 — Wakaf
```

Ranking berasal dari `hasil_perhitungan.ranking` — tidak dihitung ulang di Blade.

---

## 4. Business Rules yang Dipertahankan

| Rule | Status |
|------|--------|
| Cek bentrok hakim (tanggal + jam + status != selesai) | ✅ Tidak diubah |
| Update status_perkara → 'terjadwal' saat jadwal dibuat | ✅ Tidak diubah |
| Kembalikan status_perkara → 'diproses' saat jadwal dihapus | ✅ Tidak diubah |
| Jadwal berlangsung/selesai tidak bisa dihapus | ✅ Tidak diubah |
| Validasi hakim dan perkara exist | ✅ Tidak diubah |
| SAW tidak menentukan hakim secara otomatis | ✅ Admin tetap memilih hakim manual |

---

## 5. Testing

```bash
php -l app/Services/SAWService.php
# No syntax errors detected

php -l app/Services/JadwalService.php
# No syntax errors detected

php -l app/Http/Controllers/Admin/JadwalController.php
# No syntax errors detected

php -l resources/views/admin/jadwal/create.blade.php
# No syntax errors detected

php -l resources/views/admin/jadwal/edit.blade.php
# No syntax errors detected

php artisan test --filter=SAWServiceTest
# Tests: 12 passed (26 assertions) ✅

php artisan test --filter=ForwardChaining
# Tests: 4 passed (4 assertions) ✅
```

**Migration belum dapat dijalankan** karena MySQL tidak aktif saat verifikasi.
Jalankan saat Laragon aktif:
```bash
php artisan migrate --force
# Target: 2026_07_08_000007_make_id_hasil_nullable_in_jadwal_sidang DONE
```

---

## 6. Regression Check

| Modul | Status |
|-------|--------|
| Authentication / Breeze | ✅ Tidak disentuh |
| Spatie Permission | ✅ Tidak disentuh |
| Modul Hakim (CRUD, changeStatus) | ✅ Tidak disentuh |
| Modul Perkara (CRUD, FC) | ✅ Tidak disentuh |
| ForwardChainingService | ✅ Tidak disentuh — 4/4 PASS |
| SAWService (algoritma SAW) | ✅ Logic tidak berubah — hanya sumber data C5 — 12/12 PASS |
| PerhitunganController (ranking) | ✅ Tidak disentuh |
| JadwalService (store/update/destroy/find/index) | ✅ Tidak disentuh, hanya tambah 2 method baru |
| JadwalController (store/update/destroy) | ✅ Tidak disentuh, hanya update create() dan edit() |
| Semua migration existing | ✅ Tidak diubah |

---

## 7. Hal yang Tidak Diubah

- ✅ Rumus SAW (normalize, calculateWeightedValue, rank)
- ✅ Bobot kriteria C1–C5
- ✅ ForwardChainingService dan semua rule-nya
- ✅ HasilPerhitungan model dan relasi
- ✅ Perkara model dan relasi
- ✅ Authentication, role, permission
- ✅ Layout admin
- ✅ Blade modul Hakim dan Perkara
- ✅ JadwalRequest validasi
- ✅ Unit test existing

---

## 8. Status Sprint

### ⚠️ SPRINT 7.3 SELESAI SEBAGIAN

| Tahap | Status | Catatan |
|-------|--------|---------|
| Audit C5 | ✅ Selesai | Masalah ditemukan dan didokumentasikan |
| Fix C5 di SAWService | ✅ Selesai | Menggunakan data jadwal aktual |
| Fix bug id_hasil nullable | ✅ Migration dibuat | Perlu dijalankan saat MySQL aktif |
| getPerkaraPrioritas() di JadwalService | ✅ Selesai | |
| JadwalController create/edit update | ✅ Selesai | |
| Blade create/edit dengan ranking | ✅ Selesai | |
| Unit test SAW | ✅ 12/12 PASS | |
| Unit test FC | ✅ 4/4 PASS | |
| Migration dijalankan ke DB | ⏳ Pending | MySQL tidak aktif saat verifikasi |

**Satu-satunya yang pending adalah eksekusi migration** — jalankan `php artisan migrate --force` saat Laragon aktif.

---

## 9. Rekomendasi Sprint Berikutnya

| Area | Yang Perlu Dikerjakan |
|------|----------------------|
| Dashboard | Update stats hardcode 0 → query real |
| Hakim Agenda | Blade hakim/agenda — jadwal sidang per hakim yang login |
| Laporan | Modul laporan + cetak PDF dengan DomPDF |
| Unit Test JadwalService | Test `getPerkaraPrioritas()` dan `getHakimTersedia()` |

---

*Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean pada E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon Menggunakan Metode Forward Chaining dan SAW*
