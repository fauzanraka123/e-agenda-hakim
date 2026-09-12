@extends('layouts.hakim')

@section('title', 'Dashboard Hakim')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Welcome Banner --}}
    <div class="mb-6 overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 p-6 text-white shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-200 text-sm font-medium">Selamat datang,</p>
                <h2 class="mt-1 text-2xl font-bold">{{ auth()->user()->name }}</h2>
                <p class="mt-1 text-blue-200 text-sm">
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB
                </p>
            </div>
            <div class="hidden sm:block text-right">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-sm font-medium text-white">
                    <span class="h-2 w-2 rounded-full bg-green-400"></span>
                    {{ auth()->user()->jabatan ?? 'Hakim' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-6">

        {{-- Sidang Hari Ini --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700">Hari ini</span>
            </div>
            <p class="mt-4 text-3xl font-bold text-gray-900">{{ $stats['sidang_hari_ini'] }}</p>
            <p class="mt-0.5 text-sm text-gray-500">Sidang Hari Ini</p>
        </div>

        {{-- Sidang Mendatang --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600">Mendatang</span>
            </div>
            <p class="mt-4 text-3xl font-bold text-gray-900">{{ $stats['sidang_mendatang'] }}</p>
            <p class="mt-0.5 text-sm text-gray-500">Sidang Mendatang</p>
        </div>

        {{-- Sidang Selesai --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">Selesai</span>
            </div>
            <p class="mt-4 text-3xl font-bold text-gray-900">{{ $stats['sidang_selesai'] }}</p>
            <p class="mt-0.5 text-sm text-gray-500">Sidang Selesai</p>
        </div>

    </div>

    {{-- Agenda Hari Ini --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Agenda Hari Ini</h3>
                <p class="text-sm text-gray-400">{{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('D MMMM Y') }}</p>
            </div>
            <a href="{{ route('hakim.agenda.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-700 transition">
                Lihat semua →
            </a>
        </div>

        @if ($agendaHariIni->isNotEmpty())
            <div class="space-y-3">
                @foreach ($agendaHariIni as $jadwal)
                    <div class="flex items-start justify-between rounded-lg border border-gray-100 p-3 hover:bg-gray-50 transition">
                        <div class="flex-1">
                            <div class="flex items-baseline gap-2">
                                <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700">
                                    {{ $jadwal->jam_sidang ?? 'TBD' }} - {{ $jadwal->jam_selesai ?? 'TBD' }}
                                </span>
                                <p class="text-sm font-medium text-gray-900">{{ $jadwal->perkara->nomor_perkara ?? '-' }}</p>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Ruang: <span class="font-medium">{{ $jadwal->ruang_sidang ?? '-' }}</span>
                            </p>
                        </div>
                        <span class="inline-flex items-center rounded-full
                            @if ($jadwal->status_sidang === 'berlangsung')
                                bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700
                            @elseif ($jadwal->status_sidang === 'terjadwal')
                                bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700
                            @else
                                bg-gray-50 px-2.5 py-0.5 text-xs font-medium text-gray-700
                            @endif
                        ">
                            {{ ucfirst(str_replace('_', ' ', $jadwal->status_sidang)) ?? 'N/A' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex h-48 items-center justify-center rounded-xl border-2 border-dashed border-gray-100">
                <div class="text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="mt-2 text-sm font-medium text-gray-500">Belum ada jadwal sidang hari ini</p>
                    <p class="text-xs text-gray-400 mt-1">Jadwal akan muncul setelah Admin menyusun agenda</p>
                </div>
            </div>
        @endif
    </div>

@endsection
