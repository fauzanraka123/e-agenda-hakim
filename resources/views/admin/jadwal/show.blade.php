@extends('layouts.admin')

@section('title', 'Detail Jadwal Sidang')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}" class="text-decoration-none">Data Jadwal Sidang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Jadwal</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mx-auto" style="max-width: 900px;">
        <div class="mb-4">
            <h2 class="h4 fw-bold text-dark mb-1">Detail Jadwal Sidang</h2>
            <p class="text-muted small mb-0">Informasi lengkap agenda sidang</p>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4 sm:p-5">
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Hakim</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->hakim->nama_hakim ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Nomor Perkara</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->perkara->nomor_perkara ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Jenis Perkara</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->perkara->jenis_perkara ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Ruang Sidang</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->ruang_sidang ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Tanggal</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->tanggal_sidang?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Waktu Sidang</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->jam_sidang ?? '-' }} - {{ $jadwal->jam_selesai ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Status Sidang</div>
                        <div>
                            @php
                                $statusClass = match($jadwal->status_sidang) {
                                    'terjadwal' => 'bg-primary',
                                    'berlangsung' => 'bg-warning text-dark',
                                    'selesai' => 'bg-success',
                                    'ditunda' => 'bg-danger',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} rounded-pill px-3 py-2">{{ ucfirst($jadwal->status_sidang ?? '-') }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Tanggal Dibuat</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->created_at?->setTimezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted small mb-2">Tanggal Diubah</div>
                        <div class="fw-semibold text-dark">{{ $jadwal->updated_at?->setTimezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') ?? '-' }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-light px-4 py-2 rounded-3 fw-semibold"><i class="bi bi-arrow-left"></i> Kembali</a>
                    <a href="{{ route('admin.jadwal.edit', $jadwal->id_jadwal) }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold"><i class="bi bi-pencil"></i> Edit</a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 sm:p-5">
                <h5 class="fw-bold text-dark mb-3">Hasil Perhitungan Prioritas</h5>
                <div class="alert alert-secondary border-0 rounded-3 mb-0 d-flex align-items-center justify-content-between" role="status">
                    <div>
                        <div class="fw-semibold text-dark">Belum dilakukan</div>
                        <div class="small text-muted">Placeholder untuk sprint berikutnya.</div>
                    </div>
                    <span class="badge bg-secondary rounded-pill px-3 py-2">Belum dilakukan</span>
                </div>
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
@endpush
