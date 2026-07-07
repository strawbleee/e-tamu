<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TamuControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);

        DB::purge('sqlite');

        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->nullable();
            $table->string('nama_lengkap')->nullable();
            $table->string('instansi')->nullable();
            $table->string('nomor_hp')->nullable();
            $table->string('keperluan')->nullable();
            $table->string('bidang')->nullable();
            $table->integer('nomor_antrian')->default(0);
            $table->date('tanggal_kunjungan')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    public function test_antrean_di_hari_baru_mulai_dari_001(): void
    {
        DB::table('tamu')->insert([
            'nik' => 'old',
            'nama_lengkap' => 'Tamu Lama',
            'instansi' => 'Instansi',
            'nomor_hp' => '0812',
            'keperluan' => 'Surat',
            'bidang' => 'SEKRETARIAT',
            'nomor_antrian' => 10,
            'tanggal_kunjungan' => now()->subDay()->toDateString(),
            'status' => 'waiting',
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);

        $response = $this->post('/cetak-struk', [
            'nik' => 'new',
            'nama' => 'Tamu Baru',
            'instansi' => 'Instansi',
            'hp' => '0813',
            'keperluan' => 'Surat Keterangan',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('tamu', [
            'nik' => 'new',
            'nomor_antrian' => 1,
            'tanggal_kunjungan' => now()->toDateString(),
        ]);
    }
}
