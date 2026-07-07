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
            padding:30px 0;
            display:flex;
            justify-content:center;
            align-items:flex-start;
            animation:fade .5s ease-out;
            color:white;
            overflow-y:auto;
            transition: opacity 0.5s ease;
        }
        .card{
            width:92%;
            max-width:850px;
            margin:20px auto;
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);
            padding:45px;
            border-radius:30px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.25);
            border:1px solid rgba(255,255,255,0.18);
        }
        .logo{
            width:90px;
            display:block;
            margin:0 auto 15px;
            pointer-events: none;
        }
        .header{
            text-align:center;
            margin-bottom:28px;
        }
        .instansi{
            color:#ffffff;
            font-size:30px;
            font-weight:800;
            letter-spacing:0.4px;
        }
        .kabupaten{
            color:rgba(255,255,255,0.76);
            font-size:18px;
            margin-bottom:18px;
        }
        h2{
            color:#ffffff;
            font-size:38px;
            font-weight:800;
            margin-bottom:8px;
        }
        .subtitle{
            color:rgba(255,255,255,0.82);
            font-size:18px;
            margin-bottom:28px;
            line-height:1.5;
        }
        .progress{
            width:100%;
            height:12px;
            background:rgba(255,255,255,0.22);
            border-radius:30px;
            overflow:hidden;
            margin-bottom:32px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
        }
        .progress-bar{
            width: 0%; 
            height:100%;
            background:#FFD54F;
            border-radius:30px;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .rating-group{
            margin-bottom:24px;
            background: rgba(255,255,255,0.05);
            padding: 15px 20px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .rating-label{
            font-size:19px;
            font-weight:bold;
            margin-bottom:12px;
            color:#ffffff;
        }
        .stars{
            display:flex;
            justify-content:flex-start;
            gap:15px;
            margin-bottom:8px;
            touch-action: manipulation;
        }
        .stars.disabled{
            pointer-events: none;
            opacity: 0.6;
        }
        .star{
            font-size:46px;
            color:#E0E0E0;
            cursor:pointer;
            transition:.2s;
        }
        .star:hover{
            transform:scale(1.15);
        }
        .star.active{
            color:#FFD54F;
            text-shadow:0 0 12px rgba(255,213,79,0.5);
        }
        .rating-text{
            font-size:15px;
            font-weight:600;
            color:#FFD54F;
            min-height:22px;
            text-align: left;
            padding-left: 2px;
        }
        .btn{
            width:100%;
            padding:18px;
            border:none;
            border-radius:50px;
            background:#43A047;
            color:white;
            font-size:22px;
            font-weight:bold;
            cursor:pointer;
            margin-top:28px;
            transition:.3s;
            opacity:.4;
            pointer-events:none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn.active{
            opacity:1;
            pointer-events:auto;
            box-shadow: 0 5px 20px rgba(67,160,71,.4);
        }
        .btn:hover{
            transform:scale(1.02);
            background:#2E7D32;
        }

        @keyframes fade{
            from{ opacity:0; transform:scale(.97); }
            to{ opacity:1; transform:scale(1); }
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
    // 3. KIOSK PROTECTION & FULLSCREEN
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

    function fullscreen(){
        if(!document.fullscreenElement){
            document.documentElement.requestFullscreen().catch(()=>{});
        }
    }
    document.body.addEventListener("click", fullscreen, { once: true });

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
                // DISAMAKAN: Kembali ke /landing agar seragam dengan halaman kuesioner ke-1 jika idle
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