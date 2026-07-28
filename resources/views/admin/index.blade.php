@extends('layouts.admin-layout') {{-- Sesuaikan dengan layout admin utama Anda --}}

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard Statistik Kunjungan Tamu</h1>

    {{-- Baris Kotak Informasi Statistik --}}
    <div class="row">
        <!-- Total Kunjungan -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Kunjungan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKunjungan }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Menunggu -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu / Proses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistikStatus['menunggu'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Selesai -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Selesai / Diterima</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistikStatus['selesai'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Statistik Berdasarkan Bidang (Contoh Tabel/List) --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Berdasarkan Bidang (Tahun {{ $tahun }})</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @forelse($statistikBidang as $bidang => $total)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $bidang ?: 'Umum / Tidak Ditentukan' }}
                                <span class="badge badge-primary badge-pill">{{ $total }} Tamu</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center">Belum ada data bidang.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection