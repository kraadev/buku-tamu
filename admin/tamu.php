<?php
session_start();   // <---- WAJIB ditambahkan
include 'koneksi.php';

// Hapus data jika ada request
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $hapus_query = "DELETE FROM tamu WHERE id = $id_hapus";
    if (mysqli_query($koneksi, $hapus_query)) {
        header("Location: tamu.php?pesan=hapus_sukses");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}

// Ambil filter dari form
$search = $_GET['search'] ?? '';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

// Query dasar
$query = "SELECT * FROM tamu WHERE 1";

// Jika ada pencarian
if (!empty($search)) {
    $safe_search = mysqli_real_escape_string($koneksi, $search);
    $query .= " AND (nama LIKE '%$safe_search%' OR email LIKE '%$safe_search%' OR keperluan LIKE '%$safe_search%')";
}

// Jika ada filter tanggal
if (!empty($from_date) && !empty($to_date)) {
    $query .= " AND DATE(tanggal) BETWEEN '$from_date' AND '$to_date'";
} elseif (!empty($from_date)) {
    $query .= " AND DATE(tanggal) >= '$from_date'";
} elseif (!empty($to_date)) {
    $query .= " AND DATE(tanggal) <= '$to_date'";
}

$query .= " ORDER BY tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Tamu - GuestZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    body {
      background-color: #f3f4f6;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      margin: 0;
      padding: 0;
      color: white;
    }
    
    .navbar-anime {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    
    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      color: white !important;
      text-shadow: 0 0 8px #fff, 0 0 15px #ff9ec4;
      animation: glow 2s ease-in-out infinite alternate;
    }
    
    .nav-link {
      color: white !important;
      font-weight: 500;
      text-shadow: 0 0 5px white;
    }
    
    @keyframes glow {
      from { text-shadow: 0 0 5px #fff, 0 0 10px #ff9ec4; }
      to { text-shadow: 0 0 10px #fff, 0 0 20px #ff9ec4; }
    }
    
    /* Sidebar styles */
    .sidebar {
      height: 100%;
      width: 0;
      position: fixed;
      z-index: 1050;
      top: 0;
      left: 0;
      background-color: #8ab6ff;
      overflow-x: hidden;
      transition: width 0.3s;
      padding-top: 60px;
    }
    
    .sidebar-open .navbar-anime {
      transform: translateX(250px);
    }
    
    .sidebar-open .main-content {
      transform: translateX(250px);
    }
    
    .main-content {
      transition: transform 0.3s;
      padding: 20px;
    }
    
    .sidebar-menu {
      list-style-type: none;
      padding: 0;
    }
    
    .sidebar-menu li {
      padding: 8px 16px;
    }
    
    .sidebar-menu li a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      display: block;
    }
    
    .sidebar-menu li a:hover {
      background-color: #ff9ec4;
    }
    
    .sidebar-close {
      position: absolute;
      top: 10px;
      right: 20px;
      font-size: 36px;
      background: none;
      border: none;
      color: white;
      cursor: pointer;
    }
    
    /* Enhanced table styles */
    .glass-table {
      background: rgba(255, 156, 206, 0.33);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }
    
    .glass-table thead th {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      color: white;
      font-weight: 600;
      border: none;
    }
    
    .glass-table tbody tr:hover {
      background: rgba(255, 158, 196, 0.2);
    }
    
    .btn-gradient {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      border: none;
      color: white;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
      background: linear-gradient(90deg, #8ab6ff, #ff9ec4);
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(255, 158, 196, 0.4);
    }
    
    .btn-danger-gradient {
      background: linear-gradient(90deg, #ff6b6b, #ff8e8e);
      border: none;
      color: white;
      font-weight: 600;
    }
    
    .btn-danger-gradient:hover {
      background: linear-gradient(90deg, #ff8e8e, #ff6b6b);
      transform: translateY(-2px);
    }
    
    .form-control:focus {
      border-color: #ff9ec4;
      box-shadow: 0 0 0 0.2rem rgba(255, 158, 196, 0.25);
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
    
    .btn-search {
      background-color: white;
      color: #ff5e9c;
      border: none;
    }
    .btn-search:hover {
      background-color: #ffdaf0;
    }
    
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='%23fff' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
  </style>
</head>
<body>

<!-- Anime Style Navbar -->
<nav class="navbar navbar-expand-lg navbar-anime">
  <div class="container">
    <button id="sidebarToggle" class="btn btn-outline-light me-3" type="button" aria-label="Toggle sidebar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand" href="dashboard.php">🌸 GuestZone</a>
    
    <div class="collapse navbar-collapse" id="animeNavbar">
      <form class="d-flex me-auto" role="search">
        <input class="form-control me-2" type="search" placeholder="Cari data tamu..." aria-label="Search" />
        <button class="btn btn-search" type="submit">Cari</button>
      </form>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a id="logoutBtn" class="btn btn-outline-light" href="logout.php" role="button">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Sliding Sidebar -->
<div id="sidebar" class="sidebar">
  <button id="sidebarClose" class="sidebar-close" aria-label="Close sidebar">&times;</button>
  <?php
    $admin_id = $_SESSION['admin_id'];
    $admin_query = mysqli_query($koneksi, "SELECT username FROM admin WHERE id = $admin_id LIMIT 1");
    $admin_username = '';
    if ($admin_query && mysqli_num_rows($admin_query) > 0) {
        $admin_data = mysqli_fetch_assoc($admin_query);
        $admin_username = htmlspecialchars($admin_data['username']);
    }
  ?>
  <div class="sidebar-profile text-center mb-3" style="color: white; padding: 10px;">
    <i class="fa-solid fa-user fa-3x mb-2"></i>
    <div><?php echo $admin_username; ?></div>
    <a href="profile.php" class="btn btn-outline-light btn-sm mt-2">Lihat Profil</a>
  </div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Home</a></li>
    <li><a href="admin.php"><i class="fa-solid fa-user-gear"></i> Admin</a></li>
    <li><a href="tamu.php"><i class="fa-solid fa-user-friends"></i> Tamu</a></li>
    <li><a href="rekap_tamu.php"><i class="fa-solid fa-clipboard-check"></i> Kehadiran</a></li>
    <li><a href="laporan.php"><i class="fa-solid fa-file-lines"></i> Laporan</a></li>
  </ul>
</div>

<div class="main-content">
  <div class="container-fluid">
    <div class="row mb-4">
      <div class="col">
        <h2 class="gradient-shadow-text" data-text="Data Tamu">Data Tamu</h2>
        <p class="text-muted">Kelola data tamu dengan filter dan pencarian</p>
      </div>
    </div>

    <!-- Pesan Sukses -->
    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses'): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>Data tamu berhasil dihapus.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Form Filter -->
    <div class="card glass-table mb-4">
      <div class="card-body">
        <form method="GET" class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Pencarian</label>
            <input type="text" name="search" class="form-control" placeholder="Cari nama/email/keperluan" value="<?= htmlspecialchars($search) ?>">
          </div>
          <div class="col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-gradient">
              <i class="fas fa-filter me-1"></i>Filter
            </button>
            <a href="tamu.php" class="btn btn-outline-secondary">
              <i class="fas fa-refresh"></i>
            </a>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel Data -->
    <div class="table-responsive">
      <table class="table glass-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Instansi</th>
            <th>Keperluan</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php 
            $row_number = 1;
            while ($row = mysqli_fetch_assoc($result)): 
            ?>
              <tr>
                <td><?= $row_number++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['no_hp']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td><?= htmlspecialchars($row['keperluan']) ?></td>
                <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                <td>
                  <a href="tamu.php?hapus=<?= $row['id'] ?>" 
                     class="btn btn-danger-gradient btn-sm"
                     onclick="return confirm('Yakin ingin menghapus data tamu ini?')">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center py-4">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">Tidak ada data tamu yang ditemukan</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Total Data -->
    <div class="text-center mt-4">
      <p class="text-muted">
        <i class="fas fa-info-circle me-1"></i>
        Total data tamu: <?= mysqli_num_rows($result) ?> orang
      </p>
    </div>
  </div>
</div>

<script>
// Sidebar functionality
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarClose = document.getElementById('sidebarClose');

sidebarToggle.addEventListener('click', () => {
  if (sidebar.style.width === '250px') {
    sidebar.style.width = '0';
    document.body.classList.remove('sidebar-open');
  } else {
    sidebar.style.width = '250px';
    document.body.classList.add('sidebar-open');
  }
});

sidebarClose.addEventListener('click', () => {
  sidebar.style.width = '0';
  document.body.classList.remove('sidebar-open');
});

// Close sidebar when clicking outside
window.addEventListener('click', (event) => {
  if (event.target !== sidebar && event.target !== sidebarToggle && !sidebar.contains(event.target)) {
    sidebar.style.width = '0';
    document.body.classList.remove('sidebar-open');
  }
});

// Logout confirmation
document.getElementById('logoutBtn').addEventListener('click', function(e) {
  e.preventDefault();
  if (confirm('Apakah Anda yakin ingin logout?')) {
    window.location.href = this.href;
  }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footer.php'; ?>