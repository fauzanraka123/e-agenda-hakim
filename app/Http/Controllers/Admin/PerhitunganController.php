<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilPerhitungan;
use App\Models\Perkara;
use App\Services\SAWService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerhitunganController extends Controller
{
    public function __construct(
        private readonly SAWService $sawService
    ) {}

    /**
     * Tampilkan halaman ranking hasil perhitungan SAW.
     * GET /admin/perhitungan
     */
    public function index(): View
    {
        // Ambil semua hasil perhitungan, eager load relasi perkara
        $hasilRanking = HasilPerhitungan::with(['perkara'])
            ->orderBy('ranking', 'asc')
            ->get();

        // Statistik ringkas untuk info panel
        $totalPerkara    = Perkara::count();
        $sudahDihitung   = HasilPerhitungan::count();
        $belumDihitung   = $totalPerkara - $sudahDihitung;

        return view('admin.perhitungan.index', compact(
            'hasilRanking',
            'totalPerkara',
            'sudahDihitung',
            'belumDihitung'
        ));
    }

    /**
     * Jalankan proses perhitungan SAW untuk seluruh perkara.
     * POST /admin/perhitungan/proses
     *
     * Alur:
     *   1. Ambil semua perkara
     *   2. Pastikan tingkat_urgensi tersedia (FC sudah jalan saat store/update perkara)
     *   3. Panggil SAWService::calculate()
     *   4. Hasil otomatis tersimpan via updateOrCreate di dalam SAWService
     *   5. Redirect ke index dengan flash message
     */
    public function proses(): RedirectResponse
    {
        try {
            $perkara = Perkara::all();

            if ($perkara->isEmpty()) {
                return redirect()
                    ->route('admin.perhitungan.index')
                    ->with('warning', 'Belum ada data perkara. Tambahkan perkara terlebih dahulu.');
            }

            $this->sawService->calculate($perkara);

            return redirect()
                ->route('admin.perhitungan.index')
                ->with('success', 'Perhitungan SAW berhasil dijalankan. Ranking telah diperbarui.');

        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.perhitungan.index')
                ->with('error', 'Proses perhitungan gagal: ' . $e->getMessage());
        }
    }
}
