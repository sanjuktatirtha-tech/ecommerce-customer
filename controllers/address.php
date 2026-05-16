<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// We'll store addresses in a simple table
// First check if addresses table exists, if not create it
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    address TEXT,
    is_default TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if ($action == 'add') {
    $address = $_POST['address'];
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    
    if ($is_default) {
        mysqli_query($conn, "UPDATE addresses SET is_default = 0 WHERE customer_id = $customer_id");
    }
    
    $stmt = mysqli_prepare($conn, "INSERT INTO addresses (customer_id, address, is_default) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isi", $customer_id, $address, $is_default);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/addresses.php");
    exit();
}

if ($action == 'delete') {
    $id = $_GET['id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM addresses WHERE id = ? AND customer_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $customer_id);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/addresses.php");
    exit();
}

if ($action == 'set_default') {
    $id = $_GET['id'];
    mysqli_query($conn, "UPDATE addresses SET is_default = 0 WHERE customer_id = $customer_id");
    $stmt = mysqli_prepare($conn, "UPDATE addresses SET is_default = 1 WHERE id = ? AND customer_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $customer_id);
    mysqli_stmt_execute($stmt);
    header("Location: ../views/addresses.php");
    exit();
}
?>