<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiosk Antrian E-Tamu</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-lg text-center max-w-sm w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang</h1>
        <p class="text-gray-500 mb-6">Silakan klik tombol di bawah untuk mengambil nomor antrian Anda.</p>

        <button id="btnAmbilAntrian" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-6 rounded-xl w-full transition duration-200 shadow-md cursor-pointer text-lg">
            Ambil Antrian Baru
        </button>
    </div>

    <script>
        // Ambil elemen tombol dari HTML
        const tombol = document.getElementById('btnAmbilAntrian');

        // Jalankan fungsi ini saat tombol diklik
        tombol.addEventListener('click', async () => {
            try {
                // FE menembak API POST milik BE: http://localhost:8000/api/ambil-antrian
                const response = await axios.post('/api/ambil-antrian');
                
                // Munculkan pesan sukses dari data yang dikirim oleh BE
                alert("Antrian Berhasil Diambil! Silakan ambil struk Anda.");
            } catch (error) {
                console.error(error);
                alert("Gagal mengambil antrian. Pastikan server BE menyala.");
            }
        });
    </script>
</body>
</html>