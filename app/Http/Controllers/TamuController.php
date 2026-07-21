<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TamuController extends Controller
{
    public function store(Request $request)
    {
        // Paksa input keperluan menjadi huruf kecil semua agar pencarian akurat
        $keperluan = strtolower(trim($request->keperluan));

        // Inisialisasi variabel kosong, penentuan mutlak ada di blok IF-ELSE
        $bidang = '';
        $kode = '';

        // 1. PPIK (ID: 1) -> Kode: C
        if (
            str_contains($keperluan, 'cpns') ||
            str_contains($keperluan, 'pppk') ||
            str_contains($keperluan, 'pengadaan') ||
            str_contains($keperluan, 'rekrutmen') ||
            str_contains($keperluan, 'seleksi') ||
            str_contains($keperluan, 'formasi') ||
            str_contains($keperluan, 'pegawai baru') ||
            str_contains($keperluan, 'nip') ||
            str_contains($keperluan, 'siasn') ||
            str_contains($keperluan, 'presensi') ||
            str_contains($keperluan, 'simpeg') ||
            str_contains($keperluan, 'smart') ||
            str_contains($keperluan, 'myasn') ||
            str_contains($keperluan, 'renbut rencana kebutuhan') ||
            str_contains($keperluan, 'pensiun')
        ) {
            $bidang = 'PPIK';
            $kode = 'C';
        } 
        
        // 2. MUTPRO (ID: 2) -> Kode: D
        elseif (
            str_contains($keperluan, 'mutasi internal') ||
            str_contains($keperluan, 'mutasi antar instansi') ||
            str_contains($keperluan, 'jabatan fungsional') ||
            str_contains($keperluan, 'kenaikan pangkat') ||
            str_contains($keperluan, 'peninjauan masa kerja prak') ||
            str_contains($keperluan, 'pengangkatan dalam jabatan pimpinan tinggi pratama') ||
            str_contains($keperluan, 'administrasi')
        ) {
            $bidang = 'MUTPRO';
            $kode = 'D';
        } 

        // 3. PPEK (ID: 3) -> Kode: B
        elseif (
            str_contains($keperluan, 'kinerja') ||
            str_contains($keperluan, 'evaluasi') ||
            str_contains($keperluan, 'skp') ||
            str_contains($keperluan, 'absensi') ||
            str_contains($keperluan, 'nilai') ||
            str_contains($keperluan, 'rapor') ||
            str_contains($keperluan, 'disiplin') ||
            str_contains($keperluan, 'pelanggaran') ||
            str_contains($keperluan, 'hukuman disiplin') ||
            str_contains($keperluan, 'tapera') ||
            str_contains($keperluan, 'lhkpn cuti') ||
            str_contains($keperluan, 'pembinaan') ||
            str_contains($keperluan, 'izin perceraian') ||
            str_contains($keperluan, 'karis') ||
            str_contains($keperluan, 'kasus') ||
            str_contains($keperluan, 'kartu asn') ||
            str_contains($keperluan, 'slks') ||
            str_contains($keperluan, 'pidana')
        ) {
            $bidang = 'PPEK';
            $kode = 'B';
        } 
        
        // 4. Bidang Pengembangan SDM (ID: 4) -> Kode: E
        elseif (
            str_contains($keperluan, 'pengembangan sdm') ||
            str_contains($keperluan, 'sumber daya manusia') ||
            str_contains($keperluan, 'hrd') ||
            str_contains($keperluan, 'tugas belajar') ||
            str_contains($keperluan, 'izin belajar') ||
            str_contains($keperluan, 'kuliah') ||
            str_contains($keperluan, 'beasiswa') ||
            str_contains($keperluan, 'gelar akademik') ||
            str_contains($keperluan, 'ijazah') ||
            str_contains($keperluan, 'pencantuman gelar') ||
            str_contains($keperluan, 'prakerin') ||
            str_contains($keperluan, 'pelatihan') ||
            str_contains($keperluan, 'workshop') ||
            str_contains($keperluan, 'pendidikan asn') ||
            str_contains($keperluan, 'ujian kedinasan') ||
            str_contains($keperluan, 'uji kompetensi jabatan fungsional') ||
            str_contains($keperluan, 'si jari akpk') ||
            str_contains($keperluan, 'lapor pelatihan') ||
            str_contains($keperluan, 'kamis belajar misbela') ||
            str_contains($keperluan, 'orientasi pppk') ||
            str_contains($keperluan, 'pelatihan dasar latsar cpns')
        ) {
            $bidang = 'Bidang Pengembangan SDM';
            $kode = 'E';
        } 
        
        // 5. UPT Penkom (ID: 5) -> Kode: F
        elseif (
            str_contains($keperluan, 'diklat') ||
            str_contains($keperluan, 'bimtek') ||
            str_contains($keperluan, 'seminar') ||
            str_contains($keperluan, 'sertifikasi') ||
            str_contains($keperluan, 'kursus') ||
            str_contains($keperluan, 'training') ||
            str_contains($keperluan, 'assessment') ||
            str_contains($keperluan, 'uji kompetensi') ||
            str_contains($keperluan, 'ukom') ||
            str_contains($keperluan, 'talent pool') ||
            str_contains($keperluan, 'profiling') ||
            str_contains($keperluan, 'tes potensi') ||        
            str_contains($keperluan, 'psikotes')
        ) {
            $bidang = 'UPT PENKOM';
            $kode = 'F';
        } 

        // 6. Sekretariat (ID: 6) -> Kode: A
        elseif (
            str_contains($keperluan, 'surat') ||
            str_contains($keperluan, 'undangan') ||
            str_contains($keperluan, 'proposal') ||
            str_contains($keperluan, 'arsip') ||
            str_contains($keperluan, 'agenda') ||
            str_contains($keperluan, 'legalisir') ||
            str_contains($keperluan, 'keuangan') ||
            str_contains($keperluan, 'perencanaan') ||
            str_contains($keperluan, 'penelitian') ||
            str_contains($keperluan, 'magang') ||
            str_contains($keperluan, 'pkl') ||
            str_contains($keperluan, 'siswa') ||
            str_contains($keperluan, 'mahasiswa')
        ) {
            $bidang = 'SEKRETARIAT';
            $kode = 'A';
        }
        
        // FALLBACK ELSE: Jika tidak ada kata kunci yang cocok, otomatis masuk ke Sekretariat
        else {
            $bidang = 'SEKRETARIAT';
            $kode = 'A';
        }

        $today = date('Y-m-d');
        $waktuCetak = now()->format('d-m-Y H:i:s');

        // Ambil nomor urut antrian tertinggi pada bidang hasil filter di atas khusus hari ini
        $last = DB::table('tamu')
            ->where('bidang', $bidang)
            ->where('tanggal_kunjungan', $today)
            ->max('nomor_antrian');

        $nomorUrut = $last ? $last + 1 : 1;
        
        // Format tampilan struk untuk user (Contoh: B-001, C-002)
        $formatNomorAntrian = $kode . '-' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

        // Amankan proses simpan data ke database dengan Transaction
        DB::transaction(function () use ($request, $bidang, $nomorUrut, $today) {
            DB::table('tamu')->insert([
                'nik'               => $request->nik,
                'nama_lengkap'      => $request->nama,
                'instansi'          => $request->instansi,
                'nomor_hp'          => $request->hp,
                'keperluan'         => $request->keperluan, 
                'bidang'            => $bidang,
                'nomor_antrian'     => $nomorUrut, 
                'tanggal_kunjungan' => $today,
                'status'            => 'waiting',
                'user_id'           => auth()->check() ? auth()->id() : null,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        });

        // Simpan data ke session & amankan session agar admin tidak terpental
        session([
            'nomorAntrian'       => $nomorUrut,        
            'formatNomorAntrian' => $formatNomorAntrian, 
            'bidang'             => $bidang
        ]);
        session()->save();

        return view('cetak-struk', [
            'bidang'       => $bidang,
            'keperluan'    => $request->keperluan,
            'waktu'        => $waktuCetak,
            'nomorAntrian' => $formatNomorAntrian
        ]);
    }

    public function index()
    {
        $dataTamu = DB::table('tamu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('dataTamu'));
    }

    public function rekapApi()
    {
        $today = date('Y-m-d');

        $totalTamu = DB::table('tamu')->where('tanggal_kunjungan', $today)->count();
        $selesai   = DB::table('tamu')->where('tanggal_kunjungan', $today)->where('status', 'selesai')->count();
        $antrian   = DB::table('tamu')->where('tanggal_kunjungan', $today)->where('status', 'waiting')->count();
        $feedback  = DB::table('tamu')->where('tanggal_kunjungan', $today)->whereNotNull('updated_at')->count(); 

        $tamuTerbaru = DB::table('tamu')
            ->where('tanggal_kunjungan', $today)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $kode = 'A';
                if ($item->bidang == 'PPEK') $kode = 'B';
                elseif ($item->bidang == 'PPIK') $kode = 'C';
                elseif ($item->bidang == 'MUTPRO') $kode = 'D';
                elseif ($item->bidang == 'Bidang Pengembangan SDM') $kode = 'E';
                elseif ($item->bidang == 'UPT PENKOM') $kode = 'F';

                return [
                    'kode_antrian'  => $kode,
                    'nomor_antrian' => str_pad($item->nomor_antrian, 3, '0', STR_PAD_LEFT),
                    'nama'          => $item->nama_lengkap,
                    'instansi'      => $item->instansi,
                    'bidang'        => $item->bidang,
                    'jam_masuk'     => date('H:i', strtotime($item->created_at)),
                    'status'        => $item->status == 'waiting' ? 'antrian' : 'selesai'
                ];
            });

        return response()->json([
            'total_tamu'    => $totalTamu,
            'total_selesai' => $selesai,
            'total_antrian' => $antrian,
            'total_feedback' => $feedback,
            'tamu_terbaru'  => $tamuTerbaru
        ]);
    }
}