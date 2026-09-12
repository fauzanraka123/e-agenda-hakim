# Laporan Sprint 3.2 — Business Logic HakimService
## Sistem E-Agenda Hakim — PA Kabupaten Cirebon
**Tanggal:** 8 Juli 2026
**Framework:** Laravel 10.50.2 | PHP 8.3.28

---

## 1. Ringkasan Pekerjaan

Sprint ini mengimplementasikan **business logic penuh** di `HakimService`.
Controller tetap tipis — hanya memanggil service dan mengembalikan response.
Tidak ada Blade, tidak ada UI, tidak ada modul lain yang disentuh.

---

## 2. Files Modified

| No | File | Status |
|----|------|--------|
| 1 | `app/Services/HakimService.php` | Implementasi penuh (6 method) |
| 2 | `app/Http/Controllers/Admin/HakimController.php` | Rename + tambah `changeStatus`, exception handling di `destroy` |
| 3 | `routes/web.php` | Tambah route `PATCH hakim/{id}/status` |

---

## 3. Implemented Methods

### `index(array $filters): LengthAwarePaginator`

```php
Hakim::query()
    ->with('user')
    ->when($filters['search'], fn($q) => $q
        ->where('nama_hakim', 'like', "%keyword%")
        ->orWhere('nip', 'like', "%keyword%")
        ->orWhereHas('user', fn($u) => $u->where('email', 'like', "%keyword%"))
    )
    ->when($filters['status'], fn($q) => $q->where('status', $filters['status']))
    ->orderBy('nama_hakim', 'asc')
    ->paginate(10)
    ->withQueryString();
```

**Filter yang didukung:**
| Parameter | Mencari di |
|-----------|-----------|
| `search` | `hakim.nama_hakim`, `hakim.nip`, `users.email` |
| `status` | `hakim.status` (aktif / nonaktif) |

---

### `store(array $data): Hakim`

**Transaction flow:**

```
DB::transaction() {
    1. User::create([name, email, password=Hash('password123'), nip, jabatan='Hakim'])
    2. $user->assignRole('hakim')          ← Spatie Permission
    3. Hakim::create([id_user, nama_hakim, nip, status])
    4. return $hakim->load('user')
}
```

- Password default: `password123` (di-hash dengan `Hash::make`)
- Jika salah satu langkah gagal → seluruh transaksi di-rollback otomatis
- Relasi `user` langsung di-load sebelum return

---

### `update(Hakim $hakim, array $data): Hakim`

**Transaction flow:**

```
DB::transaction() {
    1. $hakim->update([nama_hakim, nip, status])
    2. $hakim->user->update([name, email, nip])
    3. return $hakim->load('user')
}
```

- Data di dua tabel (`hakim` dan `users`) diupdate dalam satu transaksi
- Jika salah satu gagal → rollback otomatis

---

### `destroy(Hakim $hakim): bool`

**Delete flow:**

```
LANGKAH 1 — Business Rule Check:
  IF hakim->jadwalSidang()->exists()
    → throw RuntimeException("Hakim tidak dapat dihapus karena sudah memiliki riwayat jadwal sidang.")
    → STOP. Tidak ada yang dihapus.

LANGKAH 2 — Hapus (jika lolos):
  DB::transaction() {
    $user = $hakim->user          ← simpan referensi dulu
    $hakim->delete()              ← hapus hakim
    $user->delete()               ← hapus user
    return true
  }
```

- Cek `jadwalSidang()->exists()` mencakup **semua status** (terjadwal, selesai, ditunda, berlangsung)
- Hakim yang pernah punya jadwal sidang apapun **tidak bisa dihapus selamanya**
- Ini menjaga integritas data historis persidangan

---

### `changeStatus(Hakim $hakim): Hakim`

```php
$hakim->update([
    'status' => $hakim->status === 'aktif' ? 'nonaktif' : 'aktif'
]);

return $hakim->refresh();
```

- Toggle sederhana: `aktif` ↔ `nonaktif`
- `refresh()` memastikan instance yang dikembalikan sinkron dengan database
- **Rename dari `toggleStatus()` → `changeStatus()`** sesuai instruksi sprint

---

### `find(int $id): Hakim`

```php
return Hakim::with(['user', 'jadwalSidang'])->findOrFail($id);
```

- Eager load dua relasi sekaligus untuk menghindari N+1
- Lempar `ModelNotFoundException` (HTTP 404) otomatis jika tidak ditemukan

---

## 4. Exception Handling

| Exception | Dimana dilempar | Ditangkap di | Pesan |
|-----------|----------------|--------------|-------|
| `RuntimeException` | `HakimService::destroy()` | `HakimController::destroy()` | "Hakim tidak dapat dihapus karena sudah memiliki riwayat jadwal sidang." |
| `ModelNotFoundException` | `Hakim::findOrFail()` | Laravel default (404) | Model not found |
| `\Throwable` | `DB::transaction()` | Laravel default (500) | Rollback otomatis |

---

## 5. Route List (Final)

| Method | URI | Route Name | Keterangan |
|--------|-----|------------|------------|
| GET | `admin/hakim` | `admin.hakim.index` | Daftar + search + filter |
| POST | `admin/hakim` | `admin.hakim.store` | Simpan hakim baru |
| GET | `admin/hakim/create` | `admin.hakim.create` | Form tambah |
| GET | `admin/hakim/{id}` | `admin.hakim.show` | Detail hakim |
| PUT/PATCH | `admin/hakim/{id}` | `admin.hakim.update` | Update hakim |
| DELETE | `admin/hakim/{id}` | `admin.hakim.destroy` | Hapus hakim |
| GET | `admin/hakim/{id}/edit` | `admin.hakim.edit` | Form edit |
| **PATCH** | **`admin/hakim/{id}/status`** | **`admin.hakim.changeStatus`** | **Toggle status** ← Baru |

**Total routes sistem: 24**

---

## 6. Controller — Tetap Thin

```php
// Contoh destroy — paling kompleks yang ada di controller:
public function destroy(int $id): RedirectResponse
{
    try {
        $hakim = $this->hakimService->find($id);
        $this->hakimService->destroy($hakim);

        return redirect()->route('admin.hakim.index')
            ->with('success', 'Data hakim berhasil dihapus.');

    } catch (RuntimeException $e) {
        return redirect()->route('admin.hakim.index')
            ->with('error', $e->getMessage());
    }
}
```

Tidak ada query, tidak ada logika bisnis. Controller hanya:
1. Panggil service
2. Tangkap exception jika ada
3. Return redirect dengan flash message

---

## 7. Search Flow

```
Request masuk: GET /admin/hakim?search=ahmad&status=aktif

  HakimController::index()
    └── HakimService::index(['search' => 'ahmad', 'status' => 'aktif'])
          └── Hakim::query()
                ->with('user')
                ->when('ahmad') → WHERE nama_hakim LIKE '%ahmad%'
                                  OR nip LIKE '%ahmad%'
                                  OR users.email LIKE '%ahmad%'
                ->when('aktif') → AND status = 'aktif'
                ->orderBy('nama_hakim', 'asc')
                ->paginate(10)
                ->withQueryString()   ← query string tetap di pagination link
```

---

## 8. Verifikasi

```bash
php -l app/Services/HakimService.php
# No syntax errors detected

php -l app/Http/Controllers/Admin/HakimController.php
# No syntax errors detected

php artisan route:list
# Showing [24] routes — semua hakim routes terdaftar
```

---

## 9. Yang Tidak Dibuat (Sesuai Instruksi)

- ❌ Blade Views
- ❌ Seeder / Factory
- ❌ Perubahan Dashboard
- ❌ Modul Perkara / Forward Chaining / SAW
- ❌ Scheduling / Ranking / PDF

---

## 10. Status Siap Sprint Berikutnya

| Komponen | Status |
|----------|--------|
| `HakimService::index()` | ✅ Implementasi selesai |
| `HakimService::store()` | ✅ Implementasi selesai |
| `HakimService::update()` | ✅ Implementasi selesai |
| `HakimService::destroy()` | ✅ Implementasi selesai |
| `HakimService::changeStatus()` | ✅ Implementasi selesai |
| `HakimService::find()` | ✅ Implementasi selesai |
| Controller exception handling | ✅ Selesai |
| Route changeStatus | ✅ Terdaftar |

**Sprint berikutnya:** Blade Views untuk modul Hakim (index, create, edit, show).

---

*Sistem Pendukung Keputusan Penjadwalan Sidang Berbasis Prioritas Antrean pada E-Agenda Hakim Pengadilan Agama Kabupaten Cirebon Menggunakan Metode Forward Chaining dan SAW*
