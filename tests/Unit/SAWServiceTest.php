<?php

namespace Tests\Unit;

use App\Models\Perkara;
use App\Models\Kriteria;
use App\Services\ForwardChainingService;
use App\Services\SAWService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Unit test untuk SAWService.
 *
 * Test ini TIDAK memerlukan database.
 * Semua menggunakan instance Perkara tanpa persist ke DB.
 */
class SAWServiceTest extends TestCase
{
    use DatabaseTransactions;

    private SAWService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $criteria = [
            ['nama_kriteria' => 'Jenis Perkara', 'bobot' => 0.20, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Lama Perkara', 'bobot' => 0.25, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Tingkat Urgensi', 'bobot' => 0.30, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Jumlah Pihak', 'bobot' => 0.15, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Ketersediaan Hakim', 'bobot' => 0.10, 'jenis' => 'cost'],
        ];
        foreach ($criteria as $criterion) {
            Kriteria::updateOrCreate(['nama_kriteria' => $criterion['nama_kriteria']], $criterion);
        }
        $this->service = new SAWService(new ForwardChainingService());
    }

    // ─────────────────────────────────────────────────────────
    // Helper: Buat objek Perkara tanpa database
    // ─────────────────────────────────────────────────────────

    private function makePerkara(array $attrs): Perkara
    {
        $perkara                   = new Perkara();
        $perkara->id_perkara       = $attrs['id_perkara'];
        $perkara->jenis_perkara    = $attrs['jenis_perkara'];
        $perkara->lama_perkara     = $attrs['lama_perkara'];
        $perkara->jumlah_pihak     = $attrs['jumlah_pihak'];
        $perkara->tingkat_urgensi  = $attrs['tingkat_urgensi'];
        $perkara->status_perkara   = $attrs['status_perkara'] ?? 'baru';
        $perkara->nomor_perkara    = $attrs['nomor_perkara'] ?? '001/2026';

        return $perkara;
    }

    // ─────────────────────────────────────────────────────────
    // Test 1: Normalisasi — benefit
    // ─────────────────────────────────────────────────────────

    public function test_saw_normalization_benefit(): void
    {
        $matriks = [
            1 => ['lama_perkara' => 100.0],
            2 => ['lama_perkara' => 200.0],
            3 => ['lama_perkara' => 400.0],
        ];

        // Override jenis ke benefit saja untuk tes ini
        // Gunakan reflection agar dapat akses private $jenis
        $reflection = new \ReflectionClass($this->service);
        $prop       = $reflection->getProperty('jenis');
        $prop->setAccessible(true);
        $prop->setValue($this->service, ['lama_perkara' => 'benefit']);

        $result = $this->service->normalize($matriks);

        // max = 400; r = nilai/400
        $this->assertEqualsWithDelta(100 / 400, $result[1]['lama_perkara'], 1e-6, 'Normalisasi benefit perkara 1');
        $this->assertEqualsWithDelta(200 / 400, $result[2]['lama_perkara'], 1e-6, 'Normalisasi benefit perkara 2');
        $this->assertEqualsWithDelta(400 / 400, $result[3]['lama_perkara'], 1e-6, 'Normalisasi benefit perkara 3 harus = 1');
    }

    // ─────────────────────────────────────────────────────────
    // Test 2: Normalisasi — cost
    // ─────────────────────────────────────────────────────────

    public function test_saw_normalization_cost(): void
    {
        $matriks = [
            1 => ['ketersediaan_hakim' => 5.0],
            2 => ['ketersediaan_hakim' => 10.0],
            3 => ['ketersediaan_hakim' => 2.0],
        ];

        $reflection = new \ReflectionClass($this->service);
        $prop       = $reflection->getProperty('jenis');
        $prop->setAccessible(true);
        $prop->setValue($this->service, ['ketersediaan_hakim' => 'cost']);

        $result = $this->service->normalize($matriks);

        // min = 2; r = 2/nilai
        $this->assertEqualsWithDelta(2 / 5,  $result[1]['ketersediaan_hakim'], 1e-6);
        $this->assertEqualsWithDelta(2 / 10, $result[2]['ketersediaan_hakim'], 1e-6);
        $this->assertEqualsWithDelta(2 / 2,  $result[3]['ketersediaan_hakim'], 1e-6, 'Nilai terkecil harus ternormalisasi = 1');
    }

    // ─────────────────────────────────────────────────────────
    // Test 3: Nilai tertinggi saat normalisasi = 1.0
    // ─────────────────────────────────────────────────────────

    public function test_normalization_max_value_equals_one(): void
    {
        $matriks = [
            10 => ['lama_perkara' => 90.0],
            11 => ['lama_perkara' => 180.0],
            12 => ['lama_perkara' => 365.0],
        ];

        $reflection = new \ReflectionClass($this->service);
        $prop       = $reflection->getProperty('jenis');
        $prop->setAccessible(true);
        $prop->setValue($this->service, ['lama_perkara' => 'benefit']);

        $result = $this->service->normalize($matriks);

        $this->assertEqualsWithDelta(1.0, $result[12]['lama_perkara'], 1e-6, 'Nilai maksimum harus = 1.0');
    }

    // ─────────────────────────────────────────────────────────
    // Test 4: Perhitungan bobot
    // ─────────────────────────────────────────────────────────

    public function test_saw_weighted_calculation(): void
    {
        // Semua nilai ternormalisasi = 1 → nilai preferensi = total bobot = 1.0
        $matriksNormal = [
            99 => [
                'jenis_perkara'      => 1.0,
                'lama_perkara'       => 1.0,
                'tingkat_urgensi'    => 1.0,
                'jumlah_pihak'       => 1.0,
                'ketersediaan_hakim' => 1.0,
            ],
        ];

        $hasil = $this->service->calculateWeightedValue($matriksNormal);

        // 0.20 + 0.25 + 0.30 + 0.15 + 0.10 = 1.0
        $this->assertEqualsWithDelta(1.0, $hasil[99], 1e-6, 'Semua nilai = 1 harus menghasilkan preferensi = 1.0');
    }

    // ─────────────────────────────────────────────────────────
    // Test 5: Ranking prioritas
    // ─────────────────────────────────────────────────────────

    public function test_ranking_prioritas(): void
    {
        $nilaiPreferensi = [
            1 => 0.45,
            2 => 0.82,
            3 => 0.61,
        ];

        $ranking = $this->service->rank($nilaiPreferensi);

        $this->assertSame(1, $ranking[2], 'Nilai tertinggi 0.82 harus ranking 1');
        $this->assertSame(2, $ranking[3], 'Nilai 0.61 harus ranking 2');
        $this->assertSame(3, $ranking[1], 'Nilai terendah 0.45 harus ranking 3');
    }

    // ─────────────────────────────────────────────────────────
    // Test 6: Tie-breaker — id_perkara lebih kecil lebih prioritas
    // ─────────────────────────────────────────────────────────

    public function test_tiebreaker_fifo_smaller_id_gets_higher_rank(): void
    {
        $nilaiPreferensi = [
            5 => 0.70,
            2 => 0.70, // nilai sama dengan id=5, tapi id lebih kecil
            8 => 0.50,
        ];

        $ranking = $this->service->rank($nilaiPreferensi);

        $this->assertSame(1, $ranking[2], 'id=2 harus ranking 1 karena lebih kecil (FIFO)');
        $this->assertSame(2, $ranking[5], 'id=5 harus ranking 2');
        $this->assertSame(3, $ranking[8], 'id=8 harus ranking 3');
    }

    // ─────────────────────────────────────────────────────────
    // Test 7: Data kosong
    // ─────────────────────────────────────────────────────────

    public function test_empty_data_returns_empty_collection(): void
    {
        $result = $this->service->calculate(collect());
        $this->assertTrue($result->isEmpty(), 'Koleksi kosong harus mengembalikan koleksi kosong');
    }

    // ─────────────────────────────────────────────────────────
    // Test 8: Pencegahan pembagian dengan nol — benefit
    // ─────────────────────────────────────────────────────────

    public function test_zero_division_handling_benefit(): void
    {
        $matriks = [
            1 => ['lama_perkara' => 0.0],
            2 => ['lama_perkara' => 0.0],
        ];

        $reflection = new \ReflectionClass($this->service);
        $prop       = $reflection->getProperty('jenis');
        $prop->setAccessible(true);
        $prop->setValue($this->service, ['lama_perkara' => 'benefit']);

        $result = $this->service->normalize($matriks);

        // max = 0, tidak boleh throw exception, harus return 0
        $this->assertSame(0.0, $result[1]['lama_perkara'], 'Benefit max=0 harus menghasilkan 0, tidak error');
        $this->assertSame(0.0, $result[2]['lama_perkara']);
    }

    // ─────────────────────────────────────────────────────────
    // Test 9: Pencegahan pembagian dengan nol — cost
    // ─────────────────────────────────────────────────────────

    public function test_zero_division_handling_cost(): void
    {
        $matriks = [
            1 => ['ketersediaan_hakim' => 0.0],
        ];

        $reflection = new \ReflectionClass($this->service);
        $prop       = $reflection->getProperty('jenis');
        $prop->setAccessible(true);
        $prop->setValue($this->service, ['ketersediaan_hakim' => 'cost']);

        $result = $this->service->normalize($matriks);

        // nilai = 0, harus return 0, tidak throw DivisionByZero
        $this->assertSame(0.0, $result[1]['ketersediaan_hakim'], 'Cost nilai=0 harus menghasilkan 0, tidak error');
    }

    // ─────────────────────────────────────────────────────────
    // Test 10: Perkara urgensi tinggi mendapat prioritas lebih tinggi
    //          ketika faktor lain sama
    // ─────────────────────────────────────────────────────────

    public function test_high_urgency_receives_higher_priority_when_other_factors_equal(): void
    {
        $matriks = [
            1 => [
                'jenis_perkara'      => 3.0,
                'lama_perkara'       => 90.0,
                'tingkat_urgensi'    => 3.0, // tinggi
                'jumlah_pihak'       => 2.0,
                'ketersediaan_hakim' => 5.0,
            ],
            2 => [
                'jenis_perkara'      => 3.0,
                'lama_perkara'       => 90.0,
                'tingkat_urgensi'    => 1.0, // rendah
                'jumlah_pihak'       => 2.0,
                'ketersediaan_hakim' => 5.0,
            ],
        ];

        $normal  = $this->service->normalize($matriks);
        $hasil   = $this->service->calculateWeightedValue($normal);

        $this->assertGreaterThan(
            $hasil[2],
            $hasil[1],
            'Perkara dengan urgensi tinggi harus memiliki nilai preferensi lebih besar'
        );
    }

    // ─────────────────────────────────────────────────────────
    // Test 11: Total bobot = 1.0
    // ─────────────────────────────────────────────────────────

    public function test_total_bobot_equals_one(): void
    {
        $bobot = $this->service->getBobot();
        $total = array_sum($bobot);

        $this->assertEqualsWithDelta(1.0, $total, 1e-6, 'Total bobot kriteria harus = 1.0');
    }

    public function test_configuration_is_read_from_database(): void
    {
        Kriteria::where('nama_kriteria', 'Jenis Perkara')->update(['bobot' => 0.21]);
        Kriteria::where('nama_kriteria', 'Lama Perkara')->update(['bobot' => 0.24]);

        $service = new SAWService(new ForwardChainingService());

        $this->assertSame(0.21, $service->getBobot()['jenis_perkara']);
        $this->assertSame(0.24, $service->getBobot()['lama_perkara']);
        $this->assertSame('cost', $service->getJenis()['ketersediaan_hakim']);
    }

    // ─────────────────────────────────────────────────────────
    // Test 12: buildMatrix menghasilkan 5 kriteria per perkara
    // ─────────────────────────────────────────────────────────

    public function test_build_matrix_contains_all_five_criteria(): void
    {
        $p = $this->makePerkara([
            'id_perkara'    => 1,
            'jenis_perkara' => 'Perceraian',
            'lama_perkara'  => 120,
            'jumlah_pihak'  => 3,
            'tingkat_urgensi' => 'sedang',
        ]);

        $matriks = $this->service->buildMatrix(collect([$p]), 3);

        $this->assertArrayHasKey(1, $matriks);
        $this->assertArrayHasKey('jenis_perkara',      $matriks[1]);
        $this->assertArrayHasKey('lama_perkara',       $matriks[1]);
        $this->assertArrayHasKey('tingkat_urgensi',    $matriks[1]);
        $this->assertArrayHasKey('jumlah_pihak',       $matriks[1]);
        $this->assertArrayHasKey('ketersediaan_hakim', $matriks[1]);
    }
}
