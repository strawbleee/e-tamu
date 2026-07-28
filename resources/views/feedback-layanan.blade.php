<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Pelayanan - E-Tamu Digital</title>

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
            min-height:100vh;
            background: linear-gradient(135deg, rgba(13,71,161,.92), rgba(33,150,243,.75)), url('{{ asset("images/gedung-tegal.png") }}');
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

        /* CONTAINER DIPERBESAR UNTUK ANJUNGAN DISPLAY BESAR */
        .container{
            width:92%;
            max-width:1200px; /* Diperbesar dari 850px ke 1200px */
            background:rgba(255,255,255,.18);
            backdrop-filter:blur(22px);
            -webkit-backdrop-filter:blur(22px);
            border-radius:40px;
            padding:60px;
            box-shadow: 0 30px 60px rgba(0,0,0,.35);
            border: 2px solid rgba(255,255,255,0.3);
            margin: 20px auto;
        }

        .nomor-antrian{
            font-size:24px; /* Diperbesar dari 18px */
            margin-bottom:28px;
            background: rgba(0,0,0,0.25);
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 500;
        }
        .nomor-antrian b {
            color: #FFD54F;
        }
        .logo{
            width:120px; /* Diperbesar dari 90px */
            display:block;
            margin:0 auto 20px;
            pointer-events: none;
        }
        .title{
            text-align:center;
            font-size:48px; /* Diperbesar dari 38px */
            font-weight:bold;
            margin-bottom:12px;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
            letter-spacing: 1px;
        }
        .subtitle{
            text-align:center;
            font-size:24px; /* Diperbesar dari 18px */
            opacity:.95;
            margin-bottom:45px;
            line-height: 1.4;
            max-width: 950px;
            margin-left: auto;
            margin-right: auto;
        }

        .progress{
            width:100%;
            height:18px; /* Diperbesar dari 12px */
            background:rgba(255,255,255,.25);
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
        .section-title{
            font-size:28px; /* Diperbesar dari 22px */
            font-weight:bold;
            margin-bottom:30px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
            padding-bottom: 12px;
        }

        .rating-group{
            margin-bottom:32px;
            background: rgba(255,255,255,0.08);
            padding: 24px 30px;
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .rating-label{
            font-size:24px; /* Diperbesar dari 18px */
            font-weight:bold;
            margin-bottom:14px;
        }
        .stars{
            display:flex;
            justify-content: flex-start;
            gap:20px; /* Diperlebar gap antar bintang */
            margin-bottom:12px;
            touch-action: manipulation;
        }
        .star{
            font-size:60px; /* Diperbesar dari 46px agar mudah ditekan jari */
            color:#E0E0E0;
            cursor:pointer;
            transition:.2s;
        }
        .star:hover{
            transform:scale(1.15);
        }
        .star.active{
            color:#FFD54F;
            text-shadow:0 0 15px rgba(255,213,79,.6);
        }
        .star-label{
            font-size:20px; /* Diperbesar dari 15px */
            font-weight:600;
            color:#FFD54F;
            min-height:28px;
            text-align: left;
            padding-left: 2px;
        }

        .form-group{
            margin-top:35px;
        }
        label{
            display:block;
            font-size:24px; /* Diperbesar dari 18px */
            font-weight:bold;
            margin-bottom:14px;
        }
        textarea{
            width:100%;
            height:160px; /* Diperbesar tinggi textarea */
            padding:22px;
            font-size:22px; /* Diperbesar dari 18px */
            border:none;
            border-radius:20px;
            resize:none;
            outline:none;
            background: white;
            color: #222;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            font-weight: 500;
        }
        textarea:focus {
            box-shadow: 0 0 20px rgba(255, 213, 79, 0.8);
        }

        /* TOMBOL KIRIM JUMBO TOUCHSCREEN */
        .btn{
            margin-top:40px;
            width:100%;
            padding:24px; /* Diperbesar dari 18px */
            font-size:28px; /* Diperbesar dari 22px */
            font-weight:bold;
            border:none;
            border-radius:50px;
            background:#43A047;
            color:white;
            cursor:pointer;
            opacity:.4;
            pointer-events:none;
            transition:.3s;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            letter-spacing: 1px;
        }
        .btn.active{
            opacity:1;
            pointer-events:auto;
            box-shadow: 0 8px 25px rgba(67,160,71,.5);
        }
        .required{
            color:#FFD54F;
            font-size:18px; /* Diperbesar dari 14px */
            margin-top:10px;
            font-weight: 500;
        }
        .footer{
            margin-top:50px;
            text-align:center;
            opacity:.9;
            font-size:20px; /* Diperbesar dari 16px */
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 25px;
            font-weight: 500;
        }

        @keyframes fade{
            from{ opacity:0; transform:scale(.97); }
            to{ opacity:1; transform:scale(1); }
        }

        @media (max-width: 768px) {
            .container { padding: 35px 25px; }
            .title { font-size: 34px; }
            .subtitle { font-size: 18px; }
            .stars { gap: 10px; }
            .star { font-size: 46px; }
            textarea { font-size: 18px; }
            .btn { font-size: 22px; padding: 18px; }
        }
    </style>
</head>
<body>

<div class="container">
    <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
    <h1 class="title">FEEDBACK PELAYANAN</h1>
    <p class="subtitle">Berikan penilaian terhadap pelayanan yang Anda terima. Seluruh pertanyaan wajib diisi.</p>

    <center>
        <div class="nomor-antrian">
            Nomor Antrean Anda: <b>{{ session('nomorAntrian', '-') }}</b>
        </div>
    </center>

    <div class="progress">
        <div class="progress-bar" id="progressBar"></div>
    </div>

    <form id="formFeedback" action="/feedback-layanan" method="POST">
        @csrf

        <h3 class="section-title">Bagaimana pelayanan yang Anda terima?</h3>

        <div class="rating-group">
            <div class="rating-label">Keramahan Pegawai <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-name="keramahan">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div class="star-label" data-label-for="keramahan">Belum dinilai</div>
            <input type="hidden" name="keramahan" class="rating-input" value="">
        </div>

        <div class="rating-group">
            <div class="rating-label">Kecepatan Pelayanan <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-name="kecepatan">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div class="star-label" data-label-for="kecepatan">Belum dinilai</div>
            <input type="hidden" name="kecepatan" class="rating-input" value="">
        </div>

        <div class="rating-group">
            <div class="rating-label">Kejelasan Informasi <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-name="kejelasan">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div class="star-label" data-label-for="kejelasan">Belum dinilai</div>
            <input type="hidden" name="kejelasan" class="rating-input" value="">
        </div>

        <div class="rating-group">
            <div class="rating-label">Kepuasan Keseluruhan <span style="color:#FFD54F;">*</span></div>
            <div class="stars" data-name="kepuasan">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>
            <div class="star-label" data-label-for="kepuasan">Belum dinilai</div>
            <input type="hidden" name="kepuasan" class="rating-input" value="">
        </div>

        <div class="form-group">
            <label>Saran dan Masukan <span style="color:#FFD54F;">*</span></label>
            <textarea id="saran" name="saran" placeholder="Tuliskan saran atau masukan Anda di sini..." required autocomplete="off"></textarea>
            <div class="required" id="saranNote">Minimal 10 karakter.</div>
        </div>

        <button type="submit" id="btnLanjut" class="btn" disabled>KIRIM FEEDBACK ✓</button>
    </form>

    <div class="footer">
        Masukan Anda akan membantu meningkatkan kualitas pelayanan Kepegawaian BKPSDM Kabupaten Tegal.
    </div>
</div>

<script>
    const labels = ["", "Kecewa Sekali 😞", "Buruk 🙁", "Cukup Baik 😐", "Sangat Bagus 🙂", "Luar Biasa 🤩"];
    const groups = document.querySelectorAll(".stars");
    const saran = document.getElementById("saran");
    const btn = document.getElementById("btnLanjut");
    const progressBar = document.getElementById("progressBar");

    // ==========================================
    // 1. DIGITAL RATING & REALTIME PROGRESS BAR
    // ==========================================
    groups.forEach(function(group){
        const stars = group.querySelectorAll(".star");
        const hidden = group.parentElement.querySelector("input[type='hidden']");
        const label = document.querySelector(".star-label[data-label-for='" + group.dataset.name + "']");

        stars.forEach(function(star){
            star.addEventListener("click", function(){
                const value = Number(this.dataset.value);
                hidden.value = value;

                stars.forEach(function(s, i){
                    s.classList.toggle("active", i < value);
                });

                label.textContent = labels[value];
                cekForm();
            });
        });
    });

    saran.addEventListener("input", cekForm);

    // Dynamic Form Checking
    function cekForm(){
        let totalKomponen = 5; // 4 rating bintang + 1 saran teks
        let komponenTerisi = 0;

        // Hitung rating yang sudah diisi
        document.querySelectorAll(".rating-input").forEach(field => {
            if (field.value !== "") komponenTerisi++;
        });

        // Hitung apakah saran sudah valid
        const saranValid = saran.value.trim().length >= 10;
        if (saran.value.trim().length > 0) {
            komponenTerisi += Math.min(saran.value.trim().length / 10, 1); // Progress parsial teks saran
        }

        // Jalankan pembaruan progress bar secara dinamis
        const hitungPersen = (komponenTerisi / totalKomponen) * 100;
        progressBar.style.width = hitungPersen + "%";

        // Aktivasi Tombol Lanjut
        const allRated = Array.from(document.querySelectorAll(".rating-input")).every(field => field.value !== "");
        
        if(allRated && saranValid){
            btn.disabled = false;
            btn.classList.add("active");
        } else {
            btn.disabled = true;
            btn.classList.remove("active");
        }
    }

    // ==========================================
    // 2. SUBMIT FORM DENGAN TRANSISI LOCK
    // ==========================================
    let isSubmitting = false;
    document.getElementById("formFeedback").addEventListener("submit", function(e) {
        e.preventDefault();
        if (isSubmitting) return;

        isSubmitting = true;
        btn.disabled = true;
        btn.textContent = "MENYIMPAN DATA...";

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

    // Sembunyikan Kursor Mouse otomatis dalam 3 detik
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