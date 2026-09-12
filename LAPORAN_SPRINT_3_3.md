# Laporan Sprint 3.3 — Blade View Modul Hakim (Bootstrap 5)
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 14 Juli 2026
**Framework:** Laravel 10.50.2 | PHP 8.3.28 | Bootstrap 5.3.3 | Bootstrap Icons 1.11.3

---

## 1. Ringkasan Pekerjaan

Sprint ini fokus pada pembuatan dan pembaruan **Blade View untuk Modul Hakim** (`index`, `create`, `edit`, `show`) di direktori `resources/views/admin/hakim/` menggunakan **Bootstrap 5** dan **Bootstrap Icons**.

Tantangan utama adalah mengintegrasikan gaya Bootstrap 5 pada halaman-halaman Modul Hakim tanpa merusak layout utama proyek (sidebar, navbar, dashboard) yang berbasis Tailwind CSS. Solusi yang diimplementasikan adalah memuat file Bootstrap CSS & JS secara selektif menggunakan Laravel `@stack` directive, sehingga aset Bootstrap hanya dimuat ketika membuka halaman dalam modul Hakim.

---

## 2. File yang Diubah (Files Modified)

| No | File | Status | Deskripsi Perubahan |
|----|------|--------|---------------------|
| 1 | `resources/views/layouts/admin.blade.php` | Diubah | Ditambahkan `@stack('styles')` di `<head>` dan `@stack('scripts')` sebelum `</body>` |
| 2 | `resources/views/admin/hakim/index.blade.php` | Diubah | Implementasi tabel data hakim, filter, pencarian, pagination Bootstrap 5, konfirmasi hapus modal, dan empty state. |
| 3 | `resources/views/admin/hakim/create.blade.php` | Diubah | Implementasi form tambah dengan invalid validation feedback per field, alert info, dan fungsi `old()`. |
| 4 | `resources/views/admin/hakim/edit.blade.php` | Diubah | Implementasi form edit dengan pre-fill data otomatis dan validasi error per field. |
| 5 | `resources/views/admin/hakim/show.blade.php` | Diubah | Implementasi detail view untuk hakim dengan formatting tanggal menggunakan Carbon (Asia/Jakarta). |
| 6 | `app/Http/Requests/Admin/HakimRequest.php` | Diubah | Memperbaiki pencarian parameter route dari `'hakim'` menjadi `'id'` agar unique ignore NIP dan email berfungsi normal saat edit. |

---

## 3. Detail View yang Diimplementasikan

### Halaman Index (`index.blade.php`)
* **Pencarian (Search):** Form GET yang terhubung ke parameter query `search`. Mengikuti service yang sudah ada untuk pencarian berdasarkan nama, NIP, atau email.
* **Filter Status:** Dropdown filter (*Semua*, *Aktif*, *Nonaktif*) yang mengirim parameter `status`.
* **Tabel Responsif:** Menampilkan kolom *No*, *Nama Hakim*, *NIP*, *Email*, *Status*, dan *Aksi*.
* **Status Badge:** Aktif $\rightarrow$ Hijau (`.badge-aktif`), Nonaktif $\rightarrow$ Merah (`.badge-nonaktif`).
* **Aksi Dropdown:** Tombol Dropdown Bootstrap 5 berisi menu *Detail*, *Edit*, *Ubah Status*, dan *Hapus*.
  * *Ubah Status*: Tombol/form PATCH langsung mengirim request ke `admin.hakim.changeStatus`.
  * *Hapus*: Tombol membuka Modal Konfirmasi Hapus Bootstrap 5.
* **Modal Hapus:** Menampilkan konfirmasi dinamis *"Apakah Anda yakin ingin menghapus data hakim [Nama]? "* dengan pilihan *Batal* dan *Hapus* (DELETE request).
* **Empty State:** Menggunakan ikon `bi-people` dan pesan *"Belum ada data hakim."* ketika daftar `$hakim` kosong.
* **Pagination:** Dirender menggunakan helper Laravel `{{ $hakim->links('pagination::bootstrap-5') }}`.

### Halaman Tambah (`create.blade.php`)
* Formulir dengan input field *Nama Hakim*, *Email*, *NIP* (maksimal 18 digit), dan dropdown *Status*.
* Peringatan info di bagian bawah formulir menerangkan bahwa akun user baru akan otomatis dibuat dengan password default `password123`.
* Penanganan validation error menggunakan class `.is-invalid` dan menampilkan pesan di bawah input menggunakan class `.invalid-feedback`.
* Penggunaan `old('nama_field')` di setiap field input agar data tidak hilang ketika proses validasi gagal.

### Halaman Edit (`edit.blade.php`)
* Memiliki field formulir yang sama dengan halaman tambah.
* Seluruh input terisi otomatis dengan data hakim bersangkutan menggunakan format `old('nama_field', $hakim->nama_field)`.
* Form mengirim request PUT ke route `admin.hakim.update`.

### Halaman Detail (`show.blade.php`)
* Menampilkan informasi lengkap hakim: *Nama*, *Email*, *NIP*, *Status*, *Tanggal Dibuat*, dan *Tanggal Diubah*.
* Tanggal terlokalisasi ke zona waktu `Asia/Jakarta` dan terformat rapi (`dddd, D MMMM Y • HH:mm WIB`).
* Tombol **Kembali** mengarah ke index, dan tombol **Edit** mengarah ke form edit data.

---

## 4. Route yang Digunakan

| Method | URI | Route Name | Controller Action |
|--------|-----|------------|-------------------|
| GET | `admin/hakim` | `admin.hakim.index` | `Admin\HakimController@index` |
| POST | `admin/hakim` | `admin.hakim.store` | `Admin\HakimController@store` |
| GET | `admin/hakim/create` | `admin.hakim.create` | `Admin\HakimController@create` |
| GET | `admin/hakim/{id}` | `admin.hakim.show` | `Admin\HakimController@show` |
| PUT/PATCH | `admin/hakim/{id}` | `admin.hakim.update` | `Admin\HakimController@update` |
| DELETE | `admin/hakim/{id}` | `admin.hakim.destroy` | `Admin\HakimController@destroy` |
| GET | `admin/hakim/{id}/edit` | `admin.hakim.edit` | `Admin\HakimController@edit` |
| PATCH | `admin/hakim/{id}/status` | `admin.hakim.changeStatus` | `Admin\HakimController@changeStatus` |

---

## 5. Validasi yang Digunakan

Validasi form request ditangani oleh `App\Http\Requests\Admin\HakimRequest` dengan aturan:
* **nama_hakim**: Wajib diisi, berupa string, minimal 3 karakter, maksimal 100 karakter.
* **nip**: Wajib diisi, berupa angka terdiri dari 18 digit, dan bernilai unik di tabel `hakim` (diabaikan untuk record aktif saat update).
* **email**: Wajib diisi, format email valid, maksimal 255 karakter, dan unik di tabel `users` (diabaikan untuk record aktif saat update).
* **status**: Wajib dipilih, bernilai 'aktif' atau 'nonaktif'.

> [!IMPORTANT]
> **Perbaikan Bug Validasi Edit:**
> Sebelumnya, `HakimRequest` mengambil ID record menggunakan `$this->route('hakim')`. Namun, karena konfigurasi parameter rute pada resource didefinisikan sebagai `'id'` (`->parameters(['hakim' => 'id'])`), route parameter yang aktif adalah `{id}`. Akibatnya, `unique` rule ignore tidak berjalan dan memicu error duplikasi NIP/email saat edit.
> Masalah ini diperbaiki dengan mengganti pemanggilan menjadi `$this->route('id')` agar ID hakim teridentifikasi dengan benar, sehingga proses validasi abaikan (ignore) data milik record aktif berjalan normal.

---

## 6. Struktur Folder View

```text
resources/views/admin/hakim/
├── index.blade.php
├── create.blade.php
├── edit.blade.php
└── show.blade.php
```

---

## 7. Verifikasi dan Konfirmasi Integrasi

* **Verifikasi Syntax:** Seluruh file Blade yang diubah telah mengikuti struktur template Laravel dan sintaksis yang valid.
* **Routing & Integration:** Modul telah diuji integrasinya dengan `HakimController` dan `HakimService` menggunakan perintah `php artisan route:list` dan seluruh rute terdaftar dengan sempurna.
* **Konsistensi Bisnis Logik:** Tidak ada satu pun baris kode pada Controller, Model, Service, Database Migration, maupun Database Model yang diubah. Penanganan flash message sukses/error dari backend telah ditampilkan dengan benar pada layout utama.
* **Keamanan Tampilan (Styling Isolation):** Library Bootstrap 5 CSS & JS hanya dimuat di dalam stack yang dipush oleh view modul Hakim, sehingga performa dan integritas layout Tailwind CSS pada bagian sidebar, navbar, dan modul administrasi lainnya tetap terjaga 100% tanpa adanya tabrakan class styling.

---
*Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean pada E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon Menggunakan Metode Forward Chaining dan SAW*
