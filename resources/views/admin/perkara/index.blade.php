@extends('layouts.admin')

@section('title', 'Data Perkara')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Perkara</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Data Perkara</h2>
            <p class="text-muted small mb-0">Kelola daftar perkara dan statusnya</p>
        </div>
        <div>
            <a href="{{ route('admin.perkara.create') }}"
               id="btn-tambah-perkara"
               class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3 fw-semibold text-decoration-none">
                <i class="bi bi-plus-lg"></i>
                Tambah Perkara
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.perkara.index') }}" class="row g-3 align-items-center">
                {{-- Search --}}
                <div class="col-12 col-md-6 col-lg-7">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="search"
                               id="input-search-perkara"
                               value="{{ request('search') }}"
                               placeholder="Cari nomor atau jenis perkara..."
                               class="form-control bg-light border-start-0 ps-0 rounded-end-3 py-2.5">
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <select name="status_perkara"
                            id="filter-status-perkara"
                            class="form-select bg-light py-2.5 rounded-3">
                        <option value="">Semua</option>
                        <option value="baru" {{ request('status_perkara') === 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="diproses" {{ request('status_perkara') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="terjadwal" {{ request('status_perkara') === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="selesai" {{ request('status_perkara') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                {{-- Tingkat Urgensi --}}
                <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                    <select name="tingkat_urgensi" id="filter-tingkat-urgensi" class="form-select bg-light py-2.5 rounded-3">
                        <option value="">Semua Tingkat Urgensi</option>
                        <option value="tinggi" {{ request('tingkat_urgensi') === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                        <option value="sedang" {{ request('tingkat_urgensi') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="rendah" {{ request('tingkat_urgensi') === 'rendah' ? 'selected' : '' }}>Rendah</option>
                    </select>
                </div>

                {{-- Submit / Reset --}}
                <div class="col-12 col-sm-6 col-md-3 col-lg-2 d-flex gap-2">
                    <button type="submit"
                            id="btn-filter-perkara"
                            class="btn btn-primary w-100 py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-funnel"></i>
                        Filter
                    </button>
                    @if(request('search') || request('status_perkara') || request('tingkat_urgensi'))
                        <a href="{{ route('admin.perkara.index') }}"
                           class="btn btn-outline-danger px-3 py-2.5 rounded-3 d-flex align-items-center justify-content-center">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Main Table Card --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden perkara-table-card">
        @if($perkara->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-perkara">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 60px;">No</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Nomor Perkara</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Jenis Perkara</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 120px">Lama (hari)</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 120px">Jumlah Pihak</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 120px">Urgensi</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 120px">Status</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center" style="font-size: 0.75rem; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perkara as $index => $item)
                            <tr id="row-perkara-{{ $item->id_perkara }}">
                                <td class="px-4 py-3 text-secondary fw-semibold">{{ $perkara->firstItem() + $index }}</td>
                                <td class="px-4 py-3 font-mono text-secondary" style="font-family: monospace;">{{ $item->nomor_perkara }}</td>
                                <td class="px-4 py-3">{{ $item->jenis_perkara }}</td>
                                <td class="px-4 py-3">{{ $item->lama_perkara }} hari</td>
                                <td class="px-4 py-3">{{ $item->jumlah_pihak }}</td>
                                <td class="px-4 py-3">
                                    @if($item->tingkat_urgensi === 'tinggi')
                                        <span class="badge bg-danger">Tinggi</span>
                                    @elseif($item->tingkat_urgensi === 'sedang')
                                        <span class="badge bg-warning text-dark">Sedang</span>
                                    @else
                                        <span class="badge bg-success">Rendah</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->status_perkara === 'terjadwal')
                                        <span class="badge bg-primary">Terjadwal</span>
                                    @elseif($item->status_perkara === 'diproses')
                                        <span class="badge bg-secondary">Diproses</span>
                                    @elseif($item->status_perkara === 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-light text-dark">Baru</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="dropdown dropup">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle px-3 rounded-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Aksi
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow py-2">
                                            <li>
                                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.perkara.show', $item->id_perkara) }}">
                                                    <i class="bi bi-eye text-primary"></i> Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.perkara.edit', $item->id_perkara) }}">
                                                    <i class="bi bi-pencil text-warning"></i> Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider bg-light"></li>
                                            <li>
                                                <button type="button" class="dropdown-item text-danger py-2 d-flex align-items-center gap-2"
                                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                        data-id="{{ $item->id_perkara }}" data-nomor="{{ $item->nomor_perkara }}">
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
                    Menampilkan <strong>{{ $perkara->firstItem() }}</strong> sampai <strong>{{ $perkara->lastItem() }}</strong> dari <strong>{{ $perkara->total() }}</strong> data
                </p>
                <div>
                    {{ $perkara->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-5 px-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-file-earmark-text" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="h5 fw-bold text-dark mb-2">Belum ada data perkara.</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 400px;">Tambahkan perkara baru untuk memulai proses perhitungan prioritas.</p>
                <a href="{{ route('admin.perkara.create') }}" class="btn btn-primary px-4 py-2.5 rounded-3 fw-semibold">
                    <i class="bi bi-plus-lg"></i> Tambah Perkara Pertama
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
                <h6 class="fw-bold text-dark mb-2" id="deleteModalMessage">Apakah Anda yakin ingin menghapus data perkara ini?</h6>
                <p class="text-muted small mb-0 px-3" id="deleteModalDescription">Apakah Anda yakin ingin menghapus perkara <strong id="deletePerkaraNomor" class="text-dark"></strong>?</p>
            </div>
            <div class="modal-footer border-top-0 pt-0 justify-content-center gap-2 pb-4">
                <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold" id="deleteModalCancel" data-bs-dismiss="modal">Batal</button>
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

        @media (min-width: 992px) {
            .perkara-table-card,
            .perkara-table-card .table-responsive {
                overflow: visible;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteModal = document.getElementById('deleteModal');
            if (deleteModal) {
                @if(session('error'))
                    deleteModal.querySelector('#deleteModalLabel').textContent = 'Penghapusan Gagal';
                    deleteModal.querySelector('#deleteModalMessage').textContent = @json(session('error'));
                    deleteModal.querySelector('#deleteModalDescription').classList.add('d-none');
                    deleteModal.querySelector('#deleteForm').classList.add('d-none');
                    deleteModal.querySelector('#deleteModalCancel').textContent = 'Tutup';
                    bootstrap.Modal.getOrCreateInstance(deleteModal).show();
                @endif

                deleteModal.addEventListener('show.bs.modal', function (event) {
                    if (!event.relatedTarget) {
                        return;
                    }
                    const button = event.relatedTarget;
                    const id = button.getAttribute('data-id');
                    const nomor = button.getAttribute('data-nomor');
                    const form = deleteModal.querySelector('#deleteForm');
                    form.action = `{{ route('admin.perkara.index') }}/${id}`;
                    const nameSpan = deleteModal.querySelector('#deletePerkaraNomor');
                    nameSpan.textContent = nomor;
                });
            }
        });
    </script>
@endpush
