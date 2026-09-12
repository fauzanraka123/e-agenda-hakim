<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalSidang extends Model
{
    use HasFactory;

    protected $table      = 'jadwal_sidang';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'id_hakim',
        'id_perkara',
        'id_hasil',
        'tanggal_sidang',
        'jam_sidang',
        'jam_selesai',
        'ruang_sidang',
        'status_sidang',
    ];

    protected $casts = [
        'tanggal_sidang' => 'date',
        'jam_sidang'     => 'string',
        'jam_selesai'    => 'string',
        'status_sidang'  => 'string',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $jadwal): void {
            // Kompatibilitas untuk pembuatan legacy di luar FormRequest.
            if (empty($jadwal->jam_selesai) && $jadwal->jam_sidang) {
                $jadwal->jam_selesai = Carbon::createFromFormat('H:i', substr((string) $jadwal->jam_sidang, 0, 5))
                    ->addHour()
                    ->format('H:i');
            }
        });
    }

    // ─── Relationships ────────────────────────────────────────

    /**
     * JadwalSidang belongsTo Hakim
     */
    public function hakim(): BelongsTo
    {
        return $this->belongsTo(Hakim::class, 'id_hakim', 'id_hakim');
    }

    /**
     * JadwalSidang belongsTo Perkara
     */
    public function perkara(): BelongsTo
    {
        return $this->belongsTo(Perkara::class, 'id_perkara', 'id_perkara');
    }

    /**
     * JadwalSidang belongsTo HasilPerhitungan
     */
    public function hasilPerhitungan(): BelongsTo
    {
        return $this->belongsTo(HasilPerhitungan::class, 'id_hasil', 'id_hasil');
    }

    // ─── Helpers ──────────────────────────────────────────────

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status_sidang) {
            'berlangsung' => 'bg-blue-100 text-blue-700',
            'selesai'     => 'bg-green-100 text-green-700',
            'ditunda'     => 'bg-red-100 text-red-700',
            default       => 'bg-gray-100 text-gray-700', // terjadwal
        };
    }

    public function getLabelStatusAttribute(): string
    {
        return match ($this->status_sidang) {
            'berlangsung' => 'Berlangsung',
            'selesai'     => 'Selesai',
            'ditunda'     => 'Ditunda',
            default       => 'Terjadwal',
        };
    }
}
