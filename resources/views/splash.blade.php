<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tamu Digital</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }
        html, body{
            width:100%;
            height:100%;
            overflow:hidden;
        }
        body{
            background: linear-gradient(135deg, rgba(13,71,161,.92), rgba(30,136,229,.85)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
        }
        .container{
            text-align:center;
            animation:fadeIn 1s ease-out;
            padding:20px;
        }
        .logo{
            width:140px;
            margin-bottom:25px;
            animation:zoom 1s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        h1{
            font-size:50px;
            letter-spacing:3px;
            margin-bottom:12px;
            font-weight:800;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        h3{
            font-size:22px;
            font-weight:400;
            opacity:.9;
            line-height:1.5;
            margin-bottom:10px;
        }
        .loading{
            width:350px;
            height:8px;
            background:rgba(255,255,255,.2);
            border-radius:50px;
            margin:45px auto 20px;
            overflow:hidden;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
        }
        .bar{
            width:0%;
            height:100%;
            background:linear-gradient(90deg, #FFF176, #ffffff);
            border-radius:50px;
            animation:loading 4.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        .text-loading{
            font-size:18px;
            opacity:.85;
            letter-spacing:1px;
            animation:pulseText 1.5s infinite;
        }
        .footer{
            margin-top:80px;
            font-size:16px;
            opacity:.75;
            line-height:1.6;
        }
        .footer strong{
            color:#FFF176;
        }

        /* Keyframes Animasi */
        @keyframes loading{
            to{ width:100%; }
        }
        @keyframes fadeIn{
            from{ opacity:0; transform:translateY(15px); }
            to{ opacity:1; transform:translateY(0); }
        }
        @keyframes zoom{
            from{ transform:scale(.7); opacity:0; }
            to{ transform:scale(1); opacity:1; }
        }
        @keyframes pulseText{
            0%, 100% { opacity: .6; }
            50% { opacity: 1; }
        }
    </style>
</head>
<body>

    <div class="container">
        <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
        
        <h1>E-TAMU DIGITAL</h1>
        
        <h3>
            Badan Kepegawaian dan Pengembangan<br>
            Sumber Daya Manusia Kabupaten Tegal
        </h3>
        
        <div class="loading">
            <div class="bar"></div>
        </div>
        
        <div class="text-loading">
            <i class="fa-solid fa-spinner fa-spin-pulse" style="margin-right: 8px;"></i>Memuat Sistem...
        </div>
        
        <div class="footer">
            Powered by<br>
            <strong>Teknik Informatika</strong><br>
            Politeknik Baja Tegal
        </div>
    </div>
    
<script>
    // ==========================================
    // 1. OTOMATIS FULLSCREEN & PENGALIHAN HALAMAN
    // ==========================================
    function fullscreen(){
        if(!document.fullscreenElement){
            document.documentElement.requestFullscreen().catch(()=>{});
        }
    }
    document.body.addEventListener("click", fullscreen, { once: true });

    // Efek transisi halus (fade out) sebelum pindah halaman di detik ke 4.5
    setTimeout(function(){
        document.body.style.transition = "opacity 0.5s ease";
        document.body.style.opacity = "0";
        
        setTimeout(function(){
            window.location = "/landing";
        }, 500);
    }, 4500); // Total durasi tetap 5 detik (4.5s loading + 0.5s transisi fade)


    // ==========================================
    // 2. FITUR KEAMANAN KIOSK
    // ==========================================
    // Proteksi klik kanan, drag, dan seleksi teks agar aman dari pengunjung usil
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
</html>