<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'] ?? 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: ../views/cart.php");
    exit();
}

if ($action == 'remove') {
    $product_id = $_GET['product_id'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: ../views/cart.php");
    exit();
}

if ($action == 'update') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    if ($quantity > 0) {
        $_SESSION['cart'][$product_id] = $quantity;
    } else {
        unset($_SESSION['cart'][$product_id]);
    }
    header("Location: ../views/cart.php");
    exit();
}
?>