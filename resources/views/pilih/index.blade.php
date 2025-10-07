<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px;
        }
        .card {
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 12px;
            background-color: #fff;
            padding: 25px;
        }
        h2 {
            color: #1a237e;
            text-align: center;
            margin-bottom: 25px;
        }
        table th {
            background-color: #1a237e;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Daftar Jenis Beasiswa</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-3 text-end">
            <a href="{{ route('pilihbeasiswa.create') }}" class="btn btn-primary">+ Tambah Beasiswa</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <th style="width: 10%;">No</th>
                    <th>Nama Beasiswa</th>
                    <th style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_beasiswa }}</td>
                        <td class="text-center">
                            <form action="{{ route('pilihbeasiswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data beasiswa</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Home</a>
        </div>
    </div>
</div>

</body>
</html>
