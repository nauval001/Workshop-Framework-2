<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Papan Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0a192f; color: white; }
        .nomor-besar { font-size: 10rem; font-weight: bold; line-height: 1; }
        .nama-besar { font-size: 3rem; }
    </style>
</head>
<body class="d-flex align-items-center vh-100">

    <div class="container text-center" id="start-screen">
        <button class="btn btn-primary btn-lg" onclick="mulaiSistem()">▶ Mulai Layar Papan Antrian</button>
        <p class="mt-3 text-muted">Web Speech API membutuhkan klik pertama dari user agar audio bisa diputar otomatis.</p>
    </div>

    <div class="container text-center" id="main-screen" style="display: none;">
        <h1 class="text-uppercase text-secondary mb-4">Sedang Dipanggil</h1>
        <div class="card bg-dark border-secondary shadow-lg">
            <div class="card-body p-5">
                <div class="nomor-besar text-warning" id="display-nomor">--</div>
                <hr class="border-secondary my-4">
                <div class="nama-besar text-light" id="display-nama">Menunggu...</div>
            </div>
        </div>
    </div>

    <audio src="{{ asset('audio/bell.mp3') }}" id="audio-notif"></audio>

    <script>
        let lastPanggilanId = null;

        function mulaiSistem() {
            document.getElementById('start-screen').style.display = 'none';
            document.getElementById('main-screen').style.display = 'block';
            const source = new EventSource('/sse/antrian');

            source.addEventListener('queue-update', function(event) {
                const data = JSON.parse(event.data);
                const dipanggil = data.sedang_dipanggil;

                if (dipanggil) {
                    document.getElementById('display-nomor').innerText = dipanggil.nomor_antrian;
                    document.getElementById('display-nama').innerText = dipanggil.nama_tamu;
                    if (dipanggil.id !== lastPanggilanId) {
                        lastPanggilanId = dipanggil.id;
                        putarSuaraPanggilan(dipanggil.nomor_antrian, dipanggil.nama_tamu);
                    }
                }
            });
        }

        function putarSuaraPanggilan(nomor, nama) {
            if (!('speechSynthesis' in window)) {
                console.warn('Browser tidak mendukung Web Speech API');
                return;
            }

            window.speechSynthesis.cancel();
            const audio = document.getElementById('audio-notif');
            const pesan = new SpeechSynthesisUtterance(
                `Nomor antrian. ${nomor}. Atas nama. ${nama}. Silahkan menuju ke loket.`
            );
            pesan.lang  = 'id-ID';
            pesan.rate  = 0.85;
            pesan.pitch = 1.0; 
            pesan.volume = 1.0;
            audio.currentTime = 0; 
            audio.play().catch(e => console.error("Audio diblokir browser:", e));
            audio.onended = function() {
                window.speechSynthesis.speak(pesan);
            };
        }
    </script>
</body>
</html>