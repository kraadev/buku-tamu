<?php
session_start();
include 'koneksi.php';

$email    = $_POST['email'];
$password = $_POST['password'];

// Gunakan prepared statement agar aman dari SQL Injection
$sql = "SELECT * FROM admin WHERE email = ? AND password = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ss", $email, $password);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {
    $data = mysqli_fetch_assoc($result);
    
    $_SESSION['admin_id'] = $data['id'];
    $_SESSION['admin_username'] = $data['username'];
    header("Location: dashboard.php");
    exit;
} else {
    $error_msg = urlencode("Email atau Password salah!");
    header("Location: loginbuku.php?error=$error_msg");
    exit;
}
?>
