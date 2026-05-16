<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header("Location: cart.php");
    exit();
}

$total = 0;
$items = [];
foreach ($cart as $product_id => $quantity) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    if ($product) {
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
        $items[] = ['product' => $product, 'quantity' => $quantity, 'subtotal' => $subtotal];
    }
}

$zones = mysqli_query($conn, "SELECT * FROM delivery_zones");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f0f0f0; }
        .navbar { background: #007bff; padding: 15px 30px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-green { background: #28a745; width: 100%; padding: 15px; font-size: 16px; }
        .order-summary { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .success { color: green; font-weight: bold; }
        .error { color: red; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 8px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>🛒 ShopNow</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="cart.php">Cart</a>
        <a href="../controllers/auth.php?action=logout">Logout</a>
    </div>
</div>
<div class="container">
    <h2>Checkout</h2>
    
    <div class="order-summary">
        <h3>Order Summary</h3>
        <table>
            <tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?php echo $item['product']['name']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>৳<?php echo $item['subtotal']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><strong>Subtotal: ৳<?php echo $total; ?></strong></p>
    </div>

    <form method="POST" action="../controllers/checkout.php">
        <h3>Shipping Address</h3>
        <input type="text" name="shipping_address" placeholder="Enter your full address" required>
        
        <h3>Delivery Zone</h3>
        <select name="zone_id" required>
            <option value="">Select delivery zone</option>
            <?php while($zone = mysqli_fetch_assoc($zones)): ?>
            <option value="<?php echo $zone['id']; ?>" data-fee="<?php echo $zone['delivery_fee']; ?>">
                <?php echo $zone['zone_name']; ?> - ৳<?php echo $zone['delivery_fee']; ?> (<?php echo $zone['estimated_days']; ?> days)
            </option>
            <?php endwhile; ?>
        </select>

        <h3>Payment Method</h3>
        <select name="payment_method" required>
            <option value="cash_on_delivery">Cash on Delivery</option>
            <option value="card">Card</option>
        </select>

        <h3>Coupon Code</h3>
        <div style="display:flex; gap:10px;">
            <input type="text" id="coupon_code" placeholder="Enter coupon code" style="flex:1">
            <button type="button" class="btn" onclick="applyCoupon()">Apply</button>
        </div>
        <p id="coupon_message"></p>
        <input type="hidden" name="coupon_code" id="hidden_coupon">
        <input type="hidden" name="discount" id="hidden_discount" value="0">

        <div class="order-summary">
            <p>Subtotal: ৳<span id="subtotal"><?php echo $total; ?></span></p>
            <p>Discount: ৳<span id="discount_amount">0</span></p>
            <p><strong>Total: ৳<span id="final_total"><?php echo $total; ?></span></strong></p>
        </div>

        <input type="hidden" name="subtotal" value="<?php echo $total; ?>">
        <button type="submit" class="btn btn-green">Place Order</button>
    </form>
</div>

<script>
function applyCoupon() {
    var code = document.getElementById('coupon_code').value;
    var subtotal = <?php echo $total; ?>;
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '../controllers/coupon_check.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        var response = JSON.parse(xhr.responseText);
        var msg = document.getElementById('coupon_message');
        
        if (response.success) {
            msg.className = 'success';
            msg.innerHTML = response.message;
            document.getElementById('discount_amount').innerHTML = response.discount;
            document.getElementById('final_total').innerHTML = subtotal - response.discount;
            document.getElementById('hidden_coupon').value = code;
            document.getElementById('hidden_discount').value = response.discount;
        } else {
            msg.className = 'error';
            msg.innerHTML = response.message;
        }
    };
    
    xhr.send('code=' + code + '&subtotal=' + subtotal);
}
</script>
</body>
</html>