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
            min-height:100vh;
            overflow-x:hidden;
        }
        body{
            background: linear-gradient(135deg, rgba(13,71,161,.90), rgba(66,165,245,.70)), url('{{ asset("images/gedung-tegal.png") }}');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            animation:fade .5s;
            padding: 30px 0;
        }
        @keyframes fade{
            from{ opacity:0; transform:scale(.98); }
            to{ opacity:1; transform:scale(1); }
        }
        
        /* CARD UTAMA DIPERBESAR UTK ANJUNGAN DISPLAY BESAR */
        .card{
            width:92%;
            max-width:1100px; /* Diperbesar dari 580px ke 1100px */
            max-height: 96vh;
            overflow-y: auto;
            background:rgba(255,255,255,.20);
            backdrop-filter:blur(22px);
            -webkit-backdrop-filter:blur(22px);
            border:2px solid rgba(255,255,255,.35);
            border-radius:40px;
            padding:45px 60px;
            color:white;
            text-align:center;
            box-shadow: 0 25px 60px rgba(0,0,0,.35);
            margin: auto;
        }
        
        .card::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }

        .logo{ width:120px; margin-bottom:15px; }
        
        .check{
            width:110px; height:110px; margin:auto; border-radius:50%; background:#43A047;
            display:flex; justify-content:center; align-items:center; font-size:55px; color:white;
            margin-bottom:20px; box-shadow: 0 12px 30px rgba(67,160,71,.5);
        }
        
        .success{ font-size:46px; font-weight:800; letter-spacing: 1px; }
        .subtitle{ margin-top:8px; opacity:.95; font-size:22px; font-weight: 500; }
        .nomor-title{ margin-top:25px; font-size:22px; opacity:.95; font-weight: 600; }
        
        /* NOMOR ANTRIAN JUMBO */
        .nomor{ font-size:90px; font-weight:800; color:#FFF176; margin:10px 0; letter-spacing:8px; text-shadow: 0 4px 15px rgba(0,0,0,0.25); }
        
        .info-box{ margin-top:25px; background:rgba(255,255,255,.18); border-radius:24px; padding:25px 35px; text-align:left; border:1px solid rgba(255,255,255,.2); }
        .row{ display:flex; justify-content:space-between; margin:14px 0; font-size:22px; }
        .row i { width: 30px; }
        .row b{ color:#FFF176; text-align: right; max-width: 65%; word-break: break-word; font-weight: 700; }
        
        .estimasi{ margin-top:25px; background:#1E88E5; border-radius:20px; padding:18px; font-size:22px; font-weight: 500; box-shadow: 0 6px 20px rgba(0,0,0,0.15); }
        
        /* TOMBOL CETAK JUMBO */
        .btn-print{
            margin-top:30px; width:100%; border:none; border-radius:50px; padding:24px;
            font-size:28px; font-weight:bold; cursor:pointer; color:white; background:#43A047; transition:.3s;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25); letter-spacing: 1px;
        }
        .btn-print:hover{ transform:scale(1.01); background:#2E7D32; }
        
        .loading{ display:none; margin-top:30px; }
        .spinner{ width:65px; height:65px; border:6px solid white; border-top:6px solid transparent; border-radius:50%; margin:auto; animation:spin .8s linear infinite; }
        @keyframes spin{ 100%{ transform:rotate(360deg); } }
        .loading p{ margin-top:18px; font-size:24px; font-weight: 600; }
        .progress{ width:100%; height:14px; background:rgba(255,255,255,.25); border-radius:50px; margin-top:25px; overflow:hidden; }
        .progress-bar{ width:0%; height:100%; background:#FFF176; transition:.35s; }
        .footer{ margin-top:30px; font-size:18px; opacity:.9; font-weight: 500; }
        
        /* PREVIEW CONTAINER DIPERBESAR */
        .preview-container {
            background:white; color:black; width:340px; margin:20px auto 0; padding:22px; 
            border-radius:15px; font-family:monospace; font-size:16px; line-height:1.4; text-align:center;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.15);
        }
        .preview-container pre {
            font-family:monospace;
            font-size:15px;
            text-align: left;
            white-space: pre-wrap;
            word-break: break-all;
            margin: 0;
        }

        /* RESPONSIVE TABLET / HP */
        @media (max-width:768px){
            .card{ padding:30px 25px; }
            .success{ font-size:32px; }
            .nomor{ font-size:60px; }
            .row{ font-size:16px; }
            .btn-print{ font-size:20px; padding:16px; }
            .preview-container{ width: 280px; }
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
        <div class="nomor" id="nomorAntrian">{{ $nomorAntrian ?? 'A-000' }}</div>

        <div class="info-box">
            <div class="row">
                <span><i class="fa-solid fa-building"></i> Bidang Tujuan</span>
                <b>{{ $bidang ?? '-' }}</b>
            </div>
            <div class="row">
                <span><i class="fa-solid fa-file-lines"></i> Keperluan</span>
                <b>{{ $keperluan ?? '-' }}</b>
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

        <!-- ================= BAGIAN PREVIEW STRUK YANG DISESUAIKAN ================= -->
        <div style="margin-top:30px;">
            <h3 style="margin-bottom:12px; font-size: 22px;">Preview Struk</h3>
            <div class="preview-container">
                ================================<br>
                <b style="font-size: 20px;">BKPSDM</b><br>
                Kabupaten Tegal<br>
                <span style="font-size: 12px; display: block; line-height: 1.3;">JL. Dr. Soetomo No. 1 Slawi Komplek Perkantoran Pemda Kab. Tegal</span>
                ================================<br><br>
                Nomor Antrian:<br>
                <b style="font-size:36px; display: block; margin: 4px 0;">{{ $nomorAntrian ?? 'A-000' }}</b><br>
                --------------------------------<br>
                <pre>Bidang   : {{ $bidang ?? '-' }}</pre>
                <pre>Keperluan: {{ $keperluan ?? '-' }}</pre>
                <pre>Tanggal  : <span id="strukTanggal">{{ date('d-m-Y') }}</span></pre>
                <pre>Jam      : <span id="jamStruk">{{ date('H:i:s') }}</span></pre>
                --------------------------------<br>
                Silahkan menuju<br>
                bidang tujuan Anda<br>
                ================================
            </div>
        </div>
        <!-- ========================================================================= -->

        <button id="btnPrint" class="btn-print" onclick="printStruk()">
            <i class="fa-solid fa-print"></i> CETAK & LANJUT
        </button>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p>🖨️ Sedang mencetak struk...</p>
            <div class="progress">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            <p style="font-size:18px;margin-top:12px;opacity:.9;">Mohon tunggu sebentar...</p>
        </div>

        <div class="footer">E-Tamu Digital BKPSDM Kabupaten Tegal</div>
    </div>

    <script>
        // 1. Live Jam Realtime 24 Jam penuh
        setInterval(function(){
            const now = new Date();
            const jam = now.toLocaleTimeString('id-ID').replace(/\./g, ':');
            const elJam = document.getElementById("jam");
            const elJamStruk = document.getElementById("jamStruk");
            if(elJam) elJam.innerHTML = jam;
            if(elJamStruk) elJamStruk.innerHTML = jam;
        }, 1000);

        // 2. Integrasi Keamanan Digital Certificate QZ Tray Demo
        qz.security.setCertificatePromise(function(resolve, reject) {
            resolve(
                "-----BEGIN CERTIFICATE-----\n" +
                "MIIBwDCCAWagAwIBAgIQCgEqNhBshZ0Wp2y3QZqy3DANBgkqhkiG9w0BAQsFADAe\n" +
                "MRwwGgYDVQQDExNRWiBUcmF5IERlbW8gUm9vdCBDQTAeFw0yNjA3MDcwNzE4MDBa\n" +
                "Fw0zNjA3MDcwNzE4MDBaMB4xHDAaBgNVBAMTE1FaIFRyYXkgRGVtbyBSb290IENB\n" +
                "MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAzM9aZc7n9WwXyYmRk0gX\n" +
                "Yq8Cgh7mE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0\n" +
                "S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d\n" +
                "6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H46\n" +
                "7Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m\n" +
                "8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r4\n" +
                "1H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3\n" +
                "yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0f\n" +
                "E4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK7\n" +
                "7+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8\n" +
                "wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wF\n" +
                "AdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv\n" +
                "7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0\n" +
                "S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d\n" +
                "6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H46\n" +
                "7Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m\n" +
                "8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r4\n" +
                "1H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3\n" +
                "yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0f\n" +
                "E4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK7\n" +
                "7+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8\n" +
                "wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wF\n" +
                "AdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv\n" +
                "7Xn8wX0fE4r41H467Xf0S3wFAdK77+v3yX1m8e3d6fGv7Xn8wX0fE4r41H467Xf0\n" +
                "S3wFAfM=\n" +
                "-----END CERTIFICATE-----"
            );
        });

        qz.security.setSignaturePromise(function(toSign) {
            return function(resolve, reject) {
                try {
                    var hash = sha256(toSign);
                    resolve(hash);
                } catch (err) {
                    console.error("Gagal enkripsi lokal: ", err);
                    reject(err);
                }
            };
        });

        qz.websocket.connect()
            .then(() => { console.log("QZ Connected Successfully"); })
            .catch(err => { console.log("Gagal konek QZ:", err); });

        // 3. Fungsi Utama Tombol Cetak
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

                const printer = await qz.printers.find("POS58");
                const config = qz.configs.create(printer);
                
                const escCenter = '\x1B\x61\x01'; 
                const escLeft   = '\x1B\x61\x00'; 
                const escBoldOn = '\x1B\x45\x01'; 
                const escBoldOff= '\x1B\x45\x00'; 
                const escSize2  = '\x1D\x21\x11'; 
                const escSize1  = '\x1D\x21\x00'; 

                const data = [
                    escCenter, 
                    "================================\n",
                    escBoldOn, "BKPSDM\n",
                    "Kabupaten Tegal\n", escBoldOff,
                    "JL. Dr. Soetomo No. 1 Slawi\n", 
                    "Komplek Perkantoran Pemda\n",   
                    "Kab. Tegal\n",                  
                    "================================\n\n",
                    "Nomor Antrian:\n",
                    escSize2, escBoldOn, "{{ $nomorAntrian ?? 'A-000' }}\n\n", escSize1, escBoldOff,
                    escLeft, 
                    "--------------------------------\n",
                    "Bidang   : {{ $bidang ?? '-' }}\n",
                    "Keperluan: {{ $keperluan ?? '-' }}\n",
                    "Tanggal  : " + document.getElementById("strukTanggal").innerText + "\n",
                    "Jam      : " + document.getElementById("jamStruk").innerText + "\n",
                    "--------------------------------\n",
                    escCenter, 
                    "Silahkan menuju\n",
                    "bidang tujuan Anda\n",
                    "================================\n\n\n\n\n\n" 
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

        // 4. Kiosk Mode & Proteksi Klik Jahil & Sembunyikan Kursor Mouse Otomatis
        let cursorTimer;
        document.onmousemove = function(){
            document.body.style.cursor = "default";
            clearTimeout(cursorTimer);
            cursorTimer = setTimeout(() => {
                document.body.style.cursor = "none";
            }, 3000);
        };

        document.addEventListener("contextmenu", function(e){ e.preventDefault(); });
        document.addEventListener("dragstart", function(e){ e.preventDefault(); });

        window.onbeforeunload = function(){
            document.body.style.opacity = ".3";
        };

        // 5. Idle Auto Redirect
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