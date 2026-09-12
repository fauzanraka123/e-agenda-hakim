<?php

namespace Tests\Feature;

use App\Models\Hakim;
use App\Models\HasilPerhitungan;
use App\Models\Perkara;
use App\Models\User;
use App\Services\JadwalService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Tests\TestCase;

class JadwalOverlapTest extends TestCase
{
    use DatabaseTransactions;

    private function createHakim(string $suffix): Hakim
    {
        $user = User::create([
            'name' => 'Hakim ' . $suffix,
            'email' => 'hakim-overlap-' . $suffix . '@eagenda.test',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        return Hakim::create([
            'id_user' => $user->id,
            'nama_hakim' => 'Hakim ' . $suffix,
            'nip' => '198001010000' . str_pad((string) $user->id, 3, '0', STR_PAD_LEFT),
            'status' => 'aktif',
        ]);
    }

    private function createRankedPerkara(string $suffix, int $ranking = 1): Perkara
    {
        $perkara = Perkara::create([
            'nomor_perkara' => 'OVERLAP-' . $suffix . '-' . uniqid(),
            'jenis_perkara' => 'Waris',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'rendah',
            'status_perkara' => 'baru',
        ]);

        HasilPerhitungan::create([
            'id_perkara' => $perkara->id_perkara,
            'nilai_fc' => 1,
            'nilai_prioritas' => $ranking === 1 ? 1.0 : 0.5,
            'ranking' => $ranking,
        ]);

        return $perkara;
    }

    private function scheduleData(Hakim $hakim, Perkara $perkara, string $start, string $end, string $room = 'Ruang 1', string $date = '2026-08-20'): array
    {
        return [
            'id_hakim' => $hakim->id_hakim,
            'id_perkara' => $perkara->id_perkara,
            'tanggal_sidang' => $date,
            'jam_sidang' => $start,
            'jam_selesai' => $end,
            'ruang_sidang' => $room,
            'status_sidang' => 'terjadwal',
        ];
    }

    public function test_overlapping_interval_for_same_hakim_is_rejected(): void
    {
        $hakim = $this->createHakim('A');
        $service = new JadwalService();
        $service->store($this->scheduleData($hakim, $this->createRankedPerkara('base'), '09:00', '10:00'));

        $this->expectExceptionMessage('bentrok dengan jadwal hakim');
        $service->store($this->scheduleData($hakim, $this->createRankedPerkara('overlap'), '09:30', '10:30', 'Ruang 2'));
    }

    public function test_adjacent_intervals_for_same_hakim_are_allowed(): void
    {
        $hakim = $this->createHakim('B');
        $service = new JadwalService();
        $service->store($this->scheduleData($hakim, $this->createRankedPerkara('base'), '09:00', '10:00'));

        $jadwal = $service->store($this->scheduleData($hakim, $this->createRankedPerkara('adjacent'), '10:00', '11:00'));

        $this->assertSame('10:00', substr((string) $jadwal->jam_sidang, 0, 5));
        $this->assertSame('11:00', substr((string) $jadwal->jam_selesai, 0, 5));
    }

    public function test_overlapping_interval_for_same_room_is_rejected_even_for_different_hakim(): void
    {
        $hakimA = $this->createHakim('C1');
        $hakimB = $this->createHakim('C2');
        $service = new JadwalService();
        $service->store($this->scheduleData($hakimA, $this->createRankedPerkara('base'), '09:00', '10:00', 'Ruang 3'));

        $this->expectExceptionMessage('bentrok dengan penggunaan ruang');
        $service->store($this->scheduleData($hakimB, $this->createRankedPerkara('room-overlap'), '09:30', '10:30', 'Ruang 3'));
    }

    public function test_same_hakim_and_room_on_different_date_is_allowed(): void
    {
        $hakim = $this->createHakim('D');
        $service = new JadwalService();
        $service->store($this->scheduleData($hakim, $this->createRankedPerkara('base'), '09:00', '10:00'));

        $jadwal = $service->store($this->scheduleData($hakim, $this->createRankedPerkara('different-date'), '09:30', '10:30', 'Ruang 1', '2026-08-21'));

        $this->assertSame('2026-08-21', $jadwal->tanggal_sidang->format('Y-m-d'));
    }

    public function test_invalid_end_time_is_rejected_by_request_rules(): void
    {
        $validator = Validator::make([
            'id_hakim' => 1,
            'id_perkara' => 1,
            'tanggal_sidang' => '2026-08-20',
            'jam_sidang' => '10:00',
            'jam_selesai' => '09:00',
            'ruang_sidang' => 'Ruang 1',
            'status_sidang' => 'terjadwal',
        ], (new \App\Http\Requests\Admin\JadwalRequest())->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('jam_selesai', $validator->errors()->toArray());
    }

    public function test_high_rank_does_not_bypass_schedule_conflict(): void
    {
        $hakim = $this->createHakim('E');
        $service = new JadwalService();
        $service->store($this->scheduleData($hakim, $this->createRankedPerkara('base', 2), '09:00', '10:00'));

        $this->expectException(RuntimeException::class);
        $service->store($this->scheduleData($hakim, $this->createRankedPerkara('rank-one', 1), '09:30', '10:30', 'Ruang 4'));
    }

    public function test_update_ignores_current_record_and_allows_adjacent_interval(): void
    {
        $hakim = $this->createHakim('F');
        $service = new JadwalService();
        $jadwal = $service->store($this->scheduleData($hakim, $this->createRankedPerkara('base'), '09:00', '10:00'));

        $updated = $service->update($jadwal, $this->scheduleData($hakim, $this->createRankedPerkara('updated'), '10:00', '11:00'));

        $this->assertSame('10:00', substr((string) $updated->jam_sidang, 0, 5));
        $this->assertSame('11:00', substr((string) $updated->jam_selesai, 0, 5));
    }

    public function test_update_rejects_overlap_with_another_record(): void
    {
        $hakim = $this->createHakim('G');
        $service = new JadwalService();
        $jadwal = $service->store($this->scheduleData($hakim, $this->createRankedPerkara('base'), '09:00', '10:00'));
        $service->store($this->scheduleData($hakim, $this->createRankedPerkara('other'), '11:00', '12:00', 'Ruang 2'));

        $this->expectExceptionMessage('bentrok dengan jadwal hakim');
        $service->update($jadwal, $this->scheduleData($hakim, $this->createRankedPerkara('updated'), '11:30', '12:30', 'Ruang 3'));
    }
}
