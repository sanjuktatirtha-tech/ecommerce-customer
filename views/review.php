<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$order_id = $_GET['order_id'] ?? 0;
$customer_id = $_SESSION['user_id'];

// Get delivered order items
$stmt = mysqli_prepare($conn, "SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id JOIN orders o ON oi.order_id = o.id WHERE oi.order_id = ? AND o.customer_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $order_id, $customer_id);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Write Review</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 700px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; }
        .review-box { border: 1px solid #ddd; padding: 20px; border-radius: 10px; margin: 15px 0; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        select { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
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
    <h2>Write a Review</h2>
    <?php while($item = mysqli_fetch_assoc($items)): ?>
    <div class="review-box">
        <h3><?php echo $item['product_name']; ?></h3>
        <form method="POST" action="../controllers/review.php">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <label>Rating:</label>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                <option value="4">⭐⭐⭐⭐ Good</option>
                <option value="3">⭐⭐⭐ Average</option>
                <option value="2">⭐⭐ Poor</option>
                <option value="1">⭐ Terrible</option>
            </select>
            <br><br>
            <label>Review:</label>
            <textarea name="review_text" rows="4" placeholder="Write your review here..." required></textarea>
            <br><br>
            <button type="submit" class="btn">Submit Review</button>
        </form>
    </div>
    <?php endwhile; ?>
    <a href="orders.php" style="color:#007bff;">Back to Orders</a>
</div>
</body>
</html>