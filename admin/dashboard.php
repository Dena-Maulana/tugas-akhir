<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch Products
$products = $conn->query("SELECT * FROM products");

// Fetch Orders
$orders = $conn->query("SELECT orders.*, users.name as user_name, products.name as product_name 
                        FROM orders 
                        JOIN users ON orders.user_id = users.id 
                        JOIN products ON orders.product_id = products.id
                        ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Band Clothes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar-modern p-3 d-none d-md-block border-end border-secondary"
            style="width: 250px; background: var(--dark-bg-softer);">
            <div class="text-white mb-5 px-3 mt-3">
                <h4 class="fw-bold mb-1 text-gradient"><i class="fas fa-bolt me-2 text-warning"></i>Admin</h4>
                <p class="small text-secondary mb-0">Manage your store</p>
            </div>
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a href="dashboard.php" class="sidebar-link active bg-primary text-white shadow-sm border-0">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profile.php" class="sidebar-link text-secondary hover-text-warning">
                        <i class="fas fa-user-cog me-2"></i> Edit Profile
                    </a>
                </li>
                <li class="nav-item mt-4 pt-4 border-top border-secondary">
                    <a href="../logout.php" class="sidebar-link text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Content -->
        <div class="flex-grow-1 p-4" style="height: 100vh; overflow-y: auto; background-color: var(--bs-body-bg);">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold m-0 text-white">Dashboard Overview</h2>
                    <p class="text-secondary">Halo, <span
                            class="text-warning fw-bold"><?php echo $_SESSION['name']; ?></span>! Ini adalah laporan
                        toko anda.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="../index.php" class="btn btn-outline-warning btn-sm d-none d-md-block"><i
                            class="fas fa-external-link-alt me-2"></i>Lihat Toko</a>
                    <a href="../logout.php" class="btn btn-danger btn-sm d-md-none"><i
                            class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <!-- Stats/Cards Row can go here if needed later -->

            <!-- Products Section -->
            <div class="card shadow-lg mb-5 border-0 bg-darker feature-card">
                <div
                    class="card-header bg-transparent py-4 border-bottom border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-white"><i class="fas fa-box me-2 text-warning"></i>Daftar Produk</h5>
                    <a href="product_form.php" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fas fa-plus me-1"></i> Tambah Produk
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-dark align-middle mb-0 bg-transparent">
                            <thead class="bg-darker text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3 bg-transparent text-secondary">Nama Produk</th>
                                    <th class="bg-transparent text-secondary">Harga</th>
                                    <th class="bg-transparent text-secondary">Stok</th>
                                    <th class="text-end pe-4 bg-transparent text-secondary">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <?php while ($row = $products->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-white"><?php echo $row['name']; ?></td>
                                        <td class="text-warning">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge rounded-pill <?php echo $row['stock'] > 10 ? 'bg-success-subtle text-success' : ($row['stock'] > 0 ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger'); ?>">
                                                <?php echo $row['stock']; ?> tersedia
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="product_form.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-outline-primary btn-sm me-1 rounded-circle" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="product_action.php?action=delete&id=<?php echo $row['id']; ?>"
                                                class="btn btn-outline-danger btn-sm rounded-circle"
                                                onclick="return confirm('Yakin hapus?')" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Orders Section -->
            <div class="card shadow-lg border-0 bg-darker feature-card">
                <div class="card-header bg-transparent py-4 border-bottom border-secondary">
                    <h5 class="mb-0 fw-bold text-white"><i class="fas fa-shopping-cart me-2 text-warning"></i>Pesanan
                        Masuk</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-dark align-middle mb-0 bg-transparent">
                            <thead class="bg-darker text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3 bg-transparent text-secondary">ID</th>
                                    <th class="bg-transparent text-secondary">Pembeli</th>
                                    <th class="bg-transparent text-secondary">Produk</th>
                                    <th class="bg-transparent text-secondary">Total</th>
                                    <th class="bg-transparent text-secondary">Tanggal</th>
                                    <th class="bg-transparent text-secondary">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $orders->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 text-muted">#<?php echo $order['id']; ?></td>
                                        <td class="fw-medium text-white"><?php echo $order['user_name']; ?></td>
                                        <td class="text-white">
                                            <?php echo $order['product_name']; ?>
                                            <span
                                                class="text-secondary small ms-1">x<?php echo $order['quantity']; ?></span>
                                        </td>
                                        <td class="fw-bold text-warning">Rp
                                            <?php echo number_format($order['total_price'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-secondary small">
                                            <?php echo date('d M Y', strtotime($order['order_date'])); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>