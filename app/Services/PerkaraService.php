<?php

namespace App\Services;

use App\Models\Perkara;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PerkaraService
{
    public function __construct(
        private readonly ForwardChainingService $forwardChainingService
    ) {}

    /**
     * Ambil daftar perkara dengan pencarian, filter, dan pagination.
     *
     * @param  array<string,mixed>  $filters
     * @return LengthAwarePaginator
     */
    public function index(array $filters = []): LengthAwarePaginator
    {
        return Perkara::query()
            ->with(['hasilPerhitungan', 'jadwalSidang'])
            ->when(!empty($filters['search'] ?? null), function ($query) use ($filters) {
                $keyword = $filters['search'];
                $query->where(function ($query) use ($keyword) {
                    $query->where('nomor_perkara', 'like', "%{$keyword}%")
                          ->orWhere('jenis_perkara', 'like', "%{$keyword}%");
                });
            })
            ->when(!empty($filters['status_perkara'] ?? null), fn ($query) => $query->where('status_perkara', $filters['status_perkara']))
            ->when(!empty($filters['jenis_perkara'] ?? null), fn ($query) => $query->where('jenis_perkara', $filters['jenis_perkara']))
            ->when(!empty($filters['tingkat_urgensi'] ?? null), fn ($query) => $query->where('tingkat_urgensi', $filters['tingkat_urgensi']))
            ->orderBy('nomor_perkara', 'asc')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Simpan data perkara baru.
     *
     * @param  array<string,mixed>  $data
     * @return Perkara
     * @throws \Throwable
     */
    public function store(array $data): Perkara
    {
        return DB::transaction(function () use ($data): Perkara {
            $perkaraData = [
                'nomor_perkara' => $data['nomor_perkara'],
                'jenis_perkara' => $data['jenis_perkara'],
                'lama_perkara'  => $data['lama_perkara'],
                'jumlah_pihak'  => $data['jumlah_pihak'],
                'status_perkara'=> 'baru',
            ];

            $perkaraUntukPenilaian = new Perkara($perkaraData);
            $urgensi = $this->forwardChainingService->determineUrgency($perkaraUntukPenilaian);

            $perkara = Perkara::create([
                ...$perkaraData,
                'tingkat_urgensi' => $urgensi,
            ]);

            return $perkara->fresh();
        });
    }

    /**
     * Perbarui data perkara yang sudah ada.
     *
     * @param  Perkara               $perkara
     * @param  array<string,mixed>   $data
     * @return Perkara
     * @throws \Throwable
     */
    public function update(Perkara $perkara, array $data): Perkara
    {
        return DB::transaction(function () use ($perkara, $data): Perkara {
            $perkara->update([
                'nomor_perkara' => $data['nomor_perkara'],
                'jenis_perkara' => $data['jenis_perkara'],
                'lama_perkara'  => $data['lama_perkara'],
                'jumlah_pihak'  => $data['jumlah_pihak'],
                'status_perkara'=> $data['status_perkara'] ?? $perkara->status_perkara,
            ]);

            $urgensi = $this->forwardChainingService->determineUrgency($perkara->fresh());
            $perkara->update(['tingkat_urgensi' => $urgensi]);

            // Nilai kriteria berubah, sehingga ranking SAW lama tidak lagi valid.
            $perkara->hasilPerhitungan()->delete();

            return $perkara->fresh();
        });
    }

    /**
     * Hapus data perkara yang belum ditindaklanjuti.
     *
     * @param  Perkara $perkara
     * @return bool
     * @throws RuntimeException Jika perkara sudah ditindaklanjuti
     * @throws \Throwable       Jika transaksi gagal
     */
    public function destroy(Perkara $perkara): bool
    {
        if ($perkara->hasilPerhitungan()->exists() || $perkara->jadwalSidang()->exists()) {
            throw new RuntimeException('Perkara tidak dapat dihapus karena sudah ditindaklanjuti oleh proses perhitungan atau penjadwalan sidang.');
        }

        return DB::transaction(function () use ($perkara): bool {
            $perkara->delete();
            return true;
        });
    }

    /**
     * Temukan satu data perkara berdasarkan primary key.
     *
     * @param  int $id
     * @return Perkara
     */
    public function find(int $id): Perkara
    {
        return Perkara::with(['hasilPerhitungan', 'jadwalSidang'])->findOrFail($id);
    }
}
