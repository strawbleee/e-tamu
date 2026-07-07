<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/js-sha256/0.9.0/sha256.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qz-tray/qz-tray.js"></script>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
            user-select: none;
        }
        html,body{
            width:100%;
            height:100%;
            overflow:hidden;
        }
        body{
            background: linear-gradient(135deg, rgba(13,71,161,.90), rgba(66,165,245,.70)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            animation:fade .5s;
        }
        @keyframes fade{
            from{ opacity:0; transform:scale(.98); }
            to{ opacity:1; transform:scale(1); }
        }
        .card{
            width:92%;
            max-width:560px;
            background:rgba(255,255,255,.15);
            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,.25);
            border-radius:28px;
            padding:40px;
            color:white;
            text-align:center;
            box-shadow: 0 20px 45px rgba(0,0,0,.25);
        }
        .logo{ width:80px; margin-bottom:15px; }
        .check{
            width:110px; height:110px; margin:auto; border-radius:50%; background:#43A047;
            display:flex; justify-content:center; align-items:center; font-size:55px; color:white;
            margin-bottom:25px; box-shadow: 0 10px 25px rgba(67,160,71,.45);
        }
        .success{ font-size:34px; font-weight:bold; }
        .subtitle{ margin-top:10px; opacity:.9; font-size:18px; }
        .nomor-title{ margin-top:35px; font-size:18px; opacity:.9; }
        .nomor{ font-size:72px; font-weight:bold; color:#FFF176; margin:15px 0; letter-spacing:5px; }
        .info-box{ margin-top:25px; background:rgba(255,255,255,.15); border-radius:18px; padding:20px; text-align:left; }
        .row{ display:flex; justify-content:space-between; margin:12px 0; font-size:17px; }
        .row b{ color:#FFF176; text-align: right; max-width: 60%; word-break: break-word; }
        .estimasi{ margin-top:25px; background:#1E88E5; border-radius:15px; padding:15px; font-size:18px; }
        .btn-print{
            margin-top:35px; width:100%; border:none; border-radius:50px; padding:18px;
            font-size:22px; font-weight:bold; cursor:pointer; color:white; background:#43A047; transition:.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .btn-print:hover{ transform:scale(1.03); background:#2E7D32; }
        .loading{ display:none; margin-top:35px; }
        .spinner{ width:60px; height:60px; border:6px solid white; border-top:6px solid transparent; border-radius:50%; margin:auto; animation:spin .8s linear infinite; }
        @keyframes spin{ 100%{ transform:rotate(360deg); } }
        .loading p{ margin-top:20px; font-size:20px; }
        .progress{ width:100%; height:12px; background:rgba(255,255,255,.25); border-radius:50px; margin-top:25px; overflow:hidden; }
        .progress-bar{ width:0%; height:100%; background:#FFF176; transition:.35s; }
        .footer{ margin-top:30px; font-size:15px; opacity:.8; }
        
        /* Preview area style constraint */
        .preview-container {
            background:white; color:black; width:260px; margin:20px auto 0; padding:15px; 
            border-radius:10px; font-family:monospace; font-size:13px; line-height:1.6; text-align:center;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
        <div class="check">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1 class="success">REGISTRASI BERHASIL</h1>
        <p class="subtitle">Data kunjungan berhasil disimpan</p>
        
        <div class="nomor-title">Nomor Antrian Anda</div>
        <div class="nomor" id="nomorAntrian">{{ $nomorAntrian }}</div>

        <div class="info-box">
            <div class="row">
                <span><i class="fa-solid fa-building"></i> Bidang Tujuan</span>
                <b>{{ $bidang }}</b>
            </div>
            <div class="row">
                <span><i class="fa-solid fa-file-lines"></i> Keperluan</span>
                <b>{{ $keperluan }}</b>
            </div>
            <div class="row">
                <span><i class="fa-solid fa-calendar-days"></i> Tanggal</span>
                <b>{{ date('d M Y') }}</b>
            </div>
            <div class="row">
                <span><i class="fa-solid fa-clock"></i> Jam</span>
                <b id="jam">{{ date('H:i:s') }}</b>
            </div>
        </div>
        
        <div class="estimasi">
            <i class="fa-solid fa-circle-info"></i> Estimasi waktu pelayanan <b>± 5 Menit</b>
        </div>

        <div style="margin-top:35px;">
            <h3 style="margin-bottom:15px;">Preview Struk</h3>
            <div class="preview-container">
                ================================<br>
                <b style="font-size: 18px;">BKPSDM</b><br>
                Kabupaten Tegal<br>
                <span style="font-size: 11px; display: block; line-height: 1.3;">JL. Dr. Soetomo No. 1 Slawi Komplek Perkantoran Pemda Kab. Tegal</span>
                ================================<br><br>
                Nomor<br>
                <b style="font-size:24px;">{{ $nomorAntrian }}</b><br><br>
                ----------------------------<br>
                Bidang:<br>
                <b>{{ $bidang }}</b><br>
                ----------------------------<br>
                Keperluan:<br>
                {{ $keperluan }}<br>
                ----------------------------<br>
                <span id="strukTanggal">{{ date('d-m-Y') }}</span><br>
                <span id="jamStruk">{{ date('H:i:s') }}</span><br><br>
                ================================<br>
                Silahkan menuju<br>
                bidang tujuan Anda<br>
                ================================
            </div>
        </div>

        <button id="btnPrint" class="btn-print" onclick="printStruk()">
            <i class="fa-solid fa-print"></i> CETAK & LANJUT
        </button>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p>🖨️ Sedang mencetak struk...</p>
            <div class="progress">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            <p style="font-size:15px;margin-top:15px;opacity:.8;">Mohon tunggu sebentar...</p>
        </div>

        <div class="footer">E-Tamu Digital BKPSDM Kabupaten Tegal</div>
    </div>

    <script>
        // 1. Live Jam Realtime
        setInterval(function(){
            const now = new Date();
            const jam = now.toLocaleTimeString('id-ID').replace(/\./g, ':');
            const elJam = document.getElementById("jam");
            const elJamStruk = document.getElementById("jamStruk");
            if(elJam) elJam.innerHTML = jam;
            if(elJamStruk) elJamStruk.innerHTML = jam;
        }, 1000);

        // 2. Konek Otomatis ke QZ Tray saat halaman dibuka
        qz.websocket.connect()
            .then(() => { console.log("QZ Connected Successfully"); })
            .catch(err => { console.log("Gagal konek QZ (Pastikan aplikasinya berjalan):", err); });

        // 3. Fungsi Utama Tombol Cetak (Dioptimalkan dengan ESC/POS Native alignment & Alamat Baru)
        async function printStruk(){
            const btn = document.getElementById("btnPrint");
            const loading = document.getElementById("loading");
            const progress = document.getElementById("progressBar");

            btn.style.display = "none";
            loading.style.display = "block";

            let persen = 0;
            const animasi = setInterval(function(){
                persen += 5;
                progress.style.width = persen + "%";
                if(persen >= 100){
                    clearInterval(animasi);
                }
            }, 100);
            
            try {
                if(!qz.websocket.isActive()){
                    await qz.websocket.connect();
                }

                // Cari printer thermal POS58
                const printer = await qz.printers.find("POS58");
                const config = qz.configs.create(printer);
                
                // Kode ESC/POS hex control character untuk printer thermal
                const escCenter = '\x1B\x61\x01'; // Rata Tengah (Center)
                const escLeft   = '\x1B\x61\x00'; // Rata Kiri (Left)
                const escBoldOn = '\x1B\x45\x01'; // Bold ON
                const escBoldOff= '\x1B\x45\x00'; // Bold OFF
                const escSize2  = '\x1D\x21\x11'; // Double size font untuk nomor
                const escSize1  = '\x1D\x21\x00'; // Ukuran font normal

                const data = [
                    escCenter, // Set semua perintah awal ke rata tengah
                    "================================\n",
                    escBoldOn, "BKPSDM\n",
                    "Kabupaten Tegal\n", escBoldOff,
                    "JL. Dr. Soetomo No. 1 Slawi\n", // Sinkronisasi cetak alamat fisik baris 1
                    "Komplek Perkantoran Pemda\n",   // Sinkronisasi cetak alamat fisik baris 2
                    "Kab. Tegal\n",                  // Sinkronisasi cetak alamat fisik baris 3
                    "================================\n\n",
                    "Nomor Antrian:\n",
                    escSize2, escBoldOn, "{{ $nomorAntrian }}\n\n", escSize1, escBoldOff,
                    escLeft, // Set detail bawah ke rata kiri agar rapi
                    "--------------------------------\n",
                    "Bidang   : {{ $bidang }}\n",
                    "Keperluan: {{ $keperluan }}\n",
                    "Tanggal  : " + document.getElementById("strukTanggal").innerText + "\n",
                    "Jam      : " + document.getElementById("jamStruk").innerText + "\n",
                    "--------------------------------\n",
                    escCenter, // Kembalikan ke tengah untuk penutup
                    "Silahkan menuju\n",
                    "bidang tujuan Anda\n",
                    "================================\n\n\n\n\n\n" // Spasi kosong umpan kertas untuk dipotong
                ];

                await qz.print(config, data);

                setTimeout(function(){
                    window.location = "/informasi";
                }, 2500);

            } catch(error) {
                console.log("Hardware printer tidak merespon, masuk Mode Demo:", error);
                setTimeout(function(){
                    window.location = "/informasi";
                }, 2500);
            }
        }

        // 4. Kiosk Mode & Proteksi Klik Usil
        document.body.addEventListener("click", function(){
            if(!document.fullscreenElement){
                document.documentElement.requestFullscreen().catch(()=>{});
            }
        }, {once:true});

        document.addEventListener("contextmenu", function(e){ e.preventDefault(); });
        document.addEventListener("dragstart", function(e){ e.preventDefault(); });

        window.onbeforeunload = function(){
            document.body.style.opacity = ".3";
        };

        // 5. Idle Auto Redirect (60 Detik)
        let timer;
        function resetTimer(){
            clearTimeout(timer);
            timer = setTimeout(function(){
                window.location = "/";
            }, 60000);
        }
        ['click', 'mousemove', 'keypress', 'touchstart'].forEach(evt => {
            document.addEventListener(evt, resetTimer);
        });
        resetTimer();
    </script>
</body>
</html>