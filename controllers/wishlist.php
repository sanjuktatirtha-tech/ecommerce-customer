<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}
require_once '../config/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$customer_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? $_GET['product_id'] ?? 0;

if ($action == 'add') {
    // Check if already in wishlist
    $check = mysqli_prepare($conn, "SELECT id FROM wishlists WHERE customer_id = ? AND product_id = ?");
    mysqli_stmt_bind_param($check, "ii", $customer_id, $product_id);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    
    if (mysqli_stmt_num_rows($check) == 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO wishlists (customer_id, product_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ii", $customer_id, $product_id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: ../views/wishlist.php");
    exit();
}

if ($action == 'remove') {
    $stmt = mysqli_prepare($conn, "DELETE FROM wishlists WHERE customer_id = ? AND product_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $customer_id, $product_id);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/wishlist.php");
    exit();
}
?>