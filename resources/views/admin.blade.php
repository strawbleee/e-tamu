<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - E-Tamu BKPSDM Kab. Tegal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#f4f7fe] text-gray-800">

    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <div class="w-72 bg-gradient-to-b from-[#1a365d] via-[#1e40af] to-[#2563eb] text-white flex flex-col justify-between p-5 relative shadow-xl z-10 flex-shrink-0">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="p-2 bg-white/10 rounded-lg">
                        <img src="{{ asset('images/logo-dinas-bkpsdm.png') }}" alt="Logo Instansi" class="w-8 h-8 object-contain" />
                    </div>
                    <div>
                        <h2 class="font-bold text-sm tracking-wide uppercase">Admin E Tamu Digital</h2>
                        <p class="text-[11px] text-gray-300">BKPSDM Kab. Tegal</p>
                    </div>
                </div>

                @php $user = auth()->user(); @endphp
                <div class="bg-white/10 rounded-xl p-4 flex items-center gap-3 mb-6 border border-white/10 relative">
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold text-lg shadow-inner">
                        {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-semibold text-sm leading-tight">{{ $user->name ?? 'Administrator' }}</h4>
                        <p class="text-[11px] text-gray-300">{{ $user->username ?? 'Admin BKPSDM' }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $user->nip ?? '' }}</p>
                    </div>
                </div>

                <!-- MENU NAVIGASI -->
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition bg-white/15 text-white font-medium shadow-sm">
                        <i class="ri-dashboard-line text-lg"></i><span>Dashboard</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition text-gray-200 hover:bg-white/10">
                        <i class="ri-user-shared-line text-lg"></i><span>Data Tamu</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition text-gray-200 hover:bg-white/10">
                        <i class="ri-user-follow-line text-lg"></i><span>Kunjungan Hari Ini</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition text-gray-200 hover:bg-white/10">
                        <i class="ri-calendar-todo-line text-lg"></i><span>Jadwal Tamu</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition text-gray-200 hover:bg-white/10">
                        <i class="ri-file-chart-line text-lg"></i><span>Laporan</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition text-gray-200 hover:bg-white/10">
                        <i class="ri-bar-chart-box-line text-lg"></i><span>Statistik</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm transition text-gray-200 hover:bg-white/10">
                        <i class="ri-settings-4-line text-lg"></i><span>Pengaturan</span>
                    </a>
                </nav>
            </div>
            
            <!-- TOMBOL LOGOUT -->
            <div>
                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-red-200 hover:bg-red-600/20 hover:text-white transition text-sm font-medium">
                        <i class="ri-logout-box-r-line text-lg"></i><span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- MAIN CONTENT (KONTEN DASHBOARD UTAMA LANGSUNG DI SINI) -->
        <div class="flex-1 overflow-y-auto p-8">
            <!-- Header Konten -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Selamat Datang di Panel Admin</h1>
                    <p class="text-sm text-gray-500 mt-1">Ringkasan aktivitas data kunjungan tamu hari ini.</p>
                </div>
                <div class="text-sm bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100 font-medium text-gray-600">
                    <i class="ri-calendar-line mr-2 text-blue-600"></i>{{ date('d M Y') }}
                </div>
            </div>

            <!-- Ringkasan Statistik Utama -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-2xl"><i class="ri-user-line"></i></div>
                    <div>
                        <span class="text-sm text-gray-400 block font-medium">Total Tamu Hari Ini</span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-0.5" id="stat-total-tamu">0</h3>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-2xl"><i class="ri-checkbox-circle-line"></i></div>
                    <div>
                        <span class="text-sm text-gray-400 block font-medium">Selesai Layanan</span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-0.5" id="stat-selesai">0</h3>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-yellow-50 text-yellow-600 rounded-xl flex items-center justify-center text-2xl"><i class="ri-time-line"></i></div>
                    <div>
                        <span class="text-sm text-gray-400 block font-medium">Dalam Antrian</span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-0.5" id="stat-antrian">0</h3>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-2xl"><i class="ri-chat-smile-line"></i></div>
                    <div>
                        <span class="text-sm text-gray-400 block font-medium">Feedback Masuk</span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-0.5" id="stat-feedback">0</h3>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Tamu Terbaru -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-base">Aktivitas Kunjungan Terbaru</h3>
                    <button onclick="loadDashboardData()" class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                        <i class="ri-refresh-line"></i> Refresh Data
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-gray-400 font-semibold text-[12px] uppercase tracking-wider border-b border-gray-100">
                                <th class="py-4 px-6">No. Antrian</th>
                                <th class="py-4 px-6">Nama Lengkap</th>
                                <th class="py-4 px-6">Instansi / Asal</th>
                                <th class="py-4 px-6">Tujuan Bidang</th>
                                <th class="py-4 px-6">Jam Masuk</th>
                                <th class="py-4 px-6">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tabel-tamu-terbaru" class="text-sm text-gray-600 divide-y divide-gray-50">
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">Sedang memuat data terupdate dari server...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PENGHUBUNG DATA KE API BACKEND -->
    <script>
        async function loadDashboardData() {
            try {
                // Di sinilah fungsi fetch() otomatis memanggil endpoint API dari backend (Laravel)
                // Menggunakan rute relatif '/api/v1/admin/rekap' agar langsung berjalan dinamis
                const response = await fetch('/api/v1/admin/rekap');
                if (response.ok) {
                    const resData = await response.json();
                    
                    // 1. Update Box Statistik dengan data dari BE
                    document.getElementById('stat-total-tamu').innerText = resData.total_tamu ?? 0;
                    document.getElementById('stat-selesai').innerText = resData.total_selesai ?? 0;
                    document.getElementById('stat-antrian').innerText = resData.total_antrian ?? 0;
                    document.getElementById('stat-feedback').innerText = resData.total_feedback ?? 0;

                    // 2. Render baris data ke dalam tabel secara real-time
                    const tbody = document.getElementById('tabel-tamu-terbaru');
                    tbody.innerHTML = ''; // Kosongkan placeholder loading

                    if (resData.tamu_terbaru && resData.tamu_terbaru.length > 0) {
                        resData.tamu_terbaru.forEach(tamu => {
                            const badgeColor = tamu.status === 'selesai' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600';
                            
                            tbody.innerHTML += `
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="py-4 px-6 font-semibold text-gray-900">${tamu.kode_antrian ?? '-'}-${tamu.nomor_antrian}</td>
                                    <td class="py-4 px-6 font-medium">${tamu.nama}</td>
                                    <td class="py-4 px-6 text-gray-500">${tamu.instansi}</td>
                                    <td class="py-4 px-6"><span class="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-[12px] font-medium">${tamu.bidang}</span></td>
                                    <td class="py-4 px-6 text-gray-500">${tamu.jam_masuk ?? '-'}</td>
                                    <td class="py-4 px-6"><span class="${badgeColor} px-2.5 py-1 rounded-lg text-[12px] font-medium capitalize">${tamu.status}</span></td>
                                </tr>
                            `;
                        });
                    } else {
                        tbody.innerHTML = `<tr><td colspan="6" class="text-center py-8 text-gray-400">Belum ada aktivitas kunjungan tamu untuk hari ini.</td></tr>`;
                    }
                }
            } catch (error) {
                console.error("Gagal melakukan penarikan data dashboard:", error);
            }
        }

        // Otomatis jalan pertama kali saat halaman admin diakses
        document.addEventListener('DOMContentLoaded', loadDashboardData);
    </script>
</body>
</html>