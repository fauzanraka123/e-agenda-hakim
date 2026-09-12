<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perkara extends Model
{
    use HasFactory;

    protected $table      = 'perkara';
    protected $primaryKey = 'id_perkara';

    protected $fillable = [
        'nomor_perkara',
        'jenis_perkara',
        'lama_perkara',
        'jumlah_pihak',
        'tingkat_urgensi',
        'status_perkara',
    ];

    protected $casts = [
        'lama_perkara'    => 'integer',
        'jumlah_pihak'    => 'integer',
        'tingkat_urgensi' => 'string',
        'status_perkara'  => 'string',
    ];

    // ─── Relationships ────────────────────────────────────────

    /**
     * Perkara hasOne HasilPerhitungan
     * Satu perkara menghasilkan TEPAT SATU record perhitungan.
     */
    public function hasilPerhitungan(): HasOne
    {
        return $this->hasOne(HasilPerhitungan::class, 'id_perkara', 'id_perkara');
    }

    /**
     * Perkara hasMany JadwalSidang
     */
    public function jadwalSidang(): HasMany
    {
        return $this->hasMany(JadwalSidang::class, 'id_perkara', 'id_perkara');
    }

    // ─── Helpers ──────────────────────────────────────────────

    public function getBadgeUrgensiAttribute(): string
    {
        return match ($this->tingkat_urgensi) {
            'tinggi' => 'bg-red-100 text-red-700',
            'sedang' => 'bg-yellow-100 text-yellow-700',
            default  => 'bg-green-100 text-green-700',
        };
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status_perkara) {
            'terjadwal' => 'bg-blue-100 text-blue-700',
            'diproses'  => 'bg-purple-100 text-purple-700',
            'selesai'   => 'bg-green-100 text-green-700',
            default     => 'bg-gray-100 text-gray-700',
        };
    }
}
