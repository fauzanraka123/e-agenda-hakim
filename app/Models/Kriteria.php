<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table      = 'kriteria';
    protected $primaryKey = 'id_kriteria';

    protected $fillable = [
        'nama_kriteria',
        'bobot',
        'jenis',
    ];

    protected $casts = [
        'bobot' => 'double',
        'jenis' => 'string',
    ];

    // Tidak ada relasi ke hasil_perhitungan.
    // Tabel ini adalah sumber konfigurasi bobot dan jenis kriteria SAW.
    // Detail nilai mentah dan normalisasi tidak disimpan ke database.
}
