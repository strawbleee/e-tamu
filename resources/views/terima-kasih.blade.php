<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - E-Tamu Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        *{ margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; user-select: none; }
        body{ min-height:100vh; display:flex; justify-content:center; align-items:center; padding:25px; background: linear-gradient(135deg, rgba(13,71,161,0.92), rgba(33,150,243,0.75)), url('{{ asset("images/gedung-tegal.png") }}'); background-size:cover; background-position:center; overflow: hidden; transition: opacity 0.5s ease; }
        .card{ width:100%; max-width:650px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.2); backdrop-filter:blur(20px); border-radius:30px; padding:50px 40px; text-align:center; box-shadow:0 25px 50px rgba(0,0,0,0.3); animation:popIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .logo{ width:85px; margin-bottom:12px; }
        .instansi{ font-size:32px; font-weight:800; color:#fff; }
        .daerah{ color:rgba(255,255,255,0.78); font-size:18px; margin-bottom:35px; }
        .success-checkmark { width: 110px; height: 110px; margin: 0 auto 30px; }
        .checkmark__circle { stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 4; stroke-miterlimit: 10; stroke: #43A047; fill: #fff; animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards; }
        .checkmark { width: 110px; height: 110px; border-radius: 50%; display: block; stroke-width: 5; stroke: #43A047; stroke-miterlimit: 10; animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s; }
        .checkmark__check { transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48; stroke-width: 5; animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards; }
        h2{ color:#fff; margin-bottom:15px; font-size:42px; font-weight:800; }
        .message{ color:rgba(255,255,255,0.92); font-size:19px; line-height:1.6; margin-bottom:35px; }
        .btn-kembali { display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; max-width: 320px; margin: 0 auto; padding: 16px; border: none; border-radius: 50px; background: #43A047; color: white; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 8px 20px rgba(67, 160, 71, 0.4); }
        .btn-kembali:hover { transform: scale(1.03); background: #2E7D32; }
        .countdown-container { position: relative; display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; margin-top: 30px; }
        .countdown-container svg { transform: rotate(-90deg); width: 50px; height: 50px; }
        .countdown-container circle { stroke-width: 4px; fill: transparent; }
        .bg-circle { stroke: rgba(255, 255, 255, 0.2); }
        .progress-circle { stroke: #FFD54F; stroke-dasharray: 126; stroke-dashoffset: 0; stroke-linecap: round; transition: stroke-dashoffset 1s linear; }
        .countdown-text { position: absolute; font-size: 14px; font-weight: bold; color: #FFD54F; }
        @keyframes stroke { to { stroke-dashoffset: 0; } }
        @keyframes fill { to { box-shadow: inset 0px 0px 0px 60px #fff; } }
        @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
        @keyframes popIn { from { opacity: 0; transform: scale(0.92); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>

<div class="card">
    <img src="{{ asset('images/logo.png') }}" class="logo">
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
        <svg><circle class="bg-circle" cx="25" cy="25" r="20"></circle><circle class="progress-circle" id="circleRing" cx="25" cy="25" r="20"></circle></svg>
        <div class="countdown-text" id="secondsText">10</div>
    </div>
</div>

<script>
    const circleRing = document.getElementById('circleRing');
    const secondsText = document.getElementById('secondsText');
    let waktuSisa = 10; const maxDuration = 10; const perimeter = 2 * Math.PI * 20;
    circleRing.style.strokeDasharray = perimeter;

    const intervalCountdown = setInterval(() => {
        waktuSisa--; secondsText.textContent = waktuSisa;
        circleRing.style.strokeDashoffset = (perimeter * (maxDuration - waktuSisa)) / maxDuration;
        if(waktuSisa <= 0) { clearInterval(intervalCountdown); redirectKeLanding(); }
    }, 1000);

    let isRedirecting = false;
    function redirectKeLanding() {
        if (isRedirecting) return; isRedirecting = true; clearInterval(intervalCountdown);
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