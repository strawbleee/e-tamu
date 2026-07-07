<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Tamu</title>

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
            background: linear-gradient(135deg, rgba(13,71,161,.85), rgba(66,165,245,.65)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            animation:fade .5s ease-out;
        }
        .container{
            width:95%;
            max-width:700px;
            background:rgba(255,255,255,.18);
            backdrop-filter:blur(18px);
            border-radius:30px;
            padding:40px;
            border:1px solid rgba(255,255,255,.25);
            box-shadow:0 15px 40px rgba(0,0,0,.25);
            margin:30px auto;
        }
        .logo{
            width:80px;
            display:block;
            margin:0 auto 15px;
        }
        h1{
            text-align:center;
            color:white;
            font-size:36px;
            font-weight:bold;
            margin-bottom:10px;
            text-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .subtitle{
            text-align:center;
            color:white;
            opacity:.9;
            margin-bottom:35px;
        }
        .field{
            margin-bottom:22px;
        }
        .field label{
            display:block;
            margin-bottom:8px;
            color:white;
            font-weight:bold;
            font-size:17px;
        }
        .field label i {
            margin-right:6px;
            color: #FFF176;
        }
        .input-group{
            display:flex;
            align-items:center;
            background:white;
            border-radius:15px;
            padding:0 18px;
            transition:.35s;
        }
        .input-group:focus-within{
            box-shadow:0 0 18px rgba(30,136,229,.55);
            transform:scale(1.01);
        }
        .input-group i{
            font-size:20px;
            color:#1565C0;
        }
        .input-group input{
            width:100%;
            padding:18px 12px;
            border:none;
            outline:none;
            font-size:17px;
            background:transparent;
            color: #333;
        }
        .progress{
            width:100%;
            height:10px;
            background:rgba(255,255,255,.25);
            border-radius:50px;
            overflow:hidden;
            margin: 25px 0;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }
        .progress-bar{
            width:0%;
            height:100%;
            background:#43A047;
            border-radius:50px;
            transition:.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        button{
            width:100%;
            padding:18px;
            border:none;
            border-radius:50px;
            background:#0D47A1;
            color:white;
            font-size:22px;
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
            position:relative;
            overflow:hidden;
            box-shadow: 0 5px 15px rgba(13,71,161,.4);
        }
        button:hover{
            background:#1565C0;
            transform:scale(1.01);
        }
        button::after{
            content:'';
            position:absolute;
            top:0;
            left:-120%;
            width:100%;
            height:100%;
            background:linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
            transition:.8s;
        }
        button:hover::after{
            left:120%;
        }
        .loading{
            display:none;
            text-align:center;
            margin-top:10px;
            color:white;
            font-size:18px;
            letter-spacing: 1px;
        }
        .spinner{
            width:40px;
            height:40px;
            margin:0 auto 12px;
            border:4px solid rgba(255,255,255,.3);
            border-top:4px solid #FFF176;
            border-radius:50%;
            animation:spin .8s linear infinite;
        }
        @keyframes spin{
            100%{ transform:rotate(360deg); }
        }
        @keyframes fade{
            from{ opacity:0; }
            to{ opacity:1; }
        }
        @media (max-width:640px){
            .container{ padding:24px; border-radius:20px; }
            h1{ font-size:28px; }
            .field label{ font-size:15px; }
            .input-group input, button{ font-size:16px; }
        }
    </style>
</head>
<body>

<div class="container">
    <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
    <h1>INPUT DATA TAMU</h1>
    <p class="subtitle">Silakan lengkapi data kunjungan Anda</p>
    
    <form id="formTamu" action="/cetak-struk" method="POST">
        @csrf
        
        <div class="field">
            <label for="nama"><i class="fa-solid fa-user"></i> Nama Lengkap</label>
            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap" required autocomplete="off">
            </div>
        </div>

        <div class="field">
            <label for="instansi"><i class="fa-solid fa-building"></i> Instansi</label>
            <div class="input-group">
                <i class="fa-solid fa-building"></i>
                <input type="text" name="instansi" id="instansi" placeholder="Contoh : Dinas Pendidikan" required autocomplete="off">
            </div>
        </div>

        <div class="field">
            <label for="nik"><i class="fa-solid fa-id-card"></i> NIK</label>
            <div class="input-group">
                <i class="fa-solid fa-id-card"></i>
                <input type="text" name="nik" id="nik" maxlength="16" inputmode="numeric" placeholder="16 Digit NIK" required autocomplete="off">
            </div>
        </div>

        <div class="field">
            <label for="hp"><i class="fa-solid fa-phone"></i> Nomor HP</label>
            <div class="input-group">
                <i class="fa-solid fa-phone"></i>
                <input type="text" name="hp" id="hp" maxlength="15" inputmode="numeric" placeholder="Contoh: 08xxxxxxxxxx" required autocomplete="off">
            </div>
        </div>

        <div class="field">
            <label for="keperluan"><i class="fa-solid fa-file-lines"></i> Keperluan</label>
            <div class="input-group">
                <i class="fa-solid fa-file-lines"></i>
                <input type="text" name="keperluan" id="keperluan" placeholder="Contoh : Pengajuan Pensiun" required autocomplete="off">
            </div>
        </div>

        <div class="progress">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            Sedang memproses data...
        </div>

        <button type="submit" id="btnSubmit">LANJUTKAN →</button>
    </form>
</div>

<script>
    const inputs = document.querySelectorAll("input");
    const progress = document.getElementById("progressBar");
    const formTamu = document.getElementById("formTamu");
    const btnSubmit = document.getElementById("btnSubmit");
    const loadingDiv = document.getElementById("loading");

    // ==========================================
    // 1. PROGRESS BAR REALTIME
    // ==========================================
    function updateProgress() {
        let total = inputs.length;
        let filled = 0;
        inputs.forEach(input => {
            if (input.value.trim() !== "") {
                filled++;
            }
        });
        progress.style.width = (filled / total) * 100 + "%";
    }

    inputs.forEach(input => {
        input.addEventListener("input", updateProgress);
    });

    // ==========================================
    // 2. VALIDASI & FORMAT INPUT
    // ==========================================
    document.getElementById("nama").addEventListener("input", function () {
        this.value = this.value.replace(/\b\w/g, c => c.toUpperCase());
    });

    ['nik', 'hp'].forEach(id => {
        document.getElementById(id).addEventListener("input", function () {
            this.value = this.value.replace(/[^0-9]/g, "");
        });
    });

    // Navigasi Tombol Enter berpindah ke input selanjutnya
    inputs.forEach((input, index) => {
        input.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                } else {
                    // Memicu klik tombol submit secara terprogram agar melewati fungsi transisi kustom kita
                    btnSubmit.click(); 
                }
            }
        });
    });

    // ==========================================
    // 3. SUBMIT FORM & TRANSISI FADE OUT
    // ==========================================
    let isSubmitting = false; // Mencegah double submit jika user mengetuk layar berkali-kali

    formTamu.addEventListener("submit", function (e) {
        e.preventDefault(); // Tahan proses kirim asli untuk menjalankan efek visual

        if (isSubmitting) return;

        if (document.getElementById("nik").value.length !== 16) {
            alert("NIK harus tepat 16 digit!");
            return;
        }

        isSubmitting = true;

        // Visual feedback
        btnSubmit.style.display = "none";
        loadingDiv.style.display = "block";

        setTimeout(() => {
            document.body.style.transition = "opacity 0.5s ease";
            document.body.style.opacity = "0";
            setTimeout(() => {
                formTamu.submit(); // Kirim data riil ke backend Laravel
            }, 500);
        }, 1000);
    });

    window.onload = () => document.getElementById("nama").focus();

    // ==========================================
    // 4. KIOSK PROTECTION & AUTO-HIDE CURSOR
    // ==========================================
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

    function openFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(() => {});
        }
    }
    document.body.addEventListener("click", openFullscreen, { once: true });

    let cursorTimer;
    document.onmousemove = function () {
        document.body.style.cursor = "default";
        clearTimeout(cursorTimer);
        cursorTimer = setTimeout(() => {
            document.body.style.cursor = "none";
        }, 3000);
    };

    // ==========================================
    // 5. IDLE TIMEOUT (60 DETIK BALIK KE LANDING)
    // ==========================================
    let idleTimer;
    function resetIdle() {
        clearTimeout(idleTimer);
        // Jangan reset halaman jika form sedang dalam proses submit data
        if (isSubmitting) return; 

        idleTimer = setTimeout(() => {
            document.body.style.transition = "opacity 0.5s ease";
            document.body.style.opacity = "0";
            setTimeout(() => {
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