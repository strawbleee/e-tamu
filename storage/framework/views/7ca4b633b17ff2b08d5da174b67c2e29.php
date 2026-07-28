<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin E-Tamu Kiosk - BKPSDM Kab. Tegal</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- RemixIcon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- CSS UTAMA KIOSK MONSTER / GIGA JUMBO -->
    <style>
        /* Lebar sidebar dikunci raksasa untuk Kiosk Mode */
        .kiosk-sidebar-width {
            width: 550px !important;
            min-width: 550px !important;
        }

        /* Ukuran judul halaman & sub-judul seragam */
        .kiosk-main-title {
            font-size: 6rem !important; /* 96px */
            line-height: 1 !important;
            font-weight: 900 !important;
        }

        .kiosk-main-subtitle {
            font-size: 3rem !important; /* 48px */
            line-height: 1.2 !important;
        }

        /* Navigasi Monster Jumbo untuk Layar Sentuh Kiosk */
        .kiosk-nav-link {
            font-size: 2.25rem !important; /* 36px */
            line-height: 1.2 !important;
            padding-top: 1.75rem !important;
            padding-bottom: 1.75rem !important;
            padding-left: 2.25rem !important;
            padding-right: 2.25rem !important;
            border-radius: 2rem !important;
        }

        /* Custom Scrollbar Jumbo */
        ::-webkit-scrollbar {
            width: 16px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #64748b;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-slate-100 font-sans antialiased h-screen w-screen overflow-hidden text-slate-800">

    <div class="flex h-full w-full">
        
        <!-- SIDEBAR MONSTER / GIGA JUMBO -->
        <aside class="kiosk-sidebar-width bg-blue-700 text-white flex flex-col justify-between p-10 shadow-2xl shrink-0 h-full overflow-y-auto">
            
            <div class="space-y-10">
                <!-- Header Logo Monster (Tanpa Kotak Putih) -->
                <div class="flex items-center gap-6 px-2">
                    <div class="w-28 h-28 flex items-center justify-center shrink-0">
                        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo Kab Tegal" class="w-full h-full object-contain drop-shadow-md">
                    </div>
                    <div>
                        <h2 class="text-4xl font-black tracking-wider leading-none text-white uppercase">E-TAMU DIGITAL</h2>
                        <p class="text-xl text-blue-200 font-extrabold uppercase tracking-widest mt-2">BKPSDM KAB. TEGAL</p>
                    </div>
                </div>

                <!-- Admin Profile Card Monster -->
                <div class="bg-blue-800/80 border-4 border-blue-400/40 p-8 rounded-[2.5rem] flex items-center gap-6 shadow-inner">
                    <div class="w-24 h-24 bg-blue-500 text-white rounded-3xl flex items-center justify-center font-black text-5xl shadow-lg shrink-0">
                        A
                    </div>
                    <div class="overflow-hidden flex-1 space-y-1">
                        <h3 class="text-3xl font-black text-white truncate">Administrator</h3>
                        <p class="text-xl text-blue-200 font-bold truncate">admin - KIOSK</p>
                        <p class="text-base text-blue-300 font-mono tracking-tight truncate">198701012024001</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white shrink-0 shadow-md">
                        <i class="ri-arrow-left-s-line text-3xl"></i>
                    </div>
                </div>

                <!-- Menu Navigasi Monster -->
                <nav class="space-y-4 pt-4">
                    <?php
                        $menus = [
                            ['name' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'ri-dashboard-3-fill'],
                            ['name' => 'Data Tamu', 'url' => '/admin/data-tamu', 'icon' => 'ri-contacts-book-2-fill'],
                            ['name' => 'Kunjungan Hari Ini', 'url' => '/admin/kunjungan-hari-ini', 'icon' => 'ri-calendar-check-fill'],
                            ['name' => 'Jadwal Tamu', 'url' => '/admin/jadwal-tamu', 'icon' => 'ri-calendar-todo-fill'],
                            ['name' => 'Laporan', 'url' => '/admin/laporan', 'icon' => 'ri-file-chart-fill'],
                            ['name' => 'Statistik', 'url' => '/admin/statistik', 'icon' => 'ri-pie-chart-2-fill'],
                            ['name' => 'Pengaturan', 'url' => '/admin/pengaturan', 'icon' => 'ri-settings-3-fill'],
                        ];
                    ?>

                    <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isActive = request()->is(trim($menu['url'], '/').'*');
                        ?>
                        <a href="<?php echo e($menu['url']); ?>" 
                           class="kiosk-nav-link flex items-center gap-7 font-black transition-all duration-200 active:scale-[0.98] <?php echo e($isActive ? 'bg-white text-blue-700 shadow-2xl scale-[1.02]' : 'text-blue-100 hover:bg-blue-800/80 hover:text-white'); ?>">
                            <i class="<?php echo e($menu['icon']); ?> text-5xl shrink-0"></i>
                            <span class="tracking-wide"><?php echo e($menu['name']); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
            </div>

            <!-- Tombol Logout Monster Jumbo -->
            <div class="pt-8 border-t-4 border-blue-500/40 mt-8">
                <form action="/logout" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 active:scale-[0.98] text-white font-black text-3xl py-7 px-8 rounded-[2rem] shadow-2xl transition flex items-center justify-center gap-5">
                        <i class="ri-logout-box-r-line text-5xl"></i>
                        <span>Keluar / Logout</span>
                    </button>
                </form>
            </div>

        </aside>

        <!-- KONTEN UTAMA HALAMAN (Monster Padding) -->
        <main class="flex-1 overflow-y-auto p-16 h-full bg-[#f8fafc]">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

    </div>

</body>
</html><?php /**PATH C:\laragon\www\e-tamu\resources\views/layouts/admin-layout.blade.php ENDPATH**/ ?>