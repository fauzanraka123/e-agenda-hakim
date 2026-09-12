@extends('layouts.admin')

@section('title', 'Detail Hakim')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.hakim.index') }}" class="text-decoration-none">Data Hakim</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Hakim</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mx-auto" style="max-width: 650px;">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold text-dark mb-1">Detail Data Hakim</h2>
                <p class="text-muted small mb-0">Informasi lengkap hakim yang terdaftar di sistem</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.hakim.index') }}"
                   class="btn btn-light px-3 py-2 rounded-3 fw-semibold text-decoration-none d-flex align-items-center gap-1.5">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.hakim.edit', $hakim->id_hakim) }}"
                   class="btn btn-primary px-3 py-2 rounded-3 fw-semibold text-decoration-none d-flex align-items-center gap-1.5">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>
        </div>

        {{-- Detail Card --}}
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            {{-- Profile Cover / Header --}}
            <div class="bg-primary text-white p-4 d-flex align-items-center gap-4">
                <div class="avatar-circle-lg bg-white bg-opacity-20 text-white fw-bold d-flex align-items-center justify-content-center"
                     style="width: 64px; height: 64px; border-radius: 50%; font-size: 1.5rem;">
                    {{ strtoupper(substr($hakim->nama_hakim, 0, 2)) }}
                </div>
                <div>
                    <h3 class="h5 fw-bold mb-1">{{ $hakim->nama_hakim }}</h3>
                    <p class="mb-0 text-white-50 small font-mono">NIP: {{ $hakim->nip }}</p>
                </div>
            </div>

            {{-- Fields List --}}
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    {{-- Nama --}}
                    <div class="list-group-item px-4 py-3 border-0 border-bottom d-flex flex-column flex-sm-row align-items-sm-center">
                        <div class="text-muted small fw-medium mb-1 mb-sm-0" style="width: 180px;">
                            <i class="bi bi-person me-2 text-primary"></i> Nama Lengkap
                        </div>
                        <div class="fw-semibold text-dark">{{ $hakim->nama_hakim }}</div>
                    </div>

                    {{-- Email --}}
                    <div class="list-group-item px-4 py-3 border-0 border-bottom d-flex flex-column flex-sm-row align-items-sm-center">
                        <div class="text-muted small fw-medium mb-1 mb-sm-0" style="width: 180px;">
                            <i class="bi bi-envelope me-2 text-primary"></i> Email
                        </div>
                        <div class="text-dark">{{ $hakim->user->email ?? '-' }}</div>
                    </div>

                    {{-- NIP --}}
                    <div class="list-group-item px-4 py-3 border-0 border-bottom d-flex flex-column flex-sm-row align-items-sm-center">
                        <div class="text-muted small fw-medium mb-1 mb-sm-0" style="width: 180px;">
                            <i class="bi bi-card-text me-2 text-primary"></i> NIP
                        </div>
                        <div class="text-dark font-mono" style="font-family: monospace;">{{ $hakim->nip }}</div>
                    </div>

                    {{-- Status --}}
                    <div class="list-group-item px-4 py-3 border-0 border-bottom d-flex flex-column flex-sm-row align-items-sm-center">
                        <div class="text-muted small fw-medium mb-1 mb-sm-0" style="width: 180px;">
                            <i class="bi bi-check-circle me-2 text-primary"></i> Status
                        </div>
                        <div>
                            @if($hakim->status === 'aktif')
                                <span class="badge badge-aktif rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5 font-semibold">
                                    <span class="bg-success rounded-circle" style="width: 6px; height: 6px;"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="badge badge-nonaktif rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5 font-semibold">
                                    <span class="bg-danger rounded-circle" style="width: 6px; height: 6px;"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Tanggal Dibuat --}}
                    <div class="list-group-item px-4 py-3 border-0 border-bottom d-flex flex-column flex-sm-row align-items-sm-center">
                        <div class="text-muted small fw-medium mb-1 mb-sm-0" style="width: 180px;">
                            <i class="bi bi-calendar-plus me-2 text-primary"></i> Tanggal Dibuat
                        </div>
                        <div class="text-dark small">
                            {{ $hakim->created_at ? $hakim->created_at->timezone('Asia/Jakarta')->isoFormat('dddd, D MMMM Y • HH:mm') . ' WIB' : '-' }}
                        </div>
                    </div>

                    {{-- Tanggal Diubah --}}
                    <div class="list-group-item px-4 py-3 border-0 d-flex flex-column flex-sm-row align-items-sm-center">
                        <div class="text-muted small fw-medium mb-1 mb-sm-0" style="width: 180px;">
                            <i class="bi bi-calendar-check me-2 text-primary"></i> Tanggal Diubah
                        </div>
                        <div class="text-dark small">
                            {{ $hakim->updated_at ? $hakim->updated_at->timezone('Asia/Jakarta')->isoFormat('dddd, D MMMM Y • HH:mm') . ' WIB' : '-' }}
                        </div>
                    </div>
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
        .breadcrumb-item + .breadcrumb-item::before {
            content: var(--bs-breadcrumb-divider, "/");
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
@endpush
