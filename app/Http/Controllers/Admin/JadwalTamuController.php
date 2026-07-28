<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalTamuController extends Controller
{
    /**
     * Tampilkan halaman daftar jadwal tamu dengan fitur pencarian & filter.
     */
    public function index(Request $request)
    {
        $query = DB::table('jadwal_tamu');

        // Filter berdasarkan Nama Tamu atau Instansi
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_tamu', 'LIKE', "%{$search}%")
                  ->orWhere('instansi', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasarkan Tanggal Pelaksanaan
        if ($request->has('tanggal') && !empty($request->tanggal)) {
            $query->whereDate('waktu_pelaksanaan', $request->tanggal);
        }

        // Urutkan dari yang terbaru dan gunakan paginasi (misal 10 per halaman)
        $jadwalTamu = $query->orderBy('waktu_pelaksanaan', 'desc')->paginate(10);

        // Pertahankan query string pada pagination
        $jadwalTamu->appends($request->all());

        return view('admin.jadwal-tamu', compact('jadwalTamu'));
    }

    /**
     * Menyimpan data jadwal tamu baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama_tamu' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'tujuan' => 'required|string',
            'waktu_pelaksanaan' => 'required|date',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
        ]);

        // 2. Simpan ke database menggunakan Query Builder
        DB::table('jadwal_tamu')->insert([
            'nama_tamu' => $request->nama_tamu,
            'instansi' => $request->instansi,
            'tujuan' => $request->tujuan,
            'waktu_pelaksanaan' => $request->waktu_pelaksanaan,
            'status' => 'Terjadwal', // Status default
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Redirect kembali ke halaman jadwal dengan pesan sukses
        return redirect()->route('admin.jadwal')->with('success', 'Jadwal tamu berhasil ditambahkan!');
    }
}