<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\StatistikController;
use App\Http\Controllers\Admin\JadwalTamuController;
use App\Http\Controllers\Admin\PengaturanController;

/*
|--------------------------------------------------------------------------
| Halaman Utama & Form Registrasi (Front-end / Kiosk)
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

Route::post('/cetak-struk', [TamuController::class, 'store'])->name('tamu.store');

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
    $nomorRaw = strtoupper(trim($request->nomor_antrian)); 

    if (empty($nomorRaw)) {
        return back()->with('error', 'Nomor antrian wajib diisi.');
    }

    $kodeHuruf = preg_replace('/[^A-F]/', '', $nomorRaw);
    $nomorAngka = (int) preg_replace('/\D/', '', $nomorRaw);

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

    $valid = DB::table('tamu')
        ->where('nomor_antrian', $nomorAngka)
        ->where('bidang', $bidang)
        ->where(function($q) {
            $q->whereDate('tanggal_kunjungan', date('Y-m-d'))
              ->orWhereDate('created_at', date('Y-m-d'));
        })
        ->first();

    if (!$valid) {
        return back()->with('error', 'Nomor antrian tidak ditemukan atau tidak berkunjung hari ini.');
    }

    if ($valid->status === 'selesai') {
        return back()->with('error', 'Nomor antrian ini sudah pernah mengisi kuesioner.');
    }

    session([
        'idTamu' => $valid->id,
        'nomorAntrian' => $nomorAngka
    ]);

    return redirect('/feedback-layanan');
});

/*
|--------------------------------------------------------------------------
| KUESIONER TAHAP 1 & 2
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

Route::get('/terima-kasih', function () {
    return view('terima-kasih');
});

/*
|--------------------------------------------------------------------------
| Halaman Panel Admin & Dashboard (Autentikasi & Proteksi)
|--------------------------------------------------------------------------
*/

Route::match(['get', 'post'], '/login', function () {
    return redirect()->route('login');
});

Route::get('/login-admin', function () {
    $angka1 = rand(1, 10);
    $angka2 = rand(1, 10);
    
    session(['captcha_hasil' => $angka1 + $angka2]);

    return view('admin.login', [
        'captcha_teks' => "$angka1 + $angka2 = ?"
    ]);
})->name('login');

Route::post('/login-admin', function (Request $request) {
    $request->validate([
        'captcha' => 'required|numeric',
    ], [
        'captcha.required' => 'Captcha wajib diisi untuk keamanan.',
        'captcha.numeric'  => 'Input captcha harus berupa angka.',
    ]);

    if ((int)$request->input('captcha') !== session('captcha_hasil')) {
        return back()->withErrors(['captchaError' => 'Jawaban Captcha salah, silahkan coba lagi.'])->withInput();
    }

    session()->forget('captcha_hasil');

    $credentials = $request->only('username', 'password');

    if (auth()->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'username' => 'Username atau password yang dimasukkan salah.',
    ])->withInput();
})->name('login.proses');

// Grup Panel Admin (Dilindungi Middleware Auth)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    
    Route::get('/dashboard', [TamuController::class, 'index'])->name('dashboard');
    Route::get('/arsip', [TamuController::class, 'arsip'])->name('arsip');
    Route::get('/data-tamu', [TamuController::class, 'arsip'])->name('data-tamu');

    Route::get('/kunjungan-hari-ini', [TamuController::class, 'kunjunganHariIni'])->name('kunjungan-hari-ini');

    Route::get('/api/realtime-dashboard', [TamuController::class, 'rekapApi'])->name('api.realtime');

    // Route Jadwal Tamu (Terhubung ke JadwalTamuController)
    Route::get('/jadwal-tamu', [JadwalTamuController::class, 'index'])->name('jadwal');
    Route::post('/jadwal-tamu/store', [JadwalTamuController::class, 'store'])->name('jadwal.store');
    
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan-print', [LaporanController::class, 'print'])->name('laporan.print');
    Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');

    // Route Pengaturan Manajemen Akun (Terhubung ke PengaturanController)
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan/store', [PengaturanController::class, 'store'])->name('pengaturan.store');
    Route::delete('/pengaturan/hapus/{id}', [PengaturanController::class, 'destroy'])->name('pengaturan.destroy');
    
    // Statistik Kunjungan (Terhubung ke StatistikController)
    Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik');
});

// Logout
Route::post('/logout', function (Request $request) { 
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');