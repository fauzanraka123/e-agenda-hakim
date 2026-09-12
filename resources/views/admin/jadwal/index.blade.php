@extends('layouts.admin')

@section('title', 'Data Jadwal Sidang')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Jadwal Sidang</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Data Jadwal Sidang</h2>
            <p class="text-muted small mb-0">Kelola seluruh jadwal sidang administratif</p>
        </div>
        <div>
            <a href="{{ route('admin.jadwal.create') }}"
               class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3 fw-semibold text-decoration-none">
                <i class="bi bi-plus-lg"></i>
                Tambah Jadwal
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.jadwal.index') }}" class="row g-3 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari hakim, nomor perkara, ruang..."
                               class="form-control bg-light border-start-0 ps-0 rounded-end-3 py-2.5">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control bg-light py-2.5 rounded-3">
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <select name="status_sidang" class="form-select bg-light py-2.5 rounded-3">
                        <option value="">Semua Status</option>
                        <option value="terjadwal" {{ request('status_sidang') === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="berlangsung" {{ request('status_sidang') === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="selesai" {{ request('status_sidang') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditunda" {{ request('status_sidang') === 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <input type="text" name="ruang_sidang" value="{{ request('ruang_sidang') }}" placeholder="Ruang sidang" class="form-control bg-light py-2.5 rounded-3">
                </div>
                <div class="col-12 col-sm-6 col-md-1 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-funnel"></i>
                    </button>
                    @if(request('search') || request('tanggal') || request('status_sidang') || request('ruang_sidang'))
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-danger px-3 py-2.5 rounded-3 d-flex align-items-center justify-content-center">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        @if($jadwal->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem; width: 60px;">No</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Tanggal</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Waktu</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Hakim</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Nomor Perkara</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Ruang</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Status</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center" style="font-size: 0.75rem; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwal as $index => $item)
                            <tr>
                                <td class="px-4 py-3 text-secondary fw-semibold">{{ $jadwal->firstItem() + $index }}</td>
                                <td class="px-4 py-3">{{ $item->tanggal_sidang?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $item->jam_sidang ?? '-' }} - {{ $item->jam_selesai ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $item->hakim->nama_hakim ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $item->perkara->nomor_perkara ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $item->ruang_sidang ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $statusClass = match($item->status_sidang) {
                                            'terjadwal' => 'bg-primary',
                                            'berlangsung' => 'bg-warning text-dark',
                                            'selesai' => 'bg-success',
                                            'ditunda' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} rounded-pill px-3 py-2">
                                        {{ ucfirst($item->status_sidang ?? '-') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle px-3 rounded-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Aksi
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow py-2">
                                            <li>
                                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.jadwal.show', $item->id_jadwal) }}">
                                                    <i class="bi bi-eye text-primary"></i> Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.jadwal.edit', $item->id_jadwal) }}">
                                                    <i class="bi bi-pencil text-warning"></i> Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider bg-light"></li>
                                            <li>
                                                <button type="button" class="dropdown-item text-danger py-2 d-flex align-items-center gap-2"
                                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                        data-id="{{ $item->id_jadwal }}" data-nomor="{{ $item->perkara->nomor_perkara ?? '-' }}">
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

            <div class="card-footer bg-white border-top-0 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 px-4 py-3">
                <p class="text-secondary small mb-0">
                    Menampilkan <strong>{{ $jadwal->firstItem() }}</strong> sampai <strong>{{ $jadwal->lastItem() }}</strong> dari <strong>{{ $jadwal->total() }}</strong> data
                </p>
                <div>
                    {{ $jadwal->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="text-center py-5 px-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-calendar-event" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="h5 fw-bold text-dark mb-2">Belum ada jadwal sidang.</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 400px;">Tambahkan jadwal sidang baru untuk memulai pencatatan agenda hakim.</p>
                <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary px-4 py-2.5 rounded-3 fw-semibold">
                    <i class="bi bi-plus-lg"></i> Tambah Jadwal Pertama
                </a>
            </div>
        @endif
    </div>
</div>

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
                <h6 class="fw-bold text-dark mb-2">Apakah Anda yakin ingin menghapus jadwal sidang ini?</h6>
                <p class="text-muted small mb-0 px-3">Perkara <strong id="deleteNomorPerkara" class="text-dark"></strong> akan dihapus dari daftar jadwal.</p>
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
        .breadcrumb-item + .breadcrumb-item::before { content: var(--bs-breadcrumb-divider, "/"); }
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
                    const nomor = button.getAttribute('data-nomor');
                    const form = deleteModal.querySelector('#deleteForm');
                    const span = deleteModal.querySelector('#deleteNomorPerkara');
                    form.action = `{{ route('admin.jadwal.index') }}/${id}`;
                    span.textContent = nomor;
                });
            }
        });
    </script>
@endpush
