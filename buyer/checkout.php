<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$conn->begin_transaction();

try {
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        $total_price = $price * $quantity;

        // Check stock
        $check_stock = $conn->query("SELECT stock FROM products WHERE id=$product_id FOR UPDATE");
        $product_data = $check_stock->fetch_assoc();

        if ($product_data['stock'] < $quantity) {
            throw new Exception("Stok untuk produk " . $item['name'] . " tidak mencukupi!");
        }

        // Insert Order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, status) VALUES (?, ?, ?, ?, 'completed')");
        $stmt->bind_param("iiid", $user_id, $product_id, $quantity, $total_price);
        $stmt->execute();

        // Update Stock
        $new_stock = $product_data['stock'] - $quantity;
        $conn->query("UPDATE products SET stock=$new_stock WHERE id=$product_id");
    }

    $conn->commit();
    $_SESSION['cart'] = []; // Clear cart
    echo "<script>alert('Checkout Berhasil! Terima kasih telah berbelanja.'); window.location='dashboard.php';</script>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Gagal Checkout: " . $e->getMessage() . "'); window.location='cart.php';</script>";
}
?>