<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$order_id = $_GET['order_id'] ?? 0;

$stmt = mysqli_prepare($conn, "SELECT o.*, dz.zone_name, dz.estimated_days FROM orders o LEFT JOIN delivery_zones dz ON 1=1 WHERE o.id = ? AND o.customer_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $order_id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmed!</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; text-align: center; }
        .success-icon { font-size: 60px; }
        .order-id { font-size: 24px; color: #007bff; font-weight: bold; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-green { background: #28a745; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="orders.php">My Orders</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <div class="success-icon">✅</div>
    <h2>Order Placed Successfully!</h2>
    <p class="order-id">Order ID: #<?php echo $order_id; ?></p>
    <p>Thank you for your order!</p>
    <p><strong>Total Amount: ৳<?php echo $order['total_amount']; ?></strong></p>
    <p><strong>Payment Method: <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></strong></p>
    <p>Estimated delivery: <?php echo $order['estimated_days'] ?? '3-5'; ?> days</p>
    <br>
    <a href="orders.php" class="btn btn-green">View My Orders</a>
    <a href="home.php" class="btn">Continue Shopping</a>
</div>
</body>
</html>