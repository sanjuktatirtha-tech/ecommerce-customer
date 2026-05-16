<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}
require_once '../config/db.php';

$customer_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action == 'update') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, phone = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $name, $phone, $customer_id);
    mysqli_stmt_execute($stmt);
    $_SESSION['user_name'] = $name;
    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: ../views/profile.php");
    exit();
}

if ($action == 'change_password') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];

    $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $customer_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (password_verify($current, $user['password_hash'])) {
        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $update = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE id = ?");
        mysqli_stmt_bind_param($update, "si", $new_hash, $customer_id);
        mysqli_stmt_execute($update);
        $_SESSION['success'] = "Password changed successfully!";
    } else {
        $_SESSION['error'] = "Current password is incorrect!";
    }
    header("Location: ../views/profile.php");
    exit();
}
?>