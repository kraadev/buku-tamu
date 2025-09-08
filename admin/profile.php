<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbuku.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$error = '';
$success = '';

// Fetch current admin data with prepared statement for security
$stmt = mysqli_prepare($koneksi, "SELECT username, email FROM admin WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $admin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
    $current_username = htmlspecialchars($admin['username']);
    $current_email = htmlspecialchars($admin['email'] ?? '');
} else {
    $current_username = '';
    $current_email = '';
}
mysqli_stmt_close($stmt);

// Handle form submission with enhanced security
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username)) {
        $error = "Username is required.";
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = "Username must be between 3-50 characters.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = "Username can only contain letters, numbers, and underscores.";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!empty($email) && strlen($email) > 100) {
        $error = "Email address is too long.";
    } else {
        // Check for duplicate username
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM admin WHERE username = ? AND id != ?");
        mysqli_stmt_bind_param($stmt, "si", $username, $admin_id);
        mysqli_stmt_execute($stmt);
        $result_username = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result_username) > 0) {
            $error = "Username sudah digunakan oleh admin lain.";
        }
        mysqli_stmt_close($stmt);

        // Check for duplicate email
        if (empty($error) && !empty($email)) {
            $stmt = mysqli_prepare($koneksi, "SELECT id FROM admin WHERE email = ? AND id != ?");
            mysqli_stmt_bind_param($stmt, "si", $email, $admin_id);
            mysqli_stmt_execute($stmt);
            $result_email = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result_email) > 0) {
                $error = "Email sudah digunakan oleh admin lain.";
            }
            mysqli_stmt_close($stmt);
        }

        if (empty($error)) {
            // Track changes
            $changes = [];

            if ($username !== $admin['username']) {
                $changes['username'] = $username;
            }
            if (!empty($email) && $email !== $admin['email']) {
                $changes['email'] = $email;
            }
            if (!empty($password)) {
                if ($password !== $confirm_password) {
                    $error = "Password dan konfirmasi tidak cocok.";
                } elseif (strlen($password) < 6) {
                    $error = "Password minimal 6 karakter.";
                } else {
                    $changes['password'] = $password;
                }
            }

            if (empty($error)) {
                if (!empty($changes)) {
                    $fields = [];
                    $types = '';
                    $values = [];

                    foreach ($changes as $key => $val) {
                        $fields[] = "$key = ?";
                        $types .= 's';
                        $values[] = $val;
                    }

                    $types .= 'i';
                    $values[] = $admin_id;

                    $sql = "UPDATE admin SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
                    $stmt = mysqli_prepare($koneksi, $sql);
                    mysqli_stmt_bind_param($stmt, $types, ...$values);

                    if (mysqli_stmt_execute($stmt)) {
                        $success = "Profil berhasil diperbarui.";
                        $current_username = htmlspecialchars($username);
                        $current_email = htmlspecialchars($email);
                        $_SESSION['username'] = $username;
                        if (isset($_SESSION['password']) && isset($changes['password'])) {
                            $_SESSION['password'] = $password;
                        }
                    } else {
                        $error = "Gagal memperbarui profil: " . mysqli_error($koneksi);
                    }

                    mysqli_stmt_close($stmt);
                } else {
                    $success = "Tidak ada perubahan yang disimpan.";
                }
            }
        }
    }
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil Admin - GuestZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <style>
    body {
      background: linear-gradient(135deg, #d46ea7, #7ac7e3);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      padding: 20px;
      margin: 0;
      overflow-y: auto;
    }
    .back-button {
      position: fixed;
      top: 20px;
      left: 20px;
      background-color: rgba(255, 255, 255, 0.8);
      color: #4b2e83;
      font-weight: 700;
      padding: 8px 15px;
      border-radius: 20px;
      text-decoration: none;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      transition: background-color 0.3s ease;
      z-index: 1000;
    }
    .back-button:hover {
      background-color: rgba(255, 255, 255, 1);
      color: #7ac7e3;
    }
    .profile-card {
      background-color: #d3d3d3;
      padding: 3rem 2rem 2rem 2rem;
      border-radius: 20px;
      width: 100%;
      max-width: 450px;
      position: relative;
      box-sizing: border-box;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .avatar-wrapper {
      position: absolute;
      top: -60px;
      left: 50%;
      transform: translateX(-50%);
      background: #e6d9ff;
      border: 10px solid white;
      border-radius: 50%;
      width: 120px;
      height: 120px;
      display: flex;
      justify-content: center;
      align-items: center;
      box-sizing: content-box;
    }
    .avatar-wrapper i {
      color: #4b2e83;
      font-size: 70px;
    }
    form {
      margin-top: 70px;
    }
    label {
      display: block;
      color: #8ec6f5;
      font-weight: 700;
      margin-bottom: 8px;
      font-size: 1.1rem;
    }
    input[type="text"],
    input[type="password"],
    input[type="email"] {
      width: 100%;
      padding: 12px 20px;
      border-radius: 30px;
      border: none;
      outline: none;
      font-size: 1rem;
      box-sizing: border-box;
      margin-bottom: 20px;
    }
    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="email"]:focus {
      box-shadow: 0 0 5px 2px #7ac7e3;
    }
    button {
      width: 100%;
      padding: 12px 0;
      border-radius: 20px;
      border: none;
      background: linear-gradient(135deg, #d46ea7, #7ac7e3);
      color: white;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: linear-gradient(135deg, #b04a87, #5a9ac1);
    }
    .alert {
      margin-top: 1rem;
    }
  </style>
</head>
<body>
  <a href="dashboard.php" class="back-button" title="Kembali">&larr; Kembali</a>

  <div class="profile-card">
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="avatar-wrapper">
      <i class="fa-solid fa-user"></i>
    </div>

    <form method="POST" action="profile.php" id="profileForm">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required value="<?= $current_username ?>" />

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= $current_email ?>" />

      <label for="password">Password</label>
      <input type="password" id="password" name="password" />

      <label for="confirm_password">Konfirmasi Password</label>
      <input type="password" id="confirm_password" name="confirm_password" />

      <button type="submit">Simpan Perubahan</button>
    </form>
  </div>

</body>
</html>
