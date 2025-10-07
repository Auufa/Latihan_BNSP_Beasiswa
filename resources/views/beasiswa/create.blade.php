<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 600px;
            padding: 30px;
        }
        h3 {
            color: #1565c0;
            font-weight: 600;
        }
        label {
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="card">
        <h3 class="text-center mb-4">Form Pendaftaran Beasiswa</h3>

        <form action="{{ route('beasiswa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="Nama" id="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="Email" id="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nomor_hp" class="form-label">Nomor HP</label>
                <input type="number" name="Nomor_Hp" id="nomor_hp" class="form-control" required>
            </div>

            <!-- Dropdown Semester -->
            <div class="mb-3">
                <label for="semester" class="form-label">Semester Saat Ini</label>
                <select name="Semester_Ini" id="semester" class="form-select" required>
                    <option value="">-- Pilih Semester --</option>
                    @for ($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}">Semester {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="mb-3">
                <label for="ipk" class="form-label">IPK Terakhir</label>
                <input type="text" name="Ipk_Terakhir" id="ipk" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="beasiswa" class="form-label">Pilihan Beasiswa</label>
                <select name="Pilihan_Beasiswa" id="beasiswa" class="form-select" required>
                    <option value="">-- Pilih Beasiswa --</option>
                    @foreach ($beasiswas as $b)
                        <option value="{{ $b->nama_beasiswa }}">{{ $b->nama_beasiswa }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="berkas" class="form-label">Upload Berkas (PDF/JPG/PNG)</label>
                <input type="file" name="Berkas" id="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
                <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script>
        // Buat IPK acak antara 2.50 sampai 4.00 dengan dua angka desimal
        function getRandomIpk(min = 2.50, max = 4.00) {
            const random = Math.random() * (max - min) + min;
            return random.toFixed(2);
        }

        // Isi otomatis input IPK saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('ipk').value = getRandomIpk();
        });
    </script>

</body>
</html>
