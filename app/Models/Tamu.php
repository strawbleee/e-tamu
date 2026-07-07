<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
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
        'status'
    ];

    public $timestamps = true;
}