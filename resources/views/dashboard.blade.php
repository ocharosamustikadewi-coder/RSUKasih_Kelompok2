<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RSU Kasih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            background-color: #0097a7;
        }
        .navbar-brand, .nav-link, .navbar-toggler-icon {
            color: white !important;
        }

        .doctor-search {
            background-color: #0097a7;
            padding: 10px 0;
            text-align: right;
        }

        .doctor-search .btn {
            background-color: #00bcd4;
            color: white;
            font-weight: bold;
            margin-right: 20px;
        }

        .hero {
            position: relative;
            text-align: center;
            color: white;
        }
        .hero img {
            width: 100%;
            height: 650px;
            object-fit: cover;
        }
        .hero-text {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.4);
            padding: 35px 45px;
            border-radius: 8px;
        }
        .hero-text h4 {
            font-size: 35px;
            font-weight: bold;
        }
        .hero-text h2 {
            font-size: 42px;
            font-weight: 700;
        }

        .services {
            padding: 50px 0;
            text-align: center;
        }
        .services h3 {
            margin-bottom: 40px;
            font-weight: bold;
            color: #0097a7;
        }
        .services .icon-box {
            text-align: center;
            padding: 20px;
        }
        .services .icon-box img {
            width: 60px;
            margin-bottom: 15px;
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
        .emergency-contact {
            background-color: #006d75;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 10px;
            display: inline-block;
            color: white;
            font-weight: bold;
        }
        .emergency-contact i {
            margin-right: 8px;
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
                    <li class="nav-item"><a class="nav-link active fw-bold" href="/dashboard">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="/konsultasi">Konsultasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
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

    <!-- Cari Dokter Button -->
    <div class="doctor-search">
        <div class="container">
            <a href="/dokter" class="btn">
                🔍 Cari Dokter
            </a>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <img src="https://mediaperawat.id/wp-content/uploads/2021/08/medium-shot-smiley-man-nurse-1536x1022.jpg" alt="Dokter & Pasien">
        <div class="hero-text">
            <h4>Dengan Senang Hati</h4>
            <h2>Memberikan Upaya Terbaik</h2>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services container">
        <h3>Layanan Kami</h3>
        <div class="row">
            <div class="col-md-2 icon-box">
                <img src="https://img.icons8.com/color/96/mother.png"/>
                <p>Ibu & Anak</p>
            </div>
            <div class="col-md-2 icon-box">
                <img src="https://img.icons8.com/color/96/heart-health.png"/>
                <p>Penyakit Dalam</p>
            </div>
            <div class="col-md-2 icon-box">
                <img src="https://img.icons8.com/color/96/brain.png"/>
                <p>Kesehatan Jiwa</p>
            </div>
            <div class="col-md-2 icon-box">
                <img src="https://img.icons8.com/color/96/tooth.png"/>
                <p>Gigi</p>
            </div>
            <div class="col-md-2 icon-box">
                <img src="https://tse4.mm.bing.net/th/id/OIP.FHIw0QAKL88ZtwWM7es21AHaHa?pid=Api&h=220&P=0"/>
                <p>Mata</p>
            </div>
            <div class="col-md-2 icon-box">
                <img src="https://png.pngtree.com/png-clipart/20220725/ourlarge/pngtree-ear-cartoon-illustration-for-kids-book-or-flash-cards-png-image_6057427.png"/>
                <p>THT</p>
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
                    <div class="emergency-contact mt-2">
                        <i>🚨</i> Kontak Darurat: 1234-567
                    </div>
                </div>
            </div>
            <p class="mt-3">&copy; 2025 RSU Kasih | Semua Hak Dilindungi</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
