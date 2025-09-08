<?php
session_start();
include 'koneksi.php';
$error = isset($_GET['error']) ? $_GET['error'] : '';
$success = isset($_GET['success']) ? $_GET['success'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrasi Admin - GuestZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #ffb6c1, #add8e6);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      padding: 20px;
    }
    .register-card {
      background-color: white;
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
      overflow-y: auto;
      max-height: 90vh;
    }
    .input-group + .input-group {
      margin-top: 1rem;
    }
    /* Custom button styles for register admin */
    .btn-primary {
      background-color: #ff69b4;
      border-color: #ff69b4;
      color: white;
      font-weight: 600;
      box-shadow: 0 4px 8px rgba(255, 105, 180, 0.4);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-primary:hover, .btn-primary:focus {
      background-color: #e0559e;
      border-color: #e0559e;
      box-shadow: 0 6px 12px rgba(224, 85, 158, 0.6);
      color: white;
    }
    .btn-secondary {
      background-color: #add8e6;
      border-color: #add8e6;
      color: #333;
      font-weight: 600;
      box-shadow: 0 4px 8px rgba(173, 216, 230, 0.4);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-secondary:hover, .btn-secondary:focus {
      background-color: #8ecae6;
      border-color: #8ecae6;
      box-shadow: 0 6px 12px rgba(142, 202, 230, 0.6);
      color: #222;
    }
  </style>
</head>
<body>

<div class="register-card">
  <h3 class="text-center text-pink mb-4">🌸 Registrasi Admin ke GuestZone</h3>
  
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  
  <form method="POST" action="proses_register_admin.php" id="adminRegisterForm">
    <div id="inputContainer">
      <div class="input-set">
        <div class="mb-3">
          <label>Username</label>
          <input type="text" name="username[]" class="form-control" required />
        </div>
        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email[]" class="form-control" required />
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password[]" class="form-control" required />
        </div>
        <div class="mb-3">
          <label>Konfirmasi Password</label>
          <input type="password" name="confirm_password[]" class="form-control" required />
        </div>
        <hr />
      </div>
    </div>
    <button type="button" class="btn btn-secondary mb-3" id="addInputSetBtn">Tambah Admin</button>
    <button type="submit" class="btn btn-primary w-100">Daftar Semua Admin</button>
  </form>
</div>

<script>
  const addInputSetBtn = document.getElementById('addInputSetBtn');
  const inputContainer = document.getElementById('inputContainer');

  addInputSetBtn.addEventListener('click', () => {
    const inputSet = document.createElement('div');
    inputSet.classList.add('input-set');
    inputSet.innerHTML = `
      <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username[]" class="form-control" required />
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email[]" class="form-control" required />
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password[]" class="form-control" required />
      </div>
      <div class="mb-3">
        <label>Konfirmasi Password</label>
        <input type="password" name="confirm_password[]" class="form-control" required />
      </div>
      <button type="button" class="btn btn-danger mb-3 removeInputSetBtn">Hapus Admin</button>
      <hr />
    `;
    inputContainer.appendChild(inputSet);

    // Add event listener to the remove button
    inputSet.querySelector('.removeInputSetBtn').addEventListener('click', () => {
      inputSet.remove();
    });
  });
</script>

</body>
</html>
