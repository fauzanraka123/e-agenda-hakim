<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin / Panitera
        $admin = User::firstOrCreate(
            ['email' => 'admin@eagenda.test'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password'),
                'nip'      => '198001012005011001',
                'jabatan'  => 'Panitera',
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // Hakim 1
        $hakim1 = User::firstOrCreate(
            ['email' => 'hakim1@eagenda.test'],
            [
                'name'     => 'Dr. H. Ahmad Fauzi, S.H., M.H.',
                'password' => Hash::make('password'),
                'nip'      => '197503152003121001',
                'jabatan'  => 'Hakim Ketua',
                'is_active' => true,
            ]
        );
        $hakim1->assignRole('hakim');

        // Hakim 2
        $hakim2 = User::firstOrCreate(
            ['email' => 'hakim2@eagenda.test'],
            [
                'name'     => 'Hj. Siti Rahmawati, S.H., M.H.',
                'password' => Hash::make('password'),
                'nip'      => '198205202008012002',
                'jabatan'  => 'Hakim Anggota',
                'is_active' => true,
            ]
        );
        $hakim2->assignRole('hakim');
    }
}
