# Laporan Sprint 6.0 — Backend Foundation Modul Jadwal Sidang
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 16 Juli 2026

---

## 1. Ringkasan Pekerjaan

Sprint ini membangun pondasi backend untuk Modul Jadwal Sidang. Fokus pada pembuatan controller tipis (resource), Form Request untuk validasi, skeleton service `JadwalService`, dan pendaftaran route resource `admin/jadwal` dengan parameter `{id}`. Tidak ada implementasi business logic, Blade, migration, atau model yang diubah.

## 2. File yang Dibuat

- `app/Http/Controllers/Admin/JadwalController.php` — Resource controller tipis, semua logika didelegasikan ke `JadwalService`.
- `app/Http/Requests/Admin/JadwalRequest.php` — Form Request berisi aturan validasi dan pesan dalam Bahasa Indonesia.
- `app/Services/JadwalService.php` — Skeleton service dengan method stub dan TODO comment: `index()`, `store()`, `update()`, `destroy()`, `find()`.

## 3. Route

Resource route `admin/jadwal` telah didaftarkan di `routes/web.php` dengan konfigurasi parameter `{id}` konsisten mengikuti style resource lain:

- `admin/jadwal` (GET) -> `jadwal.index`
- `admin/jadwal/create` (GET) -> `jadwal.create`
- `admin/jadwal` (POST) -> `jadwal.store`
- `admin/jadwal/{id}` (GET) -> `jadwal.show`
- `admin/jadwal/{id}/edit` (GET) -> `jadwal.edit`
- `admin/jadwal/{id}` (PUT/PATCH) -> `jadwal.update`
- `admin/jadwal/{id}` (DELETE) -> `jadwal.destroy`

Catatan: rute berada di group prefix `admin` sehingga nama rute prefiks `admin.` dikenakan oleh group.

## 4. Validasi (Form Request)

Semua aturan validasi berada di `App\Http\Requests\Admin\JadwalRequest` dengan pesan error dalam Bahasa Indonesia:

- `id_hakim`: required, integer, exists:hakim,id_hakim
- `id_perkara`: required, integer, exists:perkara,id_perkara
- `tanggal_sidang`: required, date
- `jam_sidang`: required, date_format:H:i
- `ruang_sidang`: required, string, max:100
- `status_sidang`: required, in: terjadwal, berlangsung, selesai, ditunda

Pesan validasi dan atribut telah disesuaikan ke Bahasa Indonesia.

## 5. Service Skeleton

`App\Services\JadwalService` berisi method berikut dengan type hints dan komentar TODO, namun tanpa implementasi:

- `index(array $filters = []): LengthAwarePaginator` — TODO: implementasi pencarian, filter, eager loading
- `store(array $data): JadwalSidang` — TODO: validasi bentrok jadwal, simpan jadwal, sinkronisasi status perkara
- `update(JadwalSidang $jadwal, array $data): JadwalSidang` — TODO: validasi dan update
- `destroy(JadwalSidang $jadwal): bool` — TODO: cek dependensi dan hapus
- `find(int $id): JadwalSidang` — TODO: temukan record (eager load relasi jika perlu)

Semua method saat ini melemparkan RuntimeException('Method not implemented.') untuk menandakan bahwa implementasi akan dilakukan pada sprint berikutnya.

## 6. Controller

`App\Http\Controllers\Admin\JadwalController` adalah resource controller yang sangat tipis dan hanya melakukan:

- Pemanggilan method service sesuai aksi (index/create/store/show/edit/update/destroy).
- Mengembalikan view `admin.jadwal.*` atau redirect dengan flash message.

Controller tidak melakukan query database secara langsung dan menggunakan Dependency Injection untuk menerima `JadwalService`.

## 7. Verifikasi Syntax

- Semua file PHP yang ditambahkan mengikuti namespace dan sintaks PHP yang konsisten dengan kode existing.
- Tidak ada perubahan pada Model, Migration, atau Blade.

## 8. Siap Sprint Berikutnya

Persiapan untuk Sprint berikutnya:

- Implementasi business logic di `JadwalService` (validasi bentrok, penyimpanan, sinkronisasi status perkara).
- Tambah Blade view untuk Modul Jadwal (`index/create/edit/show`).
- Implementasi Forward Chaining dan SAW untuk penjadwalan prioritas.

---

Jika Anda setuju, saya bisa lanjut mengimplementasikan skeleton service menjadi fungsional pada Sprint 6.1 atau membuat Blade view untuk Modul Jadwal sekarang.
