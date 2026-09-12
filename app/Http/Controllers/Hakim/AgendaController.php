<?php

namespace App\Http\Controllers\Hakim;

use App\Http\Controllers\Controller;
use App\Services\HakimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function __construct(
        private readonly HakimService $hakimService
    ) {}

    /**
     * Tampilkan daftar agenda sidang untuk hakim yang login.
     *
     * Query parameters yang didukung:
     *   - periode: 'hari_ini', 'mendatang', 'selesai' (default: 'hari_ini')
     *   - tanggal: filter tanggal spesifik (format: Y-m-d)
     *   - status: filter berdasarkan status_sidang
     *
     * GET /hakim/agenda
     */
    public function index(Request $request): View|RedirectResponse
    {
        $hakimId = auth()->user()->hakim?->id_hakim;

        // Jika user tidak memiliki record hakim (edge case), redirect
        if (!$hakimId) {
            return redirect()
                ->route('login')
                ->with('error', 'Profil hakim tidak ditemukan.');
        }

        // Query parameter filter
        $periode = $request->query('periode', 'hari_ini'); // Default: hari_ini
        $tanggal = $request->query('tanggal');
        $status  = $request->query('status');

        // Validasi periode
        if (!in_array($periode, ['hari_ini', 'mendatang', 'selesai'], true)) {
            $periode = 'hari_ini';
        }

        // Build filters untuk service
        $filters = ['periode' => $periode];
        if ($tanggal) {
            $filters['tanggal'] = $tanggal;
        }
        if ($status && in_array($status, ['terjadwal', 'berlangsung', 'selesai', 'ditunda'], true)) {
            // Jika status diset, override periode dan gunakan status filter
            $filters = ['status_sidang' => $status];
            if ($tanggal) {
                $filters['tanggal'] = $tanggal;
            }
        }

        // Ambil agenda dari service
        $agenda = $this->hakimService->getAgendaSidang($hakimId, $filters);

        // Hitung statistik untuk tabs
        $stats = $this->hakimService->getStatistikSidang($hakimId);

        return view('hakim.agenda.index', compact(
            'agenda',
            'stats',
            'periode',
            'tanggal',
            'status'
        ));
    }

    /**
     * Tampilkan detail satu agenda sidang milik hakim yang login.
     *
     * GET /hakim/agenda/{id}
     */
    public function show(int $id): View|RedirectResponse
    {
        $hakimId = auth()->user()->hakim?->id_hakim;

        if (!$hakimId) {
            return redirect()
                ->route('login')
                ->with('error', 'Profil hakim tidak ditemukan.');
        }

        // Cari jadwal milik hakim ini saja
        $jadwal = \App\Models\JadwalSidang::where('id_jadwal', $id)
            ->where('id_hakim', $hakimId)
            ->with(['perkara', 'hakim', 'hasilPerhitungan'])
            ->firstOrFail();

        return view('hakim.agenda.show', compact('jadwal'));
    }

    /**
     * Update status pelaksanaan sidang oleh hakim.
     * Hakim hanya boleh mengubah status agenda miliknya sendiri.
     *
     * PATCH /hakim/agenda/{id}/status
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $hakimId = auth()->user()->hakim?->id_hakim;

        if (!$hakimId) {
            return redirect()
                ->route('login')
                ->with('error', 'Profil hakim tidak ditemukan.');
        }

        $request->validate([
            'status_sidang' => ['required', \Illuminate\Validation\Rule::in([
                'terjadwal', 'berlangsung', 'selesai', 'ditunda',
            ])],
        ], [
            'status_sidang.required' => 'Status sidang wajib dipilih.',
            'status_sidang.in'       => 'Status sidang tidak valid.',
        ]);

        try {
            $this->hakimService->updateStatusSidang(
                $hakimId,
                $id,
                $request->input('status_sidang')
            );

            return redirect()
                ->route('hakim.agenda.show', $id)
                ->with('success', 'Status sidang berhasil diperbarui.');
        } catch (\RuntimeException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
