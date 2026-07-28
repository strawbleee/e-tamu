<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->nullable();
            $table->string('nama_lengkap');
            $table->string('instansi')->nullable();
            $table->string('nomor_hp')->nullable(); // Dibuat nullable agar tidak error jika tidak diisi
            $table->text('keperluan');
            $table->string('bidang')->default('Umum'); // Default ke 'Umum' jika tidak dipilih
            $table->integer('nomor_antrian')->default(0);
            $table->date('tanggal_kunjungan')->useCurrent(); // Otomatis terisi tanggal hari ini jika kosong
            $table->string('status')->default('waiting'); // 'waiting', 'diproses', 'selesai'

            // Relasi ke tabel users (admin) - nullable untuk input mandiri via kiosk
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // -------------------------------------------------------------
            // KOLOM FEEDBACK & KUESIONER KIOSK
            // -------------------------------------------------------------
            
            // Tahap 1: Evaluasi Kualitas Pelayanan (Service Quality)
            $table->integer('keramahan_pegawai')->default(0);
            $table->integer('kecepatan_pelayanan')->default(0);
            $table->integer('kejelasan_informasi')->default(0);
            $table->integer('kepuasan_keseluruhan')->default(0);
            $table->text('saran')->nullable();

            // Tahap 2: Evaluasi Stabilitas & Kinerja Sistem Kiosk
            $table->integer('kemudahan_penggunaan')->default(0);
            $table->integer('tampilan_sistem')->default(0);
            $table->integer('kecepatan_sistem')->default(0);
            $table->integer('stabilitas_sistem')->default(0);

            // -------------------------------------------------------------

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tamu');
    }
};