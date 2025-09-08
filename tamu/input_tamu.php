<?php
include 'koneksi.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']);
    $email     = trim($_POST['email']);
    $no_hp     = trim($_POST['no_hp']);
    $alamat    = trim($_POST['alamat']);
    $keperluan = trim($_POST['keperluan']);

    if (empty($nama)) {
        $error = "Nama wajib diisi!";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (!empty($no_hp) && !preg_match('/^[0-9]+$/', $no_hp)) {
        $error = "Nomor HP hanya boleh angka!";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tamu (nama, email, no_hp, alamat, keperluan) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $email, $no_hp, $alamat, $keperluan);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Data tamu berhasil disimpan!";
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Data Tamu</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f0f4f8, #dbeafe);
      min-height: 100vh;
      padding: 2rem;
    }

    /* Tombol Dashboard pojok kiri atas */
    .btn-dashboard {
      position: fixed;
      top: 20px;
      left: 20px;
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, #06b6d4, #0891b2);
      color: #fff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      font-weight: bold;
      text-decoration: none;
      box-shadow: 0 6px 18px rgba(6,182,212,0.4);
      transition: transform 0.3s, box-shadow 0.3s;
      z-index: 999;
    }

    .btn-dashboard:hover {
      transform: scale(1.1);
      box-shadow: 0 10px 24px rgba(6,182,212,0.5);
    }

    .card-form {
      max-width: 750px;
      margin: 0 auto;
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(18px);
      border-radius: 25px;
      padding: 50px 40px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.12);
      position: relative;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-form:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 60px rgba(0,0,0,0.18);
    }

    h2 {
      font-weight: 700;
      color: #1e40af;
      margin-bottom: 35px;
      text-align: center;
    }

    /* Decorative animated shapes */
    .shape-top, .shape-bottom {
      position: absolute;
      border-radius: 50%;
      opacity: 0.2;
      animation: float 6s ease-in-out infinite alternate;
    }
    .shape-top {
      width: 150px;
      height: 150px;
      background: linear-gradient(135deg,#2563eb,#3b82f6);
      top: -40px;
      right: -40px;
    }
    .shape-bottom {
      width: 200px;
      height: 200px;
      background: linear-gradient(135deg,#2563eb,#3b82f6);
      bottom: -50px;
      left: -50px;
    }
    @keyframes float {
      0% { transform: translateY(0px);}
      100% { transform: translateY(15px);}
    }

    /* Floating label input */
    .form-floating > .form-control:focus, 
    .form-floating > .form-control:not(:placeholder-shown) {
      border-color: #2563eb;
      box-shadow: 0 0 0 0.2rem rgba(37,99,235,0.25);
    }
    .form-floating > label i {
      margin-right: 6px;
      color: #2563eb;
    }

    /* Alert animasi */
    .alert {
      border-radius: 12px;
      padding: 12px 18px;
      font-weight: 500;
      animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
      0% {opacity:0; transform: translateY(-10px);}
      100% {opacity:1; transform: translateY(0);}
    }

    /* Tombol */
    .btn-primary {
      background: linear-gradient(90deg, #2563eb, #3b82f6);
      border: none;
      border-radius: 12px;
      padding: 14px 20px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-primary:hover { transform: scale(1.05); box-shadow: 0 6px 18px rgba(37,99,235,0.4); }

    .btn-secondary {
      border-radius: 12px;
      padding: 14px 20px;
      transition: all 0.3s ease;
    }
    .btn-secondary:hover { transform: scale(1.05); background-color: #e0e7ff; }

    .btn-warning {
      border-radius: 12px;
      padding: 14px 20px;
      background: linear-gradient(90deg,#facc15,#eab308);
      color: #fff;
      border: none;
      transition: all 0.3s ease;
    }
    .btn-warning:hover { transform: scale(1.05); box-shadow: 0 6px 18px rgba(250,204,21,0.4); }

    .btn-info {
      border-radius: 12px;
      padding: 14px 20px;
      background: linear-gradient(90deg,#06b6d4,#0891b2);
      color: #fff;
      border: none;
      transition: all 0.3s ease;
    }
    .btn-info:hover { transform: scale(1.05); box-shadow: 0 6px 18px rgba(6,182,212,0.4); }

  </style>
</head>
<body>

<!-- Tombol Dashboard di pojok kiri atas -->
<a href="/buku_tamu/tamu/dashboard_tamu.php" class="btn-dashboard" title="Kembali ke Dashboard">&lt;</a>

<div class="container" data-aos="fade-up">
  <div class="card-form position-relative" data-aos="zoom-in">
    <!-- Decorative shapes -->
    <div class="shape-top"></div>
    <div class="shape-bottom"></div>

    <h2>✍️ Input Data Tamu</h2>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <script>window.scrollTo({top:0, behavior:'smooth'});</script>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <script>window.scrollTo({top:0, behavior:'smooth'});</script>
    <?php endif; ?>

    <form method="POST" action="input_tamu.php">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama" required title="Nama wajib diisi">
            <label for="nama"><i class="bi bi-person-fill"></i> Nama</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input type="email" class="form-control" id="email" name="email" placeholder="Email" title="Masukkan email valid">
            <label for="email"><i class="bi bi-envelope-fill"></i> Email</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="No HP" title="Hanya angka">
            <label for="no_hp"><i class="bi bi-telephone-fill"></i> No HP</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <textarea class="form-control" id="alamat" name="alamat" placeholder="Instansi / Alamat" style="height: 60px;" title="Instansi / Alamat"></textarea>
            <label for="alamat"><i class="bi bi-building"></i> Instansi</label>
          </div>
        </div>

        <div class="col-12">
          <div class="form-floating">
            <input type="text" class="form-control" id="keperluan" name="keperluan" placeholder="Keperluan" title="Keperluan tamu">
            <label for="keperluan"><i class="bi bi-chat-left-text-fill"></i> Keperluan</label>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-center mt-4 gap-3 flex-wrap">
        <button type="submit" class="btn btn-primary btn-lg w-100 w-md-30"><i class="bi bi-save"></i> Simpan</button>
        <button type="reset" class="btn btn-warning btn-lg w-100 w-md-30"><i class="bi bi-x-circle"></i> Reset</button>
        <a href="/buku_tamu/admin/tamu.php" class="btn btn-secondary btn-lg w-100 w-md-30"><i class="bi bi-table"></i> Lihat Data</a>
      </div>
    </form>
  </div>
</div>

<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>
</body>
</html>
