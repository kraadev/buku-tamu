<?php
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$password_baru = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);

// Update admin
$query_admin = "UPDATE admin SET password='$password_baru' WHERE username='$username' AND email='$email'";
$result_admin = mysqli_query($koneksi, $query_admin);

if (mysqli_affected_rows($koneksi) > 0) {
    header("Location: loginbuku.php?pesan=reset_sukses");
    exit;
}

// Update user
$query_user = "UPDATE user SET password='$password_baru' WHERE username='$username' AND email='$email'";
$result_user = mysqli_query($koneksi, $query_user);

if (mysqli_affected_rows($koneksi) > 0) {
    header("Location: loginbuku.php?pesan=reset_sukses");
    exit;
} else {
    header("Location: lupa_password.php?pesan=gagal");
    exit;
}
?>
