<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perkara', function (Blueprint $table) {
            $table->id('id_perkara');
            $table->string('nomor_perkara')->unique();
            $table->string('jenis_perkara');
            $table->integer('lama_perkara')->comment('Lama perkara dalam hari');
            $table->integer('jumlah_pihak');
            $table->enum('tingkat_urgensi', ['rendah', 'sedang', 'tinggi'])
                  ->default('rendah')
                  ->comment('Hasil Forward Chaining');
            $table->enum('status_perkara', ['baru', 'diproses', 'terjadwal', 'selesai'])
                  ->default('baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perkara');
    }
};
