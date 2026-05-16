<?php
session_start();
require_once '../config/db.php';

$action = $_POST['action'] ?? '';

if ($action == 'register') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        $_SESSION['error'] = "Email already exists!";
        header("Location: ../views/register.php");
        exit();
    }

    // Insert new customer
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password_hash, phone, role) VALUES (?, ?, ?, ?, 'customer')");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $phone);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: ../views/login.php");
        exit();
    } else {
        $_SESSION['error'] = "Registration failed!";
        header("Location: ../views/register.php");
        exit();
    }
}

if ($action == 'login') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, name, password_hash, role FROM users WHERE email = ? AND role = 'customer' AND is_active = 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header("Location: ../views/home.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid email or password!";
        header("Location: ../views/login.php");
        exit();
    }
}

if ($action == 'logout') {
    session_destroy();
    header("Location: ../views/login.php");
    exit();
}
?>