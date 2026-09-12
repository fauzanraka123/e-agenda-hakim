<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hakim extends Model
{
    use HasFactory;

    protected $table      = 'hakim';
    protected $primaryKey = 'id_hakim';

    protected $fillable = [
        'id_user',
        'nama_hakim',
        'nip',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // ─── Relationships ────────────────────────────────────────

    /**
     * Hakim belongsTo User
     * Setiap hakim terikat pada satu akun user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    /**
     * Hakim hasMany JadwalSidang
     * Satu hakim dapat memiliki banyak jadwal sidang.
     */
    public function jadwalSidang(): HasMany
    {
        return $this->hasMany(JadwalSidang::class, 'id_hakim', 'id_hakim');
    }
}
