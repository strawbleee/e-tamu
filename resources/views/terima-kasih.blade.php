<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - E-Tamu Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        *{ 
            margin:0; 
            padding:0; 
            box-sizing:border-box; 
            font-family:'Segoe UI',sans-serif; 
            user-select: none; 
        }
        body{ 
            min-height:100vh; 
            display:flex; 
            justify-content:center; 
            align-items:center; 
            padding:40px; 
            background: linear-gradient(135deg, rgba(13,71,161,0.92), rgba(33,150,243,0.75)), url('{{ asset("images/gedung-tegal.png") }}'); 
            background-size:cover; 
            background-position:center; 
            overflow: hidden; 
            transition: opacity 0.5s ease; 
        }

        /* CARD DIPERBESAR UNTUK KIOSK / ANJUNGAN DISPLAY BESAR */
        .card{ 
            width:100%; 
            max-width:1100px; /* Diperbesar dari 650px ke 1100px */
            background:rgba(255,255,255,0.18); 
            border:2px solid rgba(255,255,255,0.3); 
            backdrop-filter:blur(22px); 
            -webkit-backdrop-filter:blur(22px); 
            border-radius:40px; 
            padding:70px 50px; /* Diperbesar dari 50px 40px */
            text-align:center; 
            box-shadow:0 30px 60px rgba(0,0,0,0.35); 
            animation:popIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1); 
        }
        
        .logo{ 
            width:120px; /* Diperbesar dari 85px */
            margin-bottom:18px; 
        }
        .instansi{ 
            font-size:42px; /* Diperbesar dari 32px */
            font-weight:800; 
            color:#fff; 
            letter-spacing:0.5px; 
        }
        .daerah{ 
            color:rgba(255,255,255,0.85); 
            font-size:24px; /* Diperbesar dari 18px */
            margin-bottom:45px; 
            font-weight: 500; 
        }

        /* ANIMASI CHECKMARK JUMBO */
        .success-checkmark { 
            width: 160px; /* Diperbesar dari 110px */
            height: 160px; 
            margin: 0 auto 40px; 
        }
        .checkmark__circle { 
            stroke-dasharray: 166; 
            stroke-dashoffset: 166; 
            stroke-width: 4; 
            stroke-miterlimit: 10; 
            stroke: #43A047; 
            fill: #fff; 
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards; 
        }
        .checkmark { 
            width: 160px; 
            height: 160px; 
            border-radius: 50%; 
            display: block; 
            stroke-width: 5; 
            stroke: #43A047; 
            stroke-miterlimit: 10; 
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s; 
        }
        .checkmark__check { 
            transform-origin: 50% 50%; 
            stroke-dasharray: 48; 
            stroke-dashoffset: 48; 
            stroke-width: 5; 
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards; 
        }

        h2{ 
            color:#fff; 
            margin-bottom:20px; 
            font-size:56px; /* Diperbesar dari 42px */
            font-weight:800; 
            letter-spacing: 1px;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .message{ 
            color:rgba(255,255,255,0.95); 
            font-size:26px; /* Diperbesar dari 19px */
            line-height:1.6; 
            margin-bottom:45px; 
            max-width: 850px;
            margin-left: auto;
            margin-right: auto;
        }

        /* TOMBOL KEMBALI TOUCHSCREEN JUMBO */
        .btn-kembali { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 16px; 
            width: 100%; 
            max-width: 480px; /* Diperbesar dari 320px */
            margin: 0 auto; 
            padding: 22px; /* Diperbesar dari 16px */
            border: none; 
            border-radius: 50px; 
            background: #43A047; 
            color: white; 
            font-size: 26px; /* Diperbesar dari 18px */
            font-weight: bold; 
            cursor: pointer; 
            transition: 0.3s; 
            box-shadow: 0 10px 25px rgba(67, 160, 71, 0.5); 
            letter-spacing: 1px;
        }
        .btn-kembali:hover { 
            transform: scale(1.03); 
            background: #2E7D32; 
        }

        /* INDIKATOR COUNTDOWN DIPERBESAR */
        .countdown-container { 
            position: relative; 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            width: 75px; /* Diperbesar dari 50px */
            height: 75px; 
            margin-top: 35px; 
        }
        .countdown-container svg { 
            transform: rotate(-90deg); 
            width: 75px; 
            height: 75px; 
        }
        .countdown-container circle { 
            stroke-width: 5px; 
            fill: transparent; 
        }
        .bg-circle { 
            stroke: rgba(255, 255, 255, 0.25); 
        }
        .progress-circle { 
            stroke: #FFD54F; 
            stroke-dasharray: 188; /* Disesuaikan dengan radius baru (r=30 -> 2*PI*30 ≈ 188.5) */
            stroke-dashoffset: 0; 
            stroke-linecap: round; 
            transition: stroke-dashoffset 1s linear; 
        }
        .countdown-text { 
            position: absolute; 
            font-size: 22px; /* Diperbesar dari 14px */
            font-weight: bold; 
            color: #FFD54F; 
        }

        @keyframes stroke { to { stroke-dashoffset: 0; } }
        @keyframes fill { to { box-shadow: inset 0px 0px 0px 80px #fff; } }
        @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
        @keyframes popIn { from { opacity: 0; transform: scale(0.92); } to { opacity: 1; transform: scale(1); } }

        @media (max-width: 768px) {
            .card { padding: 40px 25px; }
            h2 { font-size: 38px; }
            .message { font-size: 20px; }
            .btn-kembali { font-size: 20px; padding: 18px; }
        }
    </style>
</head>
<body>

<div class="card">
    <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
    <div class="instansi">BKPSDM</div>
    <div class="daerah">Kabupaten Tegal</div>

    <div class="success-checkmark">
        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
        </svg>
    </div>

    <h2>Terima Kasih!</h2>
    <p class="message">Penilaian Anda berhasil disimpan.<br>Masukan Anda membantu mutu pelayanan publik <b>BKPSDM Kabupaten Tegal</b>.</p>

    <button id="btnManual" class="btn-kembali">KEMBALI KE UTAMA <i class="fa-solid fa-house"></i></button>

    <div class="countdown-container">
        <svg><circle class="bg-circle" cx="37.5" cy="37.5" r="30"></circle><circle class="progress-circle" id="circleRing" cx="37.5" cy="37.5" r="30"></circle></svg>
        <div class="countdown-text" id="secondsText">10</div>
    </div>
</div>

<script>
    const circleRing = document.getElementById('circleRing');
    const secondsText = document.getElementById('secondsText');
    let waktuSisa = 10; 
    const maxDuration = 10; 
    const radius = 30; // Disesuaikan dengan SVG baru
    const perimeter = 2 * Math.PI * radius;
    
    circleRing.style.strokeDasharray = perimeter;

    const intervalCountdown = setInterval(() => {
        waktuSisa--; 
        secondsText.textContent = waktuSisa;
        circleRing.style.strokeDashoffset = (perimeter * (maxDuration - waktuSisa)) / maxDuration;
        if(waktuSisa <= 0) { clearInterval(intervalCountdown); redirectKeLanding(); }
    }, 1000);

    let isRedirecting = false;
    function redirectKeLanding() {
        if (isRedirecting) return; 
        isRedirecting = true; 
        clearInterval(intervalCountdown);
        document.body.style.opacity = "0";
        setTimeout(() => { window.location.href = '/'; }, 400);
    }

    document.getElementById('btnManual').addEventListener('click', redirectKeLanding);
    
    // ==========================================
    // KIOSK PROTECTION (TANPA FITUR FULLSCREEN)
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;
</script>
</body>
</html>