<?php
session_start();
include 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'buyer'; // Default register as buyer

    // Check email
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error = 'Email sudah terdaftar!';
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if ($stmt->execute()) {
            $success = 'Registrasi berhasil! Silakan login.';
        } else {
            $error = 'Gagal mendaftar: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Band Clothes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="hero-modern d-flex justify-content-center align-items-center vh-100"
        style="margin-top: 0; padding-top: 0; min-height: 100vh;">
        <div class="overlay-gradient"></div>
        <div class="position-relative z-2 w-100" style="max-width: 450px;">
            <div class="feature-card p-5 shadow-lg">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-gradient"><i class="fas fa-user-plus me-2"></i>Daftar Akun</h2>
                    <p class="text-secondary">Buat akun untuk mulai belanja</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger rounded-3 fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success rounded-3 fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-light">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-darker border-secondary"><i
                                    class="fas fa-user text-secondary"></i></span>
                            <input type="text" name="name"
                                class="form-control bg-darker border-secondary text-light border-start-0 ps-0"
                                placeholder="John Doe" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-light">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-darker border-secondary"><i
                                    class="fas fa-envelope text-secondary"></i></span>
                            <input type="email" name="email"
                                class="form-control bg-darker border-secondary text-light border-start-0 ps-0"
                                placeholder="name@example.com" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium text-light">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-darker border-secondary"><i
                                    class="fas fa-lock text-secondary"></i></span>
                            <input type="password" name="password"
                                class="form-control bg-darker border-secondary text-light border-start-0 ps-0"
                                placeholder="********" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold shadow-sm text-dark">Daftar
                        Sekarang</button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-2 text-secondary">Sudah punya akun? <a href="login.php"
                            class="text-decoration-none fw-bold text-warning">Login
                            disini</a></p>
                    <a href="index.php" class="text-secondary small text-decoration-none hover-text-warning"><i
                            class="fas fa-arrow-left me-1"></i> Kembali ke Home</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>