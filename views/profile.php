<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 700px; margin: 30px auto; }
        .box { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .success { color: green; font-weight: bold; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="orders.php">My Orders</a>
        <a href="wishlist.php">Wishlist</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <?php if(isset($_SESSION['success'])): ?>
        <p class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <p class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <div class="box">
        <h2>👤 My Profile</h2>
        <form method="POST" action="../controllers/profile.php">
            <input type="hidden" name="action" value="update">
            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
            <label>Email:</label>
            <input type="email" value="<?php echo $user['email']; ?>" disabled>
            <label>Phone:</label>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
            <button type="submit" class="btn">Update Profile</button>
        </form>
    </div>

    <div class="box">
        <h2>🔒 Change Password</h2>
        <form method="POST" action="../controllers/profile.php">
            <input type="hidden" name="action" value="change_password">
            <label>Current Password:</label>
            <input type="password" name="current_password" required>
            <label>New Password:</label>
            <input type="password" name="new_password" required>
            <button type="submit" class="btn">Change Password</button>
        </form>
    </div>
</div>
</body>
</html>