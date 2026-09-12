# Laporan Sprint 7.0 — Forward Chaining Engine
## Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean
### E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon

---

## 1. Ringkasan Sprint

Sprint 7.0 fokus pada implementasi mesin Forward Chaining untuk menentukan tingkat urgensi perkara. Implementasi hanya mencakup logika penilaian berbasis aturan sederhana, tanpa SAW, ranking, penjadwalan otomatis, maupun perubahan pada Blade atau route.

Tujuan utama sprint ini adalah menghasilkan nilai `tingkat_urgensi` yang otomatis dihitung saat perkara dibuat maupun diperbarui, lalu disimpan ke tabel perkara.

---

## 2. File yang dibuat

- `app/Services/ForwardChainingService.php`

---

## 3. File yang diubah

- `app/Services/PerkaraService.php`
- `tests/Unit/ForwardChainingServiceTest.php`

---

## 4. Rule Base

Rule base disusun menggunakan pendekatan IF THEN yang sederhana dan mudah dibaca.

1. Jika `lama_perkara >= 365`, maka `tinggi`.
2. Jika `jumlah_pihak >= 6`, maka `tinggi`.
3. Jika `jenis_perkara` adalah `Perceraian` atau `Hak Asuh Anak` dan `lama_perkara >= 180`, maka `tinggi`.
4. Jika `jenis_perkara` adalah `Perceraian`, maka `sedang`.
5. Jika `lama_perkara >= 180`, maka `sedang`.
6. Jika `jumlah_pihak >= 4`, maka `sedang`.
7. Jika tidak ada rule di atas yang terpenuhi, maka `rendah`.

Prioritas penerapan rule adalah:

`tinggi > sedang > rendah`

---

## 5. Penjelasan cara kerja Forward Chaining

Forward Chaining pada sprint ini bekerja dengan memeriksa kondisi-kondisi yang telah ditentukan secara berurutan. Ketika satu rule terpenuhi, sistem langsung mengembalikan hasil prioritas tertinggi yang sesuai. Karena aturan prioritas disusun dari `tinggi` ke `rendah`, maka apabila beberapa kondisi terpenuhi sekaligus, hasil yang dikembalikan tetap mengutamakan `tinggi`.

---

## 6. Flow Proses

Input Perkara
↓
Forward Chaining
↓
`tingkat_urgensi`
↓
Update Database

Proses ini dijalankan saat:
- perkara baru dibuat melalui `PerkaraService::store()`
- perkara diubah melalui `PerkaraService::update()`

---

## 7. Contoh

| Input | Output |
|---|---|
| `lama_perkara = 400`, `jumlah_pihak = 8`, `jenis_perkara = Perceraian` | `tinggi` |
| `lama_perkara = 200`, `jumlah_pihak = 2`, `jenis_perkara = Sengketa Tanah` | `sedang` |
| `lama_perkara = 90`, `jumlah_pihak = 2`, `jenis_perkara = Sengketa Tanah` | `rendah` |
| `lama_perkara = 200`, `jumlah_pihak = 4`, `jenis_perkara = Hak Asuh Anak` | `tinggi` |
| `lama_perkara = 150`, `jumlah_pihak = 5`, `jenis_perkara = Bunga Rampai` | `sedang` |
| `lama_perkara = 120`, `jumlah_pihak = 3`, `jenis_perkara = Sengketa Tanah` | `rendah` |

---

## 8. Verifikasi

Verifikasi dilakukan dengan menjalankan unit test untuk engine forward chaining.

Hasil:
- 4 test passed
- 4 assertions

Command yang dijalankan:

```bash
php artisan test --filter=ForwardChainingServiceTest --stop-on-failure
```

---

## 9. Status Sprint

Status: Selesai.
