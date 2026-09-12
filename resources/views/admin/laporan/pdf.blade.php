<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Agenda Sidang — E-Agenda Hakim</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.5px;
            color: #333;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        .kop-surat {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
        }
        .kop-surat h2 {
            margin: 0;
            font-size: 15px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .kop-surat h3 {
            margin: 3px 0 0 0;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .kop-surat p {
            margin: 3px 0 0 0;
            font-size: 8px;
            color: #555;
        }
        .title-section {
            text-align: center;
            margin-bottom: 12px;
        }
        .title-section h4 {
            margin: 0;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
            color: #111;
        }
        .filter-info {
            font-size: 8px;
            margin-bottom: 10px;
            color: #444;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            border-radius: 4px;
        }
        .filter-grid {
            width: 100%;
        }
        .filter-grid td {
            border: none;
            padding: 1px 4px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.data-table th {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 5px;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            font-size: 7.5px;
            color: #334155;
        }
        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 5px;
            vertical-align: top;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            display: inline-block;
            padding: 1px 4px;
            border-radius: 2px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-terjadwal { background-color: #f1f5f9; color: #475569; }
        .badge-berlangsung { background-color: #dbeafe; color: #1d4ed8; }
        .badge-selesai { background-color: #dcfce7; color: #15803d; }
        .badge-ditunda { background-color: #fee2e2; color: #b91c1c; }

        .badge-tinggi { background-color: #fee2e2; color: #b91c1c; }
        .badge-sedang { background-color: #fef9c3; color: #a16207; }
        .badge-rendah { background-color: #dcfce7; color: #15803d; }

        .footer-ttd {
            margin-top: 30px;
            width: 100%;
        }
        .footer-ttd td {
            border: none;
            width: 50%;
            font-size: 8.5px;
        }
    </style>
</head>
<body>

    {{-- Kop Surat Resmi --}}
    <div class="kop-surat">
        <h2>Mahkamah Agung Republik Indonesia</h2>
        <h3>Pengadilan Agama Kabupaten Cirebon</h3>
        <p>Jl. Jenderal Sudirman No. 1A, Sumber, Kabupaten Cirebon | Telp: (0231) 8330606 | Email: pa.cirebon@gmail.com</p>
    </div>

    {{-- Judul Laporan --}}
    <div class="title-section">
        <h4>Laporan Pelaksanaan Agenda Sidang</h4>
    </div>

    {{-- Filter Metadata --}}
    @php
        $statusLabels = [
            'terjadwal'   => 'Belum Dilaksanakan',
            'berlangsung' => 'Sedang Dilaksanakan',
            'selesai'     => 'Selesai Dilaksanakan',
            'ditunda'     => 'Ditunda',
        ];

        $urgencyLabels = [
            'tinggi' => 'Tinggi (Mendesak)',
            'sedang' => 'Sedang (Normal)',
            'rendah' => 'Rendah',
        ];

        $filterActive = false;
    @endphp

    <div class="filter-info">
        <table class="filter-grid">
            <tr>
                <td style="width: 12%; font-weight: bold;">Periode Sidang:</td>
                <td style="width: 38%;">
                    @if(!empty($filters['tanggal_mulai']) || !empty($filters['tanggal_selesai']))
                        {{ !empty($filters['tanggal_mulai']) ? \Carbon\Carbon::parse($filters['tanggal_mulai'])->isoFormat('D MMMM Y') : 'Awal' }}
                        s.d
                        {{ !empty($filters['tanggal_selesai']) ? \Carbon\Carbon::parse($filters['tanggal_selesai'])->isoFormat('D MMMM Y') : 'Akhir' }}
                        @php $filterActive = true; @endphp
                    @else
                        Semua Tanggal
                    @endif
                </td>
                <td style="width: 12%; font-weight: bold;">Status Sidang:</td>
                <td style="width: 38%;">
                    @if(!empty($filters['status_sidang']))
                        {{ $statusLabels[$filters['status_sidang']] ?? ucfirst($filters['status_sidang']) }}
                        @php $filterActive = true; @endphp
                    @else
                        Semua Status
                    @endif
                </td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Hakim Pengawas:</td>
                <td>
                    @if(!empty($filters['id_hakim']))
                        @php
                            $hakimName = \App\Models\Hakim::find($filters['id_hakim'])?->nama_hakim ?? 'N/A';
                            $filterActive = true;
                        @endphp
                        {{ $hakimName }}
                    @else
                        Semua Hakim
                    @endif
                </td>
                <td style="font-weight: bold;">Tingkat Urgensi:</td>
                <td>
                    @if(!empty($filters['tingkat_urgensi']))
                        {{ $urgencyLabels[$filters['tingkat_urgensi']] ?? ucfirst($filters['tingkat_urgensi']) }}
                        @php $filterActive = true; @endphp
                    @else
                        Semua Urgensi
                    @endif
                </td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Waktu Cetak:</td>
                <td colspan="3">{{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB</td>
            </tr>
        </table>
    </div>

    {{-- Main Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%;" class="text-center">No</th>
                <th style="width: 13%;">Nomor Perkara</th>
                <th style="width: 12%;">Jenis Perkara</th>
                <th style="width: 15%;">Hakim Pengawas</th>
                <th style="width: 8%;" class="text-center">Urgensi</th>
                <th style="width: 5%;" class="text-center">Lama</th>
                <th style="width: 5%;" class="text-center">Pihak</th>
                <th style="width: 8%;" class="text-center">Nilai SAW</th>
                <th style="width: 5%;" class="text-center">Rank</th>
                <th style="width: 15%;">Waktu & Tempat</th>
                <th style="width: 11%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @if($laporanData->isNotEmpty())
                @foreach($laporanData as $idx => $jadwal)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td style="font-weight: bold;">{{ $jadwal->perkara->nomor_perkara ?? '-' }}</td>
                        <td>{{ $jadwal->perkara->jenis_perkara ?? '-' }}</td>
                        <td>{{ $jadwal->hakim->nama_hakim ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge badge-{{ $jadwal->perkara->tingkat_urgensi ?? 'rendah' }}">
                                {{ ucfirst($jadwal->perkara->tingkat_urgensi ?? 'rendah') }}
                            </span>
                        </td>
                        <td class="text-center">{{ $jadwal->perkara->lama_perkara ?? 0 }} hari</td>
                        <td class="text-center">{{ $jadwal->perkara->jumlah_pihak ?? 0 }} org</td>
                        <td class="text-center">
                            {{ $jadwal->hasilPerhitungan ? number_format($jadwal->hasilPerhitungan->nilai_prioritas, 4) : '-' }}
                        </td>
                        <td class="text-center" style="font-weight: bold;">
                            {{ $jadwal->hasilPerhitungan ? '#' . $jadwal->hasilPerhitungan->ranking : '-' }}
                        </td>
                        <td>
                            {{ $jadwal->tanggal_sidang?->isoFormat('D MMM Y') ?? '-' }}<br>
                            Jam {{ $jadwal->jam_sidang ?? '-' }} - {{ $jadwal->jam_selesai ?? '-' }} (R. {{ $jadwal->ruang_sidang ?? '-' }})
                        </td>
                        <td class="text-center">
                            <span class="badge badge-{{ $jadwal->status_sidang }}">
                                {{ $statusLabels[$jadwal->status_sidang] ?? ucfirst($jadwal->status_sidang) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="11" class="text-center" style="padding: 15px; font-style: italic; color: #666;">
                        Tidak ada data agenda sidang yang sesuai dengan filter pencarian.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- Tanda Tangan Dokumen Laporan --}}
    <table class="footer-ttd">
        <tr>
            <td>
                {{-- Left side placeholder if needed --}}
            </td>
            <td style="text-align: right; padding-right: 40px;">
                <p>Sumber, {{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('D MMMM Y') }}</p>
                <p style="margin-bottom: 50px;">Panitera Pengadilan Agama Kab. Cirebon</p>
                <p style="font-weight: bold; text-decoration: underline;">H. M. Kholil, S.H., M.H.</p>
                <p style="margin-top: 1px;">NIP. 197003051995031001</p>
            </td>
        </tr>
    </table>

</body>
</html>
