x<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;

$stmt = mysqli_prepare($conn, "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) { echo "Product not found!"; exit(); }

$rev_stmt = mysqli_prepare($conn, "SELECT r.*, u.name as customer_name FROM reviews r JOIN users u ON r.customer_id = u.id WHERE r.product_id = ?");
mysqli_stmt_bind_param($rev_stmt, "i", $id);
mysqli_stmt_execute($rev_stmt);
$reviews = mysqli_stmt_get_result($rev_stmt);

$avg_stmt = mysqli_prepare($conn, "SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM reviews WHERE product_id = ?");
mysqli_stmt_bind_param($avg_stmt, "i", $id);
mysqli_stmt_execute($avg_stmt);
$avg_result = mysqli_stmt_get_result($avg_stmt);
$avg_data = mysqli_fetch_assoc($avg_result);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $product['name']; ?></title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; }
        .price { color: #007bff; font-size: 24px; font-weight: bold; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-green { background: #28a745; }
        .review { border-top: 1px solid #eee; padding: 10px 0; }
        .stars { color: gold; font-size: 20px; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="cart.php">Cart</a>
        <a href="wishlist.php">Wishlist</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <h2><?php echo $product['name']; ?></h2>
    <p class="price">৳<?php echo $product['price']; ?></p>
    <p><strong>Category:</strong> <?php echo $product['category_name']; ?></p>
    <p><strong>Description:</strong> <?php echo $product['description']; ?></p>
    <p><strong>Stock:</strong> <?php echo $product['stock_qty'] > 0 ? $product['stock_qty'].' available' : '<span style="color:red">Out of stock</span>'; ?></p>
    <p><strong>Rating:</strong> <span class="stars">★</span> <?php echo $avg_data['avg_rating'] ? round($avg_data['avg_rating'],1) : 'No ratings yet'; ?> (<?php echo $avg_data['total']; ?> reviews)</p>
    
    <form method="POST" action="../controllers/cart.php">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="action" value="add">
        Quantity: <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock_qty']; ?>" style="width:60px; padding:5px;">
        <button type="submit" class="btn">Add to Cart</button>
    </form>
    <form method="POST" action="../controllers/wishlist.php">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="action" value="add">
        <button type="submit" class="btn btn-green">Add to Wishlist</button>
    </form>

    <h3>Customer Reviews</h3>
    <?php while($review = mysqli_fetch_assoc($reviews)) { ?>
    <div class="review">
        <strong><?php echo $review['customer_name']; ?></strong>
        <span class="stars"><?php echo str_repeat('★', $review['rating']); ?></span>
        <p><?php echo $review['review_text']; ?></p>
    </div>
    <?php } ?>
</div>
</body>
</html>