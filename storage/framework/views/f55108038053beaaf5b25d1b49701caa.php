<?php $__env->startSection('content'); ?>
<!-- CSS SKALA MEGA JUMBO UNTUK DASHBOARD KIOSK SCREEN -->
<style>
    .text-giga-title {
        font-size: 6rem !important; /* 96px */
        line-height: 1 !important;
        font-weight: 900 !important;
    }
    .text-giga-sub {
        font-size: 3rem !important; /* 48px */
        line-height: 1.2 !important;
    }
    .text-giga-number {
        font-size: 8rem !important; /* 128px */
        line-height: 1 !important;
        font-weight: 900 !important;
    }
    .text-giga-md {
        font-size: 2.5rem !important; /* 40px */
        line-height: 1.2 !important;
    }
    .text-giga-sm {
        font-size: 2rem !important; /* 32px */
        line-height: 1.2 !important;
    }
    .text-giga-xs {
        font-size: 1.5rem !important; /* 24px */
        line-height: 1.2 !important;
    }
</style>

<div class="space-y-12 w-full pb-24">
    
    <!-- HEADER UTAMA GIGA JUMBO -->
    <div class="border-b-8 border-slate-200 pb-10 flex flex-col xl:flex-row xl:items-center justify-between gap-8">
        <div>
            <h1 class="text-giga-title text-slate-900 tracking-tight">Dashboard Admin Kiosk</h1>
            <p class="text-giga-sub text-slate-500 mt-6 font-bold">Pantau statistik ringkasan kehadiran tamu secara langsung (Real-Time).</p>
        </div>
        <div class="bg-blue-600 text-white px-12 py-8 rounded-[2.5rem] font-black text-giga-sm shadow-2xl shadow-blue-600/40 flex items-center gap-6 shrink-0 self-start xl:self-auto">
            <i class="ri-pulse-line text-6xl animate-pulse"></i>
            <span>SISTEM KIOSK AKTIF</span>
        </div>
    </div>

    <!-- TIGA KOTAK STATISTIK GIGA JUMBO -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Card 1: Total Tamu -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">TOTAL TAMU MASUK</span>
                <span id="stat-total-tamu" class="text-giga-number text-slate-900 tracking-tighter block"><?php echo e($totalTamu ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-blue-50 text-blue-600 rounded-[2rem] flex items-center justify-center text-7xl shadow-md shrink-0">
                <i class="ri-group-fill"></i>
            </div>
        </div>

        <!-- Card 2: Antrian Menunggu -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">ANTRIAN MENUNGGU</span>
                <span id="stat-tamu-menunggu" class="text-giga-number text-amber-500 tracking-tighter block"><?php echo e($tamuMenunggu ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-amber-50 text-amber-500 rounded-[2rem] flex items-center justify-center text-7xl shadow-md shrink-0">
                <i class="ri-time-fill"></i>
            </div>
        </div>

        <!-- Card 3: Layanan Selesai -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">LAYANAN SELESAI</span>
                <span id="stat-tamu-selesai" class="text-giga-number text-emerald-600 tracking-tighter block"><?php echo e($tamuSelesai ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-emerald-50 text-emerald-600 rounded-[2rem] flex items-center justify-center text-7xl shadow-md shrink-0">
                <i class="ri-checkbox-circle-fill"></i>
            </div>
        </div>

    </div>

    <!-- BAGIAN BAWAH: GRAFIK & AKTIVITAS GIGA JUMBO -->
    <div class="grid grid-cols-12 gap-8 items-stretch">
        
        <!-- Box Grafik (7 Kolom) -->
        <div class="col-span-12 xl:col-span-7 bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex flex-col justify-between">
            <div class="flex items-center gap-6 border-b-4 border-slate-100 pb-6 mb-6">
                <div class="w-24 h-24 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-5xl shadow-md shrink-0">
                    <i class="ri-bar-chart-2-fill"></i>
                </div>
                <div>
                    <h3 class="text-giga-md font-black text-slate-900 tracking-tight">GRAFIK IKHTISAR KUNJUNGAN</h3>
                    <p class="text-giga-xs text-slate-400 font-bold mt-2">Statistik rekapitulasi data 7 hari terakhir</p>
                </div>
            </div>
            
            <div class="w-full h-[450px] relative">
                <canvas id="realtimeChart"></canvas>
            </div>
        </div>

        <!-- Box Aktivitas (5 Kolom) -->
        <div class="col-span-12 xl:col-span-5 bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex flex-col justify-between">
            <div class="flex items-center gap-6 border-b-4 border-slate-100 pb-6 mb-6">
                <div class="w-24 h-24 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-5xl shadow-md shrink-0">
                    <i class="ri-history-fill"></i>
                </div>
                <div>
                    <h3 class="text-giga-md font-black text-slate-900 tracking-tight">AKTIVITAS TERBARU</h3>
                    <p class="text-giga-xs text-slate-400 font-bold mt-2">Daftar tamu masuk terkini</p>
                </div>
            </div>
            
            <div id="container-aktivitas" class="flex-1 flex flex-col justify-center min-h-[400px] space-y-5">
                <?php if(isset($aktivitasTerbaru) && count($aktivitasTerbaru) > 0): ?>
                    <?php $__currentLoopData = $aktivitasTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tamu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $namaTamu = $tamu->nama_lengkap ?? $tamu->nama ?? 'Tamu';
                        ?>
                        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-3xl border-2 border-slate-100 shadow-sm">
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 bg-blue-600 text-white rounded-2xl flex items-center justify-center font-black text-3xl shadow-md shrink-0">
                                    <?php echo e(strtoupper(substr($namaTamu, 0, 1))); ?>

                                </div>
                                <div class="overflow-hidden">
                                    <h4 class="text-giga-sm font-black text-slate-900 truncate"><?php echo e($namaTamu); ?></h4>
                                    <p class="text-giga-xs text-slate-500 font-bold truncate"><?php echo e($tamu->instansi ?? 'Umum'); ?></p>
                                </div>
                            </div>
                            <span class="text-giga-xs font-black text-blue-600 bg-blue-100 px-6 py-3 rounded-2xl shrink-0">
                                <?php echo e(isset($tamu->created_at) ? date('H:i', strtotime($tamu->created_at)) : 'Baru saja'); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div id="empty-aktivitas" class="flex flex-col items-center justify-center text-center py-12 bg-slate-50 border-4 border-dashed border-slate-200 rounded-3xl p-6">
                        <div class="w-28 h-28 bg-slate-200 text-slate-400 rounded-full flex items-center justify-center mb-6 shadow-inner">
                            <i class="ri-database-2-line text-6xl"></i>
                        </div>
                        <p class="text-slate-800 font-black text-giga-sm">Belum ada riwayat kunjungan.</p>
                        <p class="text-slate-400 text-giga-xs mt-2">Data tamu yang masuk melalui Kiosk akan tampil di sini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('realtimeChart').getContext('2d');
        
        const realtimeChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: [0, 0, 0, 0, 0, 0, 0],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 6,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 10,
                    pointHoverRadius: 14,
                    pointBackgroundColor: '#2563eb'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                devicePixelRatio: 2, // Mengatasi blur/pecah pada layar beresolusi tinggi
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { 
                            font: { weight: 'bold', size: 16, family: 'sans-serif' }, 
                            color: '#0f172a', 
                            precision: 0 
                        },
                        grid: { color: '#f1f5f9', borderWidth: 2 }
                    },
                    x: {
                        ticks: { 
                            font: { weight: 'bold', size: 16, family: 'sans-serif' }, 
                            color: '#0f172a' 
                        },
                        grid: { display: false }
                    }
                }
            }
        });

        function formatWaktu(dateString) {
            if (!dateString) return 'Baru saja';
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) return dateString;
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');
                return `${hours}:${minutes}`;
            } catch (e) {
                return 'Baru saja';
            }
        }

        function fetchRealtimeDashboardData() {
            fetch('<?php echo e(route("admin.api.realtime")); ?>')
                .then(response => {
                    if (!response.ok) throw new Error('Network response error');
                    return response.json();
                })
                .then(data => {
                    if (data) {
                        // Update Angka Statistik
                        document.getElementById('stat-total-tamu').innerText = data.totalTamu ?? 0;
                        document.getElementById('stat-tamu-menunggu').innerText = data.tamuMenunggu ?? 0;
                        document.getElementById('stat-tamu-selesai').innerText = data.tamuSelesai ?? 0;

                        // Update Chart Realtime
                        if (data.chartLabels && data.chartValues) {
                            realtimeChart.data.labels = data.chartLabels;
                            realtimeChart.data.datasets[0].data = data.chartValues;
                            realtimeChart.update('none'); // Update tanpa re-animasi agar halus
                        }

                        // Update List Aktivitas Terbaru
                        const container = document.getElementById('container-aktivitas');
                        if (data.aktivitasTerbaru && data.aktivitasTerbaru.length > 0) {
                            let htmlContent = '';
                            data.aktivitasTerbaru.forEach(tamu => {
                                let nama = tamu.nama || tamu.nama_lengkap || 'Tamu';
                                let initial = nama.charAt(0).toUpperCase();
                                let instansi = tamu.instansi ?? 'Umum';
                                let waktu = formatWaktu(tamu.created_at);
                                
                                htmlContent += `
                                    <div class="flex items-center justify-between p-6 bg-slate-50 rounded-3xl border-2 border-slate-100 shadow-sm">
                                        <div class="flex items-center gap-6">
                                            <div class="w-20 h-20 bg-blue-600 text-white rounded-2xl flex items-center justify-center font-black text-3xl shadow-md shrink-0">
                                                ${initial}
                                            </div>
                                            <div class="overflow-hidden">
                                                <h4 class="text-giga-sm font-black text-slate-900 truncate">${nama}</h4>
                                                <p class="text-giga-xs text-slate-500 font-bold truncate">${instansi}</p>
                                            </div>
                                        </div>
                                        <span class="text-giga-xs font-black text-blue-600 bg-blue-100 px-6 py-3 rounded-2xl shrink-0">
                                            ${waktu}
                                        </span>
                                    </div>
                                `;
                            });
                            container.innerHTML = htmlContent;
                        } else {
                            container.innerHTML = `
                                <div id="empty-aktivitas" class="flex flex-col items-center justify-center text-center py-12 bg-slate-50 border-4 border-dashed border-slate-200 rounded-3xl p-6">
                                    <div class="w-28 h-28 bg-slate-200 text-slate-400 rounded-full flex items-center justify-center mb-6 shadow-inner">
                                        <i class="ri-database-2-line text-6xl"></i>
                                    </div>
                                    <p class="text-slate-800 font-black text-giga-sm">Belum ada riwayat kunjungan.</p>
                                    <p class="text-slate-400 text-giga-xs mt-2">Data tamu yang masuk melalui Kiosk akan tampil di sini.</p>
                                </div>
                            `;
                        }
                    }
                })
                .catch(error => console.error('Gagal memperbarui data real-time:', error));
        }

        // Jalankan fetch pertama dan otomatis tiap 3 detik
        fetchRealtimeDashboardData();
        setInterval(fetchRealtimeDashboardData, 3000);
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>