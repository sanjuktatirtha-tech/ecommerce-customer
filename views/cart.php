<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .btn { padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .btn-red { background: #dc3545; }
        .btn-green { background: #28a745; }
        .total { font-size: 20px; font-weight: bold; color: #007bff; text-align: right; margin-top: 20px; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="wishlist.php">Wishlist</a>
        <a href="orders.php">My Orders</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <h2>My Cart</h2>
    <?php if(empty($cart)): ?>
        <p>Your cart is empty! <a href="home.php">Continue Shopping</a></p>
    <?php else: ?>
    <table>
        <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
        <?php foreach($cart as $product_id => $quantity):
            $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $product_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $product = mysqli_fetch_assoc($result);
            if(!$product) continue;
            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
        ?>
        <tr>
            <td><?php echo $product['name']; ?></td>
            <td>৳<?php echo $product['price']; ?></td>
            <td>
                <form method="POST" action="../controllers/cart.php" style="display:inline">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="1" style="width:60px; padding:5px;">
                    <button type="submit" class="btn">Update</button>
                </form>
            </td>
            <td>৳<?php echo $subtotal; ?></td>
            <td><a href="../controllers/cart.php?action=remove&product_id=<?php echo $product_id; ?>" class="btn btn-red">Remove</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div class="total">Total: ৳<?php echo $total; ?></div>
    <br>
    <a href="checkout.php" class="btn btn-green">Proceed to Checkout</a>
    <?php endif; ?>
</div>
</body>
</html>