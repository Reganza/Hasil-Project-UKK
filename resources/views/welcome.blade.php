@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home | Aplikasi Pengaduan Sarana Sekolah</title>

    <!-- {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head> -->
<body class="bg-light">

<!-- Navbar -->
<!-- <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Pengaduan Sarana Sekolah</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav> -->

<!-- Hero Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">
                    Aplikasi Pengaduan Sarana Sekolah
                </h2>
                <p class="text-muted mb-4">
                    Platform untuk menyampaikan pengaduan terkait fasilitas sekolah
                    secara cepat, transparan, dan terpantau.
                </p>
                <a href="{{ route('dashboard.index') }}" class="btn btn-danger btn-lg">
                    <i class="bi bi-send"></i> Buat Pengaduan
                </a>
            </div>
            <div class="col-md-6 text-center">
                <img src="https://ppdb.smk17muncar.sch.id/assets/images/favicon.png"
                     class="img-fluid"
                     width="350"
                     alt="Pengaduan">
            </div>
        </div>
    </div>
</section>

<!-- Fitur -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Fitur Utama</h3>
            <p class="text-muted">Kemudahan dalam pengelolaan pengaduan sarana</p>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-pencil-square fs-1 text-primary"></i>
                        <h5 class="mt-3">Buat Pengaduan</h5>
                        <p class="text-muted">
                            Siswa dapat melaporkan kerusakan fasilitas sekolah.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history fs-1 text-warning"></i>
                        <h5 class="mt-3">Pantau Status</h5>
                        <p class="text-muted">
                            Lihat status pengaduan secara real-time.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle fs-1 text-success"></i>
                        <h5 class="mt-3">Tindak Lanjut</h5>
                        <p class="text-muted">
                            Pengaduan diproses hingga selesai dengan transparan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-danger text-white text-center py-3">
    <small>
        © {{ date('Y') }} Aplikasi Pengaduan Sarana Sekolah
    </small>
</footer>

{{-- Bootstrap JS --}}
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>
@endsection