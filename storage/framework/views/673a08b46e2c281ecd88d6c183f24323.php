<?php $__env->startSection('content'); ?>
<!-- CSS SKALA MEGA JUMBO UNTUK KIOSK SCREEN -->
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
    .cell-giga-padding {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
        padding-left: 2.5rem !important;
        padding-right: 2.5rem !important;
    }
</style>

<div class="space-y-12 w-full pb-24">
    
    <!-- Notifikasi Sukses -->
    <?php if(session('success')): ?>
        <div class="bg-emerald-100 border-4 border-emerald-500 text-emerald-800 p-8 rounded-3xl font-bold text-giga-sm flex items-center gap-6 shadow-xl">
            <i class="ri-checkbox-circle-fill text-6xl text-emerald-600"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <!-- Bagian Judul Utama & Tombol Tambah Jadwal Giga Jumbo -->
    <div class="border-b-8 border-slate-200 pb-10 flex flex-col xl:flex-row xl:items-center justify-between gap-8">
        <div>
            <h1 class="text-giga-title text-slate-900 tracking-tight">Agenda Jadwal Kunjungan</h1>
            <p class="text-giga-sub text-slate-500 mt-6 font-bold">Peninjauan, manajemen waktu, dan verifikasi status kehadiran tamu.</p>
        </div>
        <!-- Tombol untuk membuka Modal Tambah Jadwal -->
        <button onclick="toggleModal(true)" class="bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white px-12 py-8 rounded-[2.5rem] font-black text-giga-sm shadow-2xl shadow-blue-600/40 flex items-center gap-6 shrink-0 transition self-start xl:self-auto cursor-pointer">
            <i class="ri-add-circle-fill text-5xl"></i>
            <span>Tambah Jadwal</span>
        </button>
    </div>

    <!-- Kotak Pencarian / Filter Giga Jumbo -->
    <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100">
        <form method="GET" action="<?php echo e(route('admin.jadwal')); ?>" class="grid grid-cols-1 xl:grid-cols-12 gap-8">
            <div class="relative xl:col-span-6">
                <span class="absolute inset-y-0 left-0 flex items-center pl-10 pointer-events-none text-slate-400 text-5xl">
                    <i class="ri-search-line"></i>
                </span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                       placeholder="Cari berdasarkan nama tamu/instansi..." 
                       class="w-full pl-28 pr-10 py-8 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
            </div>
            <div class="relative xl:col-span-4">
                <span class="absolute inset-y-0 left-0 flex items-center pl-10 pointer-events-none text-slate-400 text-5xl">
                    <i class="ri-calendar-line"></i>
                </span>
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

    <!-- Tabel Agenda Jadwal Kunjungan Giga Jumbo -->
    <div class="bg-white rounded-[3.5rem] shadow-2xl border-4 border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-700 text-white text-giga-md font-black uppercase tracking-wider">
                        <th class="cell-giga-padding">Tamu & Instansi</th>
                        <th class="cell-giga-padding">Tujuan & Keperluan</th>
                        <th class="cell-giga-padding">Waktu Pelaksanaan</th>
                        <th class="cell-giga-padding text-center">Status</th>
                        <th class="cell-giga-padding text-center w-72">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y-4 divide-slate-100 text-giga-md font-bold text-slate-700">
                    <?php $__empty_1 = true; $__currentLoopData = $jadwalTamu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="cell-giga-padding font-black text-slate-900">
                                <div class="flex items-center gap-6">
                                    <div class="w-24 h-24 bg-blue-100 text-blue-700 rounded-3xl flex items-center justify-center font-black text-4xl shrink-0 shadow-sm">
                                        <?php echo e(strtoupper(substr($jadwal->nama_tamu ?? 'J', 0, 1))); ?>

                                    </div>
                                    <div>
                                        <h4><?php echo e($jadwal->nama_tamu); ?></h4>
                                        <p class="text-giga-xs text-slate-500 font-bold mt-1"><?php echo e($jadwal->instansi ?? 'Umum'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="cell-giga-padding text-slate-800">
                                <div class="font-bold"><?php echo e($jadwal->tujuan ?? '-'); ?></div>
                            </td>
                            <td class="cell-giga-padding font-mono text-slate-700">
                                <?php echo e(date('d/m/Y H:i', strtotime($jadwal->waktu_pelaksanaan))); ?>

                            </td>
                            <td class="cell-giga-padding text-center">
                                <span class="px-8 py-4 rounded-3xl text-giga-xs font-black inline-block <?php echo e(($jadwal->status ?? '') == 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'); ?>">
                                    <?php echo e($jadwal->status ?? 'Terjadwal'); ?>

                                </span>
                            </td>
                            <td class="cell-giga-padding text-center">
                                <div class="flex items-center justify-center gap-6">
                                    <button class="w-28 h-28 bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 rounded-3xl flex items-center justify-center text-5xl transition shadow-lg" title="Ubah Status">
                                        <i class="ri-checkbox-circle-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-36">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-44 h-44 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-10 shadow-inner">
                                        <i class="ri-calendar-close-line text-8xl"></i>
                                    </div>
                                    <p class="text-slate-800 font-black text-giga-sub">Tidak ditemukan jadwal kunjungan yang cocok.</p>
                                    <p class="text-slate-400 text-giga-md mt-4">Silahkan tambahkan jadwal baru atau sesuaikan filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Bagian Paginator Giga Jumbo -->
        <?php if(method_exists($jadwalTamu, 'links')): ?>
            <div class="p-10 border-t-4 border-slate-100 bg-slate-50 flex flex-col md:flex-row items-center justify-between gap-6">
                <span class="text-giga-xs font-bold text-slate-500">Menampilkan agenda jadwal real-time dari database</span>
                <div>
                    <?php echo e($jadwalTamu->links()); ?>

                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- MODAL POPUP TAMBAH JADWAL GIGA JUMBO -->
<div id="modalTambahJadwal" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-md flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-5xl rounded-[4rem] shadow-2xl border-4 border-slate-100 overflow-hidden transform transition-all">
        <div class="bg-blue-700 text-white p-10 flex items-center justify-between">
            <h3 class="text-giga-sm font-black flex items-center gap-4">
                <i class="ri-add-circle-fill text-4xl"></i> Tambah Jadwal Tamu Baru
            </h3>
            <button onclick="toggleModal(false)" class="w-16 h-16 bg-blue-800 hover:bg-blue-900 text-white rounded-full flex items-center justify-center text-3xl transition">
                <i class="ri-close-line"></i>
            </button>
        </div>
        
        <form action="<?php echo e(route('admin.jadwal.store')); ?>" method="POST" class="p-12 space-y-8">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-slate-800 font-black text-giga-xs mb-3">Nama Tamu</label>
                <input type="text" name="nama_tamu" required placeholder="Masukkan nama lengkap tamu..." 
                       class="w-full px-8 py-6 bg-slate-50 border-4 border-slate-200 rounded-3xl font-bold text-giga-xs text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-slate-800 font-black text-giga-xs mb-3">Instansi / Asal</label>
                <input type="text" name="instansi" required placeholder="Masukkan asal instansi/lembaga..." 
                       class="w-full px-8 py-6 bg-slate-50 border-4 border-slate-200 rounded-3xl font-bold text-giga-xs text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-slate-800 font-black text-giga-xs mb-3">Tujuan / Keperluan</label>
                <textarea name="tujuan" rows="3" required placeholder="Tuliskan tujuan kunjungan..." 
                          class="w-full px-8 py-6 bg-slate-50 border-4 border-slate-200 rounded-3xl font-bold text-giga-xs text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition"></textarea>
            </div>

            <div>
                <label class="block text-slate-800 font-black text-giga-xs mb-3">Waktu Pelaksanaan</label>
                <input type="datetime-local" name="waktu_pelaksanaan" required 
                       class="w-full px-8 py-6 bg-slate-50 border-4 border-slate-200 rounded-3xl font-bold text-giga-xs text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition">
            </div>

            <div class="flex items-center justify-end gap-6 pt-6 border-t-2 border-slate-100">
                <button type="button" onclick="toggleModal(false)" class="px-10 py-6 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-3xl font-black text-giga-xs transition">
                    Batal
                </button>
                <button type="submit" class="px-12 py-6 bg-blue-600 hover:bg-blue-700 text-white rounded-3xl font-black text-giga-xs shadow-xl shadow-blue-600/30 transition">
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModel(show) {} // dummy function guard
    function toggleModal(show) {
        const modal = document.getElementById('modalTambahJadwal');
        if (show) {
            modal.classList.remove('hidden');
        } else {
            modal.classList.add('hidden');
        }
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/jadwal-tamu.blade.php ENDPATH**/ ?>