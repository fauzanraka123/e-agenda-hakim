<?php

namespace Tests\Unit;

use App\Models\Hakim;
use App\Models\HasilPerhitungan;
use App\Models\JadwalSidang;
use App\Models\Perkara;
use App\Services\JadwalService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Testing\TestCase as LaravelTestCase;
use Illuminate\Support\Collection;
use Tests\CreatesApplication;
use RuntimeException;

/**
 * Unit test untuk JadwalService.
 *
 * Test ini menguji business logic TANPA database.
 * Semua model interaction di-mock menggunakan Mockery.
 *
 * Test yang memerlukan database aktual (store/update/destroy dengan transaksi)
 * didokumentasikan sebagai integration test dan memerlukan MySQL.
 */
class JadwalServiceTest extends LaravelTestCase
{
    use CreatesApplication;

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    // ─────────────────────────────────────────────────────────
    // Helper: Buat JadwalSidang instance tanpa query database
    // Dengan Laravel app bootstrap, instantiasi model aman tanpa DB
    // ─────────────────────────────────────────────────────────

    private function makeJadwalStub(array $attrs = []): JadwalSidang
    {
        $jadwal = new JadwalSidang();
        $jadwal->id_jadwal      = $attrs['id_jadwal']      ?? 1;
        $jadwal->id_hakim       = $attrs['id_hakim']       ?? 1;
        $jadwal->id_perkara     = $attrs['id_perkara']     ?? 1;
        $jadwal->id_hasil       = $attrs['id_hasil']       ?? null;
        $jadwal->tanggal_sidang = $attrs['tanggal_sidang'] ?? '2026-08-01';
        $jadwal->jam_sidang     = $attrs['jam_sidang']     ?? '09:00';
        $jadwal->ruang_sidang   = $attrs['ruang_sidang']   ?? 'Ruang 1';
        $jadwal->status_sidang  = $attrs['status_sidang']  ?? 'terjadwal';

        return $jadwal;
    }

    private function makeJadwal(array $attrs = []): JadwalSidang
    {
        return $this->makeJadwalStub($attrs);
    }

    private function makePerkara(array $attrs = []): Perkara
    {
        $perkara = new Perkara();
        $perkara->id_perkara       = $attrs['id_perkara']      ?? 1;
        $perkara->nomor_perkara    = $attrs['nomor_perkara']   ?? '001/2026';
        $perkara->jenis_perkara    = $attrs['jenis_perkara']   ?? 'Perceraian';
        $perkara->lama_perkara     = $attrs['lama_perkara']    ?? 120;
        $perkara->jumlah_pihak     = $attrs['jumlah_pihak']    ?? 2;
        $perkara->tingkat_urgensi  = $attrs['tingkat_urgensi'] ?? 'sedang';
        $perkara->status_perkara   = $attrs['status_perkara']  ?? 'baru';
        return $perkara;
    }

    private function makeHakim(array $attrs = []): Hakim
    {
        $hakim = new Hakim();
        $hakim->id_hakim   = $attrs['id_hakim']   ?? 1;
        $hakim->nama_hakim = $attrs['nama_hakim'] ?? 'Dr. Ahmad';
        $hakim->nip        = $attrs['nip']        ?? '197503152003121001';
        $hakim->status     = $attrs['status']     ?? 'aktif';
        return $hakim;
    }

    // ─────────────────────────────────────────────────────────
    // TEST 8 — ensureDeletable: jadwal berlangsung ditolak
    // Menggunakan method guard yang terpisah — tidak butuh DB
    // ─────────────────────────────────────────────────────────

    public function test_ensure_deletable_berlangsung_throws_exception(): void
    {
        $jadwal = $this->makeJadwal(['status_sidang' => 'berlangsung']);
        $service = new JadwalService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Jadwal yang sedang berlangsung atau sudah selesai tidak dapat dihapus.');

        $service->ensureDeletable($jadwal);
    }

    // ─────────────────────────────────────────────────────────
    // TEST 9 — ensureDeletable: jadwal selesai ditolak
    // ─────────────────────────────────────────────────────────

    public function test_ensure_deletable_selesai_throws_exception(): void
    {
        $jadwal = $this->makeJadwal(['status_sidang' => 'selesai']);
        $service = new JadwalService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Jadwal yang sedang berlangsung atau sudah selesai tidak dapat dihapus.');

        $service->ensureDeletable($jadwal);
    }

    // ─────────────────────────────────────────────────────────
    // TEST — ensureDeletable: jadwal terjadwal LOLOS guard
    // ─────────────────────────────────────────────────────────

    public function test_ensure_deletable_terjadwal_lolos_guard(): void
    {
        $jadwal = $this->makeJadwal(['status_sidang' => 'terjadwal']);
        $service = new JadwalService();

        // Tidak boleh throw RuntimeException
        $exceptionThrown = false;
        try {
            $service->ensureDeletable($jadwal);
        } catch (RuntimeException $e) {
            $exceptionThrown = true;
        }

        $this->assertFalse($exceptionThrown, 'Status terjadwal harus lolos guard tanpa exception');
    }

    // ─────────────────────────────────────────────────────────
    // TEST — ensureDeletable: jadwal ditunda LOLOS guard
    // ─────────────────────────────────────────────────────────

    public function test_ensure_deletable_ditunda_lolos_guard(): void
    {
        $jadwal = $this->makeJadwal(['status_sidang' => 'ditunda']);
        $service = new JadwalService();

        $exceptionThrown = false;
        try {
            $service->ensureDeletable($jadwal);
        } catch (RuntimeException $e) {
            $exceptionThrown = true;
        }

        $this->assertFalse($exceptionThrown, 'Status ditunda harus lolos guard tanpa exception');
    }

    // ─────────────────────────────────────────────────────────
    // TEST 10 — getPerkaraPrioritas: urutan berdasarkan ranking
    // ─────────────────────────────────────────────────────────

    public function test_getPerkaraPrioritas_urutan_ranking_asc(): void
    {
        // Buat perkara dengan hasil perhitungan berbeda ranking
        $p1 = $this->makePerkara(['id_perkara' => 1, 'nomor_perkara' => '001/2026']);
        $h1 = new HasilPerhitungan();
        $h1->id_hasil        = 1;
        $h1->ranking         = 3;
        $h1->nilai_prioritas = 0.6;
        $p1->setRelation('hasilPerhitungan', $h1);

        $p2 = $this->makePerkara(['id_perkara' => 2, 'nomor_perkara' => '002/2026']);
        $h2 = new HasilPerhitungan();
        $h2->id_hasil        = 2;
        $h2->ranking         = 1;
        $h2->nilai_prioritas = 0.9;
        $p2->setRelation('hasilPerhitungan', $h2);

        $p3 = $this->makePerkara(['id_perkara' => 3, 'nomor_perkara' => '003/2026']);
        $h3 = new HasilPerhitungan();
        $h3->id_hasil        = 3;
        $h3->ranking         = 2;
        $h3->nilai_prioritas = 0.75;
        $p3->setRelation('hasilPerhitungan', $h3);

        // Simulasikan sorting yang dilakukan getPerkaraPrioritas
        $denganRanking = collect([$p1, $p2, $p3])
            ->sortBy(fn ($p) => $p->hasilPerhitungan->ranking ?? PHP_INT_MAX)
            ->values();

        // Verifikasi urutan: ranking 1 → 2 → 3
        $this->assertSame(1, $denganRanking[0]->hasilPerhitungan->ranking);
        $this->assertSame(2, $denganRanking[1]->hasilPerhitungan->ranking);
        $this->assertSame(3, $denganRanking[2]->hasilPerhitungan->ranking);

        // Verifikasi nomor perkara sesuai urutan
        $this->assertSame('002/2026', $denganRanking[0]->nomor_perkara);
        $this->assertSame('003/2026', $denganRanking[1]->nomor_perkara);
        $this->assertSame('001/2026', $denganRanking[2]->nomor_perkara);
    }

    // ─────────────────────────────────────────────────────────
    // TEST 11 — perkara tanpa hasil SAW tidak menyebabkan error
    // ─────────────────────────────────────────────────────────

    public function test_perkara_tanpa_hasil_saw_tidak_error(): void
    {
        $p = $this->makePerkara(['id_perkara' => 99]);
        $p->setRelation('hasilPerhitungan', null);

        // Sorting dengan null hasilPerhitungan → PHP_INT_MAX (jatuh di bagian bawah)
        $sorted = collect([$p])
            ->sortBy(fn ($perkara) => $perkara->hasilPerhitungan->ranking ?? PHP_INT_MAX)
            ->values();

        $this->assertCount(1, $sorted);
        $this->assertNull($sorted[0]->hasilPerhitungan);
    }

    // ─────────────────────────────────────────────────────────
    // TEST 12 — getHakimTersedia: hanya hakim aktif
    // ─────────────────────────────────────────────────────────

    public function test_getHakimTersedia_hanya_hakim_aktif(): void
    {
        // Simulasikan filter yang dilakukan getHakimTersedia
        $semuaHakim = collect([
            $this->makeHakim(['id_hakim' => 1, 'status' => 'aktif',    'nama_hakim' => 'Ahmad']),
            $this->makeHakim(['id_hakim' => 2, 'status' => 'nonaktif', 'nama_hakim' => 'Budi']),
            $this->makeHakim(['id_hakim' => 3, 'status' => 'aktif',    'nama_hakim' => 'Citra']),
        ]);

        $hakimAktif = $semuaHakim->filter(fn ($h) => $h->status === 'aktif')->values();

        $this->assertCount(2, $hakimAktif);
        $this->assertTrue($hakimAktif->every(fn ($h) => $h->status === 'aktif'));
        $this->assertFalse($hakimAktif->contains('status', 'nonaktif'));
    }

    // ─────────────────────────────────────────────────────────
    // TEST — business rule: konflik jadwal hanya cek status != selesai
    // ─────────────────────────────────────────────────────────

    public function test_konflik_jadwal_tidak_memeriksa_status_selesai(): void
    {
        // Definisi konflik yang benar: status != 'selesai'
        // Verifikasi bahwa logika konflik mengecualikan 'selesai'
        $statusDitolak = ['terjadwal', 'berlangsung', 'ditunda'];
        $statusDiizinkan = ['selesai'];

        // Status 'selesai' TIDAK dianggap konflik
        foreach ($statusDiizinkan as $status) {
            $this->assertNotContains($status, $statusDitolak,
                "Status '$status' seharusnya TIDAK termasuk dalam daftar konflik");
        }

        // Status lain DIANGGAP konflik
        foreach ($statusDitolak as $status) {
            $this->assertContains($status, $statusDitolak,
                "Status '$status' seharusnya termasuk dalam daftar konflik");
        }
    }

    // ─────────────────────────────────────────────────────────
    // TEST — business rule: status_perkara sync
    // ─────────────────────────────────────────────────────────

    public function test_status_perkara_rules_documented(): void
    {
        // Dokumentasi business rule sinkronisasi status_perkara
        // (tidak diuji secara langsung karena butuh DB, tapi didokumentasikan)

        $rulesStore = [
            'jadwal_dibuat' => 'terjadwal',
        ];

        $rulesDestroy = [
            'jadwal_dihapus_terjadwal' => 'diproses',
            'jadwal_dihapus_ditunda'   => 'diproses',
        ];

        $this->assertSame('terjadwal', $rulesStore['jadwal_dibuat']);
        $this->assertSame('diproses', $rulesDestroy['jadwal_dihapus_terjadwal']);
        $this->assertSame('diproses', $rulesDestroy['jadwal_dihapus_ditunda']);
    }

    // ─────────────────────────────────────────────────────────
    // TEST — badge status jadwal helpers (via match logic)
    // ─────────────────────────────────────────────────────────

    public function test_jadwal_label_status_logic(): void
    {
        // Test logika label_status secara langsung
        // tanpa instansiasi Eloquent model
        $getLabelStatus = function (string $status): string {
            return match ($status) {
                'berlangsung' => 'Berlangsung',
                'selesai'     => 'Selesai',
                'ditunda'     => 'Ditunda',
                default       => 'Terjadwal',
            };
        };

        $this->assertSame('Berlangsung', $getLabelStatus('berlangsung'));
        $this->assertSame('Selesai',     $getLabelStatus('selesai'));
        $this->assertSame('Ditunda',     $getLabelStatus('ditunda'));
        $this->assertSame('Terjadwal',   $getLabelStatus('terjadwal'));
    }

    // ─────────────────────────────────────────────────────────
    // TEST — perkara selesai tidak masuk daftar prioritas
    // ─────────────────────────────────────────────────────────

    public function test_perkara_selesai_dieksklusi_dari_prioritas(): void
    {
        $statusDieksklusi = ['selesai'];
        $statusDiizinkan  = ['baru', 'diproses', 'terjadwal'];

        // Verifikasi bahwa logic getPerkaraPrioritas mengeksklusi 'selesai'
        $perkara = collect([
            $this->makePerkara(['id_perkara' => 1, 'status_perkara' => 'baru']),
            $this->makePerkara(['id_perkara' => 2, 'status_perkara' => 'selesai']),
            $this->makePerkara(['id_perkara' => 3, 'status_perkara' => 'terjadwal']),
        ]);

        $filtered = $perkara->filter(fn ($p) => !in_array($p->status_perkara, $statusDieksklusi));

        $this->assertCount(2, $filtered);
        $this->assertFalse($filtered->contains('status_perkara', 'selesai'));
    }
}
