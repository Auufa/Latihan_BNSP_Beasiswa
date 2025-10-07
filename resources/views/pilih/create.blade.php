<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jenis Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f4ff, #ffffff);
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
            max-width: 450px;
            width: 100%;
        }
        h2 {
            color: #1a237e;
            text-align: center;
            margin-bottom: 25px;
        }
        .btn {
            width: 48%;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Tambah Jenis Beasiswa</h2>

        <form action="{{ route('pilihbeasiswa.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_beasiswa" class="form-label">Nama Beasiswa</label>
                <input type="text" name="nama_beasiswa" id="nama_beasiswa" class="form-control" placeholder="Masukkan nama beasiswa" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

</body>
</html>
