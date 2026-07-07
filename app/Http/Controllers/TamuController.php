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

        if (
            str_contains($keperluan, 'surat') ||
            str_contains($keperluan, 'undangan') ||
            str_contains($keperluan, 'proposal') ||
            str_contains($keperluan, 'arsip') ||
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
        
        elseif (
            str_contains($keperluan, 'kinerja') ||
            str_contains($keperluan, 'evaluasi') ||
            str_contains($keperluan, 'skp') ||
            str_contains($keperluan, 'disiplin') ||
            str_contains($keperluan, 'pelanggaran') ||
            str_contains($keperluan, 'hukuman')
        ) {
            $bidang = 'PPEK';
            $kode = 'B';
        } 
        
        elseif (
            str_contains($keperluan, 'pensiun') ||
            str_contains($keperluan, 'resign') ||
            str_contains($keperluan, 'berhenti') ||
            str_contains($keperluan, 'nip') ||
            str_contains($keperluan, 'pemberhentian') ||
            str_contains($keperluan, 'pegawai baru') ||
            str_contains($keperluan, 'cpns') ||
            str_contains($keperluan, 'pppk') ||
            str_contains($keperluan, 'rekrutmen')
        ) {
            $bidang = 'PPIK';
            $kode = 'C';
        } 
        
        elseif (
            str_contains($keperluan, 'mutasi') ||
            str_contains($keperluan, 'pindah') ||
            str_contains($keperluan, 'promosi') ||
            str_contains($keperluan, 'jabatan') ||
            str_contains($keperluan, 'pangkat') ||
            str_contains($keperluan, 'golongan') ||
            str_contains($keperluan, 'kenaikan pangkat') ||
            str_contains($keperluan, 'karir')
        ) {
            $bidang = 'MUTPRO';
            $kode = 'D';
        } 
        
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
            str_contains($keperluan, 'skripsi') ||
            str_contains($keperluan, 'pelatihan') ||
            str_contains($keperluan, 'workshop') ||
            str_contains($keperluan, 'seminar') ||
            str_contains($keperluan, 'kursus')
        ) {
            $bidang = 'Bidang Pengembangan SDM';
            $kode = 'E';
        } 
        
        elseif (
            str_contains($keperluan, 'diklat') ||
            str_contains($keperluan, 'bimtek') ||
            str_contains($keperluan, 'sertifikasi') ||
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
        
        // Format tampilan struk untuk user (Contoh: E-001, C-002)
        $formatNomorAntrian = $kode . '-' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

        // Simpan data murni ke database
        DB::table('tamu')->insert([
            'nik' => $request->nik,
            'nama_lengkap' => $request->nama,
            'instansi' => $request->instansi,
            'nomor_hp' => $request->hp,
            'keperluan' => $request->keperluan, // Tetap menyimpan teks asli ketikan user
            'bidang' => $bidang,
            'nomor_antrian' => $nomorUrut, // Menyimpan angka int murni (1, 2, 3...) sesuai struktur tabel Anda
            'tanggal_kunjungan' => $today,
            'status' => 'waiting',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Simpan data ke session (Ditambahkan formatNomorAntrian untuk halaman informasi)
        session([
            'nomorAntrian'       => $nomorUrut,        // Tetap simpan angka murni untuk kebutuhan feedback kuesioner
            'formatNomorAntrian' => $formatNomorAntrian, // BARU: Menyimpan format berabjad seperti "B-002"
            'bidang'             => $bidang
        ]);

        return view('cetak-struk', [
            'bidang' => $bidang,
            'keperluan' => $request->keperluan,
            'waktu' => $waktuCetak,
            'nomorAntrian' => $formatNomorAntrian
        ]);
    }
}