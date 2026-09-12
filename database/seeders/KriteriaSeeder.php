<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $kriteria = [
            ['nama_kriteria' => 'Jenis Perkara', 'bobot' => 0.20, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Lama Perkara', 'bobot' => 0.25, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Tingkat Urgensi', 'bobot' => 0.30, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Jumlah Pihak', 'bobot' => 0.15, 'jenis' => 'benefit'],
            ['nama_kriteria' => 'Ketersediaan Hakim', 'bobot' => 0.10, 'jenis' => 'cost'],
        ];

        foreach ($kriteria as $item) {
            Kriteria::updateOrCreate(
                ['nama_kriteria' => $item['nama_kriteria']],
                $item
            );
        }
    }
}
