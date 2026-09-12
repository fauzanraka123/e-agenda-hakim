<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HakimRequest;
use App\Services\HakimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class HakimController extends Controller
{
    public function __construct(
        private readonly HakimService $hakimService
    ) {}

    /**
     * GET /admin/hakim
     */
    public function index(): View
    {
        $hakim = $this->hakimService->index(request()->all());

        return view('admin.hakim.index', compact('hakim'));
    }

    /**
     * GET /admin/hakim/create
     */
    public function create(): View
    {
        $calonHakim = $this->hakimService->getCalonHakim();

        return view('admin.hakim.create', compact('calonHakim'));
    }

    /**
     * POST /admin/hakim
     */
    public function store(HakimRequest $request): RedirectResponse
    {
        $this->hakimService->store($request->validated());

        return redirect()
            ->route('admin.hakim.index')
            ->with('success', 'Data hakim berhasil ditambahkan.');
    }

    /**
     * GET /admin/hakim/{id}
     */
    public function show(int $id): View
    {
        $hakim = $this->hakimService->find($id);

        return view('admin.hakim.show', compact('hakim'));
    }

    /**
     * GET /admin/hakim/{id}/edit
     */
    public function edit(int $id): View
    {
        $hakim = $this->hakimService->find($id);

        return view('admin.hakim.edit', compact('hakim'));
    }

    /**
     * PUT|PATCH /admin/hakim/{id}
     */
    public function update(HakimRequest $request, int $id): RedirectResponse
    {
        $hakim = $this->hakimService->find($id);

        $this->hakimService->update($hakim, $request->validated());

        return redirect()
            ->route('admin.hakim.index')
            ->with('success', 'Data hakim berhasil diperbarui.');
    }

    /**
     * DELETE /admin/hakim/{id}
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $hakim = $this->hakimService->find($id);
            $this->hakimService->destroy($hakim);

            return redirect()
                ->route('admin.hakim.index')
                ->with('success', 'Data hakim berhasil dihapus.');

        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.hakim.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * PATCH /admin/hakim/{id}/status
     */
    public function changeStatus(int $id): RedirectResponse
    {
        $hakim = $this->hakimService->find($id);

        $this->hakimService->changeStatus($hakim);

        return redirect()
            ->route('admin.hakim.index')
            ->with('success', 'Status hakim berhasil diubah.');
    }
}
