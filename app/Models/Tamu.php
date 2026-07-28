<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    use HasFactory;

    // Menyesuaikan dengan nama tabel di migration Anda
    protected $table = 'tamu';

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'instansi',
        'nomor_hp',
        'keperluan',
        'bidang',
        'nomor_antrian',
        'tanggal_kunjungan',
        'status',
        'user_id',
        'keramahan_pegawai',
        'kecepatan_pelayanan',
        'kejelasan_informasi',
        'kepuasan_keseluruhan',
        'saran',
        'kemudahan_penggunaan',
        'tampilan_sistem',
        'kecepatan_sistem',
        'stabilitas_sistem',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];
}