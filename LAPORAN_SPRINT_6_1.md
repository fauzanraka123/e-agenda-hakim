# Laporan Sprint 6.1 — Business Logic Modul Jadwal Sidang
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 16 Juli 2026

---

## 1. Ringkasan Pekerjaan

Sprint ini mengimplementasikan seluruh business logic pada `App\Services\JadwalService` untuk Modul Jadwal Sidang. Semua method (`index`, `store`, `update`, `destroy`, `find`) kini memiliki implementasi sesuai aturan bisnis yang diberikan. Controller tetap tipis dan tidak melakukan query database.

## 2. Method yang Selesai

- `index(array $filters = []): LengthAwarePaginator`
- `store(array $data): JadwalSidang`
- `update(JadwalSidang $jadwal, array $data): JadwalSidang`
- `destroy(JadwalSidang $jadwal): bool`
- `find(int $id): JadwalSidang`

Semua method terdapat pada `app/Services/JadwalService.php`.

## 3. Business Rule

- Konflik/jadwal bentrok terjadi jika ada jadwal lain dengan:
  - hakim yang sama (`id_hakim`),
  - tanggal yang sama (`tanggal_sidang`),
  - jam yang sama (`jam_sidang`),
  - dan `status_sidang` bukan `selesai`.
- Saat menambah (`store`) dan mengubah (`update`) jadwal, validasi konflik dijalankan; pada update, record sendiri diabaikan.
- Saat membuat jadwal, `status_perkara` pada tabel `perkara` di-set menjadi `terjadwal`.
- Saat menghapus (`destroy`) jadwal yang berstatus `berlangsung` atau `selesai` tidak diizinkan (RuntimeException).
- Saat menghapus jadwal yang masih `terjadwal` atau `ditunda`, jadwal dihapus dan `status_perkara` diubah menjadi `diproses`.

## 4. Flow `store()`

1. Transaksi DB dimulai (`DB::transaction`).
2. Pastikan `Hakim::findOrFail(id_hakim)` dan `Perkara::findOrFail(id_perkara)`.
3. Cek bentrok: cari jadwal dengan `id_hakim`, `tanggal_sidang`, `jam_sidang`, dan `status_sidang != 'selesai'`.
4. Jika bentrok ditemukan, lempar `RuntimeException` dengan pesan: "Jadwal sidang bentrok dengan jadwal hakim yang sudah ada.".
5. Jika tidak bentrok, buat `JadwalSidang::create(...)`.
6. Update `perkara.status_perkara` menjadi `terjadwal`.
7. Kembalikan model jadwal yang sudah dimuat relasinya (`hakim`, `perkara`).

## 5. Flow `update()`

1. Transaksi DB dimulai.
2. Pastikan hakim dan perkara yang direferensikan masih ada.
3. Cek bentrok sama seperti `store()`, tetapi abaikan record jadwal yang sedang diupdate (`id_jadwal != current`).
4. Jika bentrok, lempar `RuntimeException` (pesan yang sama seperti `store`).
5. Jika tidak bentrok, update record jadwal.
6. Sinkronkan `perkara.status_perkara` menjadi `terjadwal`.
7. Kembalikan jadwal yang di-refresh dan dimuat relasinya.

## 6. Flow `destroy()`

1. Jika `status_sidang` adalah `berlangsung` atau `selesai`, lempar `RuntimeException` dengan pesan: "Jadwal yang sedang berlangsung atau sudah selesai tidak dapat dihapus.".
2. Jika boleh dihapus (mis. `terjadwal` atau `ditunda`), hapus record dalam transaksi.
3. Setelah hapus, set `perkara.status_perkara` menjadi `diproses`.
4. Kembalikan `true`.

## 7. Query `index()`

- Query dimulai dari `JadwalSidang::query()` dan melakukan eager load `hakim`, `perkara`, `hasilPerhitungan`.
- Support filter:
  - `search` — mencari pada `hakim.nama_hakim`, `perkara.nomor_perkara`, dan `ruang_sidang`.
  - `tanggal` — filter `whereDate('tanggal_sidang', tanggal)`.
  - `status_sidang` — filter exact.
  - `ruang_sidang` — filter exact.
- Urutan: `orderBy('tanggal_sidang', 'asc')->orderBy('jam_sidang', 'asc')`.
- Pagination: `paginate(10)->withQueryString()`.

## 8. Exception

- Konflik jadwal: `RuntimeException('Jadwal sidang bentrok dengan jadwal hakim yang sudah ada.')`.
- Tidak boleh hapus jadwal berjalan/selesai: `RuntimeException('Jadwal yang sedang berlangsung atau sudah selesai tidak dapat dihapus.')`.

## 9. Route

Route tetap menggunakan resource `admin/jadwal` yang sudah terdaftar di `routes/web.php` (parameter `{id}` sesuai konvensi proyek).

## 10. Verifikasi Syntax

- File yang diubah: `app/Services/JadwalService.php` (implementasi selesai).
- Controller (`app/Http/Controllers/Admin/JadwalController.php`) tetap tipis dan tidak mengandung query.
- Form Request (`app/Http/Requests/Admin/JadwalRequest.php`) tetap menangani validasi input.
- Perubahan bersifat backward-compatible terhadap model dan migration yang ada.

---

Jika Anda ingin, saya bisa lanjut ke:
- menambahkan unit test untuk `JadwalService` (skenario bentrok, berhasil simpan, gagal hapus), atau
- membuat Blade views untuk Modul Jadwal.
