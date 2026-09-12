<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_sidang', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_hakim')
                  ->constrained('hakim', 'id_hakim')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->foreignId('id_perkara')
                  ->constrained('perkara', 'id_perkara')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->foreignId('id_hasil')
                  ->constrained('hasil_perhitungan', 'id_hasil')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->date('tanggal_sidang');
            $table->time('jam_sidang');
            $table->string('ruang_sidang');
            $table->enum('status_sidang', ['terjadwal', 'berlangsung', 'selesai', 'ditunda'])
                  ->default('terjadwal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_sidang');
    }
};
