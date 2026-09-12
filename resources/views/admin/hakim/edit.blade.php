@extends('layouts.admin')

@section('title', 'Edit Hakim')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.hakim.index') }}" class="text-decoration-none">Data Hakim</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Hakim</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mx-auto" style="max-width: 600px;">
        {{-- Header --}}
        <div class="mb-4">
            <h2 class="h4 fw-bold text-dark mb-1">Edit Data Hakim</h2>
            <p class="text-muted small mb-0">Perbarui data hakim <strong>{{ $hakim->nama_hakim }}</strong>.</p>
        </div>

        {{-- Form Card --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 sm:p-5">
                <form method="POST" action="{{ route('admin.hakim.update', $hakim->id_hakim) }}" id="form-edit-hakim">
                    @csrf
                    @method('PUT')

                    {{-- Nama Hakim --}}
                    <div class="mb-3">
                        <label for="nama_hakim" class="form-label fw-semibold text-secondary">
                            Nama Hakim <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="nama_hakim"
                               id="nama_hakim"
                               value="{{ old('nama_hakim', $hakim->nama_hakim) }}"
                               placeholder="Masukkan nama lengkap hakim"
                               class="form-control rounded-3 py-2.5 @error('nama_hakim') is-invalid @enderror">
                        @error('nama_hakim')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-secondary">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $hakim->user->email ?? '') }}"
                               placeholder="contoh@pengadilan.go.id"
                               class="form-control rounded-3 py-2.5 @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- NIP --}}
                    <div class="mb-3">
                        <label for="nip" class="form-label fw-semibold text-secondary">
                            NIP <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="nip"
                               id="nip"
                               value="{{ old('nip', $hakim->nip) }}"
                               placeholder="18 digit NIP"
                               maxlength="18"
                               class="form-control rounded-3 py-2.5 font-mono @error('nip') is-invalid @enderror"
                               style="font-family: monospace;">
                        @error('nip')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold text-secondary">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select name="status"
                                id="status"
                                class="form-select rounded-3 py-2.5 @error('status') is-invalid @enderror">
                            <option value="">Pilih Status</option>
                            <option value="aktif" {{ old('status', $hakim->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $hakim->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex align-items-center justify-content-end gap-2 border-top pt-4">
                        <a href="{{ route('admin.hakim.index') }}"
                           class="btn btn-light px-4 py-2.5 rounded-3 fw-semibold text-decoration-none">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                        <button type="submit"
                                id="btn-update-hakim"
                                class="btn btn-primary px-4 py-2.5 rounded-3 fw-semibold">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                    </div>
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
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
