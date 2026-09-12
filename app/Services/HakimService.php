<?php

namespace App\Services;

use App\Models\Hakim;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class HakimService
{
    /**
     * Ambil daftar hakim dengan filter pencarian dan pagination.
     *
     * Filter yang didukung:
     *   - search : mencari di nama_hakim, nip, dan email user
     *   - status : filter berdasarkan status ('aktif' / 'nonaktif')
     *
     * @param  array<string, mixed>  $filters
     */
    public function index(array $filters = []): LengthAwarePaginator
    {
        return Hakim::query()
            ->with('user')
            ->when(
                ! empty($filters['search']),
                function ($query) use ($filters) {
                    $keyword = $filters['search'];

                    $query->where(function ($q) use ($keyword) {
                        $q->where('nama_hakim', 'like', "%{$keyword}%")
                          ->orWhere('nip', 'like', "%{$keyword}%")
                          ->orWhereHas('user', function ($u) use ($keyword) {
                              $u->where('email', 'like', "%{$keyword}%");
                          });
                    });
                }
            )
            ->when(
                ! empty($filters['status']),
                fn ($query) => $query->where('status', $filters['status'])
            )
            ->orderBy('nama_hakim', 'asc')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Ambil akun hasil register yang belum disetujui sebagai hakim.
     */
    public function getCalonHakim()
    {
        return User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn ($query) => $query->where('name', 'user'))
            ->whereDoesntHave('hakim')
            ->orderBy('email')
            ->get(['id', 'name', 'email']);
    }

    /**
    * Kaitkan akun hasil register dengan data Hakim dalam satu transaksi.
     *
     * Alur:
    *   1. Ambil User yang dipilih Admin/Panitera
     *   2. Assign role 'hakim' ke User
     *   3. Buat record Hakim yang terhubung ke User
     *   4. Seluruh proses di-wrap dalam DB::transaction()
     *
     * @param  array<string, mixed>  $data  Data tervalidasi dari HakimRequest
     * @throws \Throwable  Jika transaksi gagal
     */
    public function store(array $data): Hakim
    {
        return DB::transaction(function () use ($data): Hakim {
            // 1. Ambil akun hasil register yang dipilih
            $user = User::query()->lockForUpdate()->findOrFail($data['user_id']);

            if ($user->hakim()->exists()) {
                throw new RuntimeException('Akun tersebut sudah terdaftar sebagai hakim.');
            }

            // 2. Assign role hakim via Spatie Permission
            $user->syncRoles(['hakim']);
            $user->update([
                'nip' => $data['nip'],
                'jabatan' => 'Hakim',
            ]);

            // 3. Buat record Hakim yang terhubung ke User
            $hakim = Hakim::create([
                'id_user'    => $user->id,
                'nama_hakim' => $user->name,
                'nip'        => $data['nip'],
                'status'     => $data['status'],
            ]);

            // Load relasi agar instance yang dikembalikan sudah lengkap
            return $hakim->load('user');
        });
    }

    /**
     * Update data Hakim dan email User yang terhubung dalam satu transaksi.
     *
     * Alur:
     *   1. Update kolom di tabel hakim (nama_hakim, nip, status)
     *   2. Update name dan email di tabel users via relasi
     *   3. Seluruh proses di-wrap dalam DB::transaction()
     *
     * @param  Hakim                 $hakim  Instance hakim yang akan diupdate
     * @param  array<string, mixed>  $data   Data tervalidasi dari HakimRequest
     * @throws \Throwable  Jika transaksi gagal
     */
    public function update(Hakim $hakim, array $data): Hakim
    {
        return DB::transaction(function () use ($hakim, $data): Hakim {
            // 1. Update data di tabel hakim
            $hakim->update([
                'nama_hakim' => $data['nama_hakim'],
                'nip'        => $data['nip'],
                'status'     => $data['status'],
            ]);

            // 2. Update data di tabel users via relasi
            $hakim->user->update([
                'name'  => $data['nama_hakim'],
                'email' => $data['email'],
                'nip'   => $data['nip'],
            ]);

            return $hakim->load('user');
        });
    }

    /**
     * Hapus data Hakim beserta User yang terhubung.
     *
     * Aturan bisnis:
     *   - Jika hakim SUDAH PERNAH memiliki jadwal sidang (riwayat apapun):
     *     → Tolak penghapusan, lempar RuntimeException dengan pesan ramah.
     *   - Jika hakim BELUM PERNAH memiliki jadwal sidang:
     *     → Hapus record Hakim, lalu hapus User terhubung dalam satu transaksi.
     *
     * @param  Hakim  $hakim  Instance hakim yang akan dihapus
     * @throws RuntimeException  Jika hakim memiliki riwayat jadwal sidang
     * @throws \Throwable  Jika transaksi gagal
     */
    public function destroy(Hakim $hakim): bool
    {
        // Cek riwayat jadwal sidang (seluruh status, bukan hanya aktif)
        if ($hakim->jadwalSidang()->exists()) {
            throw new RuntimeException(
                'Hakim tidak dapat dihapus karena sudah memiliki riwayat jadwal sidang.'
            );
        }

        return DB::transaction(function () use ($hakim): bool {
            // Simpan referensi user sebelum hakim dihapus
            $user = $hakim->user;

            // Hapus record hakim
            $hakim->delete();

            // Hapus akun user terhubung
            $user->delete();

            return true;
        });
    }

    /**
     * Ubah status hakim antara 'aktif' dan 'nonaktif'.
     *
     * Alur:
     *   - Jika status saat ini 'aktif'  → ubah ke 'nonaktif'
     *   - Jika status saat ini 'nonaktif' → ubah ke 'aktif'
     *
     * @param  Hakim  $hakim  Instance hakim yang akan diubah statusnya
     */
    public function changeStatus(Hakim $hakim): Hakim
    {
        $hakim->update([
            'status' => $hakim->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return $hakim->refresh();
    }

    /**
     * Temukan satu data Hakim berdasarkan primary key.
     * Eager load relasi user dan jadwal sidang.
     *
     * @param  int  $id  Primary key id_hakim
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function find(int $id): Hakim
    {
        return Hakim::with(['user', 'jadwalSidang'])
            ->findOrFail($id);
    }

    /**
     * Hitung statistik jadwal sidang untuk satu hakim.
     *
     * Mengembalikan:
     *   - sidang_hari_ini: jadwal untuk hari ini (tanpa status 'selesai')
     *   - sidang_mendatang: jadwal untuk tanggal > hari ini
     *   - sidang_selesai: jadwal dengan status 'selesai'
     *
     * @param  int  $hakimId  Primary key id_hakim
     * @return array<string, int>  ['sidang_hari_ini' => int, 'sidang_mendatang' => int, 'sidang_selesai' => int]
     */
    public function getStatistikSidang(int $hakimId): array
    {
        $today = now()->toDateString();

        $jadwalQuery = \App\Models\JadwalSidang::where('id_hakim', $hakimId);

        return [
            'sidang_hari_ini' => $jadwalQuery
                ->clone()
                ->whereDate('tanggal_sidang', $today)
                ->where('status_sidang', '!=', 'selesai')
                ->count(),

            'sidang_mendatang' => $jadwalQuery
                ->clone()
                ->where('tanggal_sidang', '>', $today)
                ->count(),

            'sidang_selesai' => $jadwalQuery
                ->clone()
                ->where('status_sidang', 'selesai')
                ->count(),
        ];
    }

    /**
     * Ambil daftar jadwal sidang untuk satu hakim dengan opsional filter.
     *
     * Filter yang didukung:
     *   - status_sidang: filter berdasarkan status ('terjadwal', 'berlangsung', 'selesai')
     *   - periode: 'hari_ini', 'mendatang', 'selesai' (override status_sidang)
     *   - tanggal: filter berdasarkan tanggal spesifik (format: Y-m-d)
     *
     * Eager load: perkara, hasilPerhitungan
     * Sorting: tanggal_sidang ASC, jam_sidang ASC
     *
     * @param  int                   $hakimId  Primary key id_hakim
     * @param  array<string, mixed>  $filters
     * @return \Illuminate\Support\Collection
     */
    public function getAgendaSidang(int $hakimId, array $filters = [])
    {
        $today = now()->toDateString();

        $query = \App\Models\JadwalSidang::where('id_hakim', $hakimId)
            ->with(['perkara', 'hasilPerhitungan']);

        // Filter berdasarkan periode jika ada
        $periode = $filters['periode'] ?? null;
        if ($periode === 'hari_ini') {
            $query->whereDate('tanggal_sidang', $today)
                  ->where('status_sidang', '!=', 'selesai');
        } elseif ($periode === 'mendatang') {
            $query->where('tanggal_sidang', '>', $today);
        } elseif ($periode === 'selesai') {
            $query->where('status_sidang', 'selesai');
        } elseif (!empty($filters['status_sidang'])) {
            // Filter status_sidang jika periode tidak diset
            $query->where('status_sidang', $filters['status_sidang']);
        }

        // Filter berdasarkan tanggal spesifik jika ada
        if (!empty($filters['tanggal'])) {
            $query->whereDate('tanggal_sidang', $filters['tanggal']);
        }

        // Sorting
        return $query->orderBy('tanggal_sidang', 'asc')
                     ->orderBy('jam_sidang', 'asc')
                     ->get();
    }

    /**
     * Update status sidang oleh hakim (hanya status, tidak boleh ubah data lain).
     *
     * Validasi:
     *   - Jadwal harus milik hakim yang bersangkutan
     *   - Status harus salah satu dari enum yang valid
     *
     * @param  int     $hakimId   Primary key id_hakim
     * @param  int     $jadwalId  Primary key id_jadwal
     * @param  string  $status    Status baru ('terjadwal', 'berlangsung', 'selesai', 'ditunda')
     * @return \App\Models\JadwalSidang
     * @throws RuntimeException  Jika jadwal bukan milik hakim atau status tidak valid
     */
    public function updateStatusSidang(int $hakimId, int $jadwalId, string $status): \App\Models\JadwalSidang
    {
        $validStatuses = ['terjadwal', 'berlangsung', 'selesai', 'ditunda'];

        if (!in_array($status, $validStatuses, true)) {
            throw new \RuntimeException('Status sidang tidak valid.');
        }

        $jadwal = \App\Models\JadwalSidang::where('id_jadwal', $jadwalId)
            ->where('id_hakim', $hakimId)
            ->firstOrFail();

        $jadwal->update(['status_sidang' => $status]);

        return $jadwal->fresh()->load(['perkara', 'hakim']);
    }
}
