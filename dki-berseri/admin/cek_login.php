<?php
session_start();
require '../db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Cek ke database
$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();
}

    // Verifikasi password (gunakan password_hash saat menyimpan)
    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    }


$_SESSION['error'] = "Username atau password salah.";
header("Location: login.php");
exit;
