<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalRequest;
use App\Services\JadwalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class JadwalController extends Controller
{
    public function __construct(
        private readonly JadwalService $jadwalService
    ) {}

    /**
     * GET /admin/jadwal
     */
    public function index(): View
    {
        $jadwal = $this->jadwalService->index(request()->all());
        return view('admin.jadwal.index', compact('jadwal'));
    }

    /**
     * GET /admin/jadwal/create
     */
    public function create(): View
    {
        $perkaraPrioritas = $this->jadwalService->getPerkaraPrioritas();
        $hakimTersedia    = $this->jadwalService->getHakimTersedia();

        return view('admin.jadwal.create', compact('perkaraPrioritas', 'hakimTersedia'));
    }

    /**
     * POST /admin/jadwal
     */
    public function store(JadwalRequest $request): RedirectResponse
    {
        $this->jadwalService->store($request->validated());
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal sidang berhasil dibuat.');
    }

    /**
     * GET /admin/jadwal/{id}
     */
    public function show(int $id): View
    {
        $jadwal = $this->jadwalService->find($id);
        return view('admin.jadwal.show', compact('jadwal'));
    }

    /**
     * GET /admin/jadwal/{id}/edit
     */
    public function edit(int $id): View
    {
        $jadwal           = $this->jadwalService->find($id);
        $perkaraPrioritas = $this->jadwalService->getPerkaraPrioritas();
        $hakimTersedia    = $this->jadwalService->getHakimTersedia();

        return view('admin.jadwal.edit', compact('jadwal', 'perkaraPrioritas', 'hakimTersedia'));
    }

    /**
     * PUT|PATCH /admin/jadwal/{id}
     */
    public function update(JadwalRequest $request, int $id): RedirectResponse
    {
        $jadwal = $this->jadwalService->find($id);
        $this->jadwalService->update($jadwal, $request->validated());
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal sidang berhasil diperbarui.');
    }

    /**
     * DELETE /admin/jadwal/{id}
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $jadwal = $this->jadwalService->find($id);
            $this->jadwalService->destroy($jadwal);
            return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal sidang berhasil dihapus.');
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
