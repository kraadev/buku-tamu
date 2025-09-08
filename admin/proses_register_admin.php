<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernames = $_POST['username'] ?? [];
    $emails = $_POST['email'] ?? [];
    $passwords = $_POST['password'] ?? [];
    $confirm_passwords = $_POST['confirm_password'] ?? [];

    $errors = [];
    $success_count = 0;

    // Validate all inputs
    for ($i = 0; $i < count($usernames); $i++) {
        $username = trim($usernames[$i]);
        $email = trim($emails[$i]);
        $password = $passwords[$i];
        $confirm_password = $confirm_passwords[$i];

        if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
            $errors[] = "Semua field harus diisi untuk admin ke-" . ($i + 1);
            continue;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email tidak valid untuk admin ke-" . ($i + 1);
            continue;
        }

        if ($password !== $confirm_password) {
            $errors[] = "Password dan konfirmasi password tidak cocok untuk admin ke-" . ($i + 1);
            continue;
        }

        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username atau email sudah terdaftar untuk admin ke-" . ($i + 1);
            $stmt->close();
            continue;
        }
        $stmt->close();

        // Insert into database without hashing password
        $stmt = $conn->prepare("INSERT INTO admin (username, email, password, level) VALUES (?, ?, ?, 'off')");
        $stmt->bind_param("sss", $username, $email, $password);
        if ($stmt->execute()) {
            $success_count++;
        } else {
            $errors[] = "Gagal menambahkan admin ke-" . ($i + 1);
        }
        $stmt->close();
    }

    if ($success_count > 0) {
        $success_msg = "Berhasil menambahkan $success_count admin.";
        $location = "admin.php?success=" . urlencode($success_msg);
    } else {
        $error_msg = implode(" ", $errors);
        $location = "register_admin.php?error=" . urlencode($error_msg);
    }

    header("Location: $location");
    exit();
} else {
    header("Location: register_admin.php");
    exit();
}
?>
