<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $seller_id = $_POST['seller_id'];
    $description = $_POST['description'];

    $stmt = mysqli_prepare($conn, "INSERT INTO disputes (customer_id, seller_id, order_id, description) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiis", $customer_id, $seller_id, $order_id, $description);
    mysqli_stmt_execute($stmt);
    $_SESSION['success'] = "Dispute submitted successfully!";
}

// Get all disputes
$stmt = mysqli_prepare($conn, "SELECT * FROM disputes WHERE customer_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);
$disputes = mysqli_stmt_get_result($stmt);

// Get customer orders for dispute form
$orders_stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE customer_id = ? AND status != 'pending'");
mysqli_stmt_bind_param($orders_stmt, "i", $customer_id);
mysqli_stmt_execute($orders_stmt);
$orders = mysqli_stmt_get_result($orders_stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Disputes</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 800px; margin: 30px auto; }
        .box { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        select, textarea { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; }
        .badge-open { background: #fff3cd; color: #856404; }
        .badge-resolved { background: #d4edda; color: #155724; }
        .success { color: green; font-weight: bold; }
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
    <?php if(isset($_SESSION['success'])): ?>
        <p class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>

    <div class="box">
        <h2>⚠️ Submit a Dispute</h2>
        <form method="POST">
            <label>Select Order:</label>
            <select name="order_id" required>
                <option value="">Select an order</option>
                <?php while($o = mysqli_fetch_assoc($orders)): ?>
                <option value="<?php echo $o['id']; ?>">#<?php echo $o['id']; ?> - ৳<?php echo $o['total_amount']; ?></option>
                <?php endwhile; ?>
            </select>
            <input type="hidden" name="seller_id" value="1">
            <label>Describe your issue:</label>
            <textarea name="description" rows="4" placeholder="Describe your issue in detail..." required></textarea>
            <button type="submit" class="btn">Submit Dispute</button>
        </form>
    </div>

    <div class="box">
        <h2>My Disputes</h2>
        <?php if(mysqli_num_rows($disputes) == 0): ?>
            <p>No disputes submitted yet.</p>
        <?php else: ?>
        <table>
            <tr><th>ID</th><th>Order</th><th>Description</th><th>Status</th><th>Admin Note</th></tr>
            <?php while($d = mysqli_fetch_assoc($disputes)): ?>
            <tr>
                <td>#<?php echo $d['id']; ?></td>
                <td>#<?php echo $d['order_id']; ?></td>
                <td><?php echo substr($d['description'], 0, 50); ?>...</td>
                <td><span class="badge badge-<?php echo $d['status']; ?>"><?php echo ucfirst($d['status']); ?></span></td>
                <td><?php echo $d['admin_note'] ?? 'Pending review'; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>