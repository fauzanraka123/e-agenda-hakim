@extends('layouts.hakim')
@section('title', 'Detail Agenda Sidang')
@section('page-title', 'Detail Agenda Sidang')

@section('breadcrumb')
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('hakim.dashboard') }}" class="hover:text-blue-600 transition">Dashboard</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('hakim.agenda.index') }}" class="hover:text-blue-600 transition">Agenda Sidang</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-900 font-medium">Detail</span>
    </div>
@endsection

@section('content')
    @php
        $labelStatus = [
            'terjadwal'   => 'Belum Dilaksanakan',
            'berlangsung' => 'Sedang Dilaksanakan',
            'selesai'     => 'Selesai Dilaksanakan',
            'ditunda'     => 'Ditunda',
        ];

        $badgeStatus = [
            'terjadwal'   => 'bg-gray-100 text-gray-700 ring-1 ring-gray-200',
            'berlangsung' => 'bg-blue-100 text-blue-700 ring-1 ring-blue-200',
            'selesai'     => 'bg-green-100 text-green-700 ring-1 ring-green-200',
            'ditunda'     => 'bg-red-100 text-red-700 ring-1 ring-red-200',
        ];

        $badgeUrgensi = [
            'tinggi' => 'bg-red-50 text-red-700 ring-1 ring-red-200',
            'sedang' => 'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200',
            'rendah' => 'bg-green-50 text-green-700 ring-1 ring-green-200',
        ];
    @endphp

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        
        {{-- Left: Agenda Info and Perkara Info --}}
        <div class="space-y-6 lg:col-span-2">
            
            {{-- Info Utama Sidang --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-5">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Nomor Perkara</span>
                        <h2 class="text-xl font-bold text-gray-900 mt-0.5">
                            {{ $jadwal->perkara->nomor_perkara ?? 'N/A' }}
                        </h2>
                    </div>
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                        {{ $badgeStatus[$jadwal->status_sidang] ?? 'bg-gray-100 text-gray-700' }}
                    ">
                        {{ $labelStatus[$jadwal->status_sidang] ?? ucfirst($jadwal->status_sidang) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase">Jenis Perkara</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $jadwal->perkara->jenis_perkara ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase">Tingkat Urgensi</p>
                        <p class="mt-1 text-sm">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                {{ $badgeUrgensi[$jadwal->perkara->tingkat_urgensi] ?? 'bg-gray-50 text-gray-700' }}
                            ">
                                {{ ucfirst($jadwal->perkara->tingkat_urgensi ?? 'rendah') }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase">Tanggal Sidang</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $jadwal->tanggal_sidang?->isoFormat('dddd, D MMMM Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase">Jam & Ruang Sidang</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $jadwal->jam_sidang ?? '-' }} - {{ $jadwal->jam_selesai ?? '-' }} WIB / Ruang {{ $jadwal->ruang_sidang ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase">Lama Perkara</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $jadwal->perkara->lama_perkara ?? '-' }} Hari
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase">Jumlah Pihak Terlibat</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $jadwal->perkara->jumlah_pihak ?? '-' }} Pihak (Penggugat/Tergugat)
                        </p>
                    </div>
                </div>
            </div>

            {{-- Hasil Analisis & Prioritas SAW --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Hasil Analisis Prioritas Sidang
                </h3>

                @if ($jadwal->hasilPerhitungan)
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-4">
                        <div class="rounded-xl bg-blue-50 p-4 border border-blue-100">
                            <span class="text-xs font-medium text-blue-600 block">Ranking Prioritas</span>
                            <span class="text-2xl font-black text-blue-900 mt-1 block">
                                #{{ $jadwal->hasilPerhitungan->ranking ?? '-' }}
                            </span>
                        </div>
                        <div class="rounded-xl bg-indigo-50 p-4 border border-indigo-100">
                            <span class="text-xs font-medium text-indigo-600 block">Nilai Preferensi (SAW)</span>
                            <span class="text-2xl font-black text-indigo-900 mt-1 block">
                                {{ number_format($jadwal->hasilPerhitungan->nilai_prioritas ?? 0, 4) }}
                            </span>
                        </div>
                        <div class="rounded-xl bg-purple-50 p-4 border border-purple-100">
                            <span class="text-xs font-medium text-purple-600 block">Status Urgensi (FC)</span>
                            <span class="text-sm font-bold text-purple-900 mt-2.5 block truncate">
                                {{ $jadwal->perkara->tingkat_urgensi === 'tinggi' ? 'Sangat Mendesak' : ($jadwal->perkara->tingkat_urgensi === 'sedang' ? 'Mendesak' : 'Normal') }}
                            </span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        * Hasil prioritas dihitung menggunakan metode <strong>Simple Additive Weighting (SAW)</strong> berdasarkan parameter Tingkat Urgensi Perkara (dari Forward Chaining), Lama Penanganan Perkara, dan Jumlah Pihak yang terlibat.
                    </p>
                @else
                    <div class="rounded-xl bg-gray-50 p-4 text-center border border-dashed border-gray-200">
                        <p class="text-sm text-gray-500 font-medium">Data prioritas tidak tersedia / belum dihitung oleh sistem.</p>
                    </div>
                @endif
            </div>

            {{-- Back button --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('hakim.agenda.index') }}" 
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Daftar Agenda
                </a>
            </div>

        </div>

        {{-- Right: Update Status Action Panel --}}
        <div>
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 sticky top-6">
                <h3 class="text-base font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Update Pelaksanaan Sidang
                </h3>
                <p class="text-xs text-gray-400 mb-6 leading-relaxed">
                    Sebagai hakim pelaksana, Anda berkewajiban memperbarui status pelaksanaan sidang sesuai keadaan sesungguhnya.
                </p>

                <form action="{{ route('hakim.agenda.updateStatus', $jadwal->id_jadwal) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status_sidang" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">Status Sidang Saat Ini</label>
                        <select name="status_sidang" id="status_sidang" 
                                class="w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                            <option value="terjadwal" {{ $jadwal->status_sidang === 'terjadwal' ? 'selected' : '' }}>
                                {{ $labelStatus['terjadwal'] }} (Terjadwal)
                            </option>
                            <option value="berlangsung" {{ $jadwal->status_sidang === 'berlangsung' ? 'selected' : '' }}>
                                {{ $labelStatus['berlangsung'] }} (Berlangsung)
                            </option>
                            <option value="selesai" {{ $jadwal->status_sidang === 'selesai' ? 'selected' : '' }}>
                                {{ $labelStatus['selesai'] }} (Selesai)
                            </option>
                            <option value="ditunda" {{ $jadwal->status_sidang === 'ditunda' ? 'selected' : '' }}>
                                {{ $labelStatus['ditunda'] }} (Ditunda)
                            </option>
                        </select>
                        @error('status_sidang')
                            <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" 
                            class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-4 py-3 shadow-md hover:shadow-lg transition-all duration-200">
                        Simpan Perubahan Status
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100 space-y-3">
                    <div class="flex items-start gap-2.5 text-xs text-gray-500">
                        <div class="h-1.5 w-1.5 rounded-full bg-blue-600 mt-1.5 shrink-0"></div>
                        <p><strong>Belum Dilaksanakan</strong>: Sidang telah terdaftar tetapi belum dimulai.</p>
                    </div>
                    <div class="flex items-start gap-2.5 text-xs text-gray-500">
                        <div class="h-1.5 w-1.5 rounded-full bg-yellow-500 mt-1.5 shrink-0"></div>
                        <p><strong>Sedang Dilaksanakan</strong>: Sidang sedang berlangsung di dalam ruang sidang.</p>
                    </div>
                    <div class="flex items-start gap-2.5 text-xs text-gray-500">
                        <div class="h-1.5 w-1.5 rounded-full bg-green-500 mt-1.5 shrink-0"></div>
                        <p><strong>Selesai Dilaksanakan</strong>: Sidang telah rampung diputuskan/ditutup.</p>
                    </div>
                    <div class="flex items-start gap-2.5 text-xs text-gray-500">
                        <div class="h-1.5 w-1.5 rounded-full bg-red-500 mt-1.5 shrink-0"></div>
                        <p><strong>Ditunda</strong>: Sidang diputuskan ditunda ke hari/tanggal lainnya.</p>
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
