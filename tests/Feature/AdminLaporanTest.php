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

class AdminLaporanTest extends TestCase
{
    use DatabaseTransactions;

    private User $userAdmin;
    private User $userHakim;
    private Hakim $hakim;

    protected function setUp(): void
    {
        parent::setUp();

        // Forget cached roles/permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'hakim', 'guard_name' => 'web']);

        // Create Admin user
        $this->userAdmin = User::create([
            'name' => 'Admin User Laporan',
            'email' => 'admin_test_laporan@eagenda.test',
            'password' => bcrypt('password'),
            'nip' => '198001012005011002',
            'jabatan' => 'Panitera',
            'is_active' => true,
        ]);
        $this->userAdmin->assignRole('admin');

        // Create Hakim user
        $this->userHakim = User::create([
            'name' => 'Hakim User Laporan',
            'email' => 'hakim_test_laporan@eagenda.test',
            'password' => bcrypt('password'),
            'nip' => '198001012005011003',
            'jabatan' => 'Hakim',
            'is_active' => true,
        ]);
        $this->userHakim->assignRole('hakim');

        // Create Hakim model record
        $this->hakim = Hakim::create([
            'id_user' => $this->userHakim->id,
            'nama_hakim' => 'Hakim User Laporan',
            'nip' => '198001012005011003',
            'status' => 'aktif',
        ]);
    }

    public function test_admin_can_access_laporan_index(): void
    {
        $response = $this->actingAs($this->userAdmin)
            ->get(route('admin.laporan.index'));

        $response->assertStatus(200);
        $response->assertSee('Laporan Agenda Sidang');
        $response->assertSee('Download PDF');
    }

    public function test_admin_can_filter_laporan(): void
    {
        $perkara1 = Perkara::create([
            'nomor_perkara' => '777/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Cerai Gugat',
            'lama_perkara' => 20,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'tinggi',
            'status_perkara' => 'diproses',
        ]);

        $perkara2 = Perkara::create([
            'nomor_perkara' => '888/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Cerai Talak',
            'lama_perkara' => 15,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'rendah',
            'status_perkara' => 'diproses',
        ]);

        $jadwal1 = JadwalSidang::create([
            'id_hakim' => $this->hakim->id_hakim,
            'id_perkara' => $perkara1->id_perkara,
            'tanggal_sidang' => '2026-08-15',
            'jam_sidang' => '09:00',
            'ruang_sidang' => 'Ruang 1',
            'status_sidang' => 'berlangsung',
        ]);

        $jadwal2 = JadwalSidang::create([
            'id_hakim' => $this->hakim->id_hakim,
            'id_perkara' => $perkara2->id_perkara,
            'tanggal_sidang' => '2026-08-16',
            'jam_sidang' => '10:00',
            'ruang_sidang' => 'Ruang 2',
            'status_sidang' => 'terjadwal',
        ]);

        // Filter by status 'berlangsung'
        $response = $this->actingAs($this->userAdmin)
            ->get(route('admin.laporan.index', ['status_sidang' => 'berlangsung']));

        $response->assertStatus(200);
        $response->assertSee($perkara1->nomor_perkara);
        $response->assertDontSee($perkara2->nomor_perkara);

        // Filter by tingkat_urgensi 'rendah'
        $response = $this->actingAs($this->userAdmin)
            ->get(route('admin.laporan.index', ['tingkat_urgensi' => 'rendah']));

        $response->assertStatus(200);
        $response->assertSee($perkara2->nomor_perkara);
        $response->assertDontSee($perkara1->nomor_perkara);
    }

    public function test_laporan_data_comes_from_database(): void
    {
        $perkara = Perkara::create([
            'nomor_perkara' => '999/Pdt.G/2026/PA.CN',
            'jenis_perkara' => 'Harta Bersama',
            'lama_perkara' => 25,
            'jumlah_pihak' => 2,
            'tingkat_urgensi' => 'sedang',
            'status_perkara' => 'diproses',
        ]);

        $jadwal = JadwalSidang::create([
            'id_hakim' => $this->hakim->id_hakim,
            'id_perkara' => $perkara->id_perkara,
            'tanggal_sidang' => '2026-08-17',
            'jam_sidang' => '11:00',
            'ruang_sidang' => 'Ruang 3',
            'status_sidang' => 'terjadwal',
        ]);

        $response = $this->actingAs($this->userAdmin)
            ->get(route('admin.laporan.index'));

        $response->assertStatus(200);
        $response->assertSee($perkara->nomor_perkara);
        $response->assertSee('Ruang 3');
        $response->assertSee('Hakim User Laporan');
    }

    public function test_admin_can_access_pdf_endpoint(): void
    {
        $response = $this->actingAs($this->userAdmin)
            ->get(route('admin.laporan.pdf'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $contentDisposition = (string) $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment;', $contentDisposition);
        $this->assertStringContainsString('.pdf', $contentDisposition);
    }

    public function test_unauthorized_user_cannot_access_laporan(): void
    {
        // 1. Hakim role (unauthorized)
        $response1 = $this->actingAs($this->userHakim)
            ->get(route('admin.laporan.index'));
        $response1->assertStatus(403);

        $response2 = $this->actingAs($this->userHakim)
            ->get(route('admin.laporan.pdf'));
        $response2->assertStatus(403);

        // 2. Guest (unauthenticated)
        $response3 = $this->get(route('admin.laporan.index'));
        $response3->assertStatus(403);

        $response4 = $this->get(route('admin.laporan.pdf'));
        $response4->assertStatus(403);
    }
}
