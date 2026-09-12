<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_perhitungan', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('id_perkara')
                  ->constrained('perkara', 'id_perkara')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->foreignId('id_kriteria')
                  ->constrained('kriteria', 'id_kriteria')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->double('nilai_fc')->default(0)->comment('Nilai hasil Forward Chaining');
            $table->double('nilai_saw')->default(0)->comment('Nilai normalisasi SAW');
            $table->double('nilai_prioritas')->default(0)->comment('Nilai akhir SAW (bobot x nilai_saw)');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_perhitungan');
    }
};
