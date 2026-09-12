@extends('layouts.admin')

@section('title', 'Detail Perkara')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.perkara.index') }}" class="text-decoration-none">Data Perkara</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Perkara</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mx-auto" style="max-width: 820px;">
        <div class="mb-4">
            <h2 class="h4 fw-bold text-dark mb-1">Detail Perkara</h2>
            <p class="text-muted small mb-0">Informasi lengkap perkara</p>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 sm:p-5">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="mb-2 text-muted small">Nomor Perkara</div>
                        <div class="fw-semibold text-dark font-mono" style="font-family: monospace;">{{ $perkara->nomor_perkara }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-2 text-muted small">Jenis Perkara</div>
                        <div class="fw-semibold text-dark">{{ $perkara->jenis_perkara }}</div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="mb-2 text-muted small">Lama Perkara</div>
                        <div class="fw-semibold text-dark">{{ $perkara->lama_perkara }} hari</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="mb-2 text-muted small">Jumlah Pihak</div>
                        <div class="fw-semibold text-dark">{{ $perkara->jumlah_pihak }}</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="mb-2 text-muted small">Tingkat Urgensi</div>
                        <div>
                            @if($perkara->tingkat_urgensi === 'tinggi')
                                <span class="badge bg-danger">Tinggi</span>
                            @elseif($perkara->tingkat_urgensi === 'sedang')
                                <span class="badge bg-warning text-dark">Sedang</span>
                            @elseif($perkara->tingkat_urgensi === 'rendah')
                                <span class="badge bg-success">Rendah</span>
                            @else
                                <span class="badge bg-light text-dark">-</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-2 text-muted small">Status Perkara</div>
                        <div>
                            @if($perkara->status_perkara === 'terjadwal')
                                <span class="badge bg-primary">Terjadwal</span>
                            @elseif($perkara->status_perkara === 'diproses')
                                <span class="badge bg-secondary">Diproses</span>
                            @elseif($perkara->status_perkara === 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-light text-dark">Baru</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-2 text-muted small">Tanggal Dibuat</div>
                        <div class="fw-semibold text-dark">{{ $perkara->created_at?->format('d/m/Y H:i') ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-2 text-muted small">Terakhir Diubah</div>
                        <div class="fw-semibold text-dark">{{ $perkara->updated_at?->format('d/m/Y H:i') ?? '-' }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.perkara.index') }}" class="btn btn-light px-4 py-2 rounded-3 fw-semibold"><i class="bi bi-arrow-left"></i> Kembali</a>
                    <a href="{{ route('admin.perkara.edit', $perkara->id_perkara) }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold"><i class="bi bi-pencil"></i> Edit</a>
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
