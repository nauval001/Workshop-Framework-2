<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Dashboard Admin (Real-Time)</h2>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">Daftar Antrian Menunggu</div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nomor</th>
                                    <th>Nama Tamu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="list-menunggu">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-danger">
                    <div class="card-header bg-danger text-white">Antrian Terlewat</div>
                    <div class="card-body">
                        <ul class="list-group" id="list-terlewat">
                            </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Membuka koneksi SSE ke server
        const source = new EventSource('/sse/antrian');

        // Menerima event dengan nama spesifik 'queue-update'
        source.addEventListener('queue-update', function(event) {
            const data = JSON.parse(event.data);
            
            // 1. Render Tabel Menunggu
            let htmlMenunggu = '';
            data.menunggu.forEach(item => {
                htmlMenunggu += `
                    <tr>
                        <td><h3 class="m-0"><span class="badge bg-secondary">${item.nomor_antrian}</span></h3></td>
                        <td class="fs-5 align-middle">${item.nama_tamu}</td>
                        <td class="align-middle">
                            <button onclick="panggil(${item.id})" class="btn btn-success btn-sm">Panggil</button>
                            <button onclick="terlewat(${item.id})" class="btn btn-warning btn-sm">Terlewat</button>
                        </td>
                    </tr>
                `;
            });
            document.getElementById('list-menunggu').innerHTML = htmlMenunggu;

            // 2. Render List Terlewat
            let htmlTerlewat = '';
            data.terlewat.forEach(item => {
                htmlTerlewat += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        ${item.nama_tamu} (No. ${item.nomor_antrian})
                        <button onclick="panggil(${item.id})" class="btn btn-outline-success btn-sm">Panggil Ulang</button>
                    </li>
                `;
            });
            document.getElementById('list-terlewat').innerHTML = htmlTerlewat;
        });

        // Handler error & disconnect SSE
        source.onerror = function(error) {
            console.error('SSE error / terputus, mencoba reconnect otomatis...', error);
        };

        // Fungsi Action (HTTP POST biasa berdampingan dengan SSE)
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function panggil(id) {
            fetch(`/admin/panggil/${id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
        }

        function terlewat(id) {
            fetch(`/admin/terlewat/${id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
        }
    </script>
</body>
</html>