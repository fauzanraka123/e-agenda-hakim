<?php

namespace App\Services;

use App\Models\JadwalSidang;
use App\Models\Hakim;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LaporanService
{
    /**
     * Membangun query dasar untuk laporan dengan relasi.
     */
    private function buildBaseQuery(array $filters): Builder
    {
        $query = JadwalSidang::query()
            ->with(['perkara', 'hakim', 'hasilPerhitungan'])
            ->join('perkara', 'jadwal_sidang.id_perkara', '=', 'perkara.id_perkara')
            ->select('jadwal_sidang.*');

        // Filter Tanggal Sidang (Range / Specific)
        if (!empty($filters['tanggal_mulai'])) {
            $query->whereDate('jadwal_sidang.tanggal_sidang', '>=', $filters['tanggal_mulai']);
        }
        if (!empty($filters['tanggal_selesai'])) {
            $query->whereDate('jadwal_sidang.tanggal_sidang', '<=', $filters['tanggal_selesai']);
        }
        if (!empty($filters['tanggal'])) {
            $query->whereDate('jadwal_sidang.tanggal_sidang', '=', $filters['tanggal']);
        }

        // Filter Status Sidang
        if (!empty($filters['status_sidang'])) {
            $query->where('jadwal_sidang.status_sidang', $filters['status_sidang']);
        }

        // Filter Hakim
        if (!empty($filters['id_hakim'])) {
            $query->where('jadwal_sidang.id_hakim', $filters['id_hakim']);
        }

        // Filter Tingkat Urgensi Perkara
        if (!empty($filters['tingkat_urgensi'])) {
            $query->where('perkara.tingkat_urgensi', $filters['tingkat_urgensi']);
        }

        // Urutkan berdasarkan tanggal dan jam sidang
        return $query->orderBy('jadwal_sidang.tanggal_sidang', 'asc')
            ->orderBy('jadwal_sidang.jam_sidang', 'asc');
    }

    /**
     * Mengambil data laporan yang terpaginasi untuk halaman web.
     */
    public function getLaporanPaginated(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildBaseQuery($filters)->paginate($perPage);
    }

    /**
     * Mengambil semua data laporan (tanpa paginasi) untuk cetak PDF.
     */
    public function getLaporanAll(array $filters): Collection
    {
        return $this->buildBaseQuery($filters)->get();
    }

    /**
     * Mengambil semua hakim aktif untuk dropdown filter.
     */
    public function getHakimList(): Collection
    {
        return Hakim::where('status', 'aktif')
            ->orderBy('nama_hakim', 'asc')
            ->get();
    }
}
