<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_perhitungan', function (Blueprint $table) {
            // 1. Drop FK ke kriteria terlebih dahulu
            $table->dropForeign(['id_kriteria']);

            // 2. Drop kolom yang tidak diperlukan
            $table->dropColumn(['id_kriteria', 'nilai_saw']);

            // 3. Tambah kolom ranking
            $table->integer('ranking')->default(0)->after('nilai_prioritas')
                  ->comment('Peringkat perkara berdasarkan nilai SAW (1 = tertinggi)');
        });

        // 4. Tambah unique constraint: satu perkara hanya boleh punya satu hasil
        Schema::table('hasil_perhitungan', function (Blueprint $table) {
            $table->unique('id_perkara', 'hasil_perhitungan_id_perkara_unique');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_perhitungan', function (Blueprint $table) {
            // Hapus unique constraint
            $table->dropUnique('hasil_perhitungan_id_perkara_unique');

            // Hapus kolom ranking
            $table->dropColumn('ranking');

            // Kembalikan kolom yang dihapus
            $table->foreignId('id_kriteria')
                  ->after('id_perkara')
                  ->constrained('kriteria', 'id_kriteria')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            $table->double('nilai_saw')->default(0)->after('nilai_fc')
                  ->comment('Nilai normalisasi SAW');
        });
    }
};
