<?php
include 'koneksi.php';

$tabel = $_POST['tabel'];
$id = intval($_POST['id']); // amankan dari SQL Injection
$kode = mysqli_real_escape_string($koneksi, $_POST['kode']);
$password_baru = $_POST['password_baru'];
$password_baru_confirm = $_POST['password_baru_confirm'];

if ($password_baru !== $password_baru_confirm) {
    echo "Password baru dan konfirmasi password tidak cocok.";
    exit();
}

// Simpan password apa adanya (plaintext)
$password_baru_plain = mysqli_real_escape_string($koneksi, $password_baru);

// Cek kode dan waktu valid
if ($tabel === 'admin') {
    $query = "SELECT reset_code, reset_expiry 
              FROM admin 
              WHERE id = $id";
} else {
    die("Tabel tidak dikenal.");
}

$result = mysqli_query($koneksi, $query);
if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$row = mysqli_fetch_assoc($result);

if ($row && $row['reset_code'] == $kode && strtotime($row['reset_expiry']) > time()) {
    // Reset password tanpa hash
    $update = "UPDATE admin 
               SET password='$password_baru_plain', reset_code=NULL, reset_expiry=NULL 
               WHERE id = $id";
    if (mysqli_query($koneksi, $update)) {
        header("Location: loginbuku.php?pesan=reset_sukses");
        exit();
    } else {
        echo "Gagal update password: " . mysqli_error($koneksi);
    }
} else {
    echo "Kode tidak valid atau sudah kedaluwarsa.";
}
?>
