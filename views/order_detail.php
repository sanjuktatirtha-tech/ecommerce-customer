<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$order_id = $_GET['id'] ?? 0;
$customer_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ? AND customer_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $order_id, $customer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) { echo "Order not found!"; exit(); }

$items_stmt = mysqli_prepare($conn, "SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
mysqli_stmt_bind_param($items_stmt, "i", $order_id);
mysqli_stmt_execute($items_stmt);
$items = mysqli_stmt_get_result($items_stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order #<?php echo $order_id; ?></title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .badge { padding: 8px 15px; border-radius: 15px; font-size: 14px; font-weight: bold; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-confirmed { background: #d1ecf1; color: #0c5460; }
        .badge-processing { background: #e2d9f3; color: #6f42c1; }
        .badge-shipped { background: #cce5ff; color: #004085; }
        .badge-delivered { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .btn { padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .status-box { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; text-align: center; }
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
    <h2>Order #<?php echo $order_id; ?></h2>
    
    <div class="status-box">
        <p>Current Status:</p>
        <span class="badge badge-<?php echo $order['status']; ?>" id="status-badge">
            <?php echo ucfirst($order['status']); ?>
        </span>
        <p><small>Status auto-updates every 10 seconds</small></p>
    </div>

    <p><strong>Shipping Address:</strong> <?php echo $order['shipping_address']; ?></p>
    <p><strong>Payment:</strong> <?php echo ucfirst(str_replace('_',' ',$order['payment_method'])); ?></p>
    <p><strong>Subtotal:</strong> ৳<?php echo $order['subtotal']; ?></p>
    <p><strong>Discount:</strong> ৳<?php echo $order['discount_amount']; ?></p>
    <p><strong>Total:</strong> ৳<?php echo $order['total_amount']; ?></p>

    <h3>Order Items</h3>
    <table>
        <tr><th>Product</th><th>Qty</th><th>Price</th><th>Status</th></tr>
        <?php while($item = mysqli_fetch_assoc($items)): ?>
        <tr>
            <td><?php echo $item['product_name']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td>৳<?php echo $item['unit_price']; ?></td>
            <td><?php echo ucfirst($item['item_status']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="orders.php" class="btn">Back to Orders</a>
    <?php if($order['status'] == 'delivered'): ?>
    <a href="return_request.php?order_id=<?php echo $order_id; ?>" class="btn" style="background:#ffc107; color:black;">Request Return</a>
    <?php endif; ?>
</div>

<script>
// AJAX polling for order status
function checkStatus() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', '../controllers/order_status.php?order_id=<?php echo $order_id; ?>', true);
    xhr.onload = function() {
        var response = JSON.parse(xhr.responseText);
        var badge = document.getElementById('status-badge');
        badge.className = 'badge badge-' + response.status;
        badge.innerHTML = response.status.charAt(0).toUpperCase() + response.status.slice(1);
    };
    xhr.send();
}
setInterval(checkStatus, 10000);
</script>
</body>
</html>