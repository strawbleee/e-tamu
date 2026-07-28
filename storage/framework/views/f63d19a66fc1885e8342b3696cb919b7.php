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
    .cell-giga-padding {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
        padding-left: 2.5rem !important;
        padding-right: 2.5rem !important;
    }
</style>

<div class="space-y-12 w-full pb-24">
    
    <!-- Bagian Judul Utama & Tombol Refresh Giga Jumbo -->
    <div class="border-b-8 border-slate-200 pb-10 flex flex-col xl:flex-row xl:items-center justify-between gap-8">
        <div>
            <h1 class="text-giga-title text-slate-900 tracking-tight">Kunjungan Hari Ini</h1>
            <p class="text-giga-sub text-slate-500 mt-6 font-bold">
                Data live antrean dan tamu masuk untuk tanggal <?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y')); ?>.
            </p>
        </div>
        <button onclick="window.location.reload()" class="bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white px-12 py-8 rounded-[2.5rem] font-black text-giga-sm shadow-2xl shadow-blue-600/40 flex items-center gap-6 shrink-0 transition self-start xl:self-auto cursor-pointer">
            <i class="ri-refresh-line text-5xl"></i>
            <span>Refresh Antrian</span>
        </button>
    </div>

    <!-- 3 KOTAK STATISTIK KUNJUNGAN HARI INI GIGA JUMBO -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Total Antrian -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">Total Antrian</span>
                <span class="text-giga-number text-slate-900 tracking-tighter block"><?php echo e($totalAntrian ?? count($kunjunganHariIni ?? [])); ?></span>
            </div>
            <div class="w-32 h-32 bg-blue-50 text-blue-600 rounded-[2rem] flex items-center justify-center text-7xl shadow-md shrink-0">
                <i class="ri-user-shared-line"></i>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">Selesai</span>
                <span class="text-giga-number text-emerald-600 tracking-tighter block"><?php echo e($selesai ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-emerald-50 text-emerald-600 rounded-[2rem] flex items-center justify-center text-7xl shadow-md shrink-0">
                <i class="ri-checkbox-circle-fill"></i>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-2xl border-4 border-slate-100 flex items-center justify-between">
            <div class="space-y-4">
                <span class="text-giga-xs font-black text-slate-400 uppercase tracking-widest block">Menunggu</span>
                <span class="text-giga-number text-amber-500 tracking-tighter block"><?php echo e($menunggu ?? 0); ?></span>
            </div>
            <div class="w-32 h-32 bg-amber-50 text-amber-600 rounded-[2rem] flex items-center justify-center text-7xl shadow-md shrink-0">
                <i class="ri-time-fill"></i>
            </div>
        </div>

    </div>

    <!-- Tabel Daftar Kunjungan Hari Ini Giga Jumbo -->
    <div class="bg-white rounded-[3.5rem] shadow-2xl border-4 border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-700 text-white text-giga-md font-black uppercase tracking-wider">
                        <th class="cell-giga-padding text-center w-48">No. Antrian</th>
                        <th class="cell-giga-padding">Nama Tamu & Instansi</th>
                        <th class="cell-giga-padding">Keperluan / Tujuan</th>
                        <th class="cell-giga-padding text-center w-64">Waktu Masuk</th>
                        <th class="cell-giga-padding text-center w-64">Status</th>
                        <th class="cell-giga-padding text-center w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-4 divide-slate-100 text-giga-md font-bold text-slate-700">
                    <?php if(isset($kunjunganHariIni) && count($kunjunganHariIni) > 0): ?>
                        <?php $__currentLoopData = $kunjunganHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kunjungan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $namaTamu = $kunjungan->nama_lengkap ?? $kunjungan->nama ?? 'Tamu';
                                $nomorAntrian = $kunjungan->nomor_antrian ?? sprintf('%02d', $index + 1);
                                $waktuMasuk = isset($kunjungan->created_at) ? \Carbon\Carbon::parse($kunjungan->created_at)->format('H:i') : '-';
                                $status = strtolower($kunjungan->status ?? 'menunggu');
                                
                                $statusClass = 'bg-amber-100 text-amber-700';
                                if(in_array($status, ['selesai', 'completed', 'approved'])) {
                                    $statusClass = 'bg-emerald-100 text-emerald-700';
                                } elseif(in_array($status, ['batal', 'cancelled', 'rejected'])) {
                                    $statusClass = 'bg-rose-100 text-rose-700';
                                }
                            ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="cell-giga-padding text-center font-black text-blue-600 text-giga-sub">
                                    <?php echo e($nomorAntrian); ?>

                                </td>
                                <td class="cell-giga-padding font-black text-slate-900">
                                    <div class="flex items-center gap-6">
                                        <div class="w-24 h-24 bg-blue-100 text-blue-700 rounded-3xl flex items-center justify-center font-black text-4xl shrink-0 shadow-sm">
                                            <?php echo e(strtoupper(substr($namaTamu, 0, 1))); ?>

                                        </div>
                                        <div>
                                            <h4><?php echo e($namaTamu); ?></h4>
                                            <p class="text-giga-xs text-slate-500 font-bold mt-1"><?php echo e($kunjungan->instansi ?? 'Umum'); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="cell-giga-padding text-slate-800">
                                    <div class="font-bold"><?php echo e($kunjungan->keperluan ?? '-'); ?></div>
                                    <div class="text-giga-xs text-slate-500 mt-2 font-medium">Tujuan: <?php echo e($kunjungan->tujuan ?? $kunjungan->tujuan_dinas ?? '-'); ?></div>
                                </td>
                                <td class="cell-giga-padding text-center font-mono text-slate-700">
                                    <?php echo e($waktuMasuk); ?> WIB
                                </td>
                                <td class="cell-giga-padding text-center">
                                    <span class="px-8 py-4 rounded-3xl text-giga-xs font-black inline-block uppercase tracking-wider <?php echo e($statusClass); ?>">
                                        <?php echo e($kunjungan->status ?? 'Menunggu'); ?>

                                    </span>
                                </td>
                                <td class="cell-giga-padding text-center">
                                    <div class="flex items-center justify-center">
                                        <button onclick="showDetailModal('<?php echo e($namaTamu); ?>', '<?php echo e($kunjungan->instansi ?? 'Umum'); ?>', '<?php echo e($kunjungan->keperluan ?? '-'); ?>', '<?php echo e($kunjungan->tujuan ?? '-'); ?>', '<?php echo e($waktuMasuk); ?> WIB')" class="w-28 h-28 bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 rounded-3xl flex items-center justify-center text-5xl transition shadow-lg cursor-pointer" title="Detail Kunjungan">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-36">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-44 h-44 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-10 shadow-inner">
                                        <i class="ri-user-shared-line text-8xl"></i>
                                    </div>
                                    <p class="text-slate-800 font-black text-giga-sub">Belum Ada Antrian Tamu</p>
                                    <p class="text-slate-400 text-giga-md mt-4">Hari baru telah dimulai. Daftar antrean kunjungan hari ini akan muncul di sini secara otomatis.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Simple Detail Tamu -->
<div id="modal-detail" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md hidden items-center justify-center z-50 p-8">
    <div class="bg-white rounded-[3.5rem] max-w-4xl w-full p-12 shadow-2xl border-4 border-slate-100">
        <div class="border-b-4 border-slate-100 pb-6 mb-8 flex justify-between items-center">
            <h3 class="text-giga-md font-black text-slate-900">Rincian Kunjungan</h3>
            <button onclick="hideDetailModal()" class="text-slate-400 hover:text-slate-600 text-5xl font-black cursor-pointer">&times;</button>
        </div>
        <div class="space-y-6 text-giga-xs text-slate-700">
            <div><span class="font-black text-slate-400 block uppercase">Nama Tamu:</span> <p id="modal-nama" class="font-black text-slate-900 text-giga-sm"></p></div>
            <div><span class="font-black text-slate-400 block uppercase">Instansi:</span> <p id="modal-instansi" class="font-bold text-slate-800"></p></div>
            <div><span class="font-black text-slate-400 block uppercase">Keperluan:</span> <p id="modal-keperluan" class="font-bold text-slate-800"></p></div>
            <div><span class="font-black text-slate-400 block uppercase">Tujuan:</span> <p id="modal-tujuan" class="font-bold text-slate-800"></p></div>
            <div><span class="font-black text-slate-400 block uppercase">Waktu Masuk:</span> <p id="modal-waktu" class="font-mono font-bold text-blue-600"></p></div>
        </div>
        <div class="mt-10 text-right">
            <button onclick="hideDetailModal()" class="bg-slate-900 text-white px-10 py-6 rounded-3xl font-black text-giga-xs hover:bg-slate-800 cursor-pointer">Tutup</button>
        </div>
    </div>
</div>

<script>
    function showDetailModal(nama, instansi, keperluan, tujuan, waktu) {
        document.getElementById('modal-nama').innerText = nama;
        document.getElementById('modal-instansi').innerText = instansi;
        document.getElementById('modal-keperluan').innerText = keperluan;
        document.getElementById('modal-tujuan').innerText = tujuan;
        document.getElementById('modal-waktu').innerText = waktu;
        
        const modal = document.getElementById('modal-detail');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function hideDetailModal() {
        const modal = document.getElementById('modal-detail');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Auto Refresh Halaman setiap 10 detik agar data kounter & tabel selalu sync secara Realtime
    setInterval(function() {
        window.location.reload();
    }, 10000);
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/kunjungan-hari-ini.blade.php ENDPATH**/ ?>