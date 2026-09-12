<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PerkaraRequest;
use App\Models\Perkara;
use App\Services\PerkaraService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class PerkaraController extends Controller
{
    public function __construct(
        private readonly PerkaraService $perkaraService
    ) {}

    /**
     * GET /admin/perkara
     */
    public function index(): View
    {
        $perkara = $this->perkaraService->index(request()->all());
        return view('admin.perkara.index', compact('perkara'));
    }

    /**
     * GET /admin/perkara/create
     */
    public function create(): View
    {
        return view('admin.perkara.create');
    }

    /**
     * POST /admin/perkara
     */
    public function store(PerkaraRequest $request): RedirectResponse
    {
        $this->perkaraService->store($request->validated());
        return redirect()->route('admin.perkara.index')
            ->with('success', 'Perkara berhasil dibuat.');
    }

    /**
     * GET /admin/perkara/{id}
     */
    public function show(int $id): View
    {
        $perkara = $this->perkaraService->find($id);
        return view('admin.perkara.show', compact('perkara'));
    }

    /**
     * GET /admin/perkara/{id}/edit
     */
    public function edit(int $id): View
    {
        $perkara = $this->perkaraService->find($id);
        return view('admin.perkara.edit', compact('perkara'));
    }

    /**
     * PUT|PATCH /admin/perkara/{id}
     */
    public function update(PerkaraRequest $request, int $id): RedirectResponse
    {
        $perkara = $this->perkaraService->find($id);
        $this->perkaraService->update($perkara, $request->validated());
        return redirect()->route('admin.perkara.index')
            ->with('warning', 'Perkara berhasil diperbarui. Jalankan ulang perhitungan SAW sebelum menjadwalkan perkara ini.');
    }

    /**
     * DELETE /admin/perkara/{id}
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $perkara = $this->perkaraService->find($id);
            $this->perkaraService->destroy($perkara);
            return redirect()->route('admin.perkara.index')
                ->with('success', 'Perkara berhasil dihapus.');
        } catch (RuntimeException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}
