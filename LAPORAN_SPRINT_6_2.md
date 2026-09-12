# Laporan Sprint 6.2 — Blade View Modul Jadwal
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 16 Juli 2026

---

## 1. File yang Dibuat

- `resources/views/admin/jadwal/index.blade.php`
- `resources/views/admin/jadwal/create.blade.php`
- `resources/views/admin/jadwal/edit.blade.php`
- `resources/views/admin/jadwal/show.blade.php`

## 2. Fitur

- Halaman daftar jadwal dengan search, filter tanggal/status/ruang, tabel responsif, dropdown aksi, modal hapus, pagination Bootstrap 5, dan empty state.
- Halaman tambah jadwal dengan form select Hakim dan Perkara, input tanggal/jam/ruang, validasi error, dan alert informasi mengenai pencegahan bentrok.
- Halaman edit jadwal dengan pre-fill data otomatis menggunakan `old(..., value)`.
- Halaman detail jadwal dengan informasi lengkap dan placeholder card hasil perhitungan prioritas.

## 3. Route

- `admin.jadwal.index`
- `admin.jadwal.create`
- `admin.jadwal.store`
- `admin.jadwal.show`
- `admin.jadwal.edit`
- `admin.jadwal.update`
- `admin.jadwal.destroy`

## 4. Validasi

- Validasi form diterapkan pada tampilan melalui `@error`, `is-invalid`, dan `invalid-feedback` untuk input yang diperlukan.
- Nilai default status sidang diatur ke `terjadwal` pada form create.

## 5. Tampilan

- Menggunakan layout admin yang sama seperti modul Hakim dan Perkara.
- Menggunakan Bootstrap 5 dan Bootstrap Icons.
- Bootstrap CSS/JS dimuat melalui `@push('styles')` dan `@push('scripts')` agar hanya aktif pada modul ini.

## 6. Placeholder FC/SAW

- Pada halaman detail, dibuat card placeholder berjudul "Hasil Perhitungan Prioritas" dengan status "Belum dilakukan".
- Card tersebut hanya sebagai penanda untuk sprint berikutnya, tanpa logika perhitungan.

## 7. Verifikasi

- File Blade dibuat pada path yang sesuai.
- Struktur view mengikuti pola modul sebelumnya.
- Tidak ada perubahan pada Controller, Service, Model, Migration, Request, Route, atau logika bisnis.

## 8. Status Sprint

- Status: Selesai.
