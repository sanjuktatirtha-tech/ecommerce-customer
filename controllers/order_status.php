<?php
require_once '../config/db.php';
header('Content-Type: application/json');

$order_id = $_GET['order_id'] ?? 0;

$stmt = mysqli_prepare($conn, "SELECT status FROM orders WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

echo json_encode(['status' => $order['status']]);
?>