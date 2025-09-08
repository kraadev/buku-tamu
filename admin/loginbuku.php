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
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login GuestZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #ffb6c1, #add8e6);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
    }
    .login-card {
      background-color: white;
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }

    .login-card p {
        text-align: center;
        font-size: 0.9rem;
        color: #ddd;
        margin-top: 20px;
    }

    .login-card p a {
        color: #e477bc;
        text-decoration: none;
        font-weight: 600;
    }

    .login-card p a:hover {
        text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="login-card">
  <h3 class="text-center text-pink">🌸 Login ke GuestZone</h3>
  
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  
  <form method="POST" action="proses_loginbuku.php">
    <div class="mb-3">
      <label>Email</label>
      <input type="text" name="email" class="form-control" required />
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required />
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>

  <p><a href="lupa_password.php">Lupa Password?</a></p>
</div>

</body>
</html>
