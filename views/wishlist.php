<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conn, "SELECT w.*, p.name, p.price, p.id as product_id FROM wishlists w JOIN products p ON w.product_id = p.id WHERE w.customer_id = ?");
mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);
$wishlist = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .btn { padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 13px; margin: 2px; display: inline-block; }
        .btn-red { background: #dc3545; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">My Orders</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <h2>❤️ My Wishlist</h2>
    <?php if(mysqli_num_rows($wishlist) == 0): ?>
        <p>Your wishlist is empty! <a href="home.php">Browse Products</a></p>
    <?php else: ?>
    <table>
        <tr><th>Product</th><th>Price</th><th>Actions</th></tr>
        <?php while($item = mysqli_fetch_assoc($wishlist)): ?>
        <tr>
            <td><?php echo $item['name']; ?></td>
            <td>৳<?php echo $item['price']; ?></td>
            <td>
                <a href="product.php?id=<?php echo $item['product_id']; ?>" class="btn">View</a>
                <a href="../controllers/wishlist.php?action=remove&product_id=<?php echo $item['product_id']; ?>" class="btn btn-red">Remove</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php endif; ?>
</div>
</body>
</html>