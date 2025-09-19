<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RSU Kasih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .left-panel {
            background: #e6f8f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border-top-left-radius: 15px;
            border-bottom-left-radius: 15px;
        }
        .left-panel img {
            width: 80%;
        }
        .form-control:focus {
            border-color: #0dcaf0;
            box-shadow: none;
        }
        .btn-custom {
            background-color: #0dcaf0;
            color: white;
        }
        .btn-custom:hover {
            background-color: #0bb8dc;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="row g-0">
                        <!-- Panel Kiri -->
                        <div class="col-md-6 left-panel">
                            <img src="login.jpg" alt="Login Illustration">
                        </div>

                        <!-- Panel Kanan -->
                        <div class="col-md-6 p-5">
                            <h3 class="mb-4 text-center fw-bold text-info">RSU KASIH</h3>
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if($errors->any())
                                <div class="alert alert-danger">{{ $errors->first() }}</div>
                            @endif
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="Masukkan Email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kata Sandi</label>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan Kata Sandi" required>
                                </div>
                                <button type="submit" class="btn btn-custom w-100">Masuk</button>
                            </form>
                            <p class="mt-3 text-center">
                                Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
