<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];

// Create addresses table if not exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    address TEXT,
    is_default TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$stmt = mysqli_prepare($conn, "SELECT * FROM addresses WHERE customer_id = ? ORDER BY is_default DESC");
mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);
$addresses = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Addresses</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 700px; margin: 30px auto; }
        .box { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        textarea { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 3px; font-size: 13px; }
        .btn-red { background: #dc3545; }
        .btn-green { background: #28a745; }
        .address-card { border: 1px solid #ddd; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .default-badge { background: #28a745; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="orders.php">My Orders</a>
        <a href="profile.php">Profile</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <div class="box">
        <h2>📍 My Addresses</h2>
        <?php if(mysqli_num_rows($addresses) == 0): ?>
            <p>No addresses saved yet!</p>
        <?php else: ?>
            <?php while($addr = mysqli_fetch_assoc($addresses)): ?>
            <div class="address-card">
                <p><?php echo $addr['address']; ?></p>
                <?php if($addr['is_default']): ?>
                    <span class="default-badge">Default</span>
                <?php else: ?>
                    <a href="../controllers/address.php?action=set_default&id=<?php echo $addr['id']; ?>" class="btn btn-green">Set Default</a>
                <?php endif; ?>
                <a href="../controllers/address.php?action=delete&id=<?php echo $addr['id']; ?>" class="btn btn-red" onclick="return confirm('Delete this address?')">Delete</a>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>Add New Address</h2>
        <form method="POST" action="../controllers/address.php">
            <input type="hidden" name="action" value="add">
            <textarea name="address" rows="3" placeholder="Enter your full address..." required></textarea>
            <label><input type="checkbox" name="is_default"> Set as default address</label>
            <br><br>
            <button type="submit" class="btn">Add Address</button>
        </form>
    </div>
</div>
</body>
</html>