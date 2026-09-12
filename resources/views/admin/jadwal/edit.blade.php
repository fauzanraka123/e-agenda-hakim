@extends('layouts.admin')

@section('title', 'Edit Jadwal Sidang')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}" class="text-decoration-none">Data Jadwal Sidang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Jadwal</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mx-auto" style="max-width: 720px;">
        <div class="mb-4">
            <h2 class="h4 fw-bold text-dark mb-1">Edit Jadwal Sidang</h2>
            <p class="text-muted small mb-0">Perbarui jadwal sidang yang sudah tersedia.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id_jadwal) }}">
                    @csrf
                    @method('PUT')

                    {{-- Hakim --}}
                    <div class="mb-3">
                        <label for="id_hakim" class="form-label fw-semibold text-secondary">
                            Hakim <span class="text-danger">*</span>
                        </label>
                        <select name="id_hakim" id="id_hakim"
                                class="form-select rounded-3 @error('id_hakim') is-invalid @enderror">
                            <option value="">Pilih Hakim</option>
                            @foreach($hakimTersedia as $hakim)
                                <option value="{{ $hakim->id_hakim }}"
                                        {{ old('id_hakim', $jadwal->id_hakim) == $hakim->id_hakim ? 'selected' : '' }}>
                                    {{ $hakim->nama_hakim }}
                                </option>
                            @endforeach

                            {{-- Tampilkan hakim terpilih saat ini meski nonaktif --}}
                            @if($jadwal->hakim && !$hakimTersedia->contains('id_hakim', $jadwal->id_hakim))
                                <option value="{{ $jadwal->id_hakim }}" selected>
                                    {{ $jadwal->hakim->nama_hakim }} (Nonaktif)
                                </option>
                            @endif
                        </select>
                        @error('id_hakim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Perkara berdasarkan Ranking SAW --}}
                    <div class="mb-3">
                        <label for="id_perkara" class="form-label fw-semibold text-secondary">
                            Perkara <span class="text-danger">*</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary ms-1 fw-normal" style="font-size: 0.7rem;">
                                <i class="bi bi-sort-numeric-up-alt"></i> Diurutkan berdasarkan Ranking SAW
                            </span>
                        </label>
                        <select name="id_perkara" id="id_perkara"
                                class="form-select rounded-3 @error('id_perkara') is-invalid @enderror">
                            <option value="">Pilih Perkara</option>

                            @php
                                $denganRanking = $perkaraPrioritas->filter(fn($p) => $p->hasilPerhitungan !== null);
                                $tanpaRanking  = $perkaraPrioritas->filter(fn($p) => $p->hasilPerhitungan === null);
                                $badgeUrgensi  = ['tinggi' => '🔴', 'sedang' => '🟡', 'rendah' => '🟢'];
                                $selectedId    = old('id_perkara', $jadwal->id_perkara);
                            @endphp

                            @if($denganRanking->isNotEmpty())
                                <optgroup label="── Berdasarkan Ranking SAW ──">
                                    @foreach($denganRanking as $perkara)
                                        @php
                                            $hasil   = $perkara->hasilPerhitungan;
                                            $ranking = $hasil->ranking ?? '-';
                                            $nilai   = number_format($hasil->nilai_prioritas ?? 0, 4);
                                            $urgensi = $perkara->tingkat_urgensi ?? 'rendah';
                                            $emoji   = $badgeUrgensi[$urgensi] ?? '🟢';
                                        @endphp
                                        <option value="{{ $perkara->id_perkara }}"
                                                {{ $selectedId == $perkara->id_perkara ? 'selected' : '' }}>
                                            Rank {{ $ranking }} | {{ $emoji }} {{ ucfirst($urgensi) }} | {{ $perkara->nomor_perkara }} — {{ $perkara->jenis_perkara }} ({{ $nilai }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif

                            @if($tanpaRanking->isNotEmpty())
                                <optgroup label="── Belum Dihitung SAW ──">
                                    @foreach($tanpaRanking as $perkara)
                                        <option value="{{ $perkara->id_perkara }}"
                                                {{ $selectedId == $perkara->id_perkara ? 'selected' : '' }}>
                                            {{ $perkara->nomor_perkara }} — {{ $perkara->jenis_perkara }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                        @error('id_perkara')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal & Jam --}}
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_sidang" class="form-label fw-semibold text-secondary">
                                    Tanggal Sidang <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal_sidang" id="tanggal_sidang"
                                       value="{{ old('tanggal_sidang', $jadwal->tanggal_sidang?->format('Y-m-d')) }}"
                                       class="form-control rounded-3 @error('tanggal_sidang') is-invalid @enderror">
                                @error('tanggal_sidang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="jam_sidang" class="form-label fw-semibold text-secondary">
                                    Jam Sidang <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="jam_sidang" id="jam_sidang"
                                       value="{{ old('jam_sidang', $jadwal->jam_sidang) }}"
                                       class="form-control rounded-3 @error('jam_sidang') is-invalid @enderror">
                                @error('jam_sidang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label fw-semibold text-secondary">
                                    Jam Selesai <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="jam_selesai" id="jam_selesai"
                                       value="{{ old('jam_selesai', $jadwal->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '') }}"
                                       class="form-control rounded-3 @error('jam_selesai') is-invalid @enderror">
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Ruang Sidang --}}
                    <div class="mb-3">
                        <label for="ruang_sidang" class="form-label fw-semibold text-secondary">
                            Ruang Sidang <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="ruang_sidang" id="ruang_sidang"
                               value="{{ old('ruang_sidang', $jadwal->ruang_sidang) }}"
                               placeholder="Contoh: Ruang 1"
                               class="form-control rounded-3 @error('ruang_sidang') is-invalid @enderror">
                        @error('ruang_sidang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status Sidang --}}
                    <div class="mb-4">
                        <label for="status_sidang" class="form-label fw-semibold text-secondary">
                            Status Sidang <span class="text-danger">*</span>
                        </label>
                        <select name="status_sidang" id="status_sidang"
                                class="form-select rounded-3 @error('status_sidang') is-invalid @enderror">
                            <option value="terjadwal"   {{ old('status_sidang', $jadwal->status_sidang) === 'terjadwal'   ? 'selected' : '' }}>Terjadwal</option>
                            <option value="berlangsung" {{ old('status_sidang', $jadwal->status_sidang) === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                            <option value="selesai"     {{ old('status_sidang', $jadwal->status_sidang) === 'selesai'     ? 'selected' : '' }}>Selesai</option>
                            <option value="ditunda"     {{ old('status_sidang', $jadwal->status_sidang) === 'ditunda'     ? 'selected' : '' }}>Ditunda</option>
                        </select>
                        @error('status_sidang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Info --}}
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 d-flex align-items-start gap-2 p-3 rounded-3 mb-4">
                        <i class="bi bi-info-circle-fill text-warning" style="font-size: 1.1rem; line-height: 1.4;"></i>
                        <div class="small text-secondary">
                            Waktu sidang akan divalidasi otomatis untuk menghindari bentrok jadwal hakim.
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex align-items-center justify-content-end gap-2 border-top pt-4">
                        <a href="{{ route('admin.jadwal.index') }}"
                           class="btn btn-light px-4 py-2 rounded-3 fw-semibold text-decoration-none">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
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
        .breadcrumb-item + .breadcrumb-item::before { content: var(--bs-breadcrumb-divider, "/"); }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
