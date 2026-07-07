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
            font-family:'Segoe UI',sans-serif;
            user-select:none;
        }
        html, body{
            width:100%;
            height:100%;
            overflow:hidden;
        }
        body{
            background: linear-gradient(135deg, rgba(10,70,150,.80), rgba(30,136,229,.55)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            animation:fadeIn .6s ease-out;
            transition: opacity 0.5s ease; /* Untuk transisi halus saat pindah halaman */
        }
        .container{
            width:95%;
            max-width:1200px;
            text-align:center;
            padding: 20px 0;
        }
        .logo{
            width:120px;
            margin-bottom:15px;
            pointer-events:none;
        }
        .title{
            color:white;
            font-size:52px;
            font-weight:900;
            letter-spacing:2px;
            text-shadow: 0 6px 15px rgba(0,0,0,.3);
        }
        .subtitle{
            color:white;
            font-size:20px;
            margin-top:8px;
            opacity:.95;
            line-height: 1.4;
        }
        .datetime{
            margin-top:30px;
            color:white;
            background: rgba(0, 0, 0, 0.15);
            display: inline-block;
            padding: 12px 35px;
            border-radius: 50px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        #jam{
            font-size:42px;
            font-weight:800;
            letter-spacing: 1px;
            color: #FFF176; /* Jam diberi warna aksen emas/kuning agar menonjol */
        }
        #tanggal{
            font-size:16px;
            margin-top:2px;
            opacity: 0.9;
            font-weight: 500;
        }
        .menu{
            margin-top:45px;
            display:flex;
            justify-content:center;
            gap:40px;
            flex-wrap:wrap;
        }
        .card{
            width:450px;
            background:rgba(255,255,255,.16);
            backdrop-filter:blur(20px);
            border-radius:30px;
            border:1px solid rgba(255,255,255,.3);
            padding:40px 35px;
            box-shadow: 0 20px 45px rgba(0,0,0,.15);
            transition:.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card:hover{
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 55px rgba(0,0,0,.25);
            background:rgba(255,255,255,.22);
        }
        .icon{
            font-size:65px;
            color: #FFF176; /* Warna ikon diselaraskan */
            margin-bottom:20px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .card h2{
            color:white;
            font-size:32px;
            margin-bottom:15px;
            font-weight: 700;
        }
        .card p{
            color:white;
            line-height:1.7;
            margin-bottom:30px;
            font-size:17px;
            opacity: 0.95;
        }
        .btn{
            display:block;
            text-decoration:none;
            padding:18px;
            border-radius:50px;
            font-size:20px;
            font-weight:bold;
            transition:.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .btn-blue{
            background:white;
            color:#1565C0;
        }
        .btn-blue:hover{
            background:#E3F2FD;
            transform: scale(1.02);
        }
        .btn-green{
            background:#43A047;
            color:white;
        }
        .btn-green:hover{
            background:#2E7D32;
            transform: scale(1.02);
        }
        .footer{
            margin-top:55px;
            color:white;
            opacity:.75;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        @keyframes fadeIn{
            from{ opacity:0; transform: translateY(10px); }
            to{ opacity:1; transform: translateY(0); }
        }

        @media(max-width:1000px){
            .menu{ flex-direction:column; align-items:center; gap:25px; }
            .card{ width:100%; max-width:480px; padding: 30px; }
            .title{ font-size:36px; }
            .subtitle{ font-size: 16px; }
        }
    </style>
</head>
<body>

<div class="container">
    <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
    <h1 class="title">E-TAMU DIGITAL</h1>
    <p class="subtitle">
        Badan Kepegawaian dan Pengembangan Sumber Daya Manusia<br>Kabupaten Tegal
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
    // 1. DIGITAL CLOCK (FORMAT FORMAT INDONESIA STABIL)
    // ==========================================
    function updateClock(){
        const now = new Date();
        
        // Format waktu manual agar teks tidak bergeser/flicker di beberapa browser
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        document.getElementById("jam").textContent = `${jam}:${menit}:${detik}`;

        // Format tanggal bawaan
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
    document.querySelectorAll(".btn").forEach(link => {
        link.addEventListener("click", function(e){
            e.preventDefault();
            const tujuan = this.href;
            
            document.body.style.opacity = "0";
            setTimeout(() => {
                window.location = tujuan;
            }, 500); // 500ms selaras dengan transisi CSS bodi
        });
    });

    // ==========================================
    // 3. KIOSK PROTECTION & FULLSCREEN
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

    document.body.addEventListener("click", () => {
        if(!document.fullscreenElement){
            document.documentElement.requestFullscreen().catch(()=>{});
        }
    }, { once: true });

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
            // Animasi memudar sebelum memuat ulang halaman utama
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
</html>