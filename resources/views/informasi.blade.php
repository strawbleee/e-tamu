<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Antrian</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
            user-select: none;
        }
        html, body{
            width:100%;
            min-height:100vh;
            overflow-x:hidden;
        }
        body{
            background: linear-gradient(135deg, rgba(13,71,161,.90), rgba(30,136,229,.75)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            animation:fade .6s;
            color:white;
            padding: 40px 0;
        }
        @keyframes fade{
            from{ opacity:0; transform:scale(.96); }
            to{ opacity:1; transform:scale(1); }
        }

        /* CONTAINER JUMBO UTK DISPLAY ANJUNGAN */
        .container{
            width:92%;
            max-width:1400px; /* Diperbesar dari 900px ke 1400px */
            max-height: 96vh;
            overflow-y: auto;
            background:rgba(255,255,255,.18);
            backdrop-filter:blur(22px);
            -webkit-backdrop-filter:blur(22px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius:40px;
            padding:50px 70px;
            box-shadow: 0 30px 60px rgba(0,0,0,.35);
            text-align:center;
            margin: auto;
        }

        .container::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }

        .logo{
            width:130px; /* Diperbesar */
            margin-bottom:20px;
            animation:putar 20s linear infinite;
        }
        .title{
            font-size:52px; /* Diperbesar */
            font-weight:bold;
            margin-bottom:12px;
            letter-spacing: 1px;
        }
        .subtitle{
            font-size:26px; /* Diperbesar */
            opacity:.95;
            margin-bottom:45px;
        }
        .nomor-box{
            background:white;
            color:#0D47A1;
            border-radius:35px;
            padding:40px 30px;
            margin-bottom:40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .nomor-title{
            font-size:30px; /* Diperbesar */
            font-weight:bold;
            letter-spacing: 2px;
        }
        .nomor{
            font-size:110px; /* Diperbesar dari 90px */
            font-weight:900;
            margin-top:10px;
            letter-spacing:8px;
            animation:pulse 1.8s infinite;
        }
        .info-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:30px;
            margin-top:25px;
        }
        .card{
            background:rgba(255,255,255,.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius:28px;
            padding:35px 30px;
            transition:.35s;
        }
        .card:hover{
            transform:translateY(-8px);
            background:rgba(255,255,255,.25);
        }
        .card i{
            font-size:50px; /* Diperbesar */
            margin-bottom:18px;
            color:#FFF176;
        }
        .card h3{
            font-size:26px; /* Diperbesar */
            margin-bottom:12px;
            font-weight: 700;
        }
        .card p{
            font-size:22px; /* Diperbesar */
            line-height: 1.4;
            font-weight: 500;
        }
        .footer{
            margin-top:40px;
            font-size:24px; /* Diperbesar */
            opacity:.95;
            font-weight: 600;
        }
        .countdown{
            margin-top:15px;
            font-size:90px; /* Diperbesar dari 70px */
            font-weight:bold;
            color:#FFF176;
            text-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .clock{
            margin-top:30px;
            font-size:32px; /* Diperbesar */
            letter-spacing:3px;
            font-weight: 600;
        }
        .running-text {
            margin-top:40px; 
            font-size:24px; /* Diperbesar */
            color:white;
            font-weight: 500;
        }

        @keyframes pulse{
            0% { transform:scale(1); }
            50% { transform:scale(1.05); }
            100% { transform:scale(1); }
        }
        @keyframes putar{
            100% { transform:rotate(360deg); }
        }

        /* RESPONSIVE LAYAR TABLET / HP */
        @media (max-width: 992px) {
            .container { padding: 35px 30px; }
            .title { font-size: 38px; }
            .subtitle { font-size: 20px; }
            .nomor { font-size: 80px; }
            .card h3 { font-size: 22px; }
            .card p { font-size: 18px; }
            .countdown { font-size: 70px; }
        }
        @media (max-width: 600px) {
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">

    <h1 class="title">SILAKAN MENUJU BIDANG TUJUAN</h1>
    <p class="subtitle">Nomor antrian Anda telah berhasil dicetak</p>

    <div class="nomor-box">
        <div class="nomor-title">NOMOR ANTRIAN</div>
        <div class="nomor">
            @if(session('nomorAntrian'))
                @php
                    $namaBidang = strtoupper(session('bidang', 'SEKRETARIAT'));
                    
                    switch (true) {
                        case str_contains($namaBidang, 'SEKRETARIAT'):
                            $prefix = 'A';
                            break;
                        case str_contains($namaBidang, 'PPEK'):
                            $prefix = 'B';
                            break;
                        case str_contains($namaBidang, 'PPIK'):
                            $prefix = 'C';
                            break;
                        case str_contains($namaBidang, 'MUTPRO'):
                            $prefix = 'D';
                            break;
                        case str_contains($namaBidang, 'PENGEMBANGAN SDM'):
                            $prefix = 'E';
                            break;
                        case str_contains($namaBidang, 'PENKOM'):
                        case str_contains($namaBidang, 'UPT'):
                            $prefix = 'F';
                            break;
                        default:
                            $prefix = 'A';
                    }
                    
                    $angkaMentah = preg_replace('/[^0-9]/', '', session('nomorAntrian'));
                    $nomorFormat = $prefix . '-' . str_pad($angkaMentah, 3, '0', STR_PAD_LEFT);
                @endphp
                {{ $nomorFormat }}
            @else
                A-001
            @endif
        </div>
    </div>

    <div class="info-grid">
        <div class="card">
            <i class="fa-solid fa-building"></i>
            <h3>Bidang Tujuan</h3>
            <p>{{ session('bidang', 'SEKRETARIAT') }}</p>
        </div>
        <div class="card">
            <i class="fa-solid fa-stopwatch"></i>
            <h3>Estimasi</h3>
            <p>± 5 Menit</p>
        </div>
        <div class="card">
            <i class="fa-solid fa-location-dot"></i>
            <h3>Silakan Menuju</h3>
            <p>{{ session('bidang', 'SEKRETARIAT') }}</p>
        </div>
        <div class="card">
            <i class="fa-solid fa-circle-info"></i>
            <h3>Petunjuk</h3>
            <p>Tunjukkan struk kepada petugas saat dipanggil.</p>
        </div>
    </div>

    <div class="clock">
        <i class="fa-solid fa-clock"></i>
        <span id="jamRealtime">00:00:00</span>
    </div>

    <marquee class="running-text">
        Selamat datang di BKPSDM Kabupaten Tegal • Mohon menunggu hingga nomor Anda dipanggil • Siapkan struk antrean saat menuju petugas • Terima kasih telah menggunakan E-Tamu Digital
    </marquee>

    <div class="footer">Kembali ke menu utama dalam</div>
    <div class="countdown" id="countdown">20</div>
</div>

<script>
    function updateJam(){
        const sekarang = new Date();
        document.getElementById("jamRealtime").innerHTML = sekarang.toLocaleTimeString('id-ID');
    }
    setInterval(updateJam, 1000);
    updateJam();

    let detikSisa = 20; 
    const elementCountdown = document.getElementById("countdown");

    const timer = setInterval(function(){
        detikSisa--;
        elementCountdown.innerHTML = detikSisa;

        if(detikSisa <= 0){
            clearInterval(timer);
            document.body.style.transition = ".5s";
            document.body.style.opacity = "0";
            
            setTimeout(function(){
                window.location = "/"; 
            }, 500);
        }
    }, 1000);

    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("dragstart", e => e.preventDefault());
    document.onselectstart = () => false;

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