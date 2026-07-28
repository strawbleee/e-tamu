<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TamuController extends Controller
{
    // Mapping tunggal untuk Bidang -> Kode Antrian
    private const MAP_KODE = [
        'SEKRETARIAT'             => 'A',
        'PPEK'                    => 'B',
        'PPIK'                    => 'C',
        'MUTPRO'                  => 'D',
        'Bidang Pengembangan SDM' => 'E',
        'UPT PENKOM'              => 'F',
    ];

    /**
     * Halaman Kunjungan Hari Ini (Admin)
     */
    public function kunjunganHariIni()
    {
        $today = Carbon::today()->toDateString();

        // Ambil data kunjungan khusus hari ini
        $kunjunganHariIni = DB::table('tamu')
            ->where(function($q) use ($today) {
                $q->whereDate('tanggal_kunjungan', $today)
                  ->orWhereDate('created_at', $today);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Fallback jika belum ada data hari ini agar tabel tidak kosong saat pengetesan
        if ($kunjunganHariIni->isEmpty()) {
            $kunjunganHariIni = DB::table('tamu')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Hitung Statistik Kunjungan
        $totalAntrian = $kunjunganHariIni->count();

        $selesai = $kunjunganHariIni->filter(function($item) {
            $status = strtolower($item->status ?? '');
            return in_array($status, ['selesai', 'completed', 'approved']);
        })->count();

        $menunggu = $kunjunganHariIni->filter(function($item) {
            $status = strtolower($item->status ?? 'waiting');
            return in_array($status, ['waiting', 'menunggu', 'pending', '']);
        })->count();

        return view('admin.kunjungan-hari-ini', compact(
            'kunjunganHariIni',
            'totalAntrian',
            'selesai',
            'menunggu'
        ));
    }

    /**
     * Menyimpan data tamu baru dari Kiosk / Form Registrasi
     */
    public function store(Request $request)
    {
        $keperluan = strtolower(trim($request->keperluan ?? ''));

        // Tentukan bidang berdasarkan kata kunci
        $bidang = $this->determineBidang($keperluan);
        $kode   = self::MAP_KODE[$bidang] ?? 'A';

        $today = date('Y-m-d');
        $waktuCetak = now()->format('d-m-Y H:i:s');
        
        $nomorUrut = 1;

        // Transaction untuk mencegah bentrok nomor antrian
        DB::transaction(function () use ($request, $bidang, $today, &$nomorUrut) {
            $last = DB::table('tamu')
                ->where('bidang', $bidang)
                ->where(function($q) use ($today) {
                    $q->whereDate('tanggal_kunjungan', $today)
                      ->orWhereDate('created_at', $today);
                })
                ->lockForUpdate()
                ->max('nomor_antrian');

            $nomorUrut = $last ? $last + 1 : 1;

            DB::table('tamu')->insert([
                'nik'               => $request->nik,
                'nama_lengkap'      => $request->nama ?? $request->nama_lengkap,
                'instansi'          => $request->instansi ?? 'Umum',
                'nomor_hp'          => $request->hp ?? $request->nomor_hp,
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

        $formatNomorAntrian = $kode . '-' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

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

    /**
     * Tampilan Halaman Dashboard Admin
     */
    public function index()
    {
        $today = date('Y-m-d');

        $totalTamu = DB::table('tamu')->count();

        $tamuMenunggu = DB::table('tamu')
            ->whereIn('status', ['waiting', 'menunggu', 'pending', ''])
            ->orWhereNull('status')
            ->count();

        $tamuSelesai = DB::table('tamu')
            ->whereIn('status', ['selesai', 'completed', 'approved'])
            ->count();

        $aktivitasTerbaru = DB::table('tamu')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('totalTamu', 'tamuMenunggu', 'tamuSelesai', 'aktivitasTerbaru'));
    }

    /**
     * Arsip Data Tamu
     */
    public function arsip(Request $request)
    {
        $search = $request->input('search');

        $query = DB::table('tamu')->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('instansi', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $daftarTamu = $query->paginate(10);

        return view('admin.Data-tamu', compact('daftarTamu'));
    }

    /**
     * API Realtime Dashboard & Data Grafik
     */
    public function rekapApi()
    {
        // Total Statistik Cards
        $totalTamu = DB::table('tamu')->count();

        $tamuMenunggu = DB::table('tamu')
            ->whereIn('status', ['waiting', 'menunggu', 'pending', ''])
            ->orWhereNull('status')
            ->count();

        $tamuSelesai = DB::table('tamu')
            ->whereIn('status', ['selesai', 'completed', 'approved'])
            ->count();

        // Aktivitas Terbaru
        $aktivitasTerbaru = DB::table('tamu')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return [
                    'nama'       => $item->nama_lengkap ?? $item->nama ?? 'Tamu',
                    'instansi'   => $item->instansi ?? 'Umum',
                    'created_at' => $item->created_at ? date('H:i', strtotime($item->created_at)) : '-',
                ];
            });

        // --- OPSI 1: HITUNG HARIAN (7 HARI TERAKHIR) ---
        $hariIndo = [
            'Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa',
            'Wed' => 'Rabu',   'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu'
        ];

        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayEnglish = date('D', strtotime($date));
            $dayName = $hariIndo[$dayEnglish] ?? $dayEnglish;

            $count = DB::table('tamu')
                ->where(function($q) use ($date) {
                    $q->whereDate('created_at', $date)
                      ->orWhereDate('tanggal_kunjungan', $date);
                })
                ->count();

            $chartLabels[] = $dayName;
            $chartValues[] = $count;
        }

        // --- OPSI 2: FALLBACK AUTOMATIS BILA DATA 7 HARI TERAKHIR BERNILAI 0 ---
        // Jika hasil hitung harian kosong semua, otomatis ubah grafik jadi rekap per Bidang!
        if (array_sum($chartValues) === 0) {
            $daftarBidang = [
                'SEKRETARIAT' => 'Sekretariat',
                'PPEK'        => 'PPEK',
                'PPIK'        => 'PPIK',
                'MUTPRO'      => 'MUTPRO',
                'SDM'         => 'SDM',
                'PENKOM'      => 'PENKOM'
            ];

            $chartLabels = [];
            $chartValues = [];

            foreach ($daftarBidang as $kode => $label) {
                $keyQuery = $kode === 'SDM' ? 'Bidang Pengembangan SDM' : ($kode === 'PENKOM' ? 'UPT PENKOM' : $kode);
                
                $count = DB::table('tamu')
                    ->where('bidang', 'like', "%{$keyQuery}%")
                    ->count();

                $chartLabels[] = $label;
                $chartValues[] = $count;
            }
        }

        return response()->json([
            'totalTamu'        => $totalTamu,
            'tamuMenunggu'     => $tamuMenunggu,
            'tamuSelesai'      => $tamuSelesai,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'chartLabels'      => $chartLabels,
            'chartValues'      => $chartValues,
        ]);
    }

    /**
     * Helper menentukan bidang berdasarkan kata kunci
     */
    private function determineBidang(string $keperluan): string
    {
        $rules = [
            'PPIK' => [
                'cpns', 'pppk', 'pengadaan', 'rekrutmen', 'seleksi', 'formasi', 
                'pegawai baru', 'nip', 'siasn', 'presensi', 'simpeg', 'smart', 
                'myasn', 'renbut rencana kebutuhan', 'pensiun'
            ],
            'MUTPRO' => [
                'mutasi internal', 'mutasi antar instansi', 'jabatan fungsional', 
                'kenaikan pangkat', 'peninjauan masa kerja prak', 
                'pengangkatan dalam jabatan pimpinan tinggi pratama', 'administrasi'
            ],
            'PPEK' => [
                'kinerja', 'evaluasi', 'skp', 'absensi', 'nilai', 'rapor', 'disiplin', 
                'pelanggaran', 'hukuman disiplin', 'tapera', 'lhkpn cuti', 'pembinaan', 
                'izin perceraian', 'karis', 'kasus', 'kartu asn', 'slks', 'pidana'
            ],
            'Bidang Pengembangan SDM' => [
                'pengembangan sdm', 'sumber daya manusia', 'hrd', 'tugas belajar', 
                'izin belajar', 'kuliah', 'beasiswa', 'gelar akademik', 'ijazah', 
                'pencantuman gelar', 'prakerin', 'pelatihan', 'workshop', 
                'pendidikan asn', 'ujian kedinasan', 'uji kompetensi jabatan fungsional', 
                'si jari akpk', 'lapor pelatihan', 'kamis belajar misbela', 
                'orientasi pppk', 'pelatihan dasar latsar cpns'
            ],
            'UPT PENKOM' => [
                'diklat', 'bimtek', 'seminar', 'sertifikasi', 'kursus', 'training', 
                'assessment', 'uji kompetensi', 'ukom', 'talent pool', 'profiling', 
                'tes potensi', 'psikotes'
            ],
            'SEKRETARIAT' => [
                'surat', 'undangan', 'proposal', 'arsip', 'agenda', 'legalisir', 
                'keuangan', 'perencanaan', 'penelitian', 'magang', 'pkl', 'siswa', 'mahasiswa'
            ],
        ];

        foreach ($rules as $bidang => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($keperluan, $keyword)) {
                    return $bidang;
                }
            }
        }

        return 'SEKRETARIAT';
    }
}