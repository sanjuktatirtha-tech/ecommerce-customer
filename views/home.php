<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

// Get all products
$result = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_available = 1");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shop</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .products { display: flex; flex-wrap: wrap; padding: 20px; gap: 20px; }
        .card { background: white; border-radius: 10px; padding: 15px; width: 200px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h3 { font-size: 16px; margin: 0 0 10px; }
        .card p { color: #007bff; font-weight: bold; }
        .card a { display: block; text-align: center; background: #007bff; color: white; padding: 8px; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
   <div>
    <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
    <a href="search.php">Search</a>
    <a href="cart.php">Cart</a>
    <a href="wishlist.php">Wishlist</a>
    <a href="orders.php">My Orders</a>
    <a href="profile.php">Profile</a>
    <a href="addresses.php">Addresses</a>
    <a href="disputes.php">Disputes</a>
    <a href="../controllers/auth.php?action=logout">Logout</a>
</div>
</div>
<div class="products">
<?php while($p = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <h3><?php echo $p['name']; ?></h3>
        <p>৳<?php echo $p['price']; ?></p>
        <small><?php echo $p['category_name']; ?></small><br><br>
        <a href="product.php?id=<?php echo $p['id']; ?>">View Details</a>
    </div>
<?php } ?>
</div>
</body>
</html>