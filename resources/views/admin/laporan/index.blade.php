@extends('layouts.admin')
@section('title', 'Laporan Agenda Sidang')
@section('page-title', 'Laporan Agenda Sidang')

@section('breadcrumb')
    <nav class="flex items-center gap-2 text-sm text-gray-500" style="white-space: nowrap;">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600 transition">Dashboard</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 shrink-0 text-gray-400" style="width: 0.75rem; height: 0.75rem; flex: 0 0 0.75rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
        <span class="font-medium text-gray-700">Laporan</span>
    </nav>
@endsection

@section('content')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Laporan Agenda Sidang</h2>
            <p class="mt-1 text-sm text-gray-500">Data agenda sidang dan hasil prioritas perkara.</p>
        </div>
        <a href="{{ route('admin.laporan.pdf', request()->query()) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 hover:shadow-md">
            <span aria-hidden="true">&#8595;</span>
            Download PDF
        </a>
    </div>
    
    {{-- Filter Card --}}
        <div class="mb-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-400 mb-4">Filter Laporan</h3>
        
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5 items-end">
                {{-- Tanggal Mulai --}}
                <div>
                    <label for="tanggal_mulai" class="block text-xs font-medium text-gray-500 mb-1">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}"
                           class="w-full rounded-xl border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                </div>

            {{-- Tanggal Selesai --}}
            <div>
                <label for="tanggal_selesai" class="block text-xs font-medium text-gray-500 mb-1">Tanggal Selesai</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}"
                       class="w-full rounded-xl border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
            </div>

            {{-- Status Sidang --}}
            <div>
                <label for="status_sidang" class="block text-xs font-medium text-gray-500 mb-1">Status Sidang</label>
                <select id="status_sidang" name="status_sidang"
                        class="w-full rounded-xl border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                    <option value="">Semua Status</option>
                    <option value="terjadwal" {{ ($filters['status_sidang'] ?? '') === 'terjadwal' ? 'selected' : '' }}>Belum Dilaksanakan</option>
                    <option value="berlangsung" {{ ($filters['status_sidang'] ?? '') === 'berlangsung' ? 'selected' : '' }}>Sedang Dilaksanakan</option>
                    <option value="selesai" {{ ($filters['status_sidang'] ?? '') === 'selesai' ? 'selected' : '' }}>Selesai Dilaksanakan</option>
                    <option value="ditunda" {{ ($filters['status_sidang'] ?? '') === 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                </select>
            </div>

            {{-- Hakim --}}
            <div>
                <label for="id_hakim" class="block text-xs font-medium text-gray-500 mb-1">Hakim</label>
                <select id="id_hakim" name="id_hakim"
                        class="w-full rounded-xl border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                    <option value="">Semua Hakim</option>
                    @foreach($hakimList as $h)
                        <option value="{{ $h->id_hakim }}" {{ ($filters['id_hakim'] ?? '') == $h->id_hakim ? 'selected' : '' }}>
                            {{ $h->nama_hakim }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Urgensi --}}
            <div>
                <label for="tingkat_urgensi" class="block text-xs font-medium text-gray-500 mb-1">Tingkat Urgensi</label>
                <select id="tingkat_urgensi" name="tingkat_urgensi"
                        class="w-full rounded-xl border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                    <option value="">Semua Urgensi</option>
                    <option value="tinggi" {{ ($filters['tingkat_urgensi'] ?? '') === 'tinggi' ? 'selected' : '' }}>Tinggi (Mendesak)</option>
                    <option value="sedang" {{ ($filters['tingkat_urgensi'] ?? '') === 'sedang' ? 'selected' : '' }}>Sedang (Normal)</option>
                    <option value="rendah" {{ ($filters['tingkat_urgensi'] ?? '') === 'rendah' ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>

            {{-- Actions --}}
            <div class="lg:col-span-5 flex flex-wrap gap-2 justify-end mt-2">
                <button type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 hover:shadow-md transition">
                    Terapkan Filter
                </button>
                
                @if(!empty($filters))
                    <a href="{{ route('admin.laporan.index') }}"
                       class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                        Reset
                    </a>
                @endif

            </div>
        </form>
    </div>

    {{-- Data Section --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 overflow-hidden">
        @if($laporanData->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full table-auto border-collapse text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-400 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Nomor Perkara / Jenis</th>
                            <th class="px-6 py-4">Kriteria Perkara</th>
                            <th class="px-6 py-4">Hasil SPK (SAW)</th>
                            <th class="px-6 py-4">Detail Sidang</th>
                            <th class="px-6 py-4">Hakim Pengawas</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php
                            $labelStatus = [
                                'terjadwal'   => 'Belum Dilaksanakan',
                                'berlangsung' => 'Sedang Dilaksanakan',
                                'selesai'     => 'Selesai Dilaksanakan',
                                'ditunda'     => 'Ditunda',
                            ];

                            $badgeStatus = [
                                'terjadwal'   => 'bg-gray-100 text-gray-700',
                                'berlangsung' => 'bg-blue-100 text-blue-700',
                                'selesai'     => 'bg-green-100 text-green-700',
                                'ditunda'     => 'bg-red-100 text-red-700',
                            ];

                            $badgeUrgensi = [
                                'tinggi' => 'bg-red-50 text-red-700',
                                'sedang' => 'bg-yellow-50 text-yellow-700',
                                'rendah' => 'bg-green-50 text-green-700',
                            ];
                        @endphp
                        @foreach($laporanData as $idx => $jadwal)
                            <tr class="hover:bg-gray-50/75 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ ($laporanData->currentPage() - 1) * $laporanData->perPage() + $idx + 1 }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $jadwal->perkara->nomor_perkara ?? '-' }}</div>
                                    <div class="text-xs text-gray-400">{{ $jadwal->perkara->jenis_perkara ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 space-y-1">
                                    <div class="text-xs">
                                        <span class="text-gray-400">Urgensi:</span>
                                        <span class="inline-flex items-center rounded-full px-2 py-0.2 text-[10px] font-semibold {{ $badgeUrgensi[$jadwal->perkara->tingkat_urgensi] ?? 'bg-gray-50 text-gray-700' }}">
                                            {{ ucfirst($jadwal->perkara->tingkat_urgensi ?? 'rendah') }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        <span class="text-gray-400">Lama:</span> {{ $jadwal->perkara->lama_perkara ?? 0 }} hari
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        <span class="text-gray-400">Pihak:</span> {{ $jadwal->perkara->jumlah_pihak ?? 0 }} org
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($jadwal->hasilPerhitungan)
                                        <div class="font-semibold text-blue-700">Rank #{{ $jadwal->hasilPerhitungan->ranking ?? '-' }}</div>
                                        <div class="text-xs text-gray-400">Prioritas: {{ number_format($jadwal->hasilPerhitungan->nilai_prioritas ?? 0, 4) }}</div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Belum dihitung</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ $jadwal->tanggal_sidang?->isoFormat('D MMM Y') ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        Jam {{ $jadwal->jam_sidang ?? '-' }} - {{ $jadwal->jam_selesai ?? '-' }} / R. {{ $jadwal->ruang_sidang ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $jadwal->hakim->nama_hakim ?? '-' }}</div>
                                    <div class="text-xs text-gray-400">NIP: {{ $jadwal->hakim->nip ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badgeStatus[$jadwal->status_sidang] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $labelStatus[$jadwal->status_sidang] ?? ucfirst($jadwal->status_sidang) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination Links --}}
            <div class="border-t border-gray-100 px-6 py-4 bg-gray-50">
                {{ $laporanData->appends(request()->query())->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h4 class="mt-4 text-base font-semibold text-gray-700">Data Laporan Kosong</h4>
                <p class="mt-1 text-sm text-gray-400">Tidak ada agenda sidang yang cocok dengan kriteria filter Anda.</p>
            </div>
        @endif
    </div>

@endsection
