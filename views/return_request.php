<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_item_id = $_POST['order_item_id'];
    $reason = $_POST['reason'];

    $stmt = mysqli_prepare($conn, "INSERT INTO return_requests (order_id, order_item_id, customer_id, reason) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiis", $order_id, $order_item_id, $customer_id, $reason);
    mysqli_stmt_execute($stmt);

    // Update order status
    mysqli_query($conn, "UPDATE orders SET status = 'return_requested' WHERE id = $order_id");

    $_SESSION['success'] = "Return request submitted!";
    header("Location: orders.php");
    exit();
}

// Get order items
$stmt = mysqli_prepare($conn, "SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Return Request</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 700px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; }
        select, textarea { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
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
    <h2>Request Return</h2>
    <form method="POST">
        <label>Select Item:</label>
        <select name="order_item_id" required>
            <?php while($item = mysqli_fetch_assoc($items)): ?>
            <option value="<?php echo $item['id']; ?>"><?php echo $item['product_name']; ?></option>
            <?php endwhile; ?>
        </select>
        <label>Reason for Return:</label>
        <textarea name="reason" rows="4" placeholder="Please explain why you want to return this item..." required></textarea>
        <button type="submit" class="btn">Submit Return Request</button>
    </form>
    <br>
    <a href="orders.php" style="color:#007bff;">Back to Orders</a>
</div>
</body>
</html>