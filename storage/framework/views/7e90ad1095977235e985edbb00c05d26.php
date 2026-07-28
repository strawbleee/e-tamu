<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tamu Digital BKPSDM</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            user-select:none;
        }
        html, body{
            width:100%;
            height:100%;
            overflow:hidden;
        }
        body{
            background: linear-gradient(135deg, rgba(10,70,150,.82), rgba(30,136,229,.58)), url('<?php echo e(asset("images/gedung-tegal.png")); ?>');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            animation:fadeIn .6s ease-out;
            transition: opacity 0.5s ease;
            position: relative;
        }

        /* --- STYLE TOMBOL ADMIN POJOK KANAN ATAS (DI-UPGRADE PROPORSI JUMBO) --- */
        .btn-admin-top {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: white;
            padding: 18px 36px;            /* Ukuran tombol tebal & besar */
            border-radius: 50px;           /* Melengkung sempurna */
            font-size: 26px;               /* Font tulisan diperbesar mencolok */
            font-weight: 800;              /* Ketebalan ekstra bold */
            border: 2px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-admin-top i {
            font-size: 28px;               /* Ikon perisai berukuran besar */
        }
        .btn-admin-top:hover {
            background: rgba(255, 255, 255, 0.95);
            color: #1565C0;
            transform: translateY(-4px) scale(1.03); /* Animasi pop-up visual */
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.35);
        }

        /* --- CONTAINER DAN ELEMEN UTAMA --- */
        .container{
            width:98%;
            max-width:1800px;
            text-align:center;
            padding: 10px 0;
        }
        .logo{
            width:140px;
            margin-bottom:10px;
            pointer-events:none;
            filter: drop-shadow(0 4px 10px rgba(0,0,0,0.25));
        }
        .title{
            color:white;
            font-size:62px;
            font-weight:900;
            letter-spacing:2px;
            text-shadow: 0 6px 18px rgba(0,0,0,.35);
        }
        .subtitle{
            color:white;
            font-size:22px;
            margin-top:8px;
            opacity:.95;
            line-height: 1.4;
            font-weight: 500;
        }
        .datetime{
            margin-top:20px;
            color:white;
            background: rgba(0, 0, 0, 0.2);
            display: inline-block;
            padding: 12px 45px;
            border-radius: 50px;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        #jam{
            font-size:50px;
            font-weight:800;
            letter-spacing: 1.5px;
            color: #FFF176;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        #tanggal{
            font-size:18px;
            margin-top:2px;
            opacity: 0.95;
            font-weight: 600;
        }

        /* --- MENU DAN KARTU OPSI (SANGAT BESAR) --- */
        .menu{
            margin-top:35px;
            display:flex;
            justify-content:center;
            gap:50px;
            flex-wrap:wrap;
        }
        .card{
            width:750px;          
            min-height:520px;     
            background:rgba(255,255,255,.18);
            backdrop-filter:blur(22px);
            -webkit-backdrop-filter:blur(22px);
            border-radius:45px;
            border:1px solid rgba(255,255,255,.35);
            padding:55px 50px;
            box-shadow: 0 30px 60px rgba(0,0,0,.25);
            transition:.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card:hover{
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 40px 80px rgba(0,0,0,.35);
            background:rgba(255,255,255,.24);
        }
        .icon{
            font-size:110px;      
            color: #FFF176;
            margin-bottom:20px;
            text-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
        .card h2{
            color:white;
            font-size:52px;       
            margin-bottom:20px;
            font-weight: 800;
        }
        .card p{
            color:white;
            line-height:1.6;
            margin-bottom:35px;
            font-size:26px;       
            opacity: 0.95;
        }

        /* TOMBOL AKSI UTAMA */
        .btn{
            display:block;
            text-decoration:none;
            padding:28px;         
            border-radius:60px;
            font-size:32px;       
            font-weight:900;
            letter-spacing:1.5px;
            transition:.3s;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            text-transform: uppercase;
        }
        .btn-blue{
            background:white;
            color:#1565C0;
        }
        .btn-blue:hover{
            background:#E3F2FD;
            transform: scale(1.03);
            box-shadow: 0 12px 30px rgba(0,0,0,0.35);
        }
        .btn-green{
            background:#43A047;
            color:white;
        }
        .btn-green:hover{
            background:#2E7D32;
            transform: scale(1.03);
            box-shadow: 0 12px 30px rgba(0,0,0,0.35);
        }
        .footer{
            margin-top:35px;
            color:white;
            opacity:.85;
            font-size: 18px;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        @keyframes fadeIn{
            from{ opacity:0; transform: translateY(15px); }
            to{ opacity:1; transform: translateY(0); }
        }

        @media(max-width:1500px){
            .card{ width:620px; min-height:480px; padding: 40px; }
            .card h2{ font-size:42px; }
            .card p{ font-size:22px; }
            .btn { font-size: 26px; padding: 22px; }
        }
    </style>
</head>
<body>

<!-- TOMBOL MASUK ADMIN DI POJOK KANAN ATAS -->
<div style="position: absolute; top: 35px; right: 35px; z-index: 9999;">
    <a href="/login-admin" class="btn-admin-top">
        <i class="fa-solid fa-user-shield"></i> Masuk Admin
    </a>
</div>

<div class="container">
    <img src="<?php echo e(asset('images/logo.png')); ?>" class="logo" alt="Logo">
    <h1 class="title">E-TAMU DIGITAL</h1>
    <p class="subtitle">
        Badan Kepegawaian dan Pengembangan Sumber Daya Manusia Kabupaten Tegal
    </p>

    <div class="datetime">
        <div id="jam">00:00:00</div>
        <div id="tanggal">Memuat Tanggal...</div>
    </div>

    <div class="menu">
        <div class="card">
            <div>
                <div class="icon">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <h2>Kios Anjungan</h2>
                <p>
                    Registrasi kunjungan tamu secara digital. Silakan mengisi data diri untuk memperoleh nomor antrean sesuai bidang tujuan.
                </p>
            </div>
            <a href="/form" class="btn btn-blue">BUKA ANJUNGAN</a>
        </div>

        <div class="card">
            <div>
                <div class="icon">
                    <i class="fa-solid fa-star-half-stroke"></i>
                </div>
                <h2>Feedback</h2>
                <p>
                    Berikan penilaian atau indeks kepuasan terhadap pelayanan dan sistem E-Tamu BKPSDM setelah keperluan Anda selesai.
                </p>
            </div>
            <a href="/feedback" class="btn btn-green">ISI FEEDBACK</a>
        </div>
    </div>

    <div class="footer">
        © 2026 BKPSDM Kabupaten Tegal | Powered by Teknik Informatika
    </div>
</div>

<script>
    // ==========================================
    // 1. DIGITAL CLOCK
    // ==========================================
    function updateClock(){
        const now = new Date();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        document.getElementById("jam").textContent = `${jam}:${menit}:${detik}`;

        document.getElementById("tanggal").textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }
    setInterval(updateClock, 1000);
    updateClock();

    // ==========================================
    // 2. SMOOTH TRANSITION FADE-OUT VIA LINK
    // ==========================================
    document.querySelectorAll(".btn, .btn-admin-top").forEach(link => {
        link.addEventListener("click", function(e){
            e.preventDefault();
            const tujuan = this.href;
            
            document.body.style.opacity = "0";
            setTimeout(() => {
                window.location = tujuan;
            }, 500);
        });
    });

    // ==========================================
    // 3. KIOSK PROTECTION
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

    // Auto-hide kursor mouse dalam 3 detik
    let cursorTimer;
    document.onmousemove = function(){
        document.body.style.cursor = "default";
        clearTimeout(cursorTimer);
        cursorTimer = setTimeout(() => {
            document.body.style.cursor = "none";
        }, 3000);
    }

    // ==========================================
    // 4. AUTO REFRESH JIKA IDLE (60 DETIK)
    // ==========================================
    let idleTimer;
    function resetIdle(){
        clearTimeout(idleTimer);
        idleTimer = setTimeout(() => {
            document.body.style.opacity = "0";
            setTimeout(() => {
                location.reload();
            }, 500);
        }, 60000);
    }

    ['click', 'mousemove', 'keypress', 'touchstart'].forEach(evt => {
        document.addEventListener(evt, resetIdle);
    });
    resetIdle();
</script>
</body>
</html><?php /**PATH C:\laragon\www\e-tamu\resources\views/landing.blade.php ENDPATH**/ ?>