<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - RSU Kasih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            background-color: #0097a7;
        }

        .navbar-brand, .nav-link, .navbar-toggler-icon {
            color: white !important;
        }

        .container-kontak {
            background-color: #fff;
            padding: 40px 20px;
        }

        .contact-box {
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: auto;
            max-width: 900px;
        }

        .contact-box .map img {
            width: 100%;
            height: auto;
            border-radius: 6px;
        }

        footer {
            background: #0097a7;
            color: white;
            padding: 30px 0;
        }

        footer a {
            color: #ffeb3b;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🏥 RSU KASIH</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon">☰</span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link {{ Request::is('dashboard') ? 'active fw-bold' : '' }}" href="/dashboard">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('about') ? 'active fw-bold' : '' }}" href="/about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('konsultasi') ? 'active fw-bold' : '' }}" href="/konsultasi">Konsultasi</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('kontak') ? 'active fw-bold' : '' }}" href="/kontak">Kontak</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm ms-3">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Kontak -->
    <section class="container-kontak">
        <div class="contact-box row">
            <div class="col-md-6">
                <div class="map">
                    <img src="https://pic.clubic.com/v1/images/2057052/raw?fit=max&width=1200&hash=cec83ddbea87077ac7bcaabd89471f29178fa68b" alt="Peta Lokasi">
                </div>
            </div>
            <div class="col-md-6">
                <h4 class="mb-3 fw-bold text-primary">RSU KASIH</h4>
                <p>Jl. Raden Saleh No. 42, Sukmajaya,<br>Kota Depok, Jawa Barat 16412, Indonesia</p>
                <p><strong>Telp:</strong> +62 21 77862667</p>
                <p><strong>Fax:</strong> +62 21 778 26260</p>
                <p><strong>Email:</strong> admin@rsukasih.co.id</p>
            </div>
        </div>
    </section>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
