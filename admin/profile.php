<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $hashed_password, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['name'] = $name; // Update session name
        $message = "Profil berhasil diperbarui!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>
    <!-- Navbar (Optional for Admin, but helpful) -->
    <nav class="navbar navbar-expand-lg glass-nav mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-gradient" href="dashboard.php"><i
                    class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard</a>
            <span class="navbar-text text-white fw-medium">Admin Profile</span>
        </div>
    </nav>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="feature-card shadow-lg p-5 w-100" style="max-width: 550px;">
            <div class="text-center mb-5">
                <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                    <i class="fas fa-user-shield fa-3x text-warning"></i>
                </div>
                <h3 class="fw-bold text-white">Update Profil Admin</h3>
                <p class="text-secondary">Kelola kredensial akun admin</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success rounded-3 border-0 bg-success-subtle text-success fw-medium"><i
                        class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Nama Admin</label>
                    <div class="input-group">
                        <span class="input-group-text bg-darker border-secondary text-secondary"><i
                                class="fas fa-user"></i></span>
                        <input type="text" name="name"
                            class="form-control bg-darker border-secondary text-light border-start-0 ps-0"
                            value="<?php echo $user['name']; ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-darker border-secondary text-secondary"><i
                                class="fas fa-envelope"></i></span>
                        <input type="email" name="email"
                            class="form-control bg-darker border-secondary text-light border-start-0 ps-0"
                            value="<?php echo $user['email']; ?>" required>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label fw-bold text-secondary">Password Baru <small
                            class="text-secondary fw-normal opacity-75">(Opsional)</small></label>
                    <div class="input-group">
                        <span class="input-group-text bg-darker border-secondary text-secondary"><i
                                class="fas fa-lock"></i></span>
                        <input type="password" name="password"
                            class="form-control bg-darker border-secondary text-light border-start-0 ps-0"
                            placeholder="Kosongkan jika tidak ingin mengganti">
                    </div>
                </div>

                <div class="d-grid gap-3">
                    <button type="submit" class="btn btn-warning py-3 fw-bold shadow-lg rounded-pill text-dark">Simpan
                        Perubahan</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary py-2 rounded-pill">Batal</a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>