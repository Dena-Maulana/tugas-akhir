<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$products = $conn->query("SELECT * FROM products WHERE stock > 0");
$my_orders = $conn->query("SELECT orders.*, products.name as product_name 
                           FROM orders 
                           JOIN products ON orders.product_id = products.id 
                           WHERE orders.user_id = $user_id 
                           ORDER BY order_date DESC");
?>
<title>Buyer Dashboard - Band Clothes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .product-img {
        height: 250px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card {
        border: 1px solid var(--dark-border);
        background: var(--dark-bg-softer);
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        border-color: var(--accent-color);
    }

    .product-card:hover .product-img {
        transform: scale(1.1);
    }
</style>
</head>

<body data-bs-theme="dark">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg glass-nav mb-5 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-gradient" href="#"><i class="fas fa-bolt me-2 text-warning"></i>Band
                Clothes</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item text-secondary">
                        Welcome, <span class="fw-bold text-white"><?php echo $_SESSION['name']; ?></span>
                    </li>
                    <li class="nav-item">
                        <a href="cart.php" class="btn btn-outline-warning btn-sm position-relative rounded-pill px-3">
                            <i class="fas fa-shopping-cart me-1"></i> Cart
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-dark">
                                <?php echo count($_SESSION['cart'] ?? []); ?>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="profile.php"
                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 hover-text-warning bg-darker">
                            <i class="fas fa-user me-1"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../logout.php" class="btn btn-danger btn-sm rounded-pill px-3">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Catalog Section -->
        <h2 class="mb-4 fw-bold text-white border-start border-5 border-warning ps-3">Katalog Merchandise</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
            <?php while ($row = $products->fetch_assoc()): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm product-card overflow-hidden rounded-4">
                        <div class="position-relative overflow-hidden">
                            <?php if ($row['image']): ?>
                                <img src="<?php echo file_exists('../assets/' . $row['image']) ? '../assets/' . $row['image'] : $row['image']; ?>"
                                    class="card-img-top product-img" alt="<?php echo $row['name']; ?>">
                            <?php else: ?>
                                <div
                                    class="bg-dark text-secondary d-flex align-items-center justify-content-center product-img">
                                    <i class="fas fa-image fa-3x opacity-50"></i>
                                </div>
                            <?php endif; ?>
                            <span
                                class="badge position-absolute top-0 end-0 m-3 rounded-pill <?php echo $row['stock'] > 0 ? 'bg-success text-white' : 'bg-danger text-white'; ?>">
                                <?php echo $row['stock'] > 0 ? 'Available' : 'Sold Out'; ?>
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title fw-bold mb-2 text-white"><?php echo $row['name']; ?></h5>
                            <p class="card-text text-secondary small mb-4 flex-grow-1 line-clamp-2">
                                <?php echo $row['description']; ?></p>

                            <div class="d-flex justify-content-between align-items-end mt-auto mb-3">
                                <div>
                                    <small class="text-secondary d-block">Harga</small>
                                    <h4 class="text-warning fw-bold mb-0">Rp
                                        <?php echo number_format($row['price'], 0, ',', '.'); ?>
                                    </h4>
                                </div>
                                <small class="text-secondary"><i class="fas fa-box me-1"></i>Sisa:
                                    <?php echo $row['stock']; ?></small>
                            </div>

                            <form action="cart.php" method="POST" class="d-flex gap-2">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
                                <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>"
                                    class="form-control w-25 text-center bg-darker text-white border-secondary" <?php echo $row['stock'] <= 0 ? 'disabled' : ''; ?>>
                                <button type="submit" class="btn btn-primary flex-grow-1 fw-bold rounded-pill" <?php echo $row['stock'] <= 0 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- History Section -->
        <div class="feature-card shadow-lg mb-5 rounded-4 overflow-hidden">
            <div class="card-header bg-transparent py-4 border-bottom border-secondary px-4">
                <h4 class="mb-0 fw-bold text-white"><i class="fas fa-history me-2 text-warning"></i>Riwayat Pesanan Saya
                </h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0 bg-transparent">
                        <thead class="bg-darker text-secondary small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3 bg-transparent text-secondary">Produk</th>
                                <th class="bg-transparent text-secondary">Jumlah</th>
                                <th class="bg-transparent text-secondary">Total Harga</th>
                                <th class="bg-transparent text-secondary">Tanggal</th>
                                <th class="pe-4 bg-transparent text-secondary">Status</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if ($my_orders->num_rows > 0): ?>
                                <?php while ($order = $my_orders->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-white"><?php echo $order['product_name']; ?></td>
                                        <td class="text-secondary"><?php echo $order['quantity']; ?> pcs</td>
                                        <td class="fw-bold text-warning">Rp
                                            <?php echo number_format($order['total_price'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-secondary small">
                                            <?php echo date('d M Y', strtotime($order['order_date'])); ?>
                                        </td>
                                        <td class="pe-4"><span
                                                class="badge bg-success-subtle text-success rounded-pill px-3"><?php echo $order['status']; ?></span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="fas fa-shopping-basket fa-3x mb-3 text-secondary opacity-50"></i><br>
                                        Belum ada pesanan. Yuk mulai belanja!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>