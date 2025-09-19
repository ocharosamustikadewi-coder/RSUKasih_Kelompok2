{{-- resources/views/dokter.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokter - RSU Kasih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7f7f7;
        }
        .header {
            background-color: #0097a7;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .search-bar {
            margin-top: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        .doctor-card {
            text-align: center;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .doctor-card img {
            width: 60px;
            height: 60px;
            margin-bottom: 10px;
        }
        footer {
            background-color: #0097a7;
            color: white;
            padding: 20px 0;
        }
        footer a {
            color: #ffeb3b;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>RSU KASIH</h2>
    </div>

    <div class="container">
        <!-- Search -->
        <div class="search-bar">
            <form method="GET" action="{{ route('dokter.index') }}">
                <input type="text" name="q" class="form-control w-50 mx-auto"
                       placeholder="Nama Dokter atau Spesialis..."
                       value="{{ $keyword ?? '' }}">
            </form>
        </div>

        <!-- Dokter Grid -->
         <div class="row">
        @forelse($dokters as $dokter)
        <div class="col-md-4 col-sm-6 mb-4"> <!-- ubah col-md-3 jadi col-md-4 -->
            <div class="doctor-card">
                <img src="https://img.icons8.com/ios-filled/100/000000/doctor-male.png" alt="avatar dokter"/>
                <h6>{{ $dokter->nama }}</h6>
                <p class="text-muted">{{ $dokter->spesialis }}</p>
                <small class="text-secondary">{{ $dokter->rs }}</small>
            </div>
        </div>
    @empty
        <p class="text-center">Tidak ditemukan dokter yang sesuai.</p>
    @endforelse
</div>

    </div>

    <!-- Footer -->
       <footer>
        <div class="container text-center">
            <div class="row">
                <div class="col-md-6">
                    <h5>RSU KASIH</h5>
                    <p>Jl. Raden Saleh No. 42, Sukmajaya, Kota Depok, Jawa Barat 16412, Indonesia</p>
                </div>
                <div class="col-md-6">
                    <h5>Media Sosial</h5>
                    <p>📘 <a href="#">RSU Kasih</a> | 📷 @rsukasihdepok | 🌐 rsukasihdepok.com</p>
                </div>
            </div>
            <p class="mt-3">&copy; 2025 RSU Kasih | Semua Hak Dilindungi</p>
        </div>
    </footer>

</body>
</html>
