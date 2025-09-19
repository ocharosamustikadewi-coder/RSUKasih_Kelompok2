<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - RSU Kasih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
        }
        .navbar {
            background-color: #0097a7;
        }
        .navbar-brand, .nav-link, .navbar-toggler-icon {
            color: white !important;
        }
        .content {
            padding: 50px 20px;
        }
        .card-custom {
            background-color: #0097a7;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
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
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="/about">Tentang</a></li>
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

    <!-- Content -->
    <section class="content container">
        <h2 class="text-center fw-bold mb-4" style="color:#0097a7;">Tentang RSU Kasih</h2>
        
        <!-- Kotak Turquoise untuk Deskripsi -->
        <div class="card-custom">
            <p class="mb-0 text-center">
                Rumah Sakit Umum (RSU) Kasih adalah sebuah rumah sakit swasta yang 
                dikelola oleh PT RSU Kasih, berdasarkan akta notaris Hj. Lestari Dwi Rahayu, 
                SH Nomor 16, yang didirikan oleh Menteri Kehakiman melalui Surat Keputusan 
                No. C.22571 HT.01.01 TH 2003, tanggal 6 November 2002. 
                RSU Kasih berlokasi di Jalan Melati Raya No.18, Kelurahan Harapan Baru, 
                Kecamatan Cempaka Putih, Kota Mandalajaya, atau tepatnya sekitar 200 meter 
                dari Taman Kota Mandala.
            </p>
        </div>

        <!-- Kotak Turquoise untuk Visi & Misi -->
        <div class="card-custom">
            <h4 class="fw-bold">Visi dan Misi</h4>
            <p><b>Visi:</b> Menjadi rumah sakit pilihan yang terbaik dan terpercaya bagi masyarakat Kota Depok pada tahun 2025.</p>
            <p><b>Misi:</b> Menyelenggarakan pelayanan secara paripurna dengan menerapkan nilai-nilai kemanusiaan pada semua aspek pelayanan. 
            Meningkatkan profesionalisme sumber daya manusia dengan akhlak yang mulia.</p>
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
