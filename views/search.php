<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$keyword = $_GET['keyword'] ?? '';
$category_id = $_GET['category_id'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$min_rating = $_GET['min_rating'] ?? '';

// Build query
$query = "SELECT p.*, c.name as category_name, COALESCE(AVG(r.rating),0) as avg_rating 
          FROM products p 
          JOIN categories c ON p.category_id = c.id 
          LEFT JOIN reviews r ON p.id = r.product_id 
          WHERE p.is_available = 1";

$params = [];
$types = "";

if (!empty($keyword)) {
    $query .= " AND p.name LIKE ?";
    $params[] = "%$keyword%";
    $types .= "s";
}
if (!empty($category_id)) {
    $query .= " AND p.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}
if (!empty($min_price)) {
    $query .= " AND p.price >= ?";
    $params[] = $min_price;
    $types .= "d";
}
if (!empty($max_price)) {
    $query .= " AND p.price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

$query .= " GROUP BY p.id";

if (!empty($min_rating)) {
    $query .= " HAVING avg_rating >= ?";
    $params[] = $min_rating;
    $types .= "d";
}

$stmt = mysqli_prepare($conn, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$products = mysqli_stmt_get_result($stmt);

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Products</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 1000px; margin: 30px auto; }
        .filter-box { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .filter-box input, .filter-box select { padding: 8px; border: 1px solid #ddd; border-radius: 5px; margin: 5px; }
        .btn { padding: 8px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .products { display: flex; flex-wrap: wrap; gap: 20px; }
        .card { background: white; border-radius: 10px; padding: 15px; width: 200px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h3 { font-size: 16px; margin: 0 0 10px; }
        .card p { color: #007bff; font-weight: bold; }
        .card a { display: block; text-align: center; background: #007bff; color: white; padding: 8px; border-radius: 5px; text-decoration: none; }
        .stars { color: gold; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="cart.php">Cart</a>
        <a href="wishlist.php">Wishlist</a>
        <a href="orders.php">My Orders</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <div class="filter-box">
        <form method="GET">
            <input type="text" name="keyword" placeholder="Search products..." value="<?php echo $keyword; ?>">
            <select name="category_id">
                <option value="">All Categories</option>
                <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                    <?php echo $cat['name']; ?>
                </option>
                <?php endwhile; ?>
            </select>
            <input type="number" name="min_price" placeholder="Min Price" value="<?php echo $min_price; ?>" style="width:100px">
            <input type="number" name="max_price" placeholder="Max Price" value="<?php echo $max_price; ?>" style="width:100px">
            <select name="min_rating">
                <option value="">Any Rating</option>
                <option value="4" <?php echo $min_rating == 4 ? 'selected' : ''; ?>>4+ Stars</option>
                <option value="3" <?php echo $min_rating == 3 ? 'selected' : ''; ?>>3+ Stars</option>
                <option value="2" <?php echo $min_rating == 2 ? 'selected' : ''; ?>>2+ Stars</option>
            </select>
            <button type="submit" class="btn">Search</button>
            <a href="search.php" style="color:#007bff; margin-left:10px;">Clear</a>
        </form>
    </div>

    <div class="products">
    <?php if(mysqli_num_rows($products) == 0): ?>
        <p>No products found!</p>
    <?php else: ?>
        <?php while($p = mysqli_fetch_assoc($products)): ?>
        <div class="card">
            <h3><?php echo $p['name']; ?></h3>
            <p>৳<?php echo $p['price']; ?></p>
            <small><?php echo $p['category_name']; ?></small><br>
            <small class="stars">★ <?php echo round($p['avg_rating'],1); ?></small><br><br>
            <a href="product.php?id=<?php echo $p['id']; ?>">View Details</a>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
    </div>
</div>
</body>
</html>