<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = '';
$name = '';
$description = '';
$price = '';
$stock = '';
$image = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    $name = $product['name'];
    $description = $product['description'];
    $price = $product['price'];
    $stock = $product['stock'];
    $image = $product['image'];
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Edit' : 'Tambah'; ?> Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Navbar (Optional for navigation context) -->
    <nav class="navbar navbar-expand-lg glass-nav mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-gradient" href="dashboard.php"><i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4 bg-darker feature-card">
                    <div class="card-header bg-transparent py-4 border-bottom border-secondary d-flex align-items-center">
                        <i class="fas <?php echo $id ? 'fa-edit' : 'fa-plus-circle'; ?> me-3 fa-lg text-warning"></i>
                        <h4 class="mb-0 fw-bold text-white"><?php echo $id ? 'Edit' : 'Tambah'; ?> Produk</h4>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form action="product_action.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">Nama Produk</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-darker border-secondary text-secondary"><i class="fas fa-tag"></i></span>
                                    <input type="text" name="name" class="form-control form-control-lg bg-darker border-secondary text-light"
                                        value="<?php echo $name; ?>" placeholder="Masukkan nama produk..." required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">Deskripsi</label>
                                <textarea name="description" class="form-control bg-darker border-secondary text-light" rows="4"
                                    placeholder="Deskripsi detail produk..."
                                    required><?php echo $description; ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-secondary">Harga (Rp)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-darker border-secondary text-secondary">Rp</span>
                                        <input type="number" name="price" class="form-control bg-darker border-secondary text-light"
                                            value="<?php echo $price; ?>" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-secondary">Stok</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-darker border-secondary text-secondary"><i class="fas fa-boxes"></i></span>
                                        <input type="number" name="stock" class="form-control bg-darker border-secondary text-light" value="<?php echo $stock; ?>"
                                            placeholder="0" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="form-label fw-bold text-secondary">Gambar Produk</label>
                                <div class="input-group">
                                    <input type="file" name="image" class="form-control bg-darker border-secondary text-light" accept="image/*">
                                </div>
                                <div class="form-text mt-2 text-secondary"><i class="fas fa-info-circle me-1"></i> Upload gambar produk
                                    (format: jpg, png, jpeg). Kosongkan jika tidak ingin mengubah gambar.</div>
                                <?php if ($image): ?>
                                    <div class="mt-3 p-2 bg-dark rounded border border-secondary d-inline-block">
                                        <small class="text-secondary d-block mb-2">Gambar saat ini:</small>
                                        <img src="../assets/<?php echo $image; ?>" alt="Current Image"
                                            style="height: 100px; border-radius: 8px;">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex justify-content-end gap-3 pt-3 border-top border-secondary">
                                <a href="dashboard.php" class="btn btn-outline-secondary btn-lg px-4 rounded-pill fw-medium">Batal</a>
                                <button type="submit" name="save" class="btn btn-primary btn-lg px-5 shadow-lg rounded-pill fw-bold">
                                    <i class="fas fa-save me-2"></i>Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>