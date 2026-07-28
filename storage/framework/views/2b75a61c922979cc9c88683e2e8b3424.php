<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tamu Digital - BKPSDM Kab. Tegal</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            user-select: none;
        }
        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        body {
            background: linear-gradient(135deg, rgba(10, 60, 140, 0.88), rgba(25, 118, 210, 0.80)), url('<?php echo e(asset("images/gedung-tegal.png")); ?>');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        /* CARD ANJUNGAN KIOSK (Jauh Lebih Besar) */
        .splash-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-radius: 48px;
            padding: 70px 90px;
            text-align: center;
            box-shadow: 0 35px 80px rgba(0, 0, 0, 0.45);
            max-width: 1300px;
            width: 85%;
            animation: fadeIn 0.8s ease-out;
        }

        /* LOGO ANJUNGAN */
        .logo {
            width: 260px;
            height: auto;
            margin-bottom: 35px;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.35));
            animation: zoom 0.9s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* JUDUL UTAMA ANJUNGAN */
        h1 {
            font-size: 82px;
            letter-spacing: 4px;
            margin-bottom: 20px;
            font-weight: 900;
            text-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
            text-transform: uppercase;
        }

        /* SUBTITLE ANJUNGAN */
        h3 {
            font-size: 38px;
            font-weight: 700;
            opacity: 0.95;
            line-height: 1.5;
            margin-bottom: 30px;
            color: #E3F2FD;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        }

        /* PROGRESS BAR TEBAL & PANJANG */
        .loading {
            width: 750px;
            max-width: 100%;
            height: 22px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50px;
            margin: 50px auto 25px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: inset 0 3px 6px rgba(0,0,0,0.3);
        }
        .bar {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #FFE082, #FFF176, #ffffff);
            border-radius: 50px;
            box-shadow: 0 0 20px rgba(255, 241, 118, 0.9);
            animation: loading 4.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        /* TEKS LOADING ANJUNGAN */
        .text-loading {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #FFF9C4;
            animation: pulseText 1.5s infinite;
        }

        /* FOOTER ANJUNGAN */
        .footer {
            margin-top: 60px;
            font-size: 26px;
            opacity: 0.95;
            line-height: 1.6;
            color: #E0E0E0;
        }
        .footer strong {
            color: #FFF176;
            font-size: 30px;
            font-weight: 900;
        }

        /* Keyframes Animasi */
        @keyframes loading {
            to { width: 100%; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes zoom {
            from { transform: scale(0.6); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        @keyframes pulseText {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }
    </style>
</head>
<body>

    <div class="splash-card">
        <img src="<?php echo e(asset('images/logo.png')); ?>" class="logo" alt="Logo">
        
        <h1>E-TAMU DIGITAL</h1>
        
        <h3>
            Badan Kepegawaian dan Pengembangan<br>
            Sumber Daya Manusia Kabupaten Tegal
        </h3>
        
        <div class="loading">
            <div class="bar"></div>
        </div>
        
        <div class="text-loading">
            <i class="fa-solid fa-spinner fa-spin-pulse" style="margin-right: 15px;"></i>Memuat Sistem...
        </div>
        
        <div class="footer">
            Powered by<br>
            <strong>Teknik Informatika</strong> | Politeknik Baja Tegal
        </div>
    </div>
    
<script>
    // ==========================================
    // 1. TIMEOUT TRANSISI HALAMAN
    // ==========================================
    setTimeout(function(){
        document.body.style.transition = "opacity 0.6s ease";
        document.body.style.opacity = "0";
        
        setTimeout(function(){
            window.location = "/landing";
        }, 600);
    }, 4400);

    // ==========================================
    // 2. FITUR KEAMANAN KIOSK
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

    // ==========================================
    // 3. SEMBUNYIKAN KURSOR OTOMATIS (3 DETIK)
    // ==========================================
    let cursorTimer;
    document.onmousemove = function(){
        document.body.style.cursor = "default";
        clearTimeout(cursorTimer);
        cursorTimer = setTimeout(function(){
            document.body.style.cursor = "none";
        }, 3000);
    };
</script>

</body>
</html><?php /**PATH C:\laragon\www\e-tamu\resources\views/splash.blade.php ENDPATH**/ ?>