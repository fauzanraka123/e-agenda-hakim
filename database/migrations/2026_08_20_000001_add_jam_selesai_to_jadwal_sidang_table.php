<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_sidang', function (Blueprint $table) {
            $table->time('jam_selesai')->nullable()->after('jam_sidang');
        });

        DB::table('jadwal_sidang')
            ->select(['id_jadwal', 'jam_sidang'])
            ->whereNull('jam_selesai')
            ->orderBy('id_jadwal')
            ->get()
            ->each(function (object $jadwal): void {
                $jamSelesai = Carbon::createFromFormat('H:i:s', (string) $jadwal->jam_sidang)
                    ->addHour()
                    ->format('H:i:s');

                DB::table('jadwal_sidang')
                    ->where('id_jadwal', $jadwal->id_jadwal)
                    ->update(['jam_selesai' => $jamSelesai]);
            });
    }

    public function down(): void
    {
        Schema::table('jadwal_sidang', function (Blueprint $table) {
            $table->dropColumn('jam_selesai');
        });
    }
};
