<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalSidang;
use App\Models\Perkara;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'total_perkara'    => Perkara::count(),
            'total_hakim'      => User::role('hakim')->count(),
            'total_jadwal'     => JadwalSidang::count(),
            'prioritas_tinggi' => Perkara::where('tingkat_urgensi', 'tinggi')->count(),
            'sidang_hari_ini'  => JadwalSidang::whereDate('tanggal_sidang', $today)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
