<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Sistem Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            background-color: #fff;
            text-align: center;
            max-width: 500px;
        }
        h1 {
            font-weight: 600;
            color: #1565c0;
        }
        p {
            color: #555;
        }
        .btn {
            width: 220px;
            margin: 8px;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Selamat Datang!</h1>
        <p class="mt-3">
            Sistem Informasi Pendaftaran Beasiswa<br>
            <strong>SMK Informatika Pesat Dramaga</strong>
        </p>

        <div class="mt-4">
            <a href="{{ route('pilihbeasiswa.create') }}" class="btn btn-primary">Tambah Jenis Beasiswa</a><br>
            <a href="{{ route('pilihbeasiswa.index') }}" class="btn btn-success">Lihat Daftar Beasiswa</a><br>
            <a href="{{ route('beasiswa.create') }}" class="btn btn-warning text-white">Daftar Beasiswa</a><br>
            <a href="{{ route('beasiswa.index') }}" class="btn btn-info text-white">Lihat Pendaftar Beasiswa</a>
        </div>
    </div>

</body>
</html>
