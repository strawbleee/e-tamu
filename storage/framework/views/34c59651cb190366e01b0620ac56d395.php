<?php $__env->startSection('content'); ?>
<!-- CSS SKALA MEGA JUMBO UNTUK KIOSK SCREEN -->
<style>
    /* Pengaturan Ukuran Teks Raksasa */
    .text-giga-title {
        font-size: 6rem !important; /* 96px */
        line-height: 1 !important;
        font-weight: 900 !important;
    }
    .text-giga-sub {
        font-size: 3rem !important; /* 48px */
        line-height: 1.2 !important;
    }
    .text-giga-md {
        font-size: 2.5rem !important; /* 40px */
        line-height: 1.2 !important;
    }
    .text-giga-sm {
        font-size: 2rem !important; /* 32px */
        line-height: 1.2 !important;
    }
    
    /* Padding Sel Tabel Raksasa */
    .cell-giga-padding {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
        padding-left: 2.5rem !important;
        padding-right: 2.5rem !important;
    }
</style>

<div class="space-y-12 w-full pb-24">
    
    <!-- Bagian Judul Utama Giga Jumbo -->
    <div class="border-b-8 border-slate-200 pb-10 flex flex-col xl:flex-row xl:items-center justify-between gap-8">
        <div>
            <h1 class="text-giga-title text-slate-900 tracking-tight">Data Tamu</h1>
            <p class="text-giga-sub text-slate-500 mt-6 font-bold">Kelola seluruh data kunjungan tamu BKPSDM Kabupaten Tegal.</p>
        </div>
        <div class="bg-blue-600 text-white px-12 py-8 rounded-[2.5rem] font-black text-giga-sm shadow-2xl shadow-blue-600/40 flex items-center gap-6 shrink-0 self-start xl:self-auto">
            <i class="ri-database-2-fill text-6xl"></i>
            <span>DATABASE KIOSK AKTIF</span>
        </div>
    </div>

    <!-- Kotak Pencarian / Filter Giga Jumbo -->
    <div class="bg-white p-10 rounded-[3rem] shadow-2xl border-4 border-slate-100">
        <form method="GET" action="<?php echo e(route('admin.data-tamu')); ?>" class="flex items-center gap-8">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-10 pointer-events-none text-slate-400 text-6xl">
                    <i class="ri-search-line"></i>
                </span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                       placeholder="Cari berdasarkan nama tamu atau instansi..." 
                       class="w-full pl-32 pr-10 py-9 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-black text-giga-md px-16 py-9 rounded-[2.5rem] shadow-2xl shadow-blue-600/40 transition flex items-center gap-5 shrink-0">
                <i class="ri-filter-3-line text-6xl"></i>
                <span>Cari</span>
            </button>
        </form>
    </div>

    <!-- Tabel Data Tamu Giga Jumbo -->
    <div class="bg-white rounded-[3.5rem] shadow-2xl border-4 border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-700 text-white text-giga-md font-black uppercase tracking-wider">
                        <th class="cell-giga-padding text-center w-36">No</th>
                        <th class="cell-giga-padding">Nama Tamu</th>
                        <th class="cell-giga-padding">NIK</th>
                        <th class="cell-giga-padding">Instansi</th>
                        <th class="cell-giga-padding">Keperluan</th>
                        <th class="cell-giga-padding">Tujuan</th>
                        <th class="cell-giga-padding text-center w-72">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-4 divide-slate-100 text-giga-md font-bold text-slate-700">
                    <?php if(isset($daftarTamu)): ?>
                        <?php $__empty_1 = true; $__currentLoopData = $daftarTamu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tamu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="cell-giga-padding text-center font-black text-slate-400">
                                    <?php echo e($daftarTamu->firstItem() ? $daftarTamu->firstItem() + $index : $index + 1); ?>

                                </td>
                                <td class="cell-giga-padding font-black text-slate-900">
                                    <div class="flex items-center gap-6">
                                        <div class="w-24 h-24 bg-blue-100 text-blue-700 rounded-3xl flex items-center justify-center font-black text-4xl shrink-0 shadow-sm">
                                            <?php echo e(strtoupper(substr($tamu->nama_lengkap ?? $tamu->nama ?? 'T', 0, 1))); ?>

                                        </div>
                                        <span><?php echo e($tamu->nama_lengkap ?? $tamu->nama ?? '-'); ?></span>
                                    </div>
                                </td>
                                <td class="cell-giga-padding font-mono text-slate-600"><?php echo e($tamu->nik ?? '-'); ?></td>
                                <td class="cell-giga-padding text-slate-800"><?php echo e($tamu->instansi ?? 'Umum'); ?></td>
                                <td class="cell-giga-padding text-slate-800"><?php echo e($tamu->keperluan ?? '-'); ?></td>
                                <td class="cell-giga-padding text-slate-800">
                                    <span class="bg-blue-50 text-blue-700 px-6 py-2 rounded-2xl border-2 border-blue-200">
                                        <?php echo e($tamu->bidang ?? $tamu->tujuan ?? '-'); ?>

                                    </span>
                                </td>
                                <td class="cell-giga-padding text-center">
                                    <div class="flex items-center justify-center gap-5">
                                        <!-- Tombol Detail / Lihat -->
                                        <button class="w-28 h-28 bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 rounded-3xl flex items-center justify-center text-5xl transition shadow-lg" title="Detail">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <!-- Tombol Hapus -->
                                        <button class="w-28 h-28 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 rounded-3xl flex items-center justify-center text-5xl transition shadow-lg" title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-36">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-44 h-44 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-10 shadow-inner">
                                            <i class="ri-database-2-line text-8xl"></i>
                                        </div>
                                        <p class="text-slate-800 font-black text-giga-sub">Belum ada data tamu.</p>
                                        <p class="text-slate-400 text-giga-md mt-4">Silahkan tambahkan tamu atau periksa kembali tabel database.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-36">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-44 h-44 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-10 shadow-inner">
                                        <i class="ri-database-2-line text-8xl"></i>
                                    </div>
                                    <p class="text-slate-800 font-black text-giga-sub">Belum ada data tamu.</p>
                                    <p class="text-slate-400 text-giga-md mt-4">Silahkan tambahkan tamu atau periksa kembali tabel database.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Bagian Paginator -->
        <?php if(isset($daftarTamu) && method_exists($daftarTamu, 'links')): ?>
            <div class="p-12 border-t-8 border-slate-100 bg-slate-50 flex items-center justify-between">
                <span class="text-giga-md font-bold text-slate-500">Menampilkan data secara real-time</span>
                <div>
                    <?php echo e($daftarTamu->links()); ?>

                </div>
            </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/Data-tamu.blade.php ENDPATH**/ ?>