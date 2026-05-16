<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];
$shipping_address = $_POST['shipping_address'];
$payment_method = $_POST['payment_method'];
$subtotal = $_POST['subtotal'];
$discount = $_POST['discount'] ?? 0;
$total = $subtotal - $discount;
$coupon_code = $_POST['coupon_code'] ?? '';
$zone_id = $_POST['zone_id'];

// Get delivery fee
$zone_stmt = mysqli_prepare($conn, "SELECT * FROM delivery_zones WHERE id = ?");
mysqli_stmt_bind_param($zone_stmt, "i", $zone_id);
mysqli_stmt_execute($zone_stmt);
$zone_result = mysqli_stmt_get_result($zone_stmt);
$zone = mysqli_fetch_assoc($zone_result);
$total += $zone['delivery_fee'];

// Get coupon id if used
$coupon_id = null;
if (!empty($coupon_code)) {
    $c_stmt = mysqli_prepare($conn, "SELECT id FROM coupons WHERE code = ?");
    mysqli_stmt_bind_param($c_stmt, "s", $coupon_code);
    mysqli_stmt_execute($c_stmt);
    $c_result = mysqli_stmt_get_result($c_stmt);
    $coupon = mysqli_fetch_assoc($c_result);
    if ($coupon) {
        $coupon_id = $coupon['id'];
        // Update coupon uses
        mysqli_query($conn, "UPDATE coupons SET uses_count = uses_count + 1 WHERE id = $coupon_id");
    }
}

// Insert order
$stmt = mysqli_prepare($conn, "INSERT INTO orders (customer_id, shipping_address, payment_method, subtotal, discount_amount, total_amount, coupon_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
mysqli_stmt_bind_param($stmt, "issdddi", $customer_id, $shipping_address, $payment_method, $subtotal, $discount, $total, $coupon_id);
mysqli_stmt_execute($stmt);
$order_id = mysqli_insert_id($conn);

// Insert order items
$cart = $_SESSION['cart'];
foreach ($cart as $product_id => $quantity) {
    $p_stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($p_stmt, "i", $product_id);
    mysqli_stmt_execute($p_stmt);
    $p_result = mysqli_stmt_get_result($p_stmt);
    $product = mysqli_fetch_assoc($p_result);

    $item_stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, seller_id, quantity, unit_price) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($item_stmt, "iiiid", $order_id, $product_id, $product['seller_id'], $quantity, $product['price']);
    mysqli_stmt_execute($item_stmt);
}

// Clear cart
unset($_SESSION['cart']);

// Redirect to confirmation
header("Location: ../views/order_confirmation.php?order_id=" . $order_id);
exit();
?>