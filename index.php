<?php
session_start();
include 'config/database.php';

// Check if user is already logged in, redirect based on role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } else {
        header("Location: buyer/dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Band Clothes - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top glass-nav">
        <div class="container">
            <a class="navbar-brand fw-bold text-gradient" href="#"><i class="fas fa-bolt me-2 text-warning"></i>Band
                Clothes</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item">
                        <a href="login.php"
                            class="btn btn-link text-decoration-none text-light opacity-75 hover-opacity-100 fw-medium">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-warning px-4 fw-bold text-dark rounded-pill">Getting
                            Started</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-modern d-flex align-items-center position-relative overflow-hidden">
        <div class="overlay-gradient"></div>
        <div class="container hero-content text-center position-relative z-2">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-4 animate-up">NEW ARRIVAL
                2026</span>
            <h1 class="display-3 fw-black mb-4 animate-up delay-100">Ekspresikan <span
                    class="text-gradient">Musikmu</span></h1>
            <p class="lead mb-5 text-secondary fs-4 fw-light animate-up delay-200"
                style="max-width: 700px; margin: 0 auto;">
                Temukan merchandise band favoritmu dengan kualitas terbaik.
                Desain eksklusif, bahan premium, dan gaya yang tak lekang oleh waktu.
            </p>
            <div class="d-flex gap-3 justify-content-center animate-up delay-300">
                <a href="register.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg fw-bold">
                    <i class="fas fa-shopping-bag me-2"></i>Mulai Belanja
                </a>
                <a href="#features" class="btn btn-outline-secondary btn-lg px-5 py-3 rounded-pill fw-semibold">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-warning text-uppercase fw-bold ls-2">Kenapa Memilih Kami?</h6>
                <h2 class="fw-bold display-6">Kualitas Terbaik Untuk Fans Sejati</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card p-4 text-center h-100">
                        <div class="icon-wrapper mb-4 text-warning">
                            <i class="fas fa-tshirt fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Bahan Premium</h4>
                        <p class="text-secondary">Kami menggunakan bahan cotton combed 30s yang nyaman, adem, dan
                            menyerap
                            keringat.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 text-center h-100">
                        <div class="icon-wrapper mb-4 text-warning">
                            <i class="fas fa-paint-brush fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Desain Eksklusif</h4>
                        <p class="text-secondary">Desain original dan detail yang tinggi untuk setiap merchandise band
                            favoritmu.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 text-center h-100">
                        <div class="icon-wrapper mb-4 text-warning">
                            <i class="fas fa-truck fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Pengiriman Cepat</h4>
                        <p class="text-secondary">Layanan pengiriman ke seluruh Indonesia dengan packing aman dan rapi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5 bg-darker">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="position-relative">
                        <div class="absolute-blob"></div>
                        <img src="https://images.unsplash.com/photo-1501612780327-45045538702b?q=80&w=1000&auto=format&fit=crop"
                            alt="About Us" class="img-fluid rounded-4 shadow-lg position-relative z-2">
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h6 class="text-warning text-uppercase fw-bold ls-2">Tentang Kami</h6>
                    <h2 class="fw-bold mb-4">Lebih Dari Sekedar Toko Baju</h2>
                    <p class="text-secondary mb-4">Band Clothes lahir dari kecintaan kami terhadap musik. Kami percaya
                        bahwa
                        merchandise adalah cara terbaik untuk menunjukkan dedikasi dan dukungan terhadap musisi. Kami
                        berkomitmen untuk menyediakan produk berkualitas tinggi bagi komunitas musik di Indonesia.</p>
                    <a href="register.php" class="btn btn-outline-warning btn-lg rounded-pill px-4 fw-bold">
                        Gabung Komunitas <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black py-5 border-top border-dark">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h4 class="fw-bold mb-3 text-white"><i class="fas fa-bolt me-2 text-warning"></i>Band Clothes</h4>
                    <p class="text-secondary">Toko merchandise musik terlengkap dan terpercaya di Indonesia.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3 text-white">Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php"
                                class="text-secondary text-decoration-none hover-text-warning">Home</a></li>
                        <li class="mb-2"><a href="login.php"
                                class="text-secondary text-decoration-none hover-text-warning">Login</a></li>
                        <li class="mb-2"><a href="regMetallica T-Shirtister.php"
                                class="text-secondary text-decoration-none hover-text-warning">Register</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3 text-white">Hubungi Kami</h5>
                    <p class="text-secondary mb-2"><i class="fas fa-envelope me-2 text-warning"></i>
                        support@bandclothes.id</p>
                    <p class="text-secondary"><i class="fas fa-phone me-2 text-warning"></i> +62 812 3456 7890</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary border-opacity-25 mt-5 pt-4 text-center text-secondary">
                <p class="mb-0">&copy; 2026 Band Clothes. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>