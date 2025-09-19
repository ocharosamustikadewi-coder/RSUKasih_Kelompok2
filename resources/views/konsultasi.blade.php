<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Konsultasi - RSU Kasih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f9f9f9; }
        .navbar {
            background-color: #0097a7;
        }
        .navbar-brand, .nav-link, .navbar-toggler-icon {
            color: white !important;
        }
        .form-box {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        .form-header {
            background: #0097a7;
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🏥 RSU KASIH</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon">☰</span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="/konsultasi">Konsultasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
                   
                    </li>
                </ul>
            </div>
        </div>
    </nav>

<div class="form-box">
    <div class="form-header">PENDAFTARAN KONSULTASI</div>
    <form action="{{ route('konsultasi.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
            <input type="date" class="form-control" name="tanggal_kunjungan" required>
        </div>

        <div class="mb-3">
            <label for="poli" class="form-label">Poli</label>
            <select class="form-control" name="poli" required>
                <option value="">-- Pilih Poli --</option>
                <option value="Poli Ibu dan Anak">Poli Ibu dan Anak</option>
                <option value="Poli Penyakit Dalam">Poli Penyakit Dalam</option>
                <option value="Poli Gigi">Poli Gigi</option>
                <option value="Poli Kesehatan Jiwa">Poli Kesehatan Jiwa</option>
                <option value="Poli Mata">Poli Mata</option>
                <option value="Poli THT">Poli THT</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="nama_dokter" class="form-label">Nama Dokter</label>
            <select class="form-control" name="poli" required>
            <option value="">-- Nama Dokter --</option>
                <option value="Dokter Ibu dan Anak">Ahmad Yusuf</option>
                <option value="Dokter Mata">Siti Aminah</option>
                <option value="Dokter Jantung">Budi Santoso</option>
                <option value="Dokter Psikolog">Anita Yunita</option>
                <option value="Dokter Gigi">Puspa Rianti</option>
                <option value="Dokter THT">Agus Haris</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="waktu_temu" class="form-label">Waktu Temu</label>
            <input type="text" class="form-control" name="waktu_temu" placeholder="Contoh: 10:00 WIB" required>
        </div>

        <div class="mb-3">
            <label for="jenis_pembayaran" class="form-label">Jenis Pembayaran</label>
            <select class="form-control" name="pembayaran" required>
                <option value="">-- Pilih Jenis Pembayaran --</option>
                <option value="Umum">Umum</option>
                <option value="BPJS">BPJS</option>
                <option value="Asuransi">Asuransi</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Daftar</button>
    </form>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif
</div>

</body>
</html>
