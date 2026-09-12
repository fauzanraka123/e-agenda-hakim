@extends('layouts.admin')

@section('title', 'Data Hakim')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Hakim</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Kelola Data Hakim</h2>
            <p class="text-muted small mb-0">Daftar seluruh hakim yang terdaftar di sistem</p>
        </div>
        <div>
            <a href="{{ route('admin.hakim.create') }}"
               id="btn-tambah-hakim"
               class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3 fw-semibold text-decoration-none">
                <i class="bi bi-plus-lg"></i>
                Tambah Hakim
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.hakim.index') }}" class="row g-3 align-items-center">
                {{-- Search --}}
                <div class="col-12 col-md-6 col-lg-7">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="search"
                               id="input-search-hakim"
                               value="{{ request('search') }}"
                               placeholder="Cari nama hakim, NIP, atau email..."
                               class="form-control bg-light border-start-0 ps-0 rounded-end-3 py-2.5">
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                    <select name="status"
                            id="filter-status-hakim"
                            class="form-select bg-light py-2.5 rounded-3">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                {{-- Submit / Reset --}}
                <div class="col-12 col-sm-6 col-md-3 col-lg-2 d-flex gap-2">
                    <button type="submit"
                            id="btn-filter-hakim"
                            class="btn btn-primary w-100 py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-funnel"></i>
                        Filter
                    </button>
                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.hakim.index') }}"
                           class="btn btn-outline-danger px-3 py-2.5 rounded-3 d-flex align-items-center justify-content-center">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Main Table Card --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        @if($hakim->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-hakim">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 80px;">No</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Nama Hakim</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">NIP</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Email</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 150px;">Status</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center" style="font-size: 0.75rem; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hakim as $index => $item)
                            <tr id="row-hakim-{{ $item->id_hakim }}">
                                <td class="px-4 py-3 text-secondary fw-semibold">
                                    {{ $hakim->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-circle bg-primary bg-opacity-10 text-primary fw-bold text-center">
                                            {{ strtoupper(substr($item->nama_hakim, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold text-dark">{{ $item->nama_hakim }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-mono text-secondary" style="font-family: monospace;">
                                    {{ $item->nip }}
                                </td>
                                <td class="px-4 py-3 text-secondary">
                                    {{ $item->user->email ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->status === 'aktif')
                                        <span class="badge badge-aktif rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1.5 font-semibold">
                                            <span class="bg-success rounded-circle" style="width: 6px; height: 6px;"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-nonaktif rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1.5 font-semibold">
                                            <span class="bg-danger rounded-circle" style="width: 6px; height: 6px;"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle px-3 rounded-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Aksi
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow py-2">
                                            <li>
                                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.hakim.show', $item->id_hakim) }}">
                                                    <i class="bi bi-eye text-primary"></i> Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.hakim.edit', $item->id_hakim) }}">
                                                    <i class="bi bi-pencil text-warning"></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <form method="POST" action="{{ route('admin.hakim.changeStatus', $item->id_hakim) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item py-2 d-flex align-items-center gap-2">
                                                        <i class="bi bi-arrow-repeat text-info"></i> Ubah Status
                                                    </button>
                                                </form>
                                            </li>
                                            <li><hr class="dropdown-divider bg-light"></li>
                                            <li>
                                                <button type="button" class="dropdown-item text-danger py-2 d-flex align-items-center gap-2"
                                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                        data-id="{{ $item->id_hakim }}" data-nama="{{ $item->nama_hakim }}">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination & Summary --}}
            <div class="card-footer bg-white border-top-0 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 px-4 py-3">
                <p class="text-secondary small mb-0">
                    Menampilkan <strong>{{ $hakim->firstItem() }}</strong> sampai <strong>{{ $hakim->lastItem() }}</strong> dari <strong>{{ $hakim->total() }}</strong> data
                </p>
                <div>
                    {{ $hakim->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-5 px-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-people text-primary" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="h5 fw-bold text-dark mb-2">Belum ada data hakim.</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 400px;">
                    Mulai tambahkan data hakim untuk mengelola jadwal sidang.
                </p>
                <a href="{{ route('admin.hakim.create') }}" class="btn btn-primary px-4 py-2.5 rounded-3 fw-semibold">
                    <i class="bi bi-plus-lg"></i> Tambah Hakim Pertama
                </a>
            </div>
        @endif
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.75rem;"></i>
                </div>
                <h6 class="fw-bold text-dark mb-2">Apakah Anda yakin ingin menghapus data hakim ini?</h6>
                <p class="text-muted small mb-0 px-3">
                    Apakah Anda yakin ingin menghapus data hakim <strong id="deleteHakimNama" class="text-dark"></strong>?
                </p>
            </div>
            <div class="modal-footer border-top-0 pt-0 justify-content-center gap-2 pb-4">
                <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" action="" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4 py-2 rounded-3 fw-semibold">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .breadcrumb-item + .breadcrumb-item::before {
            content: var(--bs-breadcrumb-divider, "/");
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .badge-aktif {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        .badge-nonaktif {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteModal = document.getElementById('deleteModal');
            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const id = button.getAttribute('data-id');
                    const nama = button.getAttribute('data-nama');
                    
                    const form = deleteModal.querySelector('#deleteForm');
                    form.action = `{{ route('admin.hakim.index') }}/${id}`;
                    
                    const nameSpan = deleteModal.querySelector('#deleteHakimNama');
                    nameSpan.textContent = nama;
                });
            }
        });
    </script>
@endpush
