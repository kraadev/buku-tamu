<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $verification_code = mysqli_real_escape_string($koneksi, $_POST['verification_code']);

    // Cek kode verifikasi di tabel admin
    $query_admin = "SELECT id, reset_code, reset_expiry 
                    FROM admin 
                    WHERE reset_code = '$verification_code'";
    $result_admin = mysqli_query($koneksi, $query_admin);
    if (!$result_admin) {
        die("Query error admin: " . mysqli_error($koneksi));
    }

    $admin = mysqli_fetch_assoc($result_admin);

    if ($admin) {
        if (strtotime($admin['reset_expiry']) > time()) {
            $_SESSION['reset_user'] = [
                'tabel' => 'admin',
                'id' => $admin['id'], // sesuai nama kolom di database
                'kode' => $verification_code
            ];
            header("Location: reset_password.php");
            exit();
        } else {
            $error = "Kode verifikasi sudah kedaluwarsa.";
        }
    } else {
        $error = "Kode verifikasi tidak valid.";
    }
} else {
    header("Location: verifikasi_kode.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Verifikasi Kode</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body class="verifikasi-kode-page">
    <div class="verifikasi-kode-container">
        <h2>Verifikasi Kode</h2>
        <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
        <p><a href="verifikasi_kode.php">Kembali ke Verifikasi Kode</a></p>
    </div>
</body>
</html>
