@extends('layouts.hakim')
@section('title', 'Agenda Sidang')
@section('page-title', 'Agenda Sidang')
@section('content')

    {{-- Filter Tabs --}}
    <div class="mb-6 flex gap-2 border-b border-gray-200">
        <a href="{{ route('hakim.agenda.index', ['periode' => 'hari_ini']) }}"
           class="px-4 py-2 text-sm font-medium transition
           @if ($periode === 'hari_ini' && empty($status))
               border-b-2 border-blue-600 text-blue-600
           @else
               text-gray-600 hover:text-gray-900
           @endif
           ">
            <span class="flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Hari Ini ({{ $stats['sidang_hari_ini'] }})
            </span>
        </a>

        <a href="{{ route('hakim.agenda.index', ['periode' => 'mendatang']) }}"
           class="px-4 py-2 text-sm font-medium transition
           @if ($periode === 'mendatang' && empty($status))
               border-b-2 border-blue-600 text-blue-600
           @else
               text-gray-600 hover:text-gray-900
           @endif
           ">
            <span class="flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Mendatang ({{ $stats['sidang_mendatang'] }})
            </span>
        </a>

        <a href="{{ route('hakim.agenda.index', ['periode' => 'selesai']) }}"
           class="px-4 py-2 text-sm font-medium transition
           @if ($periode === 'selesai' && empty($status))
               border-b-2 border-blue-600 text-blue-600
           @else
               text-gray-600 hover:text-gray-900
           @endif
           ">
            <span class="flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Selesai ({{ $stats['sidang_selesai'] }})
            </span>
        </a>
    </div>

    {{-- Filter Status & Tanggal --}}
    <div class="mb-4 flex flex-wrap items-end gap-3">
        <form method="GET" action="{{ route('hakim.agenda.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="filter-status" class="block text-xs font-medium text-gray-500 mb-1">Status Sidang</label>
                <select id="filter-status" name="status"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="terjadwal" {{ ($status ?? '') === 'terjadwal' ? 'selected' : '' }}>Belum Dilaksanakan</option>
                    <option value="berlangsung" {{ ($status ?? '') === 'berlangsung' ? 'selected' : '' }}>Sedang Dilaksanakan</option>
                    <option value="selesai" {{ ($status ?? '') === 'selesai' ? 'selected' : '' }}>Selesai Dilaksanakan</option>
                    <option value="ditunda" {{ ($status ?? '') === 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                </select>
            </div>
            <div>
                <label for="filter-tanggal" class="block text-xs font-medium text-gray-500 mb-1">Tanggal</label>
                <input type="date" id="filter-tanggal" name="tanggal" value="{{ $tanggal ?? '' }}"
                       class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
                Filter
            </button>
            @if (!empty($status) || !empty($tanggal))
                <a href="{{ route('hakim.agenda.index') }}"
                   class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-4 rounded-xl bg-green-50 p-4 text-sm text-green-700 ring-1 ring-green-200">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-xl bg-red-50 p-4 text-sm text-red-700 ring-1 ring-red-200">
            {{ session('error') }}
        </div>
    @endif

    {{-- Label mapping helper --}}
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

    {{-- Agenda List --}}
    @if ($agenda->isNotEmpty())
        <div class="space-y-3">
            @foreach ($agenda as $jadwal)
                <a href="{{ route('hakim.agenda.show', $jadwal->id_jadwal) }}"
                   class="block rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 hover:shadow-md hover:ring-blue-200 transition">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            {{-- Nomor Perkara & Status --}}
                            <div class="flex items-baseline gap-3 mb-2 flex-wrap">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $jadwal->perkara->nomor_perkara ?? 'N/A' }}
                                </h3>
                                <span class="inline-flex items-center rounded-full text-xs font-medium px-2.5 py-0.5
                                    {{ $badgeStatus[$jadwal->status_sidang] ?? 'bg-gray-100 text-gray-700' }}
                                ">
                                    {{ $labelStatus[$jadwal->status_sidang] ?? ucfirst($jadwal->status_sidang) }}
                                </span>

                                {{-- Ranking SAW (jika ada) --}}
                                @if ($jadwal->hasilPerhitungan)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                        Ranking: #{{ $jadwal->hasilPerhitungan->ranking ?? 'N/A' }}
                                    </span>
                                @endif
                            </div>

                            {{-- Info Perkara --}}
                            <p class="text-sm text-gray-600">
                                {{ $jadwal->perkara->jenis_perkara ?? 'Jenis tidak tersedia' }}
                                @if ($jadwal->perkara->tingkat_urgensi)
                                    <span class="inline-flex items-center ml-2 rounded-full px-2 py-0.5 text-xs font-medium
                                        {{ $badgeUrgensi[$jadwal->perkara->tingkat_urgensi] ?? 'bg-gray-50 text-gray-700' }}
                                    ">
                                        Urgensi: {{ ucfirst($jadwal->perkara->tingkat_urgensi) }}
                                    </span>
                                @endif
                            </p>
                        </div>

                        {{-- Arrow indicator --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-300 shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>

                    {{-- Jadwal Details --}}
                    <div class="grid grid-cols-2 gap-4 mb-4 md:grid-cols-4">
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium text-gray-500 uppercase">Tanggal</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $jadwal->tanggal_sidang?->isoFormat('D MMM Y') ?? '-' }}
                            </p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium text-gray-500 uppercase">Jam</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $jadwal->jam_sidang ?? '-' }} - {{ $jadwal->jam_selesai ?? '-' }}
                            </p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium text-gray-500 uppercase">Ruang</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $jadwal->ruang_sidang ?? '-' }}
                            </p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium text-gray-500 uppercase">Hakim</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $jadwal->hakim->nama_hakim ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Additional Info --}}
                    <div class="border-t border-gray-100 pt-3">
                        <div class="grid grid-cols-1 gap-2 text-xs sm:grid-cols-3">
                            <div>
                                <span class="font-medium text-gray-600">Jumlah Pihak:</span>
                                <span class="text-gray-900">{{ $jadwal->perkara->jumlah_pihak ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-600">Lama Perkara:</span>
                                <span class="text-gray-900">{{ $jadwal->perkara->lama_perkara ?? '-' }} hari</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-600">Prioritas SAW:</span>
                                <span class="text-gray-900">{{ number_format($jadwal->hasilPerhitungan?->nilai_prioritas ?? 0, 3) }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl bg-white p-12 shadow-sm ring-1 ring-gray-100 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <h3 class="mt-4 text-lg font-semibold text-gray-700">
                @if (!empty($status))
                    Tidak ada jadwal sidang dengan status "{{ $labelStatus[$status] ?? $status }}"
                @elseif ($periode === 'hari_ini')
                    Tidak ada jadwal sidang hari ini
                @elseif ($periode === 'mendatang')
                    Tidak ada jadwal sidang yang akan datang
                @else
                    Tidak ada jadwal sidang yang selesai
                @endif
            </h3>
            <p class="mt-2 text-sm text-gray-400">
                Jadwal akan ditampilkan setelah Admin menyusun agenda sidang.
            </p>
        </div>
    @endif

@endsection
