<?php
session_start();
if (!isset($_SESSION['reset_user'])) {
    header("Location: verifikasi_kode.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <style>
    /* Styles for reset password page similar to login page styles */

body.reset-password-page {
    background: linear-gradient(to right, #ffb6c1, #add8e6);
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #fff;
}

.reset-password-container {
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

.reset-password-container h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    font-weight: 700;
    font-size: 1.8rem;
    color: #fffdfdff;
}

.reset-password-container form {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.reset-password-container label {
    font-weight: 600;
    font-size: 1rem;
    color: #e477bc;
}

.reset-password-container input[type="password"] {
    padding: 0.8rem 1rem;
    border-radius: 0.6rem;
    border: none;
    font-size: 1rem;
    outline: none;
    background-color: rgba(0, 0, 0, 0.22);
    color: #fff;
    transition: background-color 0.3s ease;
}

.reset-password-container input[type="password"]:focus {
    background-color: rgba(0, 0, 0, 0.3);
}

.reset-password-container button[type="submit"] {
    background-color: #e477bc;
    color: white;
    padding: 0.8rem 1rem;
    border: none;
    border-radius: 0.6rem;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.reset-password-container button[type="submit"]:hover {
    background-color: #e477bc94;
}

.reset-password-container p {
    text-align: center;
    font-size: 0.9rem;
    color: #ddd;
    padding-top: 10px;
}

.reset-password-container p a {
    color: #e477bc;
    text-decoration: none;
    font-weight: 600;
}

.reset-password-container p a:hover {
    text-decoration: underline;
}

/* Styles similar to login.css for daftar.php, lupa_password.php, and verifikasi_kode.php pages */

body.register-page, body.lupa-password-page, body.verifikasi-kode-page {
    background: linear-gradient(135deg, #667eea, #764ba2);
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #fff;
}

.register-container, .lupa-password-container, .verifikasi-kode-container {
    background-color: rgba(255, 255, 255, 0.1);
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
    color: #fff;
}

.register-container form, .lupa-password-container form, .verifikasi-kode-container form {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.register-container label, .lupa-password-container label, .verifikasi-kode-container label {
    font-weight: 600;
    font-size: 1rem;
    color: #e0e0e0;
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
    background-color: rgba(255, 255, 255, 0.15);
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
    background-color: rgba(255, 255, 255, 0.3);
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
}

.register-container p a,
.lupa-password-container p a,
.verifikasi-kode-container p a {
    color: #a3c1f7;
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
<body class="reset-password-page">
    <div class="reset-password-container">
        <h2 class="gradient-shadow-text" data-text="Reset Password">Reset Password</h2>
        <form action="proses_reset_password.php" method="post">
            <input type="hidden" name="tabel" value="<?php echo htmlspecialchars($_SESSION['reset_user']['tabel']); ?>">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($_SESSION['reset_user']['id']); ?>">
            <input type="hidden" name="kode" value="<?php echo htmlspecialchars($_SESSION['reset_user']['kode']); ?>">
            <label>Password Baru:</label><br>
            <input type="password" name="password_baru" required><br>
            <label>Konfirmasi Password Baru:</label><br>
            <input type="password" name="password_baru_confirm" required><br>
            <button type="submit">Reset Password</button>
        </form>
        <p><a href="loginbuku.php">Kembali ke Login</a></p>
    </div>
</body>
</html>
