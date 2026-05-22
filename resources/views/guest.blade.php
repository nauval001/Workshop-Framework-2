<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Ambil Nomor Antrian</h4>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success text-center">
                                <h3>BERHASIL!</h3>
                                <p class="mb-0 fs-5">{{ session('success') }}</p>
                            </div>
                        @endif

                        <form action="{{ route('guest.daftar') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_tamu" class="form-control form-control-lg" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">Daftar Antrian</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>