<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // --- PERMISSIONS ---
        $permissions = [
            // Dashboard
            'view dashboard',

            // Perkara
            'view perkara',
            'create perkara',
            'edit perkara',
            'delete perkara',

            // Hakim
            'view hakim',
            'create hakim',
            'edit hakim',
            'delete hakim',

            // Jadwal Sidang
            'view jadwal',
            'create jadwal',
            'edit jadwal',
            'delete jadwal',

            // Perhitungan
            'view perhitungan',
            'process forward chaining',
            'process saw',

            // Laporan
            'view laporan',
            'cetak laporan',

            // Agenda Sidang (Hakim)
            'view agenda',
            'update status sidang',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // --- ROLES ---
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $hakimRole = Role::firstOrCreate(['name' => 'hakim', 'guard_name' => 'web']);

        // Admin mendapat semua permission
        $adminRole->syncPermissions(Permission::all());

        // Hakim mendapat permission terbatas
        $hakimRole->syncPermissions([
            'view dashboard',
            'view agenda',
            'update status sidang',
        ]);
    }
}
