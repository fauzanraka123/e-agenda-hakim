@extends('layouts.admin')

@section('title', 'Tambah Hakim')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.hakim.index') }}" class="text-decoration-none">Data Hakim</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Hakim</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mx-auto" style="max-width: 600px;">
        {{-- Header --}}
        <div class="mb-4">
            <h2 class="h4 fw-bold text-dark mb-1">Tambah Data Hakim Baru</h2>
            <p class="text-muted small mb-0">Pilih akun hasil register dan lengkapi NIP untuk menyetujui akun sebagai hakim.</p>
        </div>

        {{-- Form Card --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 sm:p-5">
                <form method="POST" action="{{ route('admin.hakim.store') }}" id="form-create-hakim">
                    @csrf

                    {{-- Akun hasil register --}}
                    <div class="mb-3">
                        <label for="user_id" class="form-label fw-semibold text-secondary">
                            Email Akun <span class="text-danger">*</span>
                        </label>
                        <select name="user_id" id="user_id" class="form-select rounded-3 py-2.5 @error('user_id') is-invalid @enderror">
                            <option value="">Pilih Akun</option>
                            @foreach ($calonHakim as $akun)
                                <option value="{{ $akun->id }}" {{ (string) old('user_id') === (string) $akun->id ? 'selected' : '' }}>
                                    {{ $akun->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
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
                               value="{{ old('nip') }}"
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
                            <option value="aktif" {{ old('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                                id="btn-simpan-hakim"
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
