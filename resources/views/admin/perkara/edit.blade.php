@extends('layouts.admin')

@section('title', 'Edit Perkara')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.perkara.index') }}" class="text-decoration-none">Data Perkara</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Perkara</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mx-auto" style="max-width: 720px;">
        <div class="mb-4">
            <h2 class="h4 fw-bold text-dark mb-1">Edit Data Perkara</h2>
            <p class="text-muted small mb-0">Perbarui data perkara berikut.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 sm:p-5">
                <form method="POST" action="{{ route('admin.perkara.update', $perkara->id_perkara) }}" id="form-edit-perkara">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nomor_perkara" class="form-label fw-semibold text-secondary">Nomor Perkara <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_perkara" id="nomor_perkara" value="{{ old('nomor_perkara', $perkara->nomor_perkara) }}" placeholder="Masukkan nomor perkara" class="form-control rounded-3 py-2.5 @error('nomor_perkara') is-invalid @enderror">
                        @error('nomor_perkara')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jenis_perkara" class="form-label fw-semibold text-secondary">Jenis Perkara <span class="text-danger">*</span></label>
                        <input type="text" name="jenis_perkara" id="jenis_perkara" value="{{ old('jenis_perkara', $perkara->jenis_perkara) }}" placeholder="Contoh: Perceraian, Waris, Cerai Talak" class="form-control rounded-3 py-2.5 @error('jenis_perkara') is-invalid @enderror">
                        @error('jenis_perkara')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="lama_perkara" class="form-label fw-semibold text-secondary">Lama Perkara (hari) <span class="text-danger">*</span></label>
                        <input type="number" name="lama_perkara" id="lama_perkara" value="{{ old('lama_perkara', $perkara->lama_perkara) }}" min="1" class="form-control rounded-3 py-2.5 @error('lama_perkara') is-invalid @enderror">
                        @error('lama_perkara')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_pihak" class="form-label fw-semibold text-secondary">Jumlah Pihak <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_pihak" id="jumlah_pihak" value="{{ old('jumlah_pihak', $perkara->jumlah_pihak) }}" min="2" class="form-control rounded-3 py-2.5 @error('jumlah_pihak') is-invalid @enderror">
                        @error('jumlah_pihak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status_perkara" class="form-label fw-semibold text-secondary">Status Perkara <span class="text-danger">*</span></label>
                        <select name="status_perkara" id="status_perkara" class="form-select rounded-3 py-2.5 @error('status_perkara') is-invalid @enderror">
                            <option value="baru" {{ old('status_perkara', $perkara->status_perkara) === 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="diproses" {{ old('status_perkara', $perkara->status_perkara) === 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="terjadwal" {{ old('status_perkara', $perkara->status_perkara) === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="selesai" {{ old('status_perkara', $perkara->status_perkara) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status_perkara')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tingkat_urgensi" class="form-label fw-semibold text-secondary">Tingkat Urgensi</label>
                        <input type="text" name="tingkat_urgensi" id="tingkat_urgensi" value="{{ old('tingkat_urgensi', $perkara->tingkat_urgensi) }}" class="form-control rounded-3 py-2.5" disabled readonly>
                        <div class="form-text text-muted small">Tingkat urgensi akan ditentukan otomatis oleh proses Forward Chaining.</div>
                    </div>

                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning d-flex align-items-start gap-2 p-3 rounded-3 mb-4">
                        <i class="bi bi-exclamation-circle-fill" style="font-size: 1.1rem; line-height: 1;"></i>
                        <div class="small">Tingkat urgensi akan ditentukan otomatis oleh proses Forward Chaining.</div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 border-top pt-4">
                        <a href="{{ route('admin.perkara.index') }}" class="btn btn-light px-4 py-2.5 rounded-3 fw-semibold text-decoration-none"><i class="bi bi-x-lg"></i> Batal</a>
                        <button type="submit" id="btn-update-perkara" class="btn btn-primary px-4 py-2.5 rounded-3 fw-semibold"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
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
        .breadcrumb-item + .breadcrumb-item::before { content: var(--bs-breadcrumb-divider, "/"); }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
