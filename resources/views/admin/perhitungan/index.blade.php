@extends('layouts.admin')

@section('title', 'Perhitungan Prioritas')
@section('page-title', 'Perhitungan Prioritas')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Perhitungan Prioritas</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid p-0">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Ranking Prioritas Perkara</h2>
            <p class="text-muted small mb-0">
                Hasil perhitungan menggunakan metode
                <span class="fw-semibold text-primary">Forward Chaining</span> &amp;
                <span class="fw-semibold text-primary">Simple Additive Weighting (SAW)</span>
            </p>
        </div>
        <div>
            <form method="POST" action="{{ route('admin.perhitungan.proses') }}" id="form-proses-saw">
                @csrf
                <button type="submit"
                        id="btn-proses-saw"
                        class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3 fw-semibold">
                    <i class="bi bi-calculator"></i>
                    Proses Perhitungan SAW
                </button>
            </form>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill text-success"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-circle-fill text-danger"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show border-0 rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill text-warning"></i>
            <div>{{ session('warning') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Info Panel --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px;">
                        <i class="bi bi-folder2-open text-primary" style="font-size: 1.4rem;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Perkara</p>
                        <p class="h4 fw-bold text-dark mb-0">{{ $totalPerkara }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px;">
                        <i class="bi bi-check2-circle text-success" style="font-size: 1.4rem;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Sudah Dihitung</p>
                        <p class="h4 fw-bold text-dark mb-0">{{ $sudahDihitung }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px;">
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 1.4rem;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Belum Dihitung</p>
                        <p class="h4 fw-bold text-dark mb-0">{{ $belumDihitung }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Bobot Kriteria --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-info-circle text-primary"></i>
                <h6 class="fw-semibold text-dark mb-0">Kriteria &amp; Bobot SAW</h6>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-2 text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; width: 60px;">Kode</th>
                            <th class="px-4 py-2 text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Kriteria</th>
                            <th class="px-4 py-2 text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; width: 100px;">Jenis</th>
                            <th class="px-4 py-2 text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; width: 100px;">Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['C1', 'Jenis Perkara',      'Benefit', '20%'],
                            ['C2', 'Lama Perkara',       'Benefit', '25%'],
                            ['C3', 'Tingkat Urgensi',    'Benefit', '30%'],
                            ['C4', 'Jumlah Pihak',       'Benefit', '15%'],
                            ['C5', 'Ketersediaan Hakim', 'Cost',    '10%'],
                        ] as [$kode, $nama, $jenis, $bobot])
                        <tr>
                            <td class="px-4 py-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">{{ $kode }}</span>
                            </td>
                            <td class="px-4 py-2 fw-semibold text-dark small">{{ $nama }}</td>
                            <td class="px-4 py-2">
                                @if($jenis === 'Benefit')
                                    <span class="badge bg-success bg-opacity-10 text-success">{{ $jenis }}</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger">{{ $jenis }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 fw-semibold text-dark small">{{ $bobot }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tabel Ranking --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-trophy text-warning"></i>
                <h6 class="fw-semibold text-dark mb-0">Hasil Ranking Prioritas</h6>
            </div>
            @if($hasilRanking->isNotEmpty())
                <span class="badge bg-primary rounded-pill">{{ $hasilRanking->count() }} perkara</span>
            @endif
        </div>

        @if($hasilRanking->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-ranking">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center"
                                style="font-size: 0.72rem; width: 80px;">Ranking</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold"
                                style="font-size: 0.72rem;">Nomor Perkara</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold"
                                style="font-size: 0.72rem;">Jenis Perkara</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center"
                                style="font-size: 0.72rem; width: 120px;">Lama (Hari)</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center"
                                style="font-size: 0.72rem; width: 130px;">Tingkat Urgensi</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center"
                                style="font-size: 0.72rem; width: 120px;">Jumlah Pihak</th>
                            <th class="px-4 py-3 text-muted text-uppercase fw-semibold text-center"
                                style="font-size: 0.72rem; width: 140px;">Nilai Prioritas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasilRanking as $hasil)
                            @php $perkara = $hasil->perkara; @endphp
                            <tr id="row-ranking-{{ $hasil->id_hasil }}"
                                class="{{ $hasil->ranking === 1 ? 'table-warning' : '' }}">

                                {{-- Ranking Badge --}}
                                <td class="px-4 py-3 text-center">
                                    @if($hasil->ranking === 1)
                                        <span class="badge rounded-circle bg-warning text-dark fw-bold d-inline-flex align-items-center justify-content-center"
                                              style="width: 32px; height: 32px; font-size: 0.9rem;">
                                            <i class="bi bi-trophy-fill"></i>
                                        </span>
                                    @elseif($hasil->ranking === 2)
                                        <span class="badge rounded-circle bg-secondary text-white fw-bold d-inline-flex align-items-center justify-content-center"
                                              style="width: 32px; height: 32px; font-size: 0.85rem;">
                                            2
                                        </span>
                                    @elseif($hasil->ranking === 3)
                                        <span class="badge rounded-circle fw-bold text-white d-inline-flex align-items-center justify-content-center"
                                              style="width: 32px; height: 32px; font-size: 0.85rem; background-color: #cd7f32;">
                                            3
                                        </span>
                                    @else
                                        <span class="badge rounded-circle bg-light text-secondary fw-bold d-inline-flex align-items-center justify-content-center border"
                                              style="width: 32px; height: 32px; font-size: 0.85rem;">
                                            {{ $hasil->ranking }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Nomor Perkara --}}
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.perkara.show', $perkara->id_perkara) }}"
                                       class="fw-semibold text-primary text-decoration-none">
                                        {{ $perkara->nomor_perkara }}
                                    </a>
                                </td>

                                {{-- Jenis Perkara --}}
                                <td class="px-4 py-3 text-dark small">
                                    {{ $perkara->jenis_perkara }}
                                </td>

                                {{-- Lama Perkara --}}
                                <td class="px-4 py-3 text-center text-secondary small fw-semibold">
                                    {{ number_format($perkara->lama_perkara) }}
                                </td>

                                {{-- Tingkat Urgensi --}}
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $urgensi = strtolower($perkara->tingkat_urgensi ?? 'rendah');
                                    @endphp
                                    @if($urgensi === 'tinggi')
                                        <span class="badge badge-tinggi rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1">
                                            <span class="rounded-circle bg-danger" style="width:6px;height:6px;"></span>
                                            Tinggi
                                        </span>
                                    @elseif($urgensi === 'sedang')
                                        <span class="badge badge-sedang rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1">
                                            <span class="rounded-circle bg-warning" style="width:6px;height:6px;"></span>
                                            Sedang
                                        </span>
                                    @else
                                        <span class="badge badge-rendah rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1">
                                            <span class="rounded-circle bg-success" style="width:6px;height:6px;"></span>
                                            Rendah
                                        </span>
                                    @endif
                                </td>

                                {{-- Jumlah Pihak --}}
                                <td class="px-4 py-3 text-center text-secondary small fw-semibold">
                                    {{ $perkara->jumlah_pihak }}
                                </td>

                                {{-- Nilai Prioritas --}}
                                <td class="px-4 py-3 text-center">
                                    <span class="fw-bold text-primary" style="font-variant-numeric: tabular-nums;">
                                        {{ number_format($hasil->nilai_prioritas, 4) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Info --}}
            <div class="card-footer bg-white border-top-0 px-4 py-3">
                <p class="text-muted small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Ranking berdasarkan nilai preferensi SAW. Perkara dengan nilai tertinggi mendapat prioritas penjadwalan pertama.
                    Tie-breaker menggunakan prinsip antrean FIFO (perkara yang lebih dulu masuk lebih diprioritaskan).
                </p>
            </div>

        @else
            {{-- Empty State --}}
            <div class="text-center py-5 px-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 80px; height: 80px;">
                    <i class="bi bi-calculator" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="h5 fw-bold text-dark mb-2">Belum ada hasil perhitungan.</h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 400px;">
                    Klik tombol <strong>Proses Perhitungan SAW</strong> untuk menghitung prioritas perkara
                    berdasarkan metode Forward Chaining dan SAW.
                </p>
                <form method="POST" action="{{ route('admin.perhitungan.proses') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                        <i class="bi bi-calculator me-1"></i> Proses Perhitungan Sekarang
                    </button>
                </form>
            </div>
        @endif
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
        .badge-tinggi {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
        .badge-sedang {
            background-color: #fff3cd;
            color: #664d03;
            border: 1px solid #ffe69c;
        }
        .badge-rendah {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        #table-ranking tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.04);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Konfirmasi sebelum proses ulang jika sudah ada hasil
        document.addEventListener('DOMContentLoaded', function () {
            const formProses = document.getElementById('form-proses-saw');
            const sudahDihitung = {{ $sudahDihitung }};

            if (formProses && sudahDihitung > 0) {
                formProses.addEventListener('submit', function (e) {
                    if (!confirm('Proses ini akan memperbarui seluruh hasil perhitungan yang sudah ada. Lanjutkan?')) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush
