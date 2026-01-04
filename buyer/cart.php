<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    // If item exists, update quantity
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ];
    }

    // Redirect to prevent resubmission
    header("Location: cart.php");
    exit;
}

// Handle Remove from Cart
if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $id = $_GET['id'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $id) {
            unset($_SESSION['cart'][$key]);
            break; // Remove only one instance (unique by ID in this logic)
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg glass-nav mb-5 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-gradient" href="dashboard.php"><i
                    class="fas fa-arrow-left me-2"></i>Kembali</a>
            <span class="navbar-text text-white fw-medium">Keranjang Belanja</span>
        </div>
    </nav>

    <div class="container mt-5">
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-basket fa-5x text-secondary mb-4 opacity-50"></i>
                <h3 class="text-white fw-bold">Keranjang belanja Anda kosong.</h3>
                <p class="text-secondary mb-4">Yuk isi dengan merchandise band favoritmu!</p>
                <a href="dashboard.php" class="btn btn-primary btn-lg px-5 rounded-pill shadow-lg fw-bold">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="feature-card shadow-lg mb-5 rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0 bg-transparent">
                            <thead class="bg-darker text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3 bg-transparent text-secondary">Nama Produk</th>
                                    <th class="bg-transparent text-secondary">Harga</th>
                                    <th class="bg-transparent text-secondary">Jumlah</th>
                                    <th class="bg-transparent text-secondary">Subtotal</th>
                                    <th class="text-end pe-4 bg-transparent text-secondary">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <?php
                                $total = 0;
                                foreach ($_SESSION['cart'] as $item):
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                    ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-white"><?php echo $item['name']; ?></td>
                                        <td class="text-secondary">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-darker border border-secondary text-white px-3 py-2 rounded-pill"><?php echo $item['quantity']; ?></span>
                                        </td>
                                        <td class="fw-bold text-warning">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>"
                                                class="btn btn-outline-danger btn-sm rounded-circle" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="bg-darker">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold py-4 text-secondary">Total Belanja</td>
                                    <td colspan="2" class="fw-bold fs-4 text-warning py-4 w-25">Rp
                                        <?php echo number_format($total, 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5">
                <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4 hover-text-warning">
                    <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                </a>
                <form action="checkout.php" method="POST">
                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5 shadow-lg fw-bold text-dark">
                        <i class="fas fa-check-circle me-2"></i>Checkout Sekarang
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>