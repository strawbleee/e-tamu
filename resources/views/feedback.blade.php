<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - E-Tamu Digital</title>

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
            min-height:100vh;
            overflow-x:hidden;
        }
        body{
            background: linear-gradient(135deg, rgba(13,71,161,.92), rgba(33,150,243,.75)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            animation:fade .6s ease-out;
            color:white;
            opacity: 1;
            padding: 40px 0;
        }

        /* CONTAINER JUMBO UNTUK ANJUNGAN DISPLAY BESAR */
        .container{
            width:92%;
            max-width:1300px; /* Diperbesar dari 900px ke 1300px */
            max-height: 96vh;
            overflow-y: auto;
            background:rgba(255,255,255,.18);
            backdrop-filter:blur(22px);
            -webkit-backdrop-filter:blur(22px);
            border-radius:40px;
            padding:60px 70px;
            text-align:center;
            box-shadow: 0 30px 60px rgba(0,0,0,.35);
            border: 2px solid rgba(255,255,255,0.3);
            margin: auto;
        }

        .container::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }

        .logo{
            width:120px; /* Diperbesar */
            margin-bottom:25px;
            animation:float 3s ease-in-out infinite;
            pointer-events: none;
        }
        .title{
            font-size:52px; /* Diperbesar dari 42px */
            font-weight:bold;
            margin-bottom:15px;
            animation:fadeTitle 1s ease-out;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
            letter-spacing: 1px;
        }
        .subtitle{
            font-size:26px; /* Diperbesar dari 20px */
            opacity:.95;
            margin-bottom:45px;
            line-height: 1.4;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }

        .input-wrapper{
            max-width:700px; /* Diperbesar dari 520px ke 700px */
            margin:0 auto;
        }
        .input-group{
            display:flex;
            align-items:center;
            background:white;
            border-radius:24px;
            padding:5px 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transition: .35s;
        }
        .input-group:focus-within {
            box-shadow: 0 0 25px rgba(255, 241, 118, 0.8);
            transform: scale(1.02);
        }
        .input-group i{
            font-size:36px; /* Diperbesar */
            color:#1565C0;
            margin-right:20px;
        }
        .input-group input{
            width:100%;
            padding:24px 0; /* Diperbesar */
            border:none;
            outline:none;
            background:transparent;
            font-size:28px; /* Diperbesar dari 22px */
            color:#222;
            font-weight: bold;
        }
        .input-group input::placeholder{
            color:rgba(0,0,0,.35);
            font-weight: normal;
        }

        .error-message{
            margin: 20px 0;
            font-size:20px; /* Diperbesar */
            font-weight:600;
            color:#D32F2F;
            background:#FFEBEE;
            border-radius:16px;
            padding:16px;
            border: 1px solid #FFCDD2;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        /* TOMBOL JUMBO TOUCHSCREEN */
        .btn-submit{
            width:100%;
            margin-top:25px;
            padding:24px; /* Diperbesar */
            border:none;
            border-radius:50px;
            background:#43A047;
            color:white;
            font-size:28px; /* Diperbesar dari 22px */
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
            box-shadow: 0 8px 25px rgba(67,160,71,.5);
            letter-spacing: 1px;
        }
        .btn-submit:hover{
            transform:scale(1.02);
            background:#2E7D32;
        }

        .note{
            margin-top:22px;
            font-size:20px; /* Diperbesar */
            opacity:.9;
            font-weight: 500;
        }
        .footer{
            margin-top:55px;
            font-size:22px; /* Diperbesar */
            opacity:.95;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 30px;
            font-weight: 500;
        }
        .clock{
            margin-top:25px;
            font-size:26px; /* Diperbesar */
            font-weight:bold;
            letter-spacing:2px;
            background: rgba(0,0,0,0.2);
            display: inline-block;
            padding: 10px 30px;
            border-radius: 50px;
        }
        .clock i {
            color: #FFF176;
            margin-right: 10px;
        }

        /* Animasi Keyframes */
        @keyframes fade{
            from{ opacity:0; transform:scale(.97); }
            to{ opacity:1; transform:scale(1); }
        }
        @keyframes float{
            0%, 100%{ transform:translateY(0); }
            50%{ transform:translateY(-8px); }
        }
        @keyframes fadeTitle{
            from{ opacity:0; transform:translateY(-15px); }
            to{ opacity:1; transform:translateY(0); }
        }

        @media (max-width: 768px) {
            .container { padding: 35px 25px; }
            .title { font-size: 34px; }
            .subtitle { font-size: 18px; }
            .input-group input { font-size: 20px; padding: 16px 0; }
            .btn-submit { font-size: 20px; padding: 18px; }
        }
    </style>
</head>
<body>

<div class="container">
    <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
    <h1 class="title">MASUKKAN NOMOR ANTREAN</h1>
    <p class="subtitle">Untuk mengisi feedback pelayanan, silakan masukkan nomor antrean yang Anda terima saat registrasi.</p>

    <div class="input-wrapper">
        <form id="formCekFeedback" action="/feedback/cek" method="POST">
            @csrf

            <div class="input-group">
                <i class="fa-solid fa-hashtag"></i>
                <input 
                    type="text" 
                    name="nomor_antrian" 
                    id="nomorAntrian" 
                    placeholder="Contoh: A-001" 
                    required 
                    autocomplete="off"
                >
            </div>

            @if(session('error'))
            <div class="error-message">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
            @endif

            <button type="submit" class="btn-submit" id="btnSubmit">LANJUTKAN →</button>
        </form>
        <div class="note">Nomor antrean digunakan untuk mencocokkan riwayat kunjungan Anda.</div>
    </div>

    <div class="footer">
        Terima kasih telah menggunakan layanan <b>BKPSDM Kabupaten Tegal</b>
    </div>

    <div class="clock">
        <i class="fa-solid fa-clock"></i><span id="jam">00:00:00</span>
    </div>
</div>

<script>
    const nomorAntrian = document.getElementById("nomorAntrian");
    const formCekFeedback = document.getElementById("formCekFeedback");
    const btnSubmit = document.getElementById("btnSubmit");

    // ==========================================
    // 1. DIGITAL CLOCK REALTIME
    // ==========================================
    function updateJam(){
        const sekarang = new Date();
        const jam = String(sekarang.getHours()).padStart(2, '0');
        const menit = String(sekarang.getMinutes()).padStart(2, '0');
        const detik = String(sekarang.getSeconds()).padStart(2, '0');
        document.getElementById("jam").textContent = `${jam}:${menit}:${detik}`;
    }
    setInterval(updateJam, 1000);
    updateJam();

    // Auto focus ke input saat halaman siap
    window.onload = () => nomorAntrian.focus();

    // ==========================================
    // 2. INPUT FORMATTING (AUTO UPPERCASE)
    // ==========================================
    nomorAntrian.addEventListener("input", function() {
        this.value = this.value.toUpperCase();
    });

    // ==========================================
    // 3. SUBMIT (AMANKAN DARI BUG SCREEN BLANK PUTIH)
    // ==========================================
    let isSubmitting = false;
    formCekFeedback.addEventListener("submit", function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }

        isSubmitting = true;
        btnSubmit.disabled = true;
        btnSubmit.textContent = "MEMVALIDASI...";
    });

    // ==========================================
    // 4. KIOSK PROTECTION (TANPA FULLSCREEN)
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

    // Sembunyikan Kursor Mouse otomatis dalam 3 detik
    let cursorTimer;
    document.onmousemove = function(){
        document.body.style.cursor = "default";
        clearTimeout(cursorTimer);
        cursorTimer = setTimeout(() => {
            document.body.style.cursor = "none";
        }, 3000);
    };

    // ==========================================
    // 5. IDLE TIMEOUT (60 DETIK BALIK KE LANDING)
    // ==========================================
    let idle;
    function resetIdle(){
        clearTimeout(idle);
        if (isSubmitting) return; 

        idle = setTimeout(function(){
            document.body.style.transition = "opacity 0.5s ease";
            document.body.style.opacity = "0";
            setTimeout(function(){
                window.location = "/"; // Diarahkan ke root "/" agar sinkron dengan tombol redirect kiosk lain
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