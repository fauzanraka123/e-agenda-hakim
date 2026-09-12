# Laporan Sprint 3.1 — Backend Foundation Hakim Module
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 8 Juli 2026
**Framework:** Laravel 10.50.2 | PHP 8.3.28

---

## 1. Ringkasan Pekerjaan

Sprint ini membangun **backend foundation** untuk modul Hakim.
Tidak ada UI, tidak ada CRUD logic, tidak ada implementasi bisnis.
Hanya pondasi arsitektur yang bersih dan siap dikembangkan.

---

## 2. Files Created / Modified

| No | Status | File | Keterangan |
|----|--------|------|------------|
| 1 | Diperbarui | `app/Models/Hakim.php` | Hapus helper method `isAktif()`, relasi dipertahankan |
| 2 | Baru | `app/Http/Requests/Admin/HakimRequest.php` | Form Request validasi create & update |
| 3 | Baru | `app/Services/HakimService.php` | Service layer, 6 method skeleton + TODO |
| 4 | Diperbarui | `app/Http/Controllers/Admin/HakimController.php` | Resource Controller + Dependency Injection |
| 5 | Diperbarui | `routes/web.php` | Route::resource terdaftar di prefix admin |

---

## 3. Folder Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Admin/
│   │       └── HakimController.php       ← resource controller (DI HakimService)
│   └── Requests/
│       └── Admin/
│           └── HakimRequest.php          ← form request (create & update)
├── Models/
│   └── Hakim.php                         ← model (reviewed & cleaned)
└── Services/
    └── HakimService.php                  ← service layer (6 empty methods)
```

---

## 4. Hakim Model

### Fillable
```php
protected $fillable = [
    'id_user',
    'nama_hakim',
    'nip',
    'status',
];
```

### Casts
```php
protected $casts = [
    'status' => 'string',
];
```

### Relationships
| Relasi | Target | Foreign Key |
|--------|--------|-------------|
| `belongsTo` | `User` | `hakim.id_user → users.id` |
| `hasMany` | `JadwalSidang` | `jadwal_sidang.id_hakim` |

### Yang Dihapus
- Method `isAktif()` — tidak diperlukan di model, logika ini masuk ke Service

---

## 5. Validation Rules (HakimRequest)

| Field | Rules | Pesan Error |
|-------|-------|-------------|
| `nama_hakim` | required, string, min:3, max:100 | "Nama hakim wajib diisi." |
| `nip` | required, string, digits:18, unique(hakim) | "NIP harus terdiri dari 18 digit angka." / "NIP sudah terdaftar." |
| `email` | required, string, email, max:255, unique(users) | "Format email tidak valid." / "Email sudah terdaftar." |
| `status` | required, in:aktif,nonaktif | "Status harus berupa aktif atau nonaktif." |

**Catatan:** Rule `unique` secara otomatis mengabaikan record sendiri saat update (menggunakan `Rule::ignore`).

---

## 6. Service Methods (HakimService)

| No | Method | Return Type | TODO |
|----|--------|-------------|------|
| 1 | `index(array $filters)` | `LengthAwarePaginator` | Query + filter + eager load `user` + pagination |
| 2 | `store(array $data)` | `Hakim` | Buat `User` + `Hakim` + assign role `hakim` + `DB::transaction` |
| 3 | `update(Hakim $hakim, array $data)` | `Hakim` | Update `hakim` + update `user.email` + `DB::transaction` |
| 4 | `destroy(Hakim $hakim)` | `bool` | Cek jadwal aktif → hapus `Hakim` + `User` + `DB::transaction` |
| 5 | `toggleStatus(Hakim $hakim)` | `Hakim` | Toggle `aktif` ↔ `nonaktif` |
| 6 | `find(int $id)` | `Hakim` | `findOrFail` + eager load `['user', 'jadwalSidang']` |

---

## 7. Route List

| Method | URI | Route Name | Middleware |
|--------|-----|------------|------------|
| GET | `admin/hakim` | `admin.hakim.index` | auth, admin |
| POST | `admin/hakim` | `admin.hakim.store` | auth, admin |
| GET | `admin/hakim/create` | `admin.hakim.create` | auth, admin |
| GET | `admin/hakim/{id}` | `admin.hakim.show` | auth, admin |
| PUT/PATCH | `admin/hakim/{id}` | `admin.hakim.update` | auth, admin |
| DELETE | `admin/hakim/{id}` | `admin.hakim.destroy` | auth, admin |
| GET | `admin/hakim/{id}/edit` | `admin.hakim.edit` | auth, admin |

**Total routes aktif sistem: 23**

---

## 8. Coding Standards Diterapkan

| Standard | Diterapkan |
|----------|------------|
| Dependency Injection | ✅ `HakimService` di-inject via constructor |
| Service Layer Pattern | ✅ Controller hanya memanggil service |
| Form Request | ✅ `HakimRequest` memisahkan validasi dari controller |
| Type Hinting | ✅ Semua parameter memiliki type hint |
| Return Types | ✅ Semua method memiliki return type declaration |
| `readonly` Property | ✅ `private readonly HakimService $hakimService` |
| Bahasa Indonesia | ✅ Semua pesan validasi dalam Bahasa Indonesia |

---

## 9. Yang Tidak Dibuat (Sesuai Instruksi)

- ❌ Blade Views
- ❌ CRUD Implementation
- ❌ Database Transaction Logic
- ❌ Seeder
- ❌ Perubahan Dashboard
- ❌ Forward Chaining / SAW
- ❌ Scheduling Logic

---

## 10. Verifikasi

```bash
php -l app/Models/Hakim.php
# No syntax errors detected

php -l app/Http/Requests/Admin/HakimRequest.php
# No syntax errors detected

php -l app/Services/HakimService.php
# No syntax errors detected

php -l app/Http/Controllers/Admin/HakimController.php
# No syntax errors detected

php artisan route:list --path=admin/hakim
# 7 routes terdaftar dengan benar
```

---

## 11. Status Siap Sprint Berikutnya

| Komponen | Status |
|----------|--------|
| Model Hakim | ✅ Clean & ready |
| HakimRequest | ✅ Ready untuk digunakan di store & update |
| HakimService | ✅ Skeleton ready, tinggal implementasi logic |
| HakimController | ✅ Wired ke service, siap terima response |
| Routes | ✅ Terdaftar & terlindungi middleware |

**Sprint berikutnya:** Implementasi CRUD logic di `HakimService` + Blade Views.

---

*Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean pada E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon Menggunakan Metode Forward Chaining dan SAW*
