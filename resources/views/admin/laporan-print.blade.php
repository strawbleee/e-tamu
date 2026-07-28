<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Kunjungan Tamu & Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
            margin: 10px;
            background: white;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        p.subtitle {
            text-align: center;
            margin-top: 0;
            color: #666;
            margin-bottom: 15px;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #2563eb;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body onload="window.print()">

    <h2>Laporan Rekapitulasi Kunjungan Tamu & Feedback</h2>
    <p class="subtitle">Dicetak dari sistem e-Tamu pada {{ date('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="10%">Tanggal</th>
                <th width="14%">Nama Tamu</th>
                <th width="12%">Instansi</th>
                <th width="13%">Bidang / Tujuan</th>
                <th width="7%" class="text-center">Status</th>
                <th width="20%">Feedback Layanan</th>
                <th width="20%">Feedback Sistem</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tamus as $index => $tamu)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        @if(!empty($tamu->tanggal_kunjungan))
                            {{ \Carbon\Carbon::parse($tamu->tanggal_kunjungan)->format('d/m/Y') }}
                        @elseif(!empty($tamu->created_at))
                            {{ \Carbon\Carbon::parse($tamu->created_at)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $tamu->nama_lengkap ?? '-' }}</strong></td>
                    <td>{{ $tamu->instansi ?? 'Umum' }}</td>
                    <td>{{ $tamu->keperluan ?? ($tamu->tujuan ?? '-') }}</td>
                    <td class="text-center">{{ ucfirst($tamu->status ?? 'Selesai') }}</td>
                    <td>
                        <span style="font-size: 9.5px;">
                            <strong>Nilai (R/K/I/P):</strong> {{ $tamu->keramahan_pegawai }}/{{ $tamu->kecepatan_pelayanan }}/{{ $tamu->kejelasan_informasi }}/{{ $tamu->kepuasan_keseluruhan }}<br>
                            <strong>Saran:</strong> {{ $tamu->saran ?? '-' }}
                        </span>
                    </td>
                    <td>
                        <span style="font-size: 9.5px;">
                            <strong>Nilai (M/T/K/S):</strong> {{ $tamu->kemudahan_penggunaan }}/{{ $tamu->tampilan_sistem }}/{{ $tamu->kecepatan_sistem }}/{{ $tamu->stabilitas_sistem }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #666;">Tidak ada data laporan yang tersedia untuk dicetak.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>