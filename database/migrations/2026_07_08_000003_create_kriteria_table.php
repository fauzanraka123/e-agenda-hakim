<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id('id_kriteria');
            $table->string('nama_kriteria');
            $table->double('bobot')->comment('Bobot kriteria SAW (0-1, total = 1)');
            $table->enum('jenis', ['benefit', 'cost'])
                  ->comment('benefit = semakin besar semakin baik, cost = semakin kecil semakin baik');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};
