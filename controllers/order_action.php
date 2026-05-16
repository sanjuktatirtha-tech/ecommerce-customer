<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}
require_once '../config/db.php';

$action = $_GET['action'] ?? '';
$order_id = $_GET['order_id'] ?? 0;
$customer_id = $_SESSION['user_id'];

if ($action == 'cancel') {
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = 'cancelled' WHERE id = ? AND customer_id = ? AND status IN ('pending', 'confirmed')");
    mysqli_stmt_bind_param($stmt, "ii", $order_id, $customer_id);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/orders.php");
    exit();
}
?>