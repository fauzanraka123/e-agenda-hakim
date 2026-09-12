<?php

namespace App\Services;

use App\Models\HasilPerhitungan;
use App\Models\Kriteria;
use App\Models\Perkara;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;

/**
 * SAWService — Simple Additive Weighting Engine
 *
 * Alur kerja:
 *   1. Terima koleksi Perkara
 *   2. Konversi setiap perkara ke nilai numerik per kriteria
 *   3. Normalisasi nilai (benefit: xij/max, cost: min/xij)
 *   4. Hitung nilai preferensi: Vi = Σ(wj × rij)
 *   5. Beri ranking berdasarkan nilai preferensi (tertinggi = ranking 1)
 *   6. Simpan hasil ke tabel hasil_perhitungan (updateOrCreate)
 *
 * Kriteria yang digunakan (C1–C5):
 *   C1 = Jenis Perkara      → benefit (semakin penting jenisnya semakin tinggi)
 *   C2 = Lama Perkara       → benefit (semakin lama semakin diprioritaskan)
 *   C3 = Tingkat Urgensi    → benefit (tinggi > sedang > rendah)
 *   C4 = Jumlah Pihak       → benefit (semakin banyak semakin kompleks)
 *   C5 = Ketersediaan Hakim → cost    (semakin sedikit hakim tersedia, semakin mendesak)
 */
class SAWService
{
    /**
     * Bobot kriteria SAW.
     * Total bobot HARUS = 1.0
     * Dapat disesuaikan sesuai hasil kuesioner/AHP pada penelitian.
     *
     * @var array<string, float>
     */
    private array $bobot = [];

    /**
     * Jenis setiap kriteria: 'benefit' atau 'cost'
     *
     * @var array<string, string>
     */
    private array $jenis = [];

    /**
     * Mapping jenis perkara ke nilai numerik.
     * Nilai lebih tinggi = lebih diprioritaskan.
     * Terisolasi di satu tempat agar mudah disesuaikan.
     *
     * @var array<string, int>
     */
    private array $mappingJenisPerkara = [
        'perceraian'          => 5,
        'hak asuh anak'       => 5,
        'harta bersama'       => 4,
        'nafkah'              => 4,
        'waris'               => 3,
        'hibah'               => 3,
        'wakaf'               => 2,
        'sengketa tanah'      => 4,
        'cerai talak'         => 5,
        'cerai gugat'         => 5,
        'isbat nikah'         => 2,
        'dispensasi kawin'    => 3,
        'lainnya'             => 1,
    ];

    /**
     * Mapping tingkat urgensi ke nilai numerik.
     *
     * @var array<string, int>
     */
    private array $mappingUrgensi = [
        'rendah' => 1,
        'sedang' => 2,
        'tinggi' => 3,
    ];

    public function __construct(
        private readonly ForwardChainingService $forwardChainingService
    ) {
        $this->loadCriteriaConfiguration();
    }

    /**
     * Ambil konfigurasi SAW dari tabel kriteria sebagai sumber tunggal.
     */
    private function loadCriteriaConfiguration(): void
    {
        $keyByName = [
            'Jenis Perkara' => 'jenis_perkara',
            'Lama Perkara' => 'lama_perkara',
            'Tingkat Urgensi' => 'tingkat_urgensi',
            'Jumlah Pihak' => 'jumlah_pihak',
            'Ketersediaan Hakim' => 'ketersediaan_hakim',
        ];

        $criteria = Kriteria::query()->get(['nama_kriteria', 'bobot', 'jenis']);

        if ($criteria->count() !== count($keyByName)) {
            throw new LogicException(
                'Konfigurasi SAW belum lengkap. Jalankan KriteriaSeeder terlebih dahulu.'
            );
        }

        foreach ($criteria as $criterion) {
            if (! isset($keyByName[$criterion->nama_kriteria])) {
                throw new LogicException(
                    "Kriteria SAW tidak dikenal: {$criterion->nama_kriteria}."
                );
            }

            $key = $keyByName[$criterion->nama_kriteria];
            $this->bobot[$key] = (float) $criterion->bobot;
            $this->jenis[$key] = (string) $criterion->jenis;
        }

        if (count($this->bobot) !== count($keyByName)
            || abs(array_sum($this->bobot) - 1.0) > 1e-9
            || count(array_filter($this->jenis, fn (string $jenis) => in_array($jenis, ['benefit', 'cost'], true))) !== count($keyByName)
        ) {
            throw new LogicException(
                'Konfigurasi SAW pada tabel kriteria tidak valid. Pastikan lima kriteria memiliki bobot total 1.00 dan jenis benefit/cost yang benar.'
            );
        }
    }

    private function ensureCriteriaConfiguration(): void
    {
        if (count($this->bobot) !== 5 || count($this->jenis) !== 5) {
            $this->loadCriteriaConfiguration();
        }
    }

    /**
     * Hitung jumlah hakim yang benar-benar tersedia untuk C5.
     *
     * Nilai ini adalah snapshot global saat SAW dijalankan, bukan penugasan
     * hakim final per perkara. Nilai nol dipertahankan sebagai kondisi aktual.
     *
     * @return int Jumlah hakim aktif yang tidak memiliki jadwal aktif
     */
    private function getJumlahHakimTersedia(): int
    {
        $hakimAktifIds = \App\Models\Hakim::where('status', 'aktif')
            ->pluck('id_hakim');

        if ($hakimAktifIds->isEmpty()) {
            return 0;
        }

        // Hakim yang sedang memiliki jadwal aktif (terjadwal atau berlangsung)
        $hakimSibukIds = \App\Models\JadwalSidang::whereIn('id_hakim', $hakimAktifIds)
            ->whereIn('status_sidang', ['terjadwal', 'berlangsung'])
            ->distinct()
            ->pluck('id_hakim');

        $tersedia = $hakimAktifIds->diff($hakimSibukIds)->count();

        return $tersedia;
    }

    /**
     * Hitung SAW untuk seluruh perkara yang diberikan,
     * simpan hasilnya, dan kembalikan koleksi dengan ranking.
     *
     * @param  Collection<int, Perkara>  $perkaraCollection
     * @return Collection<int, array{perkara: Perkara, nilai_preferensi: float, ranking: int}>
     * @throws InvalidArgumentException  Jika koleksi kosong
     */
    public function calculate(Collection $perkaraCollection): Collection
    {
        if ($perkaraCollection->isEmpty()) {
            return collect();
        }

        $this->ensureCriteriaConfiguration();
        $this->ensureForwardChainingCompleted($perkaraCollection);

        // Hitung jumlah hakim TERSEDIA (aktif & tidak punya jadwal aktif) sebagai nilai C5
        $jumlahHakimTersedia = $this->getJumlahHakimTersedia();

        // Bentuk matriks nilai mentah: [id_perkara => [kriteria => nilai]]
        $matriks = $this->buildMatrix($perkaraCollection, $jumlahHakimTersedia);

        // Normalisasi matriks
        $matriksNormal = $this->normalize($matriks);

        // Hitung nilai preferensi tiap perkara
        $nilaiPreferensi = $this->calculateWeightedValue($matriksNormal);

        // Beri ranking
        $ranked = $this->rank($nilaiPreferensi);

        // Simpan hasil dari snapshot perhitungan yang sama
        return $this->saveAndReturn(
            $perkaraCollection,
            $matriks,
            $matriksNormal,
            $nilaiPreferensi,
            $ranked
        );
    }

    /**
     * Sediakan detail perhitungan tanpa menyimpan ulang hasil ke database.
     * Detail ini memakai pipeline yang sama dengan calculate().
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getCalculationDetails(Collection $perkaraCollection): Collection
    {
        if ($perkaraCollection->isEmpty()) {
            return collect();
        }

        $this->ensureCriteriaConfiguration();
        $this->ensureForwardChainingCompleted($perkaraCollection);
        $jumlahHakimTersedia = $this->getJumlahHakimTersedia();
        $matriks = $this->buildMatrix($perkaraCollection, $jumlahHakimTersedia);
        $matriksNormal = $this->normalize($matriks);
        $nilaiPreferensi = $this->calculateWeightedValue($matriksNormal);
        $ranked = $this->rank($nilaiPreferensi);

        return $perkaraCollection->map(function (Perkara $perkara) use ($matriks, $matriksNormal, $nilaiPreferensi, $ranked) {
            $id = $perkara->id_perkara;
            $contributions = [];

            foreach ($matriksNormal[$id] as $key => $normalizedValue) {
                $contributions[$key] = round($normalizedValue * $this->bobot[$key], 8);
            }

            return [
                'perkara' => $perkara,
                'raw' => $matriks[$id],
                'normalized' => $matriksNormal[$id],
                'weights' => $this->bobot,
                'contributions' => $contributions,
                'nilai_preferensi' => $nilaiPreferensi[$id],
                'ranking' => $ranked[$id],
            ];
        })->values();
    }

    /**
     * Hitung SAW untuk satu perkara saja (tanpa konteks perkara lain).
     * Berguna untuk menampilkan nilai satu perkara secara individual.
     * Ranking tidak dihitung (karena butuh perbandingan antar perkara).
     *
     * @param  Perkara  $perkara
     * @return array{nilai_fc: float, nilai_prioritas: float}
     */
    public function calculateForPerkara(Perkara $perkara, ?Collection $alternatives = null): array
    {
        if ($alternatives === null) {
            throw new InvalidArgumentException(
                'calculateForPerkara membutuhkan koleksi alternatif yang sama dengan proses ranking SAW.'
            );
        }

        $this->ensureCriteriaConfiguration();
        $this->ensureForwardChainingCompleted($alternatives);
        $jumlahHakimTersedia = $this->getJumlahHakimTersedia();
        $matriks = $this->buildMatrix($alternatives, $jumlahHakimTersedia);
        $matriksNormal = $this->normalize($matriks);
        $nilaiPreferensi = $this->calculateWeightedValue($matriksNormal);
        $id = $perkara->getKey();

        return [
            'nilai_fc'        => (float) $this->mappingUrgensi[$perkara->tingkat_urgensi],
            'nilai_prioritas' => $nilaiPreferensi[$id] ?? throw new InvalidArgumentException(
                'Perkara yang diminta tidak terdapat dalam koleksi alternatif SAW.'
            ),
        ];
    }

    /**
     * Pastikan setiap alternatif telah melewati Forward Chaining.
     */
    private function ensureForwardChainingCompleted(Collection $perkaraCollection): void
    {
        foreach ($perkaraCollection as $perkara) {
            if (empty($perkara->tingkat_urgensi)) {
                if (! $perkara->exists) {
                    throw new LogicException(
                        "Perkara {$perkara->id_perkara} belum tersimpan sehingga hasil Forward Chaining tidak dapat disimpan."
                    );
                }

                $urgensi = $this->forwardChainingService->determineUrgency($perkara);
                if (! isset($this->mappingUrgensi[$urgensi])) {
                    throw new LogicException('Forward Chaining menghasilkan tingkat urgensi yang tidak valid.');
                }

                $perkara->update(['tingkat_urgensi' => $urgensi]);
                $perkara->refresh();
            }

            if (! isset($this->mappingUrgensi[strtolower(trim((string) $perkara->tingkat_urgensi))])) {
                throw new LogicException(
                    "Perkara {$perkara->id_perkara} memiliki tingkat urgensi yang tidak valid."
                );
            }
        }
    }

    /**
     * Bentuk matriks nilai mentah dari koleksi perkara.
     *
     * @param  Collection<int, Perkara>  $collection
     * @param  int                       $jumlahHakimAktif
     * @return array<int, array<string, float>>  [id_perkara => [kriteria => nilai]]
     */
    public function buildMatrix(Collection $collection, int $jumlahHakimAktif): array
    {
        $matriks = [];

        foreach ($collection as $perkara) {
            $matriks[$perkara->id_perkara] = $this->buildSingleRow($perkara, $jumlahHakimAktif);
        }

        return $matriks;
    }

    /**
     * Bentuk satu baris nilai mentah untuk satu perkara.
     *
     * @param  Perkara  $perkara
     * @param  int      $jumlahHakimAktif
     * @return array<string, float>
     */
    private function buildSingleRow(Perkara $perkara, int $jumlahHakimAktif): array
    {
        // C1 — Jenis Perkara: mapping ke nilai numerik
        $jenisPerkara = $this->forwardChainingService->normalizeJenisPerkara($perkara->jenis_perkara);
        $nilaiJenis   = (float) ($this->mappingJenisPerkara[$jenisPerkara]
                        ?? $this->mappingJenisPerkara['lainnya']);

        // C2 — Lama Perkara: nilai langsung (dalam hari)
        $nilaiLama = (float) max(1, (int) ($perkara->lama_perkara ?? 1));

        // C3 — Tingkat Urgensi: mapping ke nilai numerik via Forward Chaining
        $urgensi = strtolower(trim((string) $perkara->tingkat_urgensi));
        if (! isset($this->mappingUrgensi[$urgensi])) {
            throw new LogicException(
                "Perkara {$perkara->id_perkara} belum memiliki hasil Forward Chaining yang valid."
            );
        }
        $nilaiUrgensi = (float) $this->mappingUrgensi[$urgensi];

        // C4 — Jumlah Pihak: nilai langsung
        $nilaiPihak = (float) max(2, (int) ($perkara->jumlah_pihak ?? 2));

        // C5 — Ketersediaan Hakim: jumlah hakim yang tersedia/tidak sibuk (cost)
        // Semakin sedikit hakim tersedia → nilai tinggi → setelah normalisasi cost → nilai rendah
        // → perkara lebih mendesak untuk segera dijadwalkan
        $nilaiHakim = (float) $jumlahHakimAktif;

        return [
            'jenis_perkara'      => $nilaiJenis,
            'lama_perkara'       => $nilaiLama,
            'tingkat_urgensi'    => $nilaiUrgensi,
            'jumlah_pihak'       => $nilaiPihak,
            'ketersediaan_hakim' => $nilaiHakim,
        ];
    }

    /**
     * Normalisasi matriks menggunakan metode SAW.
     *
     * Benefit:  rij = xij / max(xij)
     * Cost:     rij = min(xij) / xij
     *
     * Menghindari pembagian dengan nol — nilai 0 menghasilkan rij = 0.
     *
     * @param  array<int, array<string, float>>  $matriks
     * @return array<int, array<string, float>>
     */
    public function normalize(array $matriks): array
    {
        if (empty($matriks)) {
            return [];
        }

        $kriteriaList = array_keys(reset($matriks));

        // Hitung max dan min per kriteria
        $maxPerKriteria = [];
        $minPerKriteria = [];

        foreach ($kriteriaList as $kriteria) {
            $nilai = array_column($matriks, $kriteria);
            $maxPerKriteria[$kriteria] = max($nilai);
            $minPerKriteria[$kriteria] = min($nilai);
        }

        // Normalisasi setiap nilai
        $matriksNormal = [];

        foreach ($matriks as $idPerkara => $baris) {
            foreach ($baris as $kriteria => $nilai) {
                $jenis = $this->jenis[$kriteria] ?? 'benefit';

                if ($jenis === 'benefit') {
                    $max = $maxPerKriteria[$kriteria];
                    // Hindari pembagian dengan nol
                    $matriksNormal[$idPerkara][$kriteria] = $max > 0
                        ? round($nilai / $max, 8)
                        : 0.0;
                } else {
                    // cost
                    $min = $minPerKriteria[$kriteria];
                    // Nilai nol dipertahankan sebagai kondisi aktual tanpa pembagian nol.
                    $matriksNormal[$idPerkara][$kriteria] = $nilai > 0
                        ? round($min / $nilai, 8)
                        : 0.0;
                }
            }
        }

        return $matriksNormal;
    }

    /**
     * Hitung nilai preferensi setiap perkara.
     *
     * Vi = Σ(wj × rij)
     *
     * @param  array<int, array<string, float>>  $matriksNormal
     * @return array<int, float>  [id_perkara => nilai_preferensi]
     */
    public function calculateWeightedValue(array $matriksNormal): array
    {
        $hasil = [];

        foreach ($matriksNormal as $idPerkara => $baris) {
            $vi = 0.0;
            foreach ($baris as $kriteria => $nilaiNormal) {
                $bobot = $this->bobot[$kriteria] ?? 0.0;
                $vi   += $bobot * $nilaiNormal;
            }
            $hasil[$idPerkara] = round($vi, 6);
        }

        return $hasil;
    }

    /**
     * Beri ranking berdasarkan nilai preferensi (tertinggi = ranking 1).
     *
     * Tie-breaker: jika nilai preferensi sama, perkara dengan id_perkara
     * lebih kecil (lebih dulu masuk) mendapat ranking lebih tinggi —
     * sesuai prinsip antrean (FIFO) yang menjadi judul penelitian.
     *
     * @param  array<int, float>  $nilaiPreferensi  [id_perkara => nilai]
     * @return array<int, int>    [id_perkara => ranking]
     */
    public function rank(array $nilaiPreferensi): array
    {
        // Urutkan: nilai DESC, id_perkara ASC (tie-breaker FIFO)
        arsort($nilaiPreferensi);

        $ranking = [];
        $urutan  = 1;
        $prev    = null;
        $prevIds = [];

        foreach ($nilaiPreferensi as $idPerkara => $nilai) {
            if ($prev !== null && abs($nilai - $prev) < 1e-9) {
                // Nilai sama → tie-breaker: id_perkara lebih kecil lebih prioritas
                $prevIds[] = $idPerkara;
            } else {
                // Tetapkan ranking untuk semua yang punya nilai yang sama
                if (! empty($prevIds)) {
                    sort($prevIds);
                    foreach ($prevIds as $pid) {
                        $ranking[$pid] = $urutan++;
                    }
                    $prevIds = [];
                }
                $prevIds[] = $idPerkara;
                $prev       = $nilai;
            }
        }

        // Flush sisa
        if (! empty($prevIds)) {
            sort($prevIds);
            foreach ($prevIds as $pid) {
                $ranking[$pid] = $urutan++;
            }
        }

        return $ranking;
    }

    /**
     * Simpan hasil ke tabel hasil_perhitungan dan kembalikan koleksi terformat.
     *
     * Menggunakan updateOrCreate berdasarkan id_perkara (UNIQUE).
     * Satu perkara = satu record hasil_perhitungan.
     *
     * @param  Collection<int, Perkara>  $perkaraCollection
     * @param  array<int, int>           $ranked              [id_perkara => ranking]
     * @return Collection
     */
    private function saveAndReturn(
        Collection $perkaraCollection,
        array $matriks,
        array $matriksNormal,
        array $nilaiPreferensi,
        array $ranked
    ): Collection
    {
        $result = collect();

        DB::transaction(function () use ($perkaraCollection, $ranked, $nilaiPreferensi, &$result) {
            foreach ($perkaraCollection as $perkara) {
                $id      = $perkara->id_perkara;
                $nilaiFc = (float) ($this->mappingUrgensi[
                    strtolower(trim((string) ($perkara->tingkat_urgensi ?? 'rendah')))
                ] ?? 1);

                HasilPerhitungan::updateOrCreate(
                    ['id_perkara' => $id],
                    [
                        'nilai_fc'        => $nilaiFc,
                        'nilai_prioritas' => $nilaiPreferensi[$id] ?? 0.0,
                        'ranking'         => $ranked[$id] ?? 0,
                    ]
                );

                $result->push([
                    'perkara'          => $perkara,
                    'nilai_preferensi' => $nilaiPreferensi[$id] ?? 0.0,
                    'ranking'          => $ranked[$id] ?? 0,
                ]);
            }
        });

        // Urutkan hasil berdasarkan ranking
        return $result->sortBy('ranking')->values();
    }

    /**
     * Kembalikan konfigurasi bobot aktif.
     *
     * @return array<string, float>
     */
    public function getBobot(): array
    {
        return $this->bobot;
    }

    /**
     * Kembalikan konfigurasi jenis kriteria.
     *
     * @return array<string, string>
     */
    public function getJenis(): array
    {
        return $this->jenis;
    }

    /**
     * Kembalikan mapping jenis perkara.
     *
     * @return array<string, int>
     */
    public function getMappingJenisPerkara(): array
    {
        return $this->mappingJenisPerkara;
    }

    /**
     * Kembalikan mapping tingkat urgensi.
     *
     * @return array<string, int>
     */
    public function getMappingUrgensi(): array
    {
        return $this->mappingUrgensi;
    }
}
