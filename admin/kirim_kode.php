<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

include 'koneksi.php';

function sendVerificationCode($identifier) {
    global $koneksi;

    if (!$koneksi) {
        return ['success' => false, 'error' => 'Koneksi database gagal.'];
    }

    $identifier = mysqli_real_escape_string($koneksi, $identifier);
    $kode = rand(100000, 999999);
    $expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    // Cek langsung ke tabel admin
    $query = "SELECT * FROM admin WHERE username='$identifier' OR email='$identifier'";
    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        return ['success' => false, 'error' => 'Query gagal: ' . mysqli_error($koneksi)];
    }

    if ($row = mysqli_fetch_assoc($result)) {
        $email = $row['email'];
        $id = $row['id'];

        // Simpan kode verifikasi ke DB
        $update = "UPDATE admin SET reset_code='$kode', reset_expiry='$expiry' WHERE id=$id";
        
        if (mysqli_query($koneksi, $update)) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'sultanbagaskara362@gmail.com';
                $mail->Password   = 'eunk wtgm pmwy qqpb'; // sebaiknya simpan di .env
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('sultanbagaskara362@gmail.com', 'kraadev');
                $mail->addAddress($email, $row['username']);

                $mail->isHTML(true);
                $mail->Subject = 'Kode Verifikasi Reset Password';
                $mail->Body = "<p>Halo <b>{$row['username']}</b>,</p>
                               <p>Kode verifikasi untuk reset password Anda adalah: <b>$kode</b></p>
                               <p>Kode ini berlaku selama 15 menit.</p>";
                $mail->AltBody = "Kode verifikasi untuk reset password Anda adalah: $kode (berlaku 15 menit)";

                $mail->send();
                return ['success' => true, 'id' => $id];
            } catch (Exception $e) {
                return ['success' => false, 'error' => "Gagal kirim email. Mailer Error: {$mail->ErrorInfo}"];
            }
        } else {
            $error = mysqli_error($koneksi);
            return ['success' => false, 'error' => "Gagal menyimpan kode verifikasi ke database. Error: $error"];
        }
    } else {
        return ['success' => false, 'error' => "Admin tidak ditemukan."];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = $_POST['identifier'];
    $result = sendVerificationCode($identifier);
    if ($result['success']) {
        header("Location: verifikasi_kode.php?id={$result['id']}");
        exit;
    } else {
        echo $result['error'];
    }
}
?>
