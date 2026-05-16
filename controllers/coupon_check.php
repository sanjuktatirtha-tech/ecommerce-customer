<?php
require_once '../config/db.php';
header('Content-Type: application/json');

$code = $_POST['code'] ?? '';
$subtotal = $_POST['subtotal'] ?? 0;

if (empty($code)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']);
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND valid_until >= CURDATE() AND uses_count < max_uses");
mysqli_stmt_bind_param($stmt, "s", $code);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$coupon = mysqli_fetch_assoc($result);

if ($coupon) {
    $discount = ($subtotal * $coupon['discount_pct']) / 100;
    echo json_encode([
        'success' => true,
        'discount' => $discount,
        'discount_pct' => $coupon['discount_pct'],
        'message' => 'Coupon applied! ' . $coupon['discount_pct'] . '% discount'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid or expired coupon code']);
}
?>