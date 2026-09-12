<?php

namespace App\Http\Controllers\Hakim;

use App\Http\Controllers\Controller;
use App\Services\HakimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly HakimService $hakimService
    ) {}

    /**
     * Tampilkan dashboard hakim dengan statistik jadwal sidang.
     *
     * GET /hakim/dashboard
     */
    public function index(): View|RedirectResponse
    {
        $hakimId = auth()->user()->hakim?->id_hakim;

        // Jika user tidak memiliki record hakim (edge case), redirect
        if (!$hakimId) {
            return redirect()
                ->route('login')
                ->with('error', 'Profil hakim tidak ditemukan.');
        }

        // Ambil statistik jadwal sidang dari service
        $stats = $this->hakimService->getStatistikSidang($hakimId);

        // Ambil agenda hari ini untuk preview
        $agendaHariIni = $this->hakimService->getAgendaSidang($hakimId, [
            'periode' => 'hari_ini',
        ])->take(5); // Limit 5 untuk preview

        return view('hakim.dashboard', compact('stats', 'agendaHariIni'));
    }
}
