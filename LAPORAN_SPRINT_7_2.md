# Laporan Sprint 7.2 — Integrasi SAW ke PerhitunganController & Halaman Ranking
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 8 Juli 2026 | Laravel 10.50.2 | PHP 8.3.28

---

## 1. Ringkasan Pekerjaan

Sprint ini mengintegrasikan SAWService ke PerhitunganController dan membuat halaman ranking prioritas perkara yang fungsional. Tidak ada modul stabil yang diubah.

---

## 2. File Dibuat

| File | Keterangan |
|------|------------|
| *(tidak ada file baru)* | Semua file yang dikerjakan adalah update dari file existing |

---

## 3. File Diubah

| File | Perubahan |
|------|-----------|
| `app/Http/Controllers/Admin/PerhitunganController.php` | Implementasi penuh: DI SAWService, method `index()` + `proses()` |
| `routes/web.php` | Tambah `POST /admin/perhitungan/proses` → `admin.perhitungan.proses` |
| `resources/views/admin/perhitungan/index.blade.php` | Ganti placeholder → halaman ranking lengkap (Bootstrap 5) |

---

## 4. Integrasi SAW

### Alur Lengkap

```
Admin klik "Proses Perhitungan SAW"
  ↓
POST /admin/perhitungan/proses
  ↓
PerhitunganController::proses()
  ↓
Perkara::all()  ← semua perkara diambil
  ↓
SAWService::calculate(Collection $perkara)
  ↓  ├─ buildMatrix()         ← konversi ke nilai numerik
  ↓  ├─ normalize()           ← benefit: xij/max, cost: min/xij
  ↓  ├─ calculateWeightedValue()  ← Vi = Σ(wj × rij)
  ↓  ├─ rank()                ← sort DESC + FIFO tie-breaker
  ↓  └─ saveAndReturn()       ← HasilPerhitungan::updateOrCreate()
  ↓
Redirect → GET /admin/perhitungan
  ↓
PerhitunganController::index()
  ↓
HasilPerhitungan::with(['perkara'])->orderBy('ranking')->get()
  ↓
View admin.perhitungan.index (tabel ranking)
```

**Tidak ada logika SAW di Controller atau Blade.**
Controller hanya memanggil `$this->sawService->calculate($perkara)`.

---

## 5. Route

| Method | URI | Route Name | Keterangan |
|--------|-----|------------|------------|
| GET | `admin/perhitungan` | `admin.perhitungan.index` | Tampil halaman ranking |
| **POST** | **`admin/perhitungan/proses`** | **`admin.perhitungan.proses`** | **Jalankan SAW** ← Baru |

**Total routes sistem: 37**

---

## 6. PerhitunganController

```php
// Hanya 2 method — thin controller
public function index(): View
{
    $hasilRanking  = HasilPerhitungan::with(['perkara'])->orderBy('ranking')->get();
    $totalPerkara  = Perkara::count();
    $sudahDihitung = HasilPerhitungan::count();
    $belumDihitung = $totalPerkara - $sudahDihitung;
    return view('admin.perhitungan.index', compact(...));
}

public function proses(): RedirectResponse
{
    $perkara = Perkara::all();
    $this->sawService->calculate($perkara);  // ← satu baris, semua logic di service
    return redirect()->route('admin.perhitungan.index')->with('success', '...');
}
```

---

## 7. UI Ranking (index.blade.php)

### Komponen yang Ada

| Komponen | Keterangan |
|----------|------------|
| Header + tombol "Proses Perhitungan SAW" | Form POST ke `admin.perhitungan.proses` |
| Flash messages (success/error/warning) | Dismissible Bootstrap alert |
| Info panel (3 card) | Total perkara, sudah dihitung, belum dihitung |
| Tabel bobot kriteria | C1–C5 dengan jenis (Benefit/Cost) dan bobot |
| Tabel ranking | Lengkap dengan badge ranking emas/perak/perunggu |
| Empty state | Jika belum ada hasil, tampilkan tombol proses langsung |
| Konfirmasi JS | Konfirmasi browser jika proses ulang saat data sudah ada |

### Kolom Tabel Ranking

| Kolom | Sumber Data |
|-------|-------------|
| Ranking | `hasil_perhitungan.ranking` (diurutkan ASC) |
| Nomor Perkara | `perkara.nomor_perkara` (link ke detail) |
| Jenis Perkara | `perkara.jenis_perkara` |
| Lama (Hari) | `perkara.lama_perkara` |
| Tingkat Urgensi | `perkara.tingkat_urgensi` — badge merah/kuning/hijau |
| Jumlah Pihak | `perkara.jumlah_pihak` |
| Nilai Prioritas | `hasil_perhitungan.nilai_prioritas` — 4 desimal |

### Badge Urgensi

| Nilai | Warna |
|-------|-------|
| tinggi | Merah |
| sedang | Kuning |
| rendah | Hijau |

### Badge Ranking

| Posisi | Tampilan |
|--------|----------|
| 1 | Trophy icon emas |
| 2 | Badge bulat abu-abu (perak) |
| 3 | Badge bulat coklat (perunggu) |
| 4+ | Badge bulat border abu-abu |

---

## 8. Database Result

- Hasil tersimpan di `hasil_perhitungan` via `updateOrCreate(['id_perkara' => $id], [...])`
- UNIQUE constraint `id_perkara` memastikan tidak ada duplikasi
- Field yang disimpan: `nilai_fc`, `nilai_prioritas`, `ranking`
- Tidak ada perubahan migration

---

## 9. Test

| Suite | Hasil |
|-------|-------|
| `SAWServiceTest` | ✅ **12/12 PASS** — 26 assertions |
| `ForwardChainingServiceTest` | ✅ **4/4 PASS** — 4 assertions |

---

## 10. Verifikasi

```bash
php -l app/Http/Controllers/Admin/PerhitunganController.php
# No syntax errors detected

php -l resources/views/admin/perhitungan/index.blade.php
# No syntax errors detected

php artisan route:list
# Showing [37] routes — admin.perhitungan.proses terdaftar

php artisan test --filter=SAWServiceTest
# Tests: 12 passed (26 assertions)

php artisan test --filter=ForwardChaining
# Tests: 4 passed (4 assertions)
```

---

## 11. Hal yang Tidak Diubah

- ✅ HakimService, HakimController, HakimRequest, Hakim Model
- ✅ PerkaraService, PerkaraController, PerkaraRequest
- ✅ JadwalService, JadwalController, JadwalRequest
- ✅ ForwardChainingService
- ✅ SAWService
- ✅ Semua migration & database schema
- ✅ Authentication / Breeze / Spatie Permission
- ✅ Layout utama (Tailwind)
- ✅ Semua views modul Hakim, Perkara, Jadwal

---

## 12. Status Sprint

| Syarat Selesai | Status |
|----------------|--------|
| PerhitunganController berfungsi | ✅ |
| SAW dapat dipanggil melalui modul perhitungan | ✅ |
| Hasil SAW tersimpan ke hasil_perhitungan | ✅ |
| Tidak ada duplikasi hasil per perkara | ✅ |
| Ranking dapat ditampilkan | ✅ |
| Ranking berasal dari data hasil_perhitungan | ✅ |
| UI konsisten dengan modul lain | ✅ |
| Forward Chaining tetap berjalan | ✅ |
| SAW test 12/12 PASS | ✅ |
| Forward Chaining test 4/4 PASS | ✅ |
| Tidak ada regression | ✅ |

**🟢 SPRINT 7.2 SELESAI**

---

## 13. Rekomendasi Sprint Berikutnya

| Area | Yang Perlu Dikerjakan |
|------|----------------------|
| Dashboard | Update stats hardcode 0 → query real (total_perkara, total_jadwal, prioritas_tinggi, sidang_hari_ini) |
| Hakim Agenda | Blade hakim/agenda — tampilkan jadwal sidang per hakim yang login |
| Laporan | Modul laporan + cetak PDF menggunakan DomPDF |
| Integrasi Jadwal | Sambungkan hasil_perhitungan ke form create jadwal (dropdown perkara berdasarkan ranking) |

---

*Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean pada E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon Menggunakan Metode Forward Chaining dan SAW*
