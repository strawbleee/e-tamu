<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;

/*
|--------------------------------------------------------------------------
| Halaman Utama & Form Registrasi
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('splash');
});

Route::get('/landing', function () {
    return view('landing');
});

Route::get('/form', function () {
    return view('form');
});

Route::post('/cetak-struk', [TamuController::class, 'store']);

Route::get('/cetak-struk', function () {
    return redirect('/landing');
});

/*
|--------------------------------------------------------------------------
| Informasi Antrian
|--------------------------------------------------------------------------
*/
Route::get('/informasi', function () {
    return view('informasi');
});

/*
|--------------------------------------------------------------------------
| Alur Kuesioner & Feedback Tamu (VALIDASI & CEK NOMOR)
|--------------------------------------------------------------------------
*/
Route::get('/feedback', function () {
    return view('feedback');
});

Route::post('/feedback/cek', function (Request $request) {
    $nomorRaw = strtoupper(trim($request->nomor_antrian)); // Misal user input "B-002" atau "B-2"

    if (empty($nomorRaw)) {
        return back()->with('error', 'Nomor antrian wajib diisi.');
    }

    // 1. Ambil huruf kodenya saja (A, B, C, D, E, F)
    $kodeHuruf = preg_replace('/[^A-F]/', '', $nomorRaw);

    // 2. Ekstrak angka murninya saja dan PAKSA KE INTEGER
    $nomorAngka = (int) preg_replace('/\D/', '', $nomorRaw);

    // Pemetaan kode huruf ke nama bidang yang sesuai dengan database
    $petaBidang = [
        'A' => 'SEKRETARIAT',
        'B' => 'PPEK',
        'C' => 'PPIK',
        'D' => 'MUTPRO',
        'E' => 'Bidang Pengembangan SDM',
        'F' => 'UPT PENKOM',
    ];

    $bidang = $petaBidang[$kodeHuruf] ?? null;

    if (!$bidang || empty($nomorAngka)) {
        return back()->with('error', 'Format nomor antrian tidak valid. Gunakan format seperti contoh (A-001, B-010).');
    }

    // Cek keberadaan nomor berdasarkan Angka murni DAN nama Bidang khusus HARI INI
    $valid = DB::table('tamu')
        ->where('nomor_antrian', $nomorAngka)
        ->where('bidang', $bidang)
        ->where('tanggal_kunjungan', date('Y-m-d'))
        ->first();

    if (!$valid) {
        return back()->with('error', 'Nomor antrian tidak ditemukan atau tidak berkunjung hari ini.');
    }

    if ($valid->status === 'selesai') {
        return back()->with('error', 'Nomor antrian ini sudah pernah mengisi kuesioner.');
    }

    // Simpan data ke session menggunakan ID unik tamu agar update kuesioner super akurat
    session([
        'idTamu' => $valid->id,
        'nomorAntrian' => $nomorAngka
    ]);

    return redirect('/feedback-layanan');
});

/*
|--------------------------------------------------------------------------
| KUESIONER TAHAP 1: FEEDBACK LAYANAN
|--------------------------------------------------------------------------
*/
Route::get('/feedback-layanan', function () {
    return view('feedback-layanan');
});

Route::post('/feedback-layanan', function (Request $request) {
    $idTamu = session('idTamu');

    if (!$idTamu) {
        return redirect('/feedback')->with('error', 'Sesi Anda telah berakhir.');
    }

    DB::table('tamu')
        ->where('id', $idTamu)
        ->update([
            'keramahan_pegawai'    => $request->input('keramahan', 0),
            'kecepatan_pelayanan'  => $request->input('kecepatan', 0), 
            'kejelasan_informasi'  => $request->input('kejelasan', 0),
            'kepuasan_keseluruhan' => $request->input('kepuasan', 0),
            'saran'                => $request->input('saran'), 
            'updated_at'           => now(),
        ]);

    return redirect('/feedback-sistem'); 
});

/*
|--------------------------------------------------------------------------
| KUESIONER TAHAP 2: FEEDBACK SISTEM (SELESAI)
|--------------------------------------------------------------------------
*/
Route::get('/feedback-sistem', function () {
    return view('feedback-sistem');
});

Route::post('/feedback-sistem', function (Request $request) {
    $idTamu = session('idTamu');

    if (!$idTamu) {
        return redirect('/feedback')->with('error', 'Sesi Anda telah berakhir.');
    }

    DB::table('tamu')
        ->where('id', $idTamu)
        ->update([
            'kemudahan_penggunaan' => $request->input('kemudahan_sistem', 0), 
            'tampilan_sistem'      => $request->input('tampilan_sistem', 0),  
            'kecepatan_sistem'     => $request->input('kecepatan_sistem', 0), 
            'stabilitas_sistem'    => $request->input('stabilitas_sistem', 0),
            'status'               => 'selesai', 
            'updated_at'           => now(),
        ]);

    session()->forget(['idTamu', 'nomorAntrian']);

    return redirect('/terima-kasih'); 
});

/*
|--------------------------------------------------------------------------
| Halaman Terima Kasih
|--------------------------------------------------------------------------
*/
Route::get('/terima-kasih', function () {
    return view('terima-kasih');
});

/*
|--------------------------------------------------------------------------
| Halaman Panel Admin & Dashboard Utama (BAGIAN BARU & SUDAH DISINKRONKAN)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Jalur Utama Dashboard Admin
    Route::get('/dashboard', [TamuController::class, 'index'])->name('dashboard');
    
    // Jalur Menu Navigasi Sidebar
    Route::get('/tamu', [TamuController::class, 'index'])->name('tamu.index');
    Route::get('/kunjungan-hari-ini', [TamuController::class, 'index'])->name('kunjungan.hari-ini');
    Route::get('/jadwal', [TamuController::class, 'index'])->name('jadwal.index');
    Route::get('/laporan', [TamuController::class, 'index'])->name('laporan.index');
    Route::get('/statistik', [TamuController::class, 'index'])->name('statistik');
    Route::get('/pengaturan', [TamuController::class, 'index'])->name('pengaturan');
});

// Endpoint internal API yang dipanggil oleh fetch() JavaScript di halaman dashboard admin
Route::get('/api/v1/admin/rekap', [TamuController::class, 'rekapApi']);

// Proses Logout
Route::post('/logout', function () { 
    auth()->logout();
    return redirect('/'); 
})->name('logout');