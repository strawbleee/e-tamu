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
    .cell-giga-padding {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
        padding-left: 2.5rem !important;
        padding-right: 2.5rem !important;
    }
</style>

<div class="space-y-12 w-full pb-24">
    
    <!-- Bagian Judul Utama -->
    <div class="border-b-8 border-slate-200 pb-10 flex flex-col xl:flex-row xl:items-center justify-between gap-8">
        <div>
            <h1 class="text-giga-title text-slate-900 tracking-tight">Pengaturan Manajemen Akun</h1>
            <p class="text-giga-sub text-slate-500 mt-6 font-bold">Kelola dan pantau akun admin resmi E-Tamu BKPSDM Kabupaten Tegal.</p>
        </div>
        <div class="bg-blue-600 text-white px-12 py-8 rounded-[2.5rem] font-black text-giga-sm shadow-2xl shadow-blue-600/40 flex items-center gap-6 shrink-0 self-start xl:self-auto">
            <i class="ri-shield-user-fill text-6xl"></i>
            <span>AKUN ADMIN KIOSK</span>
        </div>
    </div>

    <!-- Notifikasi Alert Sukses / Gagal -->
    <?php if(session('success')): ?>
        <div class="bg-emerald-50 border-4 border-emerald-200 text-emerald-800 px-8 py-6 rounded-3xl text-giga-sm font-bold">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="bg-red-50 border-4 border-red-200 text-red-800 px-8 py-6 rounded-3xl text-giga-sm font-bold">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- GRID UTAMA -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-10">
        
        <!-- KOLOM KIRI: FORM TAMBAH ADMIN BARU (Hanya Muncul untuk Super Admin) -->
        <?php if(Auth::user()->role === 'super_admin'): ?>
            <div class="xl:col-span-5 bg-white p-12 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 space-y-10">
                <div class="flex items-center gap-6 border-b-4 border-slate-100 pb-8">
                    <div class="w-24 h-24 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center shrink-0 shadow-sm">
                        <i class="ri-user-add-line text-6xl"></i>
                    </div>
                    <div>
                        <h3 class="text-giga-sub font-black text-slate-900 tracking-wide">Tambah Admin Baru</h3>
                        <p class="text-giga-sm text-slate-500 font-bold mt-2">Daftarkan akun admin baru</p>
                    </div>
                </div>

                <form action="<?php echo e(route('admin.pengaturan.store')); ?>" method="POST" class="space-y-8">
                    <?php echo csrf_field(); ?>
                    
                    <div class="space-y-4">
                        <label class="block text-giga-sm font-black text-slate-700 tracking-wide uppercase">NAMA LENGKAP</label>
                        <input type="text" name="name" placeholder="Contoh: Ahmad Fauzi" required
                               class="w-full px-10 py-9 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
                    </div>

                    <div class="space-y-4">
                        <label class="block text-giga-sm font-black text-slate-700 tracking-wide uppercase">NIP PEGAWAI</label>
                        <input type="text" name="nip" placeholder="Masukkan 18 digit NIP" 
                               class="w-full px-10 py-9 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
                    </div>

                    <div class="space-y-4">
                        <label class="block text-giga-sm font-black text-slate-700 tracking-wide uppercase">USERNAME LOGIN</label>
                        <input type="text" name="username" placeholder="Contoh: adminfauzi" required
                               class="w-full px-10 py-9 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
                    </div>

                    <div class="space-y-4">
                        <label class="block text-giga-sm font-black text-slate-700 tracking-wide uppercase">KATA SANDI</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" required
                               class="w-full px-10 py-9 bg-slate-50 border-4 border-slate-200 rounded-[2.5rem] font-black text-giga-md text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:bg-white transition-all shadow-inner">
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-black text-giga-md py-9 px-10 rounded-[2.5rem] shadow-2xl shadow-blue-600/40 transition flex items-center justify-center gap-5">
                            <i class="ri-save-3-line text-6xl"></i>
                            <span>Simpan Admin Baru</span>
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <!-- INFORMASI AKSES TERBATAS UNTUK ADMIN BIASA -->
            <div class="xl:col-span-5 bg-slate-50 p-12 rounded-[3.5rem] shadow-inner border-4 border-slate-200 flex flex-col justify-center items-center text-center space-y-8">
                <div class="w-32 h-32 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center shadow-sm">
                    <i class="ri-lock-line text-7xl"></i>
                </div>
                <div>
                    <h3 class="text-giga-sub font-black text-slate-800 tracking-wide">Akses Terbatas</h3>
                    <p class="text-giga-sm text-slate-500 font-bold mt-4 leading-relaxed">
                        Anda masuk sebagai Admin Biasa. Form pendaftaran admin baru dan hak hapus akun hanya dapat diakses oleh akun **Super Admin**.
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- KOLOM KANAN: DAFTAR AKUN ADMIN TERDAFTAR -->
        <div class="xl:col-span-7 bg-white p-12 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 space-y-10">
            <div class="flex items-center gap-6 border-b-4 border-slate-100 pb-8">
                <div class="w-24 h-24 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center shrink-0 shadow-sm">
                    <i class="ri-admin-line text-6xl"></i>
                </div>
                <div>
                    <h3 class="text-giga-sub font-black text-slate-900 tracking-wide">Daftar Akun Admin Terdaftar</h3>
                    <p class="text-giga-sm text-slate-500 font-bold mt-2">Kelola dan pantau admin yang aktif</p>
                </div>
            </div>

            <div class="rounded-[3.5rem] border-4 border-slate-100 overflow-hidden">
                <div class="bg-blue-700 text-white px-10 py-9 grid grid-cols-12 gap-6 font-black text-giga-md uppercase tracking-wider">
                    <div class="col-span-5">NAMA / NIP</div>
                    <div class="col-span-3">USERNAME</div>
                    <div class="col-span-4 text-center">AKSI MANAJEMEN</div>
                </div>

                <div class="divide-y-4 divide-slate-100 text-giga-md font-bold text-slate-700">
                    <?php if(isset($adminList)): ?>
                        <?php $__empty_1 = true; $__currentLoopData = $adminList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="cell-giga-padding grid grid-cols-12 gap-6 items-center hover:bg-slate-50/80 transition-colors">
                                <div class="col-span-5 flex items-center gap-6">
                                    <div class="w-24 h-24 bg-blue-100 text-blue-700 rounded-3xl flex items-center justify-center font-black text-4xl shrink-0 shadow-sm">
                                        <?php echo e(strtoupper(substr($admin->name, 0, 2))); ?>

                                    </div>
                                    <div>
                                        <h4 class="text-giga-md font-black text-slate-900"><?php echo e($admin->name); ?></h4>
                                        <p class="text-giga-sm text-slate-500 font-bold mt-1">NIP: <?php echo e($admin->nip ?? '-'); ?></p>
                                    </div>
                                </div>
                                <div class="col-span-3">
                                    <span class="px-6 py-3 bg-blue-50 text-blue-700 rounded-2xl font-black text-giga-sm inline-block border-2 border-blue-200">
                                        <?php echo e($admin->username); ?>

                                    </span>
                                </div>
                                <div class="col-span-4 text-center flex items-center justify-center gap-4">
                                    <?php if(isset($admin->is_current) && $admin->is_current): ?>
                                        <span class="inline-block px-8 py-4 rounded-3xl font-black text-giga-sm bg-emerald-50 text-emerald-600 border-4 border-emerald-100 shadow-sm">
                                            Anda Sedang Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-block px-8 py-4 rounded-3xl font-black text-giga-sm bg-slate-100 text-slate-500 border-4 border-slate-200 shadow-sm">
                                            Admin Terdaftar
                                        </span>
                                        
                                        <!-- Tombol Hapus HANYA MUNCUL JIKA USER LOGIN ADALAH SUPER ADMIN -->
                                        <?php if(Auth::user()->role === 'super_admin'): ?>
                                            <form action="<?php echo e(route('admin.pengaturan.destroy', $admin->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun admin <?php echo e($admin->name); ?>?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 active:scale-[0.98] text-white p-4 rounded-3xl shadow-xl transition flex items-center justify-center" title="Hapus Admin">
                                                    <i class="ri-delete-bin-line text-4xl"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="flex flex-col items-center justify-center text-center py-36 px-8">
                                <div class="w-44 h-44 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-10 shadow-inner">
                                    <i class="ri-user-unfollow-line text-8xl"></i>
                                </div>
                                <p class="text-slate-800 font-black text-giga-sub">Belum ada data admin terdaftar.</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center text-center py-36 px-8">
                            <div class="w-44 h-44 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-10 shadow-inner">
                                <i class="ri-user-unfollow-line text-8xl"></i>
                            </div>
                            <p class="text-slate-800 font-black text-giga-sub">Belum ada data admin terdaftar.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/pengaturan.blade.php ENDPATH**/ ?>