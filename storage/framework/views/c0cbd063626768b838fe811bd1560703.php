<?php $__env->startSection('content'); ?>
<!-- CSS SKALA MEGA JUMBO UNTUK KIOSK SCREEN -->
<style>
    .text-giga-title {
        font-size: 6rem !important; 
        line-height: 1 !important;
        font-weight: 900 !important;
    }
    .text-giga-sub {
        font-size: 3rem !important; 
        line-height: 1.2 !important;
    }
    .text-giga-md {
        font-size: 2.5rem !important; 
        line-height: 1.2 !important;
    }
    .text-giga-sm {
        font-size: 2rem !important; 
        line-height: 1.2 !important;
    }
    .text-giga-xs {
        font-size: 1.5rem !important; 
        line-height: 1.2 !important;
    }
    .cell-giga-padding {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
        padding-left: 2.5rem !important;
        padding-right: 2.5rem !important;
    }
</style>

<div class="space-y-12 w-full pb-24">
    
    <!-- Bagian Judul Utama & Tombol Aksi -->
    <div class="border-b-8 border-slate-200 pb-10 flex flex-col xl:flex-row xl:items-center justify-between gap-8">
        <div>
            <h1 class="text-giga-title text-slate-900 tracking-tight">Laporan & Rekapitulasi Tamu</h1>
            <p class="text-giga-sub text-slate-500 mt-6 font-bold">Unduh, cetak, dan filter rekam jejak kunjungan harian hingga bulanan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-6 shrink-0 self-start xl:self-auto">
            <!-- Tombol Export Excel Multi-Sheet -->
            <a href="<?php echo e(route('admin.laporan.export-excel', request()->query())); ?>" 
               class="bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-black text-giga-sm px-10 py-8 rounded-[2.5rem] shadow-2xl shadow-blue-600/40 transition flex items-center gap-5">
                <i class="ri-file-excel-2-line text-5xl"></i>
                <span>Export Excel</span>
            </a>
            <!-- Tombol Cetak PDF / Print -->
            <a href="<?php echo e(route('admin.laporan.print', request()->query())); ?>" target="_blank"
               class="bg-blue-800 hover:bg-blue-900 active:scale-[0.98] text-white font-black text-giga-sm px-10 py-8 rounded-[2.5rem] shadow-2xl shadow-blue-900/40 transition flex items-center gap-5">
                <i class="ri-file-pdf-line text-5xl"></i>
                <span>Cetak PDF</span>
            </a>
        </div>
    </div>

    <!-- TIGA KOTAK STATISTIK / RINGKASAN LAPORAN -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
        <!-- Card 1: Hari Ini -->
        <div class="bg-white p-12 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between transition-all">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">Hari Ini</span>
                <span class="text-[7.5rem] leading-none font-black text-slate-900 tracking-tighter block"><?php echo e($laporanHariIni ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-blue-50 text-blue-600 rounded-[2.5rem] flex items-center justify-center shadow-lg shrink-0">
                <i class="ri-calendar-event-fill text-7xl"></i>
            </div>
        </div>

        <!-- Card 2: Bulan Ini -->
        <div class="bg-white p-12 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between transition-all">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">Bulan Ini</span>
                <span class="text-[7.5rem] leading-none font-black text-amber-500 tracking-tighter block"><?php echo e($laporanBulanIni ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-amber-50 text-amber-600 rounded-[2.5rem] flex items-center justify-center shadow-lg shrink-0">
                <i class="ri-calendar-2-fill text-7xl"></i>
            </div>
        </div>

        <!-- Card 3: Total Keseluruhan -->
        <div class="bg-white p-12 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between transition-all">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">Total Keseluruhan</span>
                <span class="text-[7.5rem] leading-none font-black text-emerald-600 tracking-tighter block"><?php echo e($totalKeseluruhan ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-emerald-500 text-white rounded-[2.5rem] flex items-center justify-center shadow-lg shrink-0">
                <i class="ri-database-2-fill text-7xl"></i>
            </div>
        </div>
    </div>

    <!-- PANEL FILTER PENCARIAN & TANGGAL -->
    <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100">
        <form method="GET" action="<?php echo e(route('admin.laporan')); ?>" class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-center">
            <div class="xl:col-span-6 relative">
                <div class="absolute inset-y-0 left-0 pl-10 flex items-center pointer-events-none text-slate-400">
                    <i class="ri-search-line text-5xl"></i>
                </div>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama atau instansi tamu..." 
                       class="w-full pl-28 pr-10 py-8 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
            </div>

            <div class="xl:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-10 flex items-center pointer-events-none text-slate-400">
                    <i class="ri-calendar-line text-5xl"></i>
                </div>
                <input type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>" 
                       class="w-full pl-28 pr-10 py-8 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
            </div>

            <div class="xl:col-span-2">
                <button type="submit" class="w-full h-full min-h-[100px] bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-black text-giga-sm py-8 px-8 rounded-[2.5rem] shadow-2xl shadow-blue-600/40 transition flex items-center justify-center gap-4">
                    <i class="ri-filter-3-line text-5xl"></i>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TABEL DATA LAPORAN GIGA JUMBO -->
    <div class="bg-white rounded-[3.5rem] shadow-2xl border-4 border-slate-100 overflow-hidden">
        <div class="bg-blue-700 text-white px-10 py-8 grid grid-cols-12 gap-6 font-black text-giga-md tracking-wider uppercase">
            <div class="col-span-3">Waktu Masuk</div>
            <div class="col-span-4">Nama Tamu & Instansi</div>
            <div class="col-span-3">Tujuan Bertemu</div>
            <div class="col-span-2 text-center">Status</div>
        </div>

        <div class="divide-y-4 divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $laporanData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="px-10 py-8 grid grid-cols-12 gap-6 items-center hover:bg-slate-50/80 transition cell-giga-padding">
                    <div class="col-span-3 text-slate-700 font-black text-giga-md flex items-center gap-6">
                        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center shrink-0 shadow-sm">
                            <i class="ri-time-line text-5xl"></i>
                        </div>
                        <span><?php echo e($row->tanggal_kunjungan ? \Carbon\Carbon::parse($row->tanggal_kunjungan)->format('d/m/Y H:i') : ($row->created_at ? $row->created_at->format('d/m/Y H:i') : '-')); ?></span>
                    </div>
                    <div class="col-span-4">
                        <!-- Instansi sebagai judul utama, dan nama lengkap tamu di bawahnya -->
                        <h4 class="text-giga-md font-black text-slate-900"><?php echo e($row->instansi ?? 'Umum'); ?></h4>
                        <p class="text-giga-xs text-slate-500 font-bold mt-2"><?php echo e($row->nama_lengkap); ?></p>
                    </div>
                    <div class="col-span-3 text-slate-700 font-bold text-giga-md">
                        <?php echo e($row->keperluan ?? ($row->tujuan ?? '-')); ?>

                    </div>
                    <div class="col-span-2 text-center">
                        <span class="inline-block px-8 py-4 rounded-3xl font-black text-giga-xs bg-blue-100 text-blue-700 border-2 border-blue-200 shadow-sm">
                            <?php echo e(ucfirst($row->status ?? 'Selesai')); ?>

                        </span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="flex flex-col items-center justify-center text-center py-36 px-8">
                    <div class="w-44 h-44 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-10 shadow-inner">
                        <i class="ri-folder-open-line text-8xl"></i>
                    </div>
                    <p class="text-slate-800 font-black text-giga-sub">Belum ada data laporan yang tersedia.</p>
                    <p class="text-slate-400 text-giga-md mt-4">Data kunjungan tamu akan muncul di sini secara otomatis.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/laporan.blade.php ENDPATH**/ ?>