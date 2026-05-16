<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}
require_once '../config/db.php';

$action = $_POST['action'] ?? '';
$customer_id = $_SESSION['user_id'];

if ($action == 'add') {
    $product_id = $_POST['product_id'];
    $order_id = $_POST['order_id'];
    $rating = $_POST['rating'];
    $review_text = $_POST['review_text'];

    $stmt = mysqli_prepare($conn, "INSERT INTO reviews (product_id, order_id, customer_id, rating, review_text) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiiis", $product_id, $order_id, $customer_id, $rating, $review_text);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/product.php?id=" . $product_id);
    exit();
}

if ($action == 'delete') {
    $review_id = $_POST['review_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM reviews WHERE id = ? AND customer_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $review_id, $customer_id);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/orders.php");
    exit();
}

if ($action == 'edit') {
    $review_id = $_POST['review_id'];
    $rating = $_POST['rating'];
    $review_text = $_POST['review_text'];
    $stmt = mysqli_prepare($conn, "UPDATE reviews SET rating = ?, review_text = ? WHERE id = ? AND customer_id = ?");
    mysqli_stmt_bind_param($stmt, "isii", $rating, $review_text, $review_id, $customer_id);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/orders.php");
    exit();
}
?>