<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-5">
        <div class="container">
            <a class="navbar-brand" href="#">Inventory System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link btn btn-light px-4" href="{{ route('login') }}">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di Inventory System</h1>
        <p class="lead mb-4">Aplikasi manajemen stok barang modern untuk bisnis Anda.<br>Kelola produk, pergerakan stok, dan laporan dengan mudah dan aman.</p>
        <div class="row justify-content-center mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Demo Admin</h6>
                        <p class="mb-1">Email: <strong>admin@demo.com</strong></p>
                        <p>Password: <strong>password</strong></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Demo Gudang/Kasir</h6>
                        <p class="mb-1">Email: <strong>gudang@demo.com</strong></p>
                        <p>Password: <strong>password</strong></p>
                    </div>
                </div>
            </div>
        </div>
        <img src="https://images.unsplash.com/photo-1515165562835-cf7747c7b1b1?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded shadow mb-4" style="max-width: 500px;">
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">Mulai Sekarang</a>
    </div>
    <footer class="mt-5 py-4 bg-white border-top text-center">
        <small>&copy; {{ date('Y') }} Inventory System. All rights reserved.</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
