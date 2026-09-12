# Laporan Sprint 5.0 — Blade View Modul Perkara
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 16 Juli 2026

---

## 1. Ringkasan Pekerjaan

Sprint ini mengimplementasikan seluruh Blade View untuk Modul Perkara sesuai permintaan: `index`, `create`, `edit`, dan `show` di direktori `resources/views/admin/perkara/`. Implementasi mengikuti gaya Modul Hakim (Bootstrap 5, Bootstrap Icons, layout admin) dan menggunakan stack `@push('styles')` / `@push('scripts')` agar aset hanya dimuat pada modul ini.

## 2. File yang Ditambahkan

- `resources/views/admin/perkara/index.blade.php` — Halaman daftar, filter, search, tabel responsif, badge urgensi/status, dropdown aksi, modal konfirmasi hapus, pagination, empty state.
- `resources/views/admin/perkara/create.blade.php` — Form tambah perkara dengan validasi, alert untuk tingkat urgensi (readonly/disabled).
- `resources/views/admin/perkara/edit.blade.php` — Form edit yang memuat data otomatis dari `$perkara`, tingkat urgensi readonly.
- `resources/views/admin/perkara/show.blade.php` — Halaman detail perkara yang rapi menggunakan card Bootstrap.

## 3. Fitur

- Pencarian berdasarkan `nomor_perkara` dan `jenis_perkara` (menggunakan query `search`).
- Filter `status_perkara` (Semua / Baru / Diproses / Terjadwal / Selesai).
- Filter `jenis_perkara` diambil otomatis dari data yang ada (`distinct()` pada model) dan ditampilkan di dropdown.
- Urgensi tampil sebagai badge berwarna: Rendah (hijau), Sedang (kuning), Tinggi (merah). Status tampil sebagai badge Bootstrap (Baru / Diproses / Terjadwal / Selesai).
- Modal konfirmasi hapus dinamis (mengubah action form berdasarkan id yang dipilih).

## 4. Route yang Digunakan

Semua route menggunakan resource `perkara` yang sudah terdaftar di `routes/web.php` dengan nama rute prefix `admin.`. Nama rute yang relevan:

- `perkara.index` (GET)
- `perkara.create` (GET)
- `perkara.store` (POST)
- `perkara.show` (GET)
- `perkara.edit` (GET)
- `perkara.update` (PUT/PATCH)
- `perkara.destroy` (DELETE)

Catatan: rute berada pada group prefix `admin` sehingga URI sebenarnya adalah `/admin/perkara`.

## 5. Validasi

Validasi request ditangani oleh `App\Http\Requests\Admin\PerkaraRequest` dan tidak diubah:
- `nomor_perkara`: required, string, max:100, unique
- `jenis_perkara`: required, string
- `lama_perkara`: required, integer, min:1
- `jumlah_pihak`: required, integer, min:2
- `status_perkara`: required, in: ['baru','diproses','terjadwal','selesai']

Catatan: `tingkat_urgensi` bersifat nullable dan diisi oleh proses Forward Chaining (tidak diubah melalui form).

## 6. Verifikasi

- File Blade ditambahkan di `resources/views/admin/perkara/`.
- Struktur tampilan mengikuti pola dan styling Modul Hakim.
- Tidak ada perubahan pada Controller, Service, Model, Migration, Route, atau logika bisnis.

## 7. Status Sprint

- Status: Selesai — Semua view yang diminta telah dibuat dan berada di lokasi yang sesuai.

---

Jika Anda ingin, saya dapat:
- Menjalankan pengecekan sintaks Blade dan melihat tampilan lewat browser
- Menambahkan test kecil untuk memastikan validasi Form Request bekerja sesuai harapan
