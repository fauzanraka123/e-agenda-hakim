<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HasilPerhitungan extends Model
{
    use HasFactory;

    protected $table      = 'hasil_perhitungan';
    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_perkara',
        'nilai_fc',
        'nilai_prioritas',
        'ranking',
    ];

    protected $casts = [
        'nilai_fc'        => 'double',
        'nilai_prioritas' => 'double',
        'ranking'         => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────

    /**
     * HasilPerhitungan belongsTo Perkara
     * Satu hasil perhitungan hanya milik satu perkara.
     */
    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class, 'id_perkara', 'id_perkara');
    }

    /**
     * HasilPerhitungan hasOne JadwalSidang
     * Satu hasil perhitungan menghasilkan satu jadwal sidang.
     */
    public function jadwalSidang(): HasOne
    {
        return $this->hasOne(JadwalSidang::class, 'id_hasil', 'id_hasil');
    }
}
