<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tamu;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        $totalKunjungan = Tamu::count();
        
        $totalMenunggu = Tamu::where('status', 'like', '%waiting%')
                                   ->orWhere('status', 'like', '%menunggu%')
                                   ->count();
                                
        $totalSelesai = Tamu::where('status', 'like', '%selesai%')
                                    ->orWhere('status', 'like', '%diterima%')
                                    ->orWhere('status', 'like', '%success%')
                                    ->count();

        $tahun = $request->input('tahun', date('Y'));
        $kunjunganPerBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $kunjunganPerBulan[] = Tamu::whereYear('tanggal_kunjungan', $tahun)
                                       ->whereMonth('tanggal_kunjungan', $m)
                                       ->count();
        }

        $statistikStatus = [
            'menunggu' => $totalMenunggu,
            'selesai' => $totalSelesai,
        ];

        // Pastikan variabel ini berisi angka hasil hitung (integer)
        $daftarBidang = ['Sekretariat', 'PSDM', 'PPIK', 'Mutpro', 'PPEK', 'UPT Penkom'];
        $statistikBidang = [];

        foreach ($daftarBidang as $bidang) {
            $statistikBidang[$bidang] = Tamu::where('bidang', 'like', '%' . $bidang . '%')->count();
        }

        return view('admin.statistik', compact(
            'totalKunjungan',
            'totalMenunggu',
            'totalSelesai',
            'kunjunganPerBulan',
            'statistikStatus',
            'statistikBidang',
            'tahun'
        ));
    }
}