<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use App\Models\JadwalSidang;
use App\Models\Hakim;
use App\Models\Perkara;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class JadwalService
{
    /**
     * Ambil daftar jadwal dengan filter dan pagination.
     *
     * Support filter: search, tanggal, status_sidang, ruang_sidang
     * Eager load: hakim, perkara, hasilPerhitungan
     *
     * @param array<string,mixed> $filters
     * @return LengthAwarePaginator
     */
    public function index(array $filters = []): LengthAwarePaginator
    {
        $query = JadwalSidang::query()->with(['hakim', 'perkara', 'hasilPerhitungan']);

        if (!empty($filters['search'] ?? null)) {
            $keyword = $filters['search'];
            $query->where(function ($q) use ($keyword) {
                $q->whereHas('hakim', function ($q2) use ($keyword) {
                    $q2->where('nama_hakim', 'like', "%{$keyword}%");
                })
                ->orWhereHas('perkara', function ($q2) use ($keyword) {
                    $q2->where('nomor_perkara', 'like', "%{$keyword}%");
                })
                ->orWhere('ruang_sidang', 'like', "%{$keyword}%");
            });
        }

        if (!empty($filters['tanggal'] ?? null)) {
            $query->whereDate('tanggal_sidang', $filters['tanggal']);
        }

        if (!empty($filters['status_sidang'] ?? null)) {
            $query->where('status_sidang', $filters['status_sidang']);
        }

        if (!empty($filters['ruang_sidang'] ?? null)) {
            $query->where('ruang_sidang', $filters['ruang_sidang']);
        }

        $query->orderBy('tanggal_sidang', 'asc')->orderBy('jam_sidang', 'asc');

        return $query->paginate(10)->withQueryString();
    }

    /**
     * Simpan jadwal sidang baru.
     *
     * Flow:
     * 1. Validasi hakim ada
     * 2. Validasi perkara ada
     * 3. Cek bentrok (hakim, tanggal, jam, status != 'selesai')
     * 4. Simpan jadwal
     * 5. Update status_perkara => 'terjadwal'
     *
     * @param array<string,mixed> $data
     * @return JadwalSidang
     */
    public function store(array $data): JadwalSidang
    {
        return DB::transaction(function () use ($data): JadwalSidang {
            // 1. pastikan hakim ada
            Hakim::findOrFail($data['id_hakim']);

            // 2. pastikan perkara sudah memiliki hasil SAW terbaru
            $perkara = Perkara::with('hasilPerhitungan')->findOrFail($data['id_perkara']);

            if (! $perkara->hasilPerhitungan) {
                throw new RuntimeException('Perkara belum memiliki hasil ranking SAW dan belum dapat dijadwalkan.');
            }

            // 3. cek bentrok hakim dan ruang menggunakan interval waktu
            $this->assertNoConflict($data);

            // 4. simpan jadwal
            $jadwal = JadwalSidang::create([
                'id_hakim' => $data['id_hakim'],
                'id_perkara' => $data['id_perkara'],
                'id_hasil' => $perkara->hasilPerhitungan->id_hasil,
                'tanggal_sidang' => $data['tanggal_sidang'],
                'jam_sidang' => $data['jam_sidang'],
                'jam_selesai' => $data['jam_selesai'],
                'ruang_sidang' => $data['ruang_sidang'],
                'status_sidang' => $data['status_sidang'] ?? 'terjadwal',
            ]);

            // 5. update status perkara
            Perkara::where('id_perkara', $data['id_perkara'])->update(['status_perkara' => 'terjadwal']);

            return $jadwal->load(['hakim', 'perkara']);
        });
    }

    /**
     * Perbarui jadwal sidang.
     *
     * Flow mirip store, tetapi ignore record sendiri saat cek bentrok.
     *
     * @param JadwalSidang $jadwal
     * @param array<string,mixed> $data
     * @return JadwalSidang
     */
    public function update(JadwalSidang $jadwal, array $data): JadwalSidang
    {
        return DB::transaction(function () use ($jadwal, $data): JadwalSidang {
            // pastikan hakim & perkara ada dan ranking masih tersedia
            Hakim::findOrFail($data['id_hakim']);
            $perkara = Perkara::with('hasilPerhitungan')->findOrFail($data['id_perkara']);

            if (! $perkara->hasilPerhitungan) {
                throw new RuntimeException('Perkara belum memiliki hasil ranking SAW dan belum dapat dijadwalkan.');
            }

            // cek bentrok, abaikan record saat ini
            $this->assertNoConflict($data, $jadwal->id_jadwal);

            // update jadwal
            $jadwal->update([
                'id_hakim' => $data['id_hakim'],
                'id_perkara' => $data['id_perkara'],
                'id_hasil' => $perkara->hasilPerhitungan->id_hasil,
                'tanggal_sidang' => $data['tanggal_sidang'],
                'jam_sidang' => $data['jam_sidang'],
                'jam_selesai' => $data['jam_selesai'],
                'ruang_sidang' => $data['ruang_sidang'],
                'status_sidang' => $data['status_sidang'] ?? $jadwal->status_sidang,
            ]);

            // sinkronisasi status perkara
            Perkara::where('id_perkara', $data['id_perkara'])->update(['status_perkara' => 'terjadwal']);

            return $jadwal->fresh()->load(['hakim', 'perkara']);
        });
    }

    /**
     * Bentrok interval menggunakan [mulai, selesai): endpoint yang sama tidak bentrok.
     */
    private function assertNoConflict(array $data, ?int $ignoreId = null): void
    {
        $start = CarbonImmutable::createFromFormat('H:i', $data['jam_sidang']);
        $end = CarbonImmutable::createFromFormat('H:i', $data['jam_selesai']);

        if (! $start || ! $end || ! $end->greaterThan($start)) {
            throw new RuntimeException('Jam selesai harus lebih besar dari jam sidang.');
        }

        $query = JadwalSidang::whereDate('tanggal_sidang', $data['tanggal_sidang'])
            ->where('status_sidang', '!=', 'selesai')
            ->where(function ($query) use ($data): void {
                $query->where('id_hakim', $data['id_hakim'])
                    ->orWhere('ruang_sidang', $data['ruang_sidang']);
            });

        if ($ignoreId !== null) {
            $query->where('id_jadwal', '!=', $ignoreId);
        }

        foreach ($query->get(['id_hakim', 'ruang_sidang', 'jam_sidang', 'jam_selesai']) as $existing) {
            if (! $existing->jam_selesai) {
                throw new RuntimeException('Jadwal lama belum memiliki jam selesai yang valid.');
            }

            $existingStart = CarbonImmutable::createFromFormat('H:i:s', (string) $existing->jam_sidang);
            $existingEnd = CarbonImmutable::createFromFormat('H:i:s', (string) $existing->jam_selesai);
            $overlaps = $start->lessThan($existingEnd) && $end->greaterThan($existingStart);

            if (! $overlaps) {
                continue;
            }

            if ((int) $existing->id_hakim === (int) $data['id_hakim']) {
                throw new RuntimeException('Jadwal sidang bentrok dengan jadwal hakim pada interval waktu tersebut.');
            }

            if ((string) $existing->ruang_sidang === (string) $data['ruang_sidang']) {
                throw new RuntimeException('Jadwal sidang bentrok dengan penggunaan ruang pada interval waktu tersebut.');
            }
        }
    }

    /**
     * Periksa apakah jadwal dapat dihapus berdasarkan statusnya.
     * Guard ini dipisahkan agar dapat diuji secara unit tanpa database.
     *
     * @throws RuntimeException
     */
    public function ensureDeletable(JadwalSidang $jadwal): void
    {
        if (in_array($jadwal->status_sidang, ['berlangsung', 'selesai'], true)) {
            throw new RuntimeException('Jadwal yang sedang berlangsung atau sudah selesai tidak dapat dihapus.');
        }
    }

    /**
     * Hapus jadwal sidang.
     *
     * Business rule:
     * - Jika status == 'berlangsung' atau 'selesai' -> tidak boleh dihapus
     * - Jika masih 'terjadwal' atau 'ditunda' -> boleh dihapus dan status_perkara dikembalikan ke 'diproses'
     *
     * @param JadwalSidang $jadwal
     * @return bool
     */
    public function destroy(JadwalSidang $jadwal): bool
    {
        $this->ensureDeletable($jadwal);

        return DB::transaction(function () use ($jadwal): bool {
            $perkaraId = $jadwal->id_perkara;
            $jadwal->delete();

            // kembalikan status perkara
            Perkara::where('id_perkara', $perkaraId)->update(['status_perkara' => 'diproses']);

            return true;
        });
    }

    /**
     * Ambil daftar perkara yang dapat dijadwalkan, diurutkan berdasarkan ranking SAW.
     *
     * Kriteria perkara yang dapat dijadwalkan:
     *   - status_perkara bukan 'selesai'
     *   - Memiliki hasil perhitungan SAW (sudah pernah dihitung)
     *   - Diurutkan berdasarkan ranking ASC (prioritas tertinggi tampil pertama)
     *
     * @return \Illuminate\Support\Collection
     */
    public function getPerkaraPrioritas(): \Illuminate\Support\Collection
    {
        return Perkara::with('hasilPerhitungan')
            ->whereHas('hasilPerhitungan')
            ->whereNotIn('status_perkara', ['selesai'])
            ->get()
            ->sort(function (Perkara $left, Perkara $right): int {
                $rankingComparison = $left->hasilPerhitungan->ranking <=> $right->hasilPerhitungan->ranking;
                if ($rankingComparison !== 0) {
                    return $rankingComparison;
                }

                $preferenceComparison = $right->hasilPerhitungan->nilai_prioritas
                    <=> $left->hasilPerhitungan->nilai_prioritas;

                return $preferenceComparison !== 0
                    ? $preferenceComparison
                    : $left->id_perkara <=> $right->id_perkara;
            })
            ->values();
    }

    /**
     * Ambil daftar hakim yang aktif dan tersedia untuk penjadwalan.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getHakimTersedia(): \Illuminate\Database\Eloquent\Collection
    {
        return Hakim::where('status', 'aktif')
            ->orderBy('nama_hakim')
            ->get();
    }

    /**
     * Temukan satu jadwal berdasarkan primary key.
     *
     * @param int $id
     * @return JadwalSidang
     */
    public function find(int $id): JadwalSidang
    {
        return JadwalSidang::with(['hakim', 'perkara', 'hasilPerhitungan'])->findOrFail($id);
    }
}
