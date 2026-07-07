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
            min-height:100%;
            overflow-x:hidden;
        }
        body{
            min-height:100vh;
            background: linear-gradient(135deg, rgba(13,71,161,.92), rgba(33,150,243,.75)), url('{{ asset("images/gedung-tegal.png") }}');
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
        .container{
            width:92%;
            max-width:850px; /* Dipersempit agar form terfokus lurus di tengah layar kios */
            background:rgba(255,255,255,.15);
            backdrop-filter:blur(18px);
            border-radius:30px;
            padding:45px;
            box-shadow: 0 20px 45px rgba(0,0,0,.25);
            border: 1px solid rgba(255,255,255,0.2);
            margin: 20px auto;
        }
        .nomor-antrian{
            font-size:18px;
            margin-bottom:24px;
            background: rgba(0,0,0,0.2);
            display: inline-block;
            padding: 8px 20px;
            border-radius: 50px;
        }
        .nomor-antrian b {
            color: #FFD54F;
        }
        .logo{
            width:90px;
            display:block;
            margin:0 auto 15px;
            pointer-events: none;
        }
        .title{
            text-align:center;
            font-size:38px;
            font-weight:bold;
            margin-bottom:10px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .subtitle{
            text-align:center;
            font-size:18px;
            opacity:.9;
            margin-bottom:35px;
            line-height: 1.4;
        }
        .progress{
            width:100%;
            height:12px;
            background:rgba(255,255,255,.25);
            border-radius:30px;
            overflow:hidden;
            margin-bottom:40px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
        }
        .progress-bar{
            width: 0%; /* Dimulai dari 0% secara dinamis */
            height:100%;
            background:#FFD54F;
            border-radius:30px;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .section-title{
            font-size:22px;
            font-weight:bold;
            margin-bottom:25px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            padding-bottom: 10px;
        }
        .rating-group{
            margin-bottom:30px;
            background: rgba(255,255,255,0.05);
            padding: 15px 20px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .rating-label{
            font-size:18px;
            font-weight:bold;
            margin-bottom:10px;
        }
        .stars{
            display:flex;
            justify-content: flex-start;
            gap:15px;
            margin-bottom:8px;
            touch-action: manipulation; /* Cegah double tap zoom di layar kios */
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
            text-shadow:0 0 12px rgba(255,213,79,.5);
        }
        .star-label{
            font-size:15px;
            font-weight:600;
            color:#FFD54F;
            min-height:22px;
            text-align: left;
            padding-left: 2px;
        }
        .form-group{
            margin-top:30px;
        }
        label{
            display:block;
            font-size:18px;
            font-weight:bold;
            margin-bottom:12px;
        }
        textarea{
            width:100%;
            height:130px;
            padding:18px;
            font-size:18px;
            border:none;
            border-radius:15px;
            resize:none;
            outline:none;
            background: white; /* Diubah ke putih solid demi visibilitas teks ketikan di kios */
            color: #222;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        textarea:focus {
            box-shadow: 0 0 15px rgba(255, 213, 79, 0.6);
        }
        .btn{
            margin-top:35px;
            width:100%;
            padding:18px;
            font-size:22px;
            font-weight:bold;
            border:none;
            border-radius:50px;
            background:#43A047;
            color:white;
            cursor:pointer;
            opacity:.4;
            pointer-events:none;
            transition:.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn.active{
            opacity:1;
            pointer-events:auto;
            box-shadow: 0 5px 20px rgba(67,160,71,.4);
        }
        .required{
            color:#FFD54F;
            font-size:14px;
            margin-top:8px;
            font-weight: 500;
        }
        .footer{
            margin-top:40px;
            text-align:center;
            opacity:.85;
            font-size:16px;
            border-top: 1px solid rgba(255,255,255,0.15);
            padding-top: 20px;
        }

        @keyframes fade{
            from{ opacity:0; transform:scale(.97); }
            to{ opacity:1; transform:scale(1); }
        }

        @media (max-width: 640px) {
            .container { padding: 25px 20px; }
            .title { font-size: 28px; }
            .subtitle { font-size: 15px; }
            .stars { gap: 8px; }
            .star { font-size: 38px; }
            textarea { font-size: 16px; }
            .btn { font-size: 18px; }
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