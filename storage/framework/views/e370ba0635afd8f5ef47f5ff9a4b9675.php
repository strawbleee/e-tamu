<?php $__env->startSection('title', 'Statistik'); ?>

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
    <div class="border-b-8 border-slate-200 pb-10">
        <h1 class="text-giga-title text-slate-900 tracking-tight">Statistik</h1>
        <p class="text-giga-sub text-slate-500 mt-6 font-bold">Statistik kunjungan tamu BKPSDM Kabupaten Tegal</p>
    </div>

    <!-- TIGA KOTAK STATISTIK GIGA JUMBO -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Total Kunjungan -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">TOTAL KUNJUNGAN</span>
                <span class="text-giga-number text-slate-900 tracking-tighter block"><?php echo e($totalKunjungan ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-blue-600 text-white rounded-[2.5rem] flex items-center justify-center text-7xl shadow-xl shadow-blue-600/30 shrink-0">
                <i class="ri-user-shared-line"></i>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">MENUNGGU</span>
                <span class="text-giga-number text-amber-500 tracking-tighter block"><?php echo e($totalMenunggu ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-amber-400 text-white rounded-[2.5rem] flex items-center justify-center text-7xl shadow-xl shadow-amber-400/30 shrink-0">
                <i class="ri-time-line"></i>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">SELESAI</span>
                <span class="text-giga-number text-emerald-600 tracking-tighter block"><?php echo e($totalSelesai ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-emerald-500 text-white rounded-[2.5rem] flex items-center justify-center text-7xl shadow-xl shadow-emerald-500/30 shrink-0">
                <i class="ri-checkbox-circle-line"></i>
            </div>
        </div>

    </div>

    <!-- BAGIAN GRAFIK & DIAGRAM GIGA JUMBO -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
        
        <!-- Grafik Kunjungan per Bulan (Line Chart) -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 xl:col-span-7 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-8 border-b-4 border-slate-100 pb-6">
                <h3 class="text-giga-md font-black text-slate-900 tracking-tight">Kunjungan per Bulan</h3>
                <div class="flex items-center gap-4">
                    <span class="w-6 h-6 bg-blue-600 rounded-lg inline-block"></span>
                    <span class="text-giga-xs font-bold text-slate-700">Jumlah Tamu</span>
                </div>
            </div>
            <div class="relative w-full h-[450px]">
                <canvas id="grafikKunjunganBulan"></canvas>
            </div>
        </div>

        <!-- Diagram Status Kunjungan (Doughnut Chart) -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 xl:col-span-5 flex flex-col justify-between">
            <h3 class="text-giga-md font-black text-slate-900 tracking-tight border-b-4 border-slate-100 pb-6 mb-6">Status Kunjungan</h3>
            
            <div class="relative w-full h-[350px] flex items-center justify-center">
                <canvas id="grafikStatusKunjungan"></canvas>
            </div>

            <div class="flex items-center justify-center gap-12 mt-6 pt-6 border-t-4 border-slate-100">
                <div class="flex items-center gap-4">
                    <span class="w-8 h-8 bg-amber-400 rounded-xl shadow-md inline-block"></span>
                    <span class="text-giga-sm font-black text-slate-700">Menunggu</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="w-8 h-8 bg-emerald-500 rounded-xl shadow-md inline-block"></span>
                    <span class="text-giga-sm font-black text-slate-700">Selesai</span>
                </div>
            </div>
        </div>

        <!-- GRAFIK KUNJUNGAN PER BIDANG (BAR CHART) -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 xl:col-span-12 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-8 border-b-4 border-slate-100 pb-6">
                <div>
                    <h3 class="text-giga-md font-black text-slate-900 tracking-tight">Kunjungan Berdasarkan Bidang</h3>
                    <p class="text-giga-xs text-slate-400 font-bold mt-2">Rekapitulasi jumlah tamu per unit kerja / bidang</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="w-6 h-6 bg-indigo-600 rounded-lg inline-block"></span>
                    <span class="text-giga-xs font-bold text-slate-700">Total Kunjungan</span>
                </div>
            </div>
            <div class="relative w-full h-[450px]">
                <canvas id="grafikBidang"></canvas>
            </div>
        </div>

    </div>

</div>

<!-- CDN Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    const dataKunjunganBulanan = <?php echo json_encode(array_values($kunjunganPerBulan ?? array_fill(0, 12, 0))); ?>;
    
    const totalMenunggu = <?php echo $totalMenunggu ?? 0; ?>;
    const totalSelesai = <?php echo $totalSelesai ?? 0; ?>;

    const dataBidangValues = <?php echo json_encode(array_values($statistikBidang ?? [0, 0, 0, 0, 0, 0])); ?>;

    // 1. Render Line Chart (Kunjungan per Bulan)
    const ctxBulan = document.getElementById('grafikKunjunganBulan').getContext('2d');
    new Chart(ctxBulan, {
        type: 'line',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Jumlah Tamu',
                data: dataKunjunganBulanan,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 6,
                fill: true,
                tension: 0.3,
                pointRadius: 8,
                pointBackgroundColor: '#2563eb'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            devicePixelRatio: 2,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', borderWidth: 2 },
                    ticks: { font: { size: 18, weight: 'bold', family: 'sans-serif' }, color: '#0f172a', precision: 0 }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 18, weight: 'bold', family: 'sans-serif' }, color: '#0f172a' }
                }
            }
        }
    });

    // 2. Render Doughnut Chart (Status Kunjungan)
    const ctxStatus = document.getElementById('grafikStatusKunjungan').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Selesai'],
            datasets: [{
                data: [totalMenunggu, totalSelesai],
                backgroundColor: ['#fbbf24', '#22c55e'],
                borderWidth: 0,
                cutout: '65%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            devicePixelRatio: 2,
            plugins: { legend: { display: false } }
        }
    });

    // 3. Render Bar Chart (Kunjungan Berdasarkan Bidang)
    const ctxBidang = document.getElementById('grafikBidang').getContext('2d');
    new Chart(ctxBidang, {
        type: 'bar',
        data: {
            labels: ['Sekretariat', 'PSDM', 'PPIK', 'Mutpro', 'PPEK', 'UPT Penkom'],
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: dataBidangValues,
                backgroundColor: '#4f46e5',
                borderRadius: 16,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            devicePixelRatio: 2,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', borderWidth: 2 },
                    ticks: { font: { size: 18, weight: 'bold', family: 'sans-serif' }, color: '#0f172a', precision: 0 }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 18, weight: 'bold', family: 'sans-serif' }, color: '#0f172a' }
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/statistik.blade.php ENDPATH**/ ?>