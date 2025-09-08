<?php
session_start();
include 'koneksi.php';
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Verifikasi Kode</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <style>
    /* Styles similar to login.css for daftar.php, lupa_password.php, and verifikasi_kode.php pages */

body.register-page, body.lupa-password-page, body.verifikasi-kode-page {
    background: linear-gradient(to right, #ffb6c1, #add8e6);
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #fff;
}

.register-container, .lupa-password-container, .verifikasi-kode-container {
    background-color: rgba(255, 255, 255, 1);
    padding: 2.5rem 3rem;
    border-radius: 1rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
    width: 360px;
    max-width: 90%;
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.18);
}

.register-container h2, .lupa-password-container h2, .verifikasi-kode-container h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    font-weight: 700;
    font-size: 1.8rem;
    color: #fffdfdff;
}

.register-container form, .lupa-password-container form, .verifikasi-kode-container form {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.register-container label, .lupa-password-container label, .verifikasi-kode-container label {
    font-weight: 600;
    font-size: 1rem;
    color: #e477bc;
}

.register-container input[type="text"],
.register-container input[type="email"],
.register-container input[type="password"],
.lupa-password-container input[type="text"],
.lupa-password-container input[type="email"],
.lupa-password-container input[type="password"],
.verifikasi-kode-container input[type="text"],
.verifikasi-kode-container input[type="email"],
.verifikasi-kode-container input[type="password"] {
    padding: 0.8rem 1rem;
    border-radius: 0.6rem;
    border: none;
    font-size: 1rem;
    outline: none;
    background-color: rgba(0, 0, 0, 0.36);
    color: #fff;
    transition: background-color 0.3s ease;
}

.register-container input[type="text"]:focus,
.register-container input[type="email"]:focus,
.register-container input[type="password"]:focus,
.lupa-password-container input[type="text"]:focus,
.lupa-password-container input[type="email"]:focus,
.lupa-password-container input[type="password"]:focus,
.verifikasi-kode-container input[type="text"]:focus,
.verifikasi-kode-container input[type="email"]:focus,
.verifikasi-kode-container input[type="password"]:focus {
    background-color: rgba(0, 0, 0, 0.57);
}

.register-container input[type="submit"],
.lupa-password-container input[type="submit"],
.verifikasi-kode-container input[type="submit"] {
    background-color: #6C9BCF;
    color: white;
    padding: 0.8rem 1rem;
    border: none;
    border-radius: 0.6rem;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.register-container input[type="submit"]:hover,
.lupa-password-container input[type="submit"]:hover,
.verifikasi-kode-container input[type="submit"]:hover {
    background-color: #557fc1;
}

.register-container p,
.lupa-password-container p,
.verifikasi-kode-container p {
    text-align: center;
    font-size: 0.9rem;
    color: #ddd;
    margin-top: 1rem;
}

.register-container p a,
.lupa-password-container p a,
.verifikasi-kode-container p a {
    color: #e477bc;
    text-decoration: none;
    font-weight: 600;
}

.register-container p a:hover,
.lupa-password-container p a:hover,
.verifikasi-kode-container p a:hover {
    text-decoration: underline;
}

.register-container .message,
.lupa-password-container .message,
.verifikasi-kode-container .message {
    text-align: center;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.register-container .message.success,
.lupa-password-container .message.success,
.verifikasi-kode-container .message.success {
    color: #4caf50;
}

.register-container .message.error,
.lupa-password-container .message.error,
.verifikasi-kode-container .message.error {
    color: #f44336;
}

.verifikasi-kode-container button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 100;
    font-size: 15px;
    color: white;
    background: linear-gradient(90deg, #e477bc 0%, #7cc8f8 100%);
    border: none;
    padding: 15px 100px;
    border-radius: 18px;
    cursor: pointer;
    transition: filter 0.3s ease;
    text-decoration: none;
    margin-top: 20px;
}

     .gradient-shadow-text {
      position: relative;
      font-size: 3rem;
      font-weight: bold;
      text-transform: uppercase;
      color: white;
      z-index: 1;
    }

    .gradient-shadow-text::before {
      content: attr(data-text);
      position: absolute;
      top: 0;
      left: 0;
      z-index: -1;

      background: linear-gradient(90deg, #ffb6c1, #ff69b4, #a2d2ff, #add8e6, #ffb6c1);
      background-size: 300% 300%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;

      filter: blur(5px);
      animation: moveGradient 6s ease infinite;
    }

    @keyframes moveGradient {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
  </style>
</head>
<body class="verifikasi-kode-page">
    <div class="verifikasi-kode-container">
        <h2 class="gradient-shadow-text" data-text="Verifikasi Kode">Verifikasi Kode</h2>
        <form action="proses_verifikasi.php" method="post">
            <label>Username atau Email:</label><br>
            <input type="text" name="user_identifier" required><br>
            <label>Kode Verifikasi:</label><br>
            <input type="text" name="verification_code" required><br>
            <button type="submit">Verifikasi</button>
        </form>
        <p><a href="loginbuku.php">Kembali ke Login</a></p>
    </div>
</body>
</html>