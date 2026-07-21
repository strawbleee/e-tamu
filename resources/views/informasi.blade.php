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
        }
        html, body{
            width:100%;
            height:100%;
            overflow:hidden;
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
        }
        @keyframes fade{
            from{ opacity:0; transform:scale(.96); }
            to{ opacity:1; transform:scale(1); }
        }
        .container{
            width:90%;
            max-width:900px;
            background:rgba(255,255,255,.15);
            backdrop-filter:blur(18px);
            border-radius:30px;
            padding:45px;
            box-shadow: 0 20px 45px rgba(0,0,0,.25);
            text-align:center;
        }
        .logo{
            width:95px;
            margin-bottom:15px;
            animation:putar 20s linear infinite;
        }
        .title{
            font-size:42px;
            font-weight:bold;
            margin-bottom:8px;
        }
        .subtitle{
            font-size:20px;
            opacity:.9;
            margin-bottom:40px;
        }
        .nomor-box{
            background:white;
            color:#0D47A1;
            border-radius:25px;
            padding:30px;
            margin-bottom:30px;
        }
        .nomor-title{
            font-size:22px;
            font-weight:bold;
        }
        .nomor{
            font-size:90px;
            font-weight:900;
            margin-top:10px;
            letter-spacing:6px;
            animation:pulse 1.8s infinite;
        }
        .info-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
            margin-top:20px;
        }
        .card{
            background:rgba(255,255,255,.15);
            border-radius:20px;
            padding:25px;
            transition:.35s;
        }
        .card:hover{
            transform:translateY(-8px);
            background:rgba(255,255,255,.22);
        }
        .card i{
            font-size:35px;
            margin-bottom:15px;
            color:#FFF176;
        }
        .card h3{
            font-size:20px;
            margin-bottom:10px;
        }
        .card p{
            font-size:18px;
        }
        .footer{
            margin-top:35px;
            font-size:18px;
            opacity:.9;
        }
        .countdown{
            margin-top:15px;
            font-size:70px;
            font-weight:bold;
            color:#FFF176;
        }
        .clock{
            margin-top:20px;
            font-size:22px;
            letter-spacing:2px;
        }
        @keyframes pulse{
            0% { transform:scale(1); }
            50% { transform:scale(1.05); }
            100% { transform:scale(1); }
        }
        @keyframes putar{
            100% { transform:rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="container">
    <img src="{{ asset('images/logo.png') }}" class="logo">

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

    <marquee style="margin-top:35px; font-size:18px; color:white;">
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