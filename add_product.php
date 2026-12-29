<?php
require 'db.php';
require_once 'session_helper.php';
require_role('seller');

$isAjax = (
    !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $seller_id = $_SESSION['user_id'];
    $title      = trim($_POST['product_title'] ?? '');
    $category  = trim($_POST['category'] ?? '');
    $price     = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);

    $stmt = $pdo->prepare("INSERT INTO products (seller_id, title, category, price, stock, approval_status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $ok = $stmt->execute([$seller_id, $title, $category, $price, $stock]);

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $ok,
            'message' => $ok ? 'Product added and sent for admin approval!' : 'Failed to add product.'
        ]);
        exit;
    }

    echo "<script>alert('Product added and sent for admin approval!'); window.location.href='seller.html';</script>";
    exit;
}
?>