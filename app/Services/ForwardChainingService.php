<?php

namespace App\Services;

use App\Models\Perkara;

class ForwardChainingService
{
    /**
     * Normalisasi jenis perkara ke klasifikasi yang dipakai FC dan SAW.
     */
    public function normalizeJenisPerkara(?string $jenisPerkara): string
    {
        $jenisPerkara = strtolower(trim((string) $jenisPerkara));

        return match ($jenisPerkara) {
            'perceraian', 'cerai talak', 'cerai gugat' => 'perceraian',
            'hak asuh anak' => 'hak asuh anak',
            default => $jenisPerkara,
        };
    }

    /**
     * Menentukan tingkat urgensi perkara berdasarkan aturan forward chaining.
     */
    public function determineUrgency(Perkara $perkara): string
    {
        $lamaPerkara = (int) $perkara->lama_perkara;
        $jumlahPihak = (int) $perkara->jumlah_pihak;
        $jenisPerkara = $this->normalizeJenisPerkara($perkara->jenis_perkara);

        $isPerceraian = $jenisPerkara === 'perceraian';
        $isHakAsuhAnak = $jenisPerkara === 'hak asuh anak';

        if ($lamaPerkara >= 365) {
            return 'tinggi';
        }

        if ($jumlahPihak >= 6) {
            return 'tinggi';
        }

        if (($isPerceraian || $isHakAsuhAnak) && $lamaPerkara >= 180) {
            return 'tinggi';
        }

        if ($isPerceraian) {
            return 'sedang';
        }

        if ($lamaPerkara >= 180) {
            return 'sedang';
        }

        if ($jumlahPihak >= 4) {
            return 'sedang';
        }

        return 'rendah';
    }
}
