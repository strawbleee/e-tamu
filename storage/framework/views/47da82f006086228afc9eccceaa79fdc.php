<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - E-Tamu Kiosk</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body { overflow: hidden; -webkit-user-select: none; user-select: none; }
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
    </style>
</head>
<body class="bg-slate-700 min-h-screen flex items-center justify-center p-8 md:p-12">

    <div class="w-full max-w-4xl bg-white rounded-[3rem] shadow-2xl p-16 md:p-24 border border-gray-100 transition-all duration-300">
        
        <!-- Logo + Judul -->
        <div class="flex flex-col items-center text-center mb-14">
            <div class="mb-10 flex justify-center items-center">
                <img src="<?php echo e(asset('images/logo.png')); ?>" 
                     alt="Logo Kabupaten Tegal" 
                     class="w-64 md:w-72 h-auto drop-shadow-xl object-contain transition-all duration-300">
            </div>
            
            <h1 class="text-5xl md:text-6xl font-black text-slate-800 tracking-tight leading-tight">Selamat Datang Admin</h1>
            <p class="text-xl md:text-2xl text-slate-500 mt-4 font-bold">E-Tamu Digital BKPSDM Kabupaten Tegal</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="mb-10 p-6 bg-red-50 border-l-8 border-red-500 rounded-2xl flex items-start gap-4 shadow-sm">
                <i class="ri-error-warning-line text-red-500 text-4xl mt-0.5"></i>
                <div class="text-xl text-red-700 font-bold leading-relaxed"><?php echo e($errors->first()); ?></div>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.proses')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <!-- Username / NIP -->
            <div class="space-y-4">
                <label for="username" class="block text-lg font-black text-slate-500 uppercase tracking-widest">Username / NIP</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-7 text-slate-400">
                        <i class="ri-user-line text-4xl"></i>
                    </span>
                    <input type="text" id="username" name="username" value="<?php echo e(old('username')); ?>" placeholder="Masukkan Username atau NIP" required
                           class="w-full pl-20 pr-8 py-7 text-2xl border-4 border-slate-200 rounded-3xl focus:outline-none focus:border-blue-600 focus:ring-8 focus:ring-blue-100 transition text-slate-800 font-bold placeholder-slate-400 shadow-inner">
                </div>
            </div>

            <!-- Kata Sandi -->
            <div class="space-y-4 mt-6">
                <label for="password" class="block text-lg font-black text-slate-500 uppercase tracking-widest">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-7 text-slate-400">
                        <i class="ri-lock-2-line text-4xl"></i>
                    </span>
                    <input type="password" id="password" name="password" placeholder="••••••••" required
                           class="w-full pl-20 pr-20 py-7 text-2xl border-4 border-slate-200 rounded-3xl focus:outline-none focus:border-blue-600 focus:ring-8 focus:ring-blue-100 transition text-slate-800 font-bold placeholder-slate-400 shadow-inner">
                    <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 flex items-center pr-7 text-slate-400 hover:text-slate-600">
                        <i id="eye-icon" class="ri-eye-line text-4xl"></i>
                    </button>
                </div>
            </div>

            <!-- Captcha -->
            <div class="space-y-4 mt-6">
                <label class="block text-lg font-black text-slate-500 uppercase tracking-widest">Verifikasi Keamanan (CAPTCHA)</label>
                <div class="grid grid-cols-5 gap-6">
                    <div class="col-span-2 bg-slate-100 border-4 border-slate-200 rounded-3xl flex items-center justify-center p-6 shadow-inner">
                        <span class="text-4xl font-black text-slate-700 tracking-wider"><?php echo e($captcha_teks); ?></span>
                    </div>
                    <div class="col-span-3">
                        <input type="number" name="captcha" placeholder="Hasil hitung" required autocomplete="off"
                               class="w-full px-8 py-7 text-2xl border-4 border-slate-200 rounded-3xl focus:outline-none focus:border-blue-600 focus:ring-8 focus:ring-blue-100 transition text-slate-800 font-black tracking-widest placeholder-slate-400 shadow-inner">
                    </div>
                </div>
            </div>

            <!-- Tombol Masuk -->
            <div class="pt-8">
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-black text-3xl py-7 rounded-3xl shadow-2xl shadow-blue-600/30 transition flex items-center justify-center gap-4">
                    <span>Masuk ke Dashboard</span>
                    <i class="ri-arrow-right-line text-4xl"></i>
                </button>
            </div>
        </form>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.className = 'ri-eye-off-line text-4xl';
            } else {
                passwordInput.type = 'password';
                eyeIcon.className = 'ri-eye-line text-4xl';
            }
        }
    </script>
</body>
</html><?php /**PATH C:\laragon\www\e-tamu\resources\views/admin/login.blade.php ENDPATH**/ ?>