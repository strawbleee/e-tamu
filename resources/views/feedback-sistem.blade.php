<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Sistem - E-Tamu Digital</title>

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
            min-height:100%;
            overflow-x:hidden;
        }
        body{
            min-height:100vh;
            background: linear-gradient(135deg, rgba(13,71,161,0.92), rgba(33,150,243,0.75)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            padding:40px 0;
            display:flex;
            justify-content:center;
            align-items:flex-start;
            animation:fade .5s ease-out;
            color:white;
            overflow-y:auto;
            transition: opacity 0.5s ease;
        }

        /* CARD DIPERBESAR UNTUK ANJUNGAN DISPLAY BESAR */
        .card{
            width:92%;
            max-width:1200px; /* Diperbesar dari 850px ke 1200px */
            margin:20px auto;
            background:rgba(255,255,255,0.18);
            backdrop-filter:blur(22px);
            -webkit-backdrop-filter:blur(22px);
            padding:60px;
            border-radius:40px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.35);
            border:2px solid rgba(255,255,255,0.3);
        }
        .logo{
            width:120px; /* Diperbesar dari 90px */
            display:block;
            margin:0 auto 20px;
            pointer-events: none;
        }
        .header{
            text-align:center;
            margin-bottom:35px;
        }
        .instansi{
            color:#ffffff;
            font-size:38px; /* Diperbesar dari 30px */
            font-weight:800;
            letter-spacing:0.5px;
        }
        .kabupaten{
            color:rgba(255,255,255,0.85);
            font-size:24px; /* Diperbesar dari 18px */
            margin-bottom:22px;
            font-weight: 500;
        }
        h2{
            color:#ffffff;
            font-size:48px; /* Diperbesar dari 38px */
            font-weight:800;
            margin-bottom:12px;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
            letter-spacing: 1px;
        }
        .subtitle{
            color:rgba(255,255,255,0.95);
            font-size:24px; /* Diperbesar dari 18px */
            margin-bottom:35px;
            line-height:1.4;
            max-width: 950px;
            margin-left: auto;
            margin-right: auto;
        }
        .progress{
            width:100%;
            height:18px; /* Diperbesar dari 12px */
            background:rgba(255,255,255,0.25);
            border-radius:30px;
            overflow:hidden;
            margin-bottom:45px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.25);
        }
        .progress-bar{
            width: 0%; 
            height:100%;
            background:#FFD54F;
            border-radius:30px;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .rating-group{
            margin-bottom:32px;
            background: rgba(255,255,255,0.08);
            padding: 24px 30px;
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .rating-label{
            font-size:24px; /* Diperbesar dari 19px */
            font-weight:bold;
            margin-bottom:14px;
            color:#ffffff;
        }
        .stars{
            display:flex;
            justify-content:flex-start;
            gap:20px; /* Diperlebar gap antar bintang */
            margin-bottom:12px;
            touch-action: manipulation;
        }
        .stars.disabled{
            pointer-events: none;
            opacity: 0.6;
        }
        .star{
            font-size:60px; /* Diperbesar dari 46px agar ramah sentuhan */
            color:#E0E0E0;
            cursor:pointer;
            transition:.2s;
        }
        .star:hover{
            transform:scale(1.15);
        }
        .star.active{
            color:#FFD54F;
            text-shadow:0 0 15px rgba(255,213,79,0.6);
        }
        .rating-text{
            font-size:20px; /* Diperbesar dari 15px */
            font-weight:600;
            color:#FFD54F;
            min-height:28px;
            text-align: left;
            padding-left: 2px;
        }

        /* TOMBOL SELESAI & KIRIM JUMBO TOUCHSCREEN */
        .btn{
            width:100%;
            padding:24px; /* Diperbesar dari 18px */
            border:none;
            border-radius:50px;
            background:#43A047;
            color:white;
            font-size:28px; /* Diperbesar dari 22px */
            font-weight:bold;
            cursor:pointer;
            margin-top:35px;
            transition:.3s;
            opacity:.4;
            pointer-events:none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            letter-spacing: 1px;
        }
        .btn.active{
            opacity:1;
            pointer-events:auto;
            box-shadow: 0 8px 25px rgba(67,160,71,.5);
        }
        .btn:hover{
            transform:scale(1.02);
            background:#2E7D32;
        }

        @keyframes fade{
            from{ opacity:0; transform:scale(.97); }
            to{ opacity:1; transform:scale(1); }
        }

        @media (max-width: 768px) {
            .card { padding: 35px 25px; }
            h2 { font-size: 34px; }
            .subtitle { font-size: 18px; }
            .stars { gap: 10px; }
            .star { font-size: 46px; }
            .btn { font-size: 22px; padding: 18px; }
        }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
        <div class="instansi">BKPSDM</div>
        <div class="kabupaten">Kabupaten Tegal</div>
        <h2>FEEDBACK SISTEM</h2>
        <div class="subtitle">Mohon berikan penilaian terhadap sistem E-Tamu Digital yang Anda gunakan.</div>
    </div>

    <div class="progress">
        <div class="progress-bar" id="progressBar"></div>
    </div>

    <form id="formFeedbackSistem" action="/feedback-sistem" method="POST">
        @csrf

        <div class="rating-group">
            <div class="rating-label">Kemudahan Penggunaan <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-target="text1">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div id="text1" class="rating-text">Belum dinilai</div>
            <input type="hidden" name="kemudahan_sistem" class="rating-input" value="">
        </div>

        <div class="rating-group">
            <div class="rating-label">Tampilan Sistem <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-target="text2">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div id="text2" class="rating-text">Belum dinilai</div>
            <input type="hidden" name="tampilan_sistem" class="rating-input" value="">
        </div>

        <div class="rating-group">
            <div class="rating-label">Kecepatan Sistem <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-target="text3">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div id="text3" class="rating-text">Belum dinilai</div>
            <input type="hidden" name="kecepatan_sistem" class="rating-input" value="">
        </div>

        <div class="rating-group">
            <div class="rating-label">Stabilitas Sistem <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-target="text4">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div id="text4" class="rating-text">Belum dinilai</div>
            <input type="hidden" name="stabilitas_sistem" class="rating-input" value="">
        </div>

        <button type="submit" id="btnKirim" class="btn" disabled>SELESAI & KIRIM ✓</button>
    </form>
</div>

<script>
    const ratingText = ["", "Kecewa Sekali 😞", "Buruk 😕", "Cukup Baik 😐", "Sangat Bagus 😊", "Luar Biasa 🤩"];
    const btnKirim = document.getElementById('btnKirim');
    const progressBar = document.getElementById('progressBar');
    const formFeedbackSistem = document.getElementById('formFeedbackSistem');

    // ==========================================
    // 1. DIGITAL RATING & REALTIME PROGRESS BAR
    // ==========================================
    document.querySelectorAll('.stars').forEach(group => {
        const stars = group.querySelectorAll('.star');
        const target = document.getElementById(group.dataset.target);
        const hiddenInput = group.parentElement.querySelector('.rating-input');

        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                const value = index + 1;
                hiddenInput.value = value; 

                stars.forEach(s => s.classList.remove('active'));
                for(let i = 0; i <= index; i++){
                    stars[i].classList.add('active');
                }

                target.textContent = ratingText[value];
                cekForm();
            });
        });
    });

    function cekForm(){
        let totalKomponen = 4; 
        let komponenTerisi = 0;

        document.querySelectorAll('.rating-input').forEach(field => {
            if (field.value !== "") komponenTerisi++;
        });

        const hitungPersen = (komponenTerisi / totalKomponen) * 100;
        progressBar.style.width = hitungPersen + "%";

        if (komponenTerisi === totalKomponen) {
            btnKirim.disabled = false;
            btnKirim.classList.add('active');
        } else {
            btnKirim.disabled = true;
            btnKirim.classList.remove('active');
        }
    }

    // ==========================================
    // 2. SUBMIT FORM DENGAN TRANSISI LOCK
    // ==========================================
    let isSubmitting = false;
    formFeedbackSistem.addEventListener('submit', function(e){
        e.preventDefault();
        if (isSubmitting) return;

        isSubmitting = true;
        btnKirim.disabled = true;
        btnKirim.textContent = "MENYIMPAN FEEDBACK...";
        
        document.querySelectorAll('.stars').forEach(g => g.classList.add('disabled'));

        document.body.style.transition = "opacity 0.4s ease";
        document.body.style.opacity = "0";

        setTimeout(() => {
            this.submit();
        }, 400);
    });

    // ==========================================
    // 3. KIOSK PROTECTION (TANPA FULLSCREEN)
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

    let cursor;
    document.onmousemove = function(){
        document.body.style.cursor = "default";
        clearTimeout(cursor);
        cursor = setTimeout(function(){
            document.body.style.cursor = "none";
        }, 3000);
    };

    // ==========================================
    // 4. AUTO REFRESH JIKA IDLE (60 DETIK BALIK LANDING)
    // ==========================================
    let idle;
    function resetIdle(){
        clearTimeout(idle);
        if (isSubmitting) return;

        idle = setTimeout(function(){
            document.body.style.transition = "opacity 0.5s ease";
            document.body.style.opacity = "0";
            setTimeout(function(){
                window.location = "/landing"; 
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