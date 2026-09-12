<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function __construct(
        private readonly LaporanService $laporanService
    ) {}

    /**
     * Tampilkan halaman laporan admin dengan filter dan pagination.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'tanggal_mulai',
            'tanggal_selesai',
            'status_sidang',
            'id_hakim',
            'tingkat_urgensi'
        ]);

        // Filter bernilai kosong (string kosong) dihapus agar query builder tidak terganggu
        $filters = array_filter($filters, fn($val) => $val !== null && $val !== '');

        $laporanData = $this->laporanService->getLaporanPaginated($filters, 10);
        $hakimList   = $this->laporanService->getHakimList();

        return view('admin.laporan.index', compact('laporanData', 'hakimList', 'filters'));
    }

    /**
     * Cetak dokumen PDF laporan berdasarkan filter.
     */
    public function downloadPdf(Request $request)
    {
        $filters = $request->only([
            'tanggal_mulai',
            'tanggal_selesai',
            'status_sidang',
            'id_hakim',
            'tingkat_urgensi'
        ]);

        $filters = array_filter($filters, fn($val) => $val !== null && $val !== '');

        $laporanData = $this->laporanService->getLaporanAll($filters);

        // Render PDF menggunakan view khusus cetak (admin.laporan.pdf)
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('laporanData', 'filters'))
            ->setPaper('a4', 'landscape');

        // Paksa browser mengunduh laporan sebagai file PDF.
        return $pdf->download('laporan-agenda-sidang-' . date('Ymd-His') . '.pdf');
    }
}
