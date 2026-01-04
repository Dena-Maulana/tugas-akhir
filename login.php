<?php
session_start();
include 'config/database.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin')
        header("Location: admin/dashboard.php");
    else
        header("Location: buyer/dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin')
                header("Location: admin/dashboard.php");
            else
                header("Location: buyer/dashboard.php");
            exit;
        } else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Email tidak terdaftar!';
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Band Clothes</title>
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
                    <h2 class="fw-bold text-gradient"><i class="fas fa-user-circle me-2"></i>Login</h2>
                    <p class="text-secondary">Selamat datang kembali!</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger rounded-3 fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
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
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Masuk Sekarang</button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-2 text-secondary">Belum punya akun? <a href="register.php"
                            class="text-decoration-none fw-bold text-warning">Daftar
                            disini</a></p>
                    <a href="index.php" class="text-secondary small text-decoration-none hover-text-warning"><i
                            class="fas fa-arrow-left me-1"></i> Kembali ke Home</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>