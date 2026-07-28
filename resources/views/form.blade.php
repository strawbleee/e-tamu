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
        }
        html, body{
            width:100%;
            min-height:100vh;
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
            padding: 30px 0;
            user-select: none;
        }
        
        /* Izinkan seleksi & mengetik khusus pada elemen form agar input lancar */
        input, textarea, label {
            user-select: auto !important;
        }

        .container{
            width:92%;
            max-width:1100px;
            background:rgba(255,255,255,.22);
            backdrop-filter:blur(22px);
            -webkit-backdrop-filter:blur(22px);
            border-radius:40px;
            padding:55px 70px;
            border:2px solid rgba(255,255,255,.35);
            box-shadow:0 25px 60px rgba(0,0,0,.35);
            margin: auto;
        }
        
        .logo{
            width:120px;
            display:block;
            margin:0 auto 20px;
        }
        
        h1{
            text-align:center;
            color:white;
            font-size:52px;
            font-weight:800;
            margin-bottom:12px;
            text-shadow: 0 4px 12px rgba(0,0,0,0.25);
            letter-spacing: 1px;
        }
        .subtitle{
            text-align:center;
            color:white;
            opacity:.95;
            font-size:24px;
            margin-bottom:45px;
            font-weight: 500;
        }
        
        .field{
            margin-bottom:32px;
        }
        .field label{
            display:block;
            margin-bottom:14px;
            color:white;
            font-weight:700;
            font-size:24px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .field label i {
            margin-right:10px;
            color: #FFF176;
            font-size:26px;
        }
        
        .input-group{
            display:flex;
            align-items:center;
            background:white;
            border-radius:24px;
            padding:0 28px;
            transition:.35s;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .input-group:focus-within{
            box-shadow:0 0 25px rgba(255,255,255,.9);
            transform:scale(1.01);
        }
        .input-group i{
            font-size:30px;
            color:#1565C0;
        }
        .input-group input{
            width:100%;
            padding:26px 18px;
            border:none;
            outline:none;
            font-size:26px;
            font-weight: 600;
            background:transparent;
            color: #222;
        }
        
        .progress{
            width:100%;
            height:16px;
            background:rgba(255,255,255,.3);
            border-radius:50px;
            overflow:hidden;
            margin: 35px 0;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.15);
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
            padding:26px;
            border:none;
            border-radius:50px;
            background:#0D47A1;
            color:white;
            font-size:32px;
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
            position:relative;
            overflow:hidden;
            box-shadow: 0 8px 25px rgba(13,71,161,.5);
            letter-spacing: 1px;
        }
        button:hover{
            background:#1565C0;
            transform:scale(1.01);
        }
        
        .loading{
            display:none;
            text-align:center;
            margin-top:15px;
            color:white;
            font-size:26px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .spinner{
            width:55px;
            height:55px;
            margin:0 auto 16px;
            border:6px solid rgba(255,255,255,.3);
            border-top:6px solid #FFF176;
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
        
        @media (max-width:768px){
            .container{ padding:35px 30px; border-radius:30px; }
            h1{ font-size:36px; }
            .subtitle{ font-size:18px; }
            .field label{ font-size:18px; }
            .input-group input{ font-size:18px; padding:18px 12px; }
            button{ font-size:22px; padding:18px; }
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
            <label for="nik"><i class="fa-solid fa-id-card"></i> NIK (Opsional)</label>
            <div class="input-group">
                <i class="fa-solid fa-id-card"></i>
                <input type="text" name="nik" id="nik" maxlength="16" inputmode="numeric" placeholder="16 Digit NIK (Boleh dikosongkan)" autocomplete="off">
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

    // 1. PROGRESS BAR REALTIME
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

    // 2. VALIDASI & FORMAT INPUT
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
                    formTamu.requestSubmit(); 
                }
            }
        });
    });

    // 3. SUBMIT FORM & TRANSISI FADE OUT (Aman & Sinkron ke DB)
    let isSubmitting = false;

    formTamu.addEventListener("submit", function (e) {
        if (isSubmitting) return;

        // Validasi opsional NIK: Hanya cegah jika diisi TAPI kurang dari 16 digit
        const nikVal = document.getElementById("nik").value.trim();
        if (nikVal !== "" && nikVal.length !== 16) {
            e.preventDefault();
            alert("Jika NIK diisi, harus persis 16 digit angka!");
            return;
        }

        isSubmitting = true;
        btnSubmit.style.display = "none";
        loadingDiv.style.display = "block";

        // Biarkan form terkirim secara native
    });

    window.onload = () => document.getElementById("nama").focus();

    // 4. KIOSK PROTECTION & AUTO-HIDE CURSOR
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());

    let cursorTimer;
    document.onmousemove = function () {
        document.body.style.cursor = "default";
        clearTimeout(cursorTimer);
        cursorTimer = setTimeout(() => {
            document.body.style.cursor = "none";
        }, 3000);
    };

    // 5. IDLE TIMEOUT (60 DETIK BALIK KE LANDING)
    let idleTimer;
    function resetIdle() {
        clearTimeout(idleTimer);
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