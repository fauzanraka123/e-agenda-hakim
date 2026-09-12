<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Hakim;
use App\Models\Perkara;
use App\Models\JadwalSidang;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HakimAgendaTest extends TestCase
{
    use DatabaseTransactions;

    private User $userHakim1;
    private User $userHakim2;
    private Hakim $hakim1;
    private Hakim $hakim2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        // 1. Ensure Roles & Permissions exist
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Make sure 'hakim' role exists and has permissions
        $hakimRole = Role::firstOrCreate(['name' => 'hakim', 'guard_name' => 'web']);
        $permissions = ['view dashboard', 'view agenda', 'update status sidang'];
        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }
        $hakimRole->syncPermissions($permissions);

        // 2. Create Hakim 1 User & Hakim Model
        $this->userHakim1 = User::create([
            'name' => 'Hakim 1 Test',
            'email' => 'hakim_test_1@eagenda.test',
            'password' => bcrypt('password'),
            'nip' => '123456789012345671',
            'jabatan' => 'Hakim Ketua',
            'is_active' => true,
        ]);
        $this->userHakim1->assignRole('hakim');
        
        $this->hakim1 = Hakim::create([
            'id_user' => $this->userHakim1->id,
            'nama_hakim' => 'Hakim 1 Test',
            'nip' => '123456789012345671',
            'status' => 'aktif',
        ]);

        // 3. Create Hakim 2 User & Hakim Model
        $this->userHakim2 = User::create([
            'name' => 'Hakim 2 Test',
            'email' => 'hakim_test_2@eagenda.test',
            'password' => bcrypt('password'),
            'nip' => '123456789012345672',
            'jabatan' => 'Hakim Anggota',
            'is_active' => true,
        ]);
        $this->userHakim2->assignRole('hakim');

        $this->hakim2 = Hakim::create([
            'id_user' => $this->userHakim2->id,
            'nama_hakim' => 'Hakim 2 Test',
            'nip' => '123456789012345672',
            'status' => 'aktif',
        ]);
    }

    public function test_hakim_can_view_their_own_agenda_index(): void
    {
        // Create Perkara
        $perkara1 = Perkara::create([
            'nomor_perkara' => '111/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Cerai Gugat',
            'lama_perkara' => 30,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'sedang',
            'status_perkara' => 'diproses',
        ]);

        $perkara2 = Perkara::create([
            'nomor_perkara' => '222/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Cerai Talak',
            'lama_perkara' => 45,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'tinggi',
            'status_perkara' => 'diproses',
        ]);

        // Create Schedules
        // Jadwal for Hakim 1
        $jadwal1 = JadwalSidang::create([
            'id_hakim' => $this->hakim1->id_hakim,
            'id_perkara' => $perkara1->id_perkara,
            'tanggal_sidang' => now()->toDateString(),
            'jam_sidang' => '09:00',
            'ruang_sidang' => 'Ruang 1',
            'status_sidang' => 'terjadwal',
        ]);

        // Jadwal for Hakim 2
        $jadwal2 = JadwalSidang::create([
            'id_hakim' => $this->hakim2->id_hakim,
            'id_perkara' => $perkara2->id_perkara,
            'tanggal_sidang' => now()->toDateString(),
            'jam_sidang' => '10:00',
            'ruang_sidang' => 'Ruang 2',
            'status_sidang' => 'terjadwal',
        ]);

        // Access index as Hakim 1
        $response = $this->actingAs($this->userHakim1)
            ->get(route('hakim.agenda.index'));

        $response->assertStatus(200);
        
        // Hakim 1 should see their own agenda
        $response->assertSee($perkara1->nomor_perkara);
        
        // Hakim 1 should NOT see Hakim 2's agenda
        $response->assertDontSee($perkara2->nomor_perkara);
    }

    public function test_hakim_can_view_their_own_agenda_details(): void
    {
        $perkara = Perkara::create([
            'nomor_perkara' => '333/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Harta Bersama',
            'lama_perkara' => 60,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'rendah',
            'status_perkara' => 'diproses',
        ]);

        $jadwal = JadwalSidang::create([
            'id_hakim' => $this->hakim1->id_hakim,
            'id_perkara' => $perkara->id_perkara,
            'tanggal_sidang' => now()->toDateString(),
            'jam_sidang' => '11:00',
            'ruang_sidang' => 'Ruang 3',
            'status_sidang' => 'terjadwal',
        ]);

        // Access show as Hakim 1
        $response = $this->actingAs($this->userHakim1)
            ->get(route('hakim.agenda.show', $jadwal->id_jadwal));

        $response->assertStatus(200);
        $response->assertSee($perkara->nomor_perkara);
        $response->assertSee('Ruang 3');
    }

    public function test_hakim_cannot_view_other_hakim_agenda_details(): void
    {
        $perkara = Perkara::create([
            'nomor_perkara' => '444/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Cerai Gugat',
            'lama_perkara' => 15,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'tinggi',
            'status_perkara' => 'diproses',
        ]);

        // Schedule belonging to Hakim 2
        $jadwal = JadwalSidang::create([
            'id_hakim' => $this->hakim2->id_hakim,
            'id_perkara' => $perkara->id_perkara,
            'tanggal_sidang' => now()->toDateString(),
            'jam_sidang' => '13:00',
            'ruang_sidang' => 'Ruang 1',
            'status_sidang' => 'terjadwal',
        ]);

        // Access show of Hakim 2's schedule as Hakim 1
        $response = $this->actingAs($this->userHakim1)
            ->get(route('hakim.agenda.show', $jadwal->id_jadwal));

        // It should return 404 since it's scoped by hakimId
        $response->assertStatus(404);
    }

    public function test_hakim_can_update_their_own_agenda_status(): void
    {
        $perkara = Perkara::create([
            'nomor_perkara' => '555/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Cerai Gugat',
            'lama_perkara' => 20,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'sedang',
            'status_perkara' => 'diproses',
        ]);

        $jadwal = JadwalSidang::create([
            'id_hakim' => $this->hakim1->id_hakim,
            'id_perkara' => $perkara->id_perkara,
            'tanggal_sidang' => now()->toDateString(),
            'jam_sidang' => '14:00',
            'ruang_sidang' => 'Ruang 2',
            'status_sidang' => 'terjadwal',
        ]);

        // Update status to 'berlangsung'
        $response = $this->actingAs($this->userHakim1)
            ->patch(route('hakim.agenda.updateStatus', $jadwal->id_jadwal), [
                'status_sidang' => 'berlangsung',
            ]);

        $response->assertRedirect(route('hakim.agenda.show', $jadwal->id_jadwal));
        $response->assertSessionHas('success');

        // Assert database updated
        $this->assertDatabaseHas('jadwal_sidang', [
            'id_jadwal' => $jadwal->id_jadwal,
            'status_sidang' => 'berlangsung',
        ]);
    }

    public function test_hakim_cannot_update_other_hakim_agenda_status(): void
    {
        $perkara = Perkara::create([
            'nomor_perkara' => '666/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Cerai Gugat',
            'lama_perkara' => 20,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'sedang',
            'status_perkara' => 'diproses',
        ]);

        // Schedule belonging to Hakim 2
        $jadwal = JadwalSidang::create([
            'id_hakim' => $this->hakim2->id_hakim,
            'id_perkara' => $perkara->id_perkara,
            'tanggal_sidang' => now()->toDateString(),
            'jam_sidang' => '14:00',
            'ruang_sidang' => 'Ruang 2',
            'status_sidang' => 'terjadwal',
        ]);

        // Update status of Hakim 2's schedule as Hakim 1
        $response = $this->actingAs($this->userHakim1)
            ->patch(route('hakim.agenda.updateStatus', $jadwal->id_jadwal), [
                'status_sidang' => 'berlangsung',
            ]);

        // It should redirect back with error
        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Assert database remains 'terjadwal'
        $this->assertDatabaseHas('jadwal_sidang', [
            'id_jadwal' => $jadwal->id_jadwal,
            'status_sidang' => 'terjadwal',
        ]);
    }
}
