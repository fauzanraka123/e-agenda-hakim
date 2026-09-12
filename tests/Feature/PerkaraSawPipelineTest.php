<?php

namespace Tests\Feature;

use App\Models\HasilPerhitungan;
use App\Models\Hakim;
use App\Models\JadwalSidang;
use App\Models\Kriteria;
use App\Models\Perkara;
use App\Models\User;
use App\Services\JadwalService;
use App\Services\PerkaraService;
use App\Services\SAWService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PerkaraSawPipelineTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            ['nama_kriteria' => 'Jenis Perkara', 'bobot' => 0.20, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Lama Perkara', 'bobot' => 0.25, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Tingkat Urgensi', 'bobot' => 0.30, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Jumlah Pihak', 'bobot' => 0.15, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Ketersediaan Hakim', 'bobot' => 0.10, 'jenis' => 'cost'],
        ] as $criterion) {
            Kriteria::updateOrCreate(['nama_kriteria' => $criterion['nama_kriteria']], $criterion);
        }
    }

    public function test_create_runs_forward_chaining_before_persisting_urgency(): void
    {
        $perkara = app(PerkaraService::class)->store([
            'nomor_perkara' => 'PIPELINE-CREATE-' . uniqid(),
            'jenis_perkara' => 'Waris',
            'lama_perkara' => 30,
            'jumlah_pihak' => 6,
        ]);

        $this->assertSame('tinggi', $perkara->tingkat_urgensi);
        $this->assertNotNull($perkara->getRawOriginal('tingkat_urgensi'));
    }

    public function test_update_recalculates_fc_and_invalidates_old_saw_result(): void
    {
        $service = app(PerkaraService::class);
        $perkara = $service->store([
            'nomor_perkara' => 'PIPELINE-UPDATE-' . uniqid(),
            'jenis_perkara' => 'Waris',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
        ]);

        $hasil = HasilPerhitungan::create([
            'id_perkara' => $perkara->id_perkara,
            'nilai_fc' => 1,
            'nilai_prioritas' => 0.2,
            'ranking' => 1,
        ]);

        $service->update($perkara, [
            'nomor_perkara' => $perkara->nomor_perkara,
            'jenis_perkara' => 'Cerai Gugat',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
            'status_perkara' => 'baru',
        ]);

        $this->assertSame('sedang', $perkara->fresh()->tingkat_urgensi);
        $this->assertDatabaseMissing('hasil_perhitungan', ['id_hasil' => $hasil->id_hasil]);

        $this->assertCount(0, app(JadwalService::class)->getPerkaraPrioritas());

        app(SAWService::class)->calculate(collect([$perkara->fresh()]));

        $this->assertCount(1, app(JadwalService::class)->getPerkaraPrioritas());
    }

    public function test_saw_reads_five_database_criteria_and_persists_ranking(): void
    {
        $perkaraService = app(PerkaraService::class);
        $perkaraService->store([
            'nomor_perkara' => 'PIPELINE-SAW-A-' . uniqid(),
            'jenis_perkara' => 'Waris',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
        ]);
        $perkaraService->store([
            'nomor_perkara' => 'PIPELINE-SAW-B-' . uniqid(),
            'jenis_perkara' => 'Cerai Gugat',
            'lama_perkara' => 200,
            'jumlah_pihak' => 2,
        ]);

        $alternatives = Perkara::query()->latest('id_perkara')->limit(2)->get()->sortBy('id_perkara')->values();
        $saw = app(SAWService::class);
        $results = $saw->calculate($alternatives);
        $details = $saw->getCalculationDetails($alternatives);

        $this->assertSame([
            'jenis_perkara' => 0.20,
            'lama_perkara' => 0.25,
            'tingkat_urgensi' => 0.30,
            'jumlah_pihak' => 0.15,
            'ketersediaan_hakim' => 0.10,
        ], $saw->getBobot());
        $this->assertCount(2, $results);
        $this->assertSame(1, $results->first()['ranking']);
        $this->assertCount(2, $details);
        $this->assertCount(5, $details->first()['raw']);
        $this->assertCount(5, $details->first()['normalized']);
        $this->assertCount(5, $details->first()['contributions']);
        $this->assertDatabaseCount('hasil_perhitungan', 2);
    }

    public function test_unranked_perkara_is_not_offered_for_normal_scheduling(): void
    {
        app(PerkaraService::class)->store([
            'nomor_perkara' => 'PIPELINE-SCHEDULE-' . uniqid(),
            'jenis_perkara' => 'Waris',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
        ]);

        $this->assertCount(0, app(JadwalService::class)->getPerkaraPrioritas());
    }

    public function test_c5_uses_zero_when_no_active_hakim_exists(): void
    {
        Hakim::query()->update(['status' => 'nonaktif']);

        $perkara = app(PerkaraService::class)->store([
            'nomor_perkara' => 'PIPELINE-C5-' . uniqid(),
            'jenis_perkara' => 'Waris',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
        ]);

        $details = app(SAWService::class)->getCalculationDetails(collect([$perkara]));

        $this->assertSame(0.0, $details->first()['raw']['ketersediaan_hakim']);
        $this->assertSame(0.0, $details->first()['normalized']['ketersediaan_hakim']);
    }

    public function test_c5_counts_only_active_and_not_currently_busy_hakim(): void
    {
        Hakim::query()->update(['status' => 'nonaktif']);

        $hakimIds = [];
        foreach (range(1, 4) as $number) {
            $user = User::create([
                'name' => "C5 Hakim {$number}",
                'email' => "c5-hakim-{$number}-" . uniqid() . '@eagenda.test',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]);

            $hakimIds[] = Hakim::create([
                'id_user' => $user->id,
                'nama_hakim' => "C5 Hakim {$number}",
                'nip' => 'C5' . str_pad((string) $user->id, 16, '0', STR_PAD_LEFT),
                'status' => 'aktif',
            ])->id_hakim;
        }

        $perkara = app(PerkaraService::class)->store([
            'nomor_perkara' => 'PIPELINE-C5-STATUS-' . uniqid(),
            'jenis_perkara' => 'Waris',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
        ]);

        foreach ([[$hakimIds[0], 'terjadwal'], [$hakimIds[1], 'berlangsung'], [$hakimIds[2], 'ditunda'], [$hakimIds[3], 'selesai']] as [$hakimId, $status]) {
            JadwalSidang::create([
                'id_hakim' => $hakimId,
                'id_perkara' => $perkara->id_perkara,
                'tanggal_sidang' => '2026-08-20',
                'jam_sidang' => '09:00',
                'jam_selesai' => '10:00',
                'ruang_sidang' => "C5 {$status}",
                'status_sidang' => $status,
            ]);
        }

        $details = app(SAWService::class)->getCalculationDetails(collect([$perkara]));

        $this->assertSame(2.0, $details->first()['raw']['ketersediaan_hakim']);
    }
}
