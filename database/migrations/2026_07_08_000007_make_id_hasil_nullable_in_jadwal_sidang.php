<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jadwal sidang dapat dibuat sebelum hasil perhitungan SAW tersedia.
     * id_hasil dibuat nullable agar jadwal tetap bisa dibuat secara manual
     * sebelum proses SAW dijalankan.
     */
    public function up(): void
    {
        Schema::table('jadwal_sidang', function (Blueprint $table) {
            // Drop FK dulu sebelum mengubah kolom
            $table->dropForeign(['id_hasil']);

            // Ubah kolom menjadi nullable
            $table->unsignedBigInteger('id_hasil')->nullable()->change();

            // Tambahkan kembali FK dengan nullable
            $table->foreign('id_hasil')
                  ->references('id_hasil')
                  ->on('hasil_perhitungan')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_sidang', function (Blueprint $table) {
            $table->dropForeign(['id_hasil']);
            $table->unsignedBigInteger('id_hasil')->nullable(false)->change();
            $table->foreign('id_hasil')
                  ->references('id_hasil')
                  ->on('hasil_perhitungan')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }
};
