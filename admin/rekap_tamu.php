<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbuku.php");
    exit();
}

// Default values
$selected_year = isset($_GET['year']) ? intval($_GET['year']) : date("Y");
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Base query
$query = "SELECT * FROM tamu WHERE YEAR(tanggal) = $selected_year";

// Apply search filter
if (!empty($search)) {
    $safe_search = mysqli_real_escape_string($koneksi, $search);
    $query .= " AND (nama LIKE '%$safe_search%' OR alamat LIKE '%$safe_search%' OR keperluan LIKE '%$safe_search%')";
}

$query .= " ORDER BY tanggal DESC";

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get total records
$count_query = str_replace("SELECT *", "SELECT COUNT(*) as total", $query);
$count_result = mysqli_query($koneksi, $count_query);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $limit);

// Add pagination to main query
$query .= " LIMIT $limit OFFSET $offset";
$result = mysqli_query($koneksi, $query);

// Download CSV
if (isset($_GET['download']) && $_GET['download'] == "csv") {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=rekap_tamu_$selected_year.csv");

    $output = fopen("php://output", "w");
    fputcsv($output, ["ID", "Nama", "Alamat", "Keperluan", "Tanggal"]);

    $csv_query = str_replace(" LIMIT $limit OFFSET $offset", "", $query);
    $csv_result = mysqli_query($koneksi, $csv_query);
    while ($row = mysqli_fetch_assoc($csv_result)) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rekap Tamu - Buku Tamu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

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
      text-shadow: 0 0 8px #fff, 0 0 15px #ff9ec4, 0 0 20px #ff9ec4, 0 0 30px #ff9ec4;
      animation: glow 2s ease-in-out infinite alternate;
    }
    .nav-link {
      color: white !important;
      font-weight: 500;
      text-shadow: 0 0 5px white;
      animation: glow 2s ease-in-out infinite alternate;
    }
    .nav-link:hover {
      text-shadow: 0 0 10px #fff, 0 0 20px #ff9ec4, 0 0 30px #ff9ec4, 0 0 40px #ff9ec4;
    }
    @keyframes glow {
      from {
        text-shadow: 0 0 5px #fff, 0 0 10px #ff9ec4, 0 0 15px #ff9ec4, 0 0 20px #ff9ec4;
      }
      to {
        text-shadow: 0 0 10px #fff, 0 0 20px #ff9ec4, 0 0 30px #ff9ec4, 0 0 40px #ff9ec4;
      }
    }
    .btn-search {
      background-color: white;
      color: #ff5e9c;
      border: none;
    }
    .btn-search:hover {
      background-color: #ffdaf0;
    }
    .navbar-toggler {
      border-color: white;
    }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='%23fff' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.7%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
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

    /* Shift navbar and content when sidebar is open */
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

    @keyframes shimmer {
      0% {
        background-position: -100% 0;
      }
      100% {
        background-position: 200% 0;
      }
    }

    table.table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      background: linear-gradient(
        135deg,
        rgba(135, 206, 235, 0.2),
        rgba(255, 255, 255, 0.1),
        rgba(135, 206, 235, 0.2)
      );
      background-size: 200% 100%;
      animation: shimmer 6s infinite linear;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      border-radius: 20px;
      color: white;
      overflow: hidden;
    }

    table.table thead th {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      text-shadow: 1px 1px 2px #87ceeb;
    }

    /* Sudut atas kiri & kanan */
    table.table thead th:first-child {
      border-top-left-radius: 20px;
    }
    table.table thead th:last-child {
      border-top-right-radius: 20px;
    }

    /* Sudut bawah kiri & kanan */
    table.table tbody tr:last-child td:first-child {
      border-bottom-left-radius: 20px;
    }
    table.table tbody tr:last-child td:last-child {
      border-bottom-right-radius: 20px;
    }

    table.table tbody tr:hover {
      background: rgba(255, 158, 196, 0.2);
      cursor: pointer;
    }

    table.table tbody td {
      vertical-align: middle;
      text-shadow: 0 0 3px #000;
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
      filter: blur(8px);
      animation: moveGradient 6s ease infinite;
    }

    @keyframes moveGradient {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Filter Form Styling */
    .filter-form {
      background: linear-gradient(135deg, rgba(255, 188, 229, 0.7), rgba(255, 255, 255, 0.1));
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 30px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }

    .form-select, .form-control {
      background: rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: white;
      border-radius: 10px;
    }

    .form-select:focus, .form-control:focus {
      background: rgba(255, 255, 255, 0.2);
      border-color: #ff9ec4;
      box-shadow: 0 0 0 0.2rem rgba(255, 158, 196, 0.25);
      color: white;
    }

    .form-select option {
      background: #8ab6ff;
      color: white;
    }

    .form-label {
      color: white;
      font-weight: 500;
      text-shadow: 0 0 3px #000;
    }

    /* Button Styling */
    .btn-primary {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      border: none;
      box-shadow: 0 0 8px #ff9ec4;
      transition: background 0.3s ease, transform 0.3s ease;
      border-radius: 8px;
      color: white !important;
      font-weight: 500;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #8ab6ff, #ff9ec4);
      box-shadow: 0 0 12px #ff5e9c;
      transform: scale(1.05);
    }

    .btn-secondary {
      background: linear-gradient(90deg, #6c757d, #495057);
      border: none;
      color: white !important;
      border-radius: 8px;
      font-weight: 500;
    }

    .btn-secondary:hover {
      background: linear-gradient(90deg, #495057, #6c757d);
      transform: scale(1.05);
    }

    .btn-success {
      background: linear-gradient(90deg, #28a745, #20c997);
      border: none;
      color: white !important;
      border-radius: 8px;
      font-weight: 500;
    }

    .btn-success:hover {
      background: linear-gradient(90deg, #20c997, #28a745);
      transform: scale(1.05);
    }

    /* Pagination Styling */
    .pagination .page-link {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: white;
      margin: 0 2px;
      border-radius: 8px;
    }

    .pagination .page-item.active .page-link {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      border-color: #ff9ec4;
    }

    .pagination .page-link:hover {
      background: rgba(255, 158, 196, 0.3);
      border-color: #ff9ec4;
      color: white;
    }

    .text-muted {
      color: rgba(255, 255, 255, 0.7) !important;
    }
  </style>
</head>
<body>

<!-- Anime Style Navbar -->
<nav class="navbar navbar-expand-lg navbar-anime">
  <div class="container">
    <!-- Hamburger button for sliding sidebar at left corner -->
    <button id="sidebarToggle" class="btn btn-outline-light me-3" type="button" aria-label="Toggle sidebar" style="order: -1;">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand" href="dashboard.php">🌸 GuestZone</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#animeNavbar" aria-controls="animeNavbar" aria-expanded="false" aria-label="Toggle navigation" style="display:none;">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="animeNavbar">
      <form class="d-flex me-auto" role="search">
        <input class="form-control me-2" type="search" placeholder="Cari data..." aria-label="Search" />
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
  <h1 class="gradient-shadow-text" data-text="Rekap Data Tamu">Rekap Data Tamu</h1>
  
  <!-- Filter Form -->
  <div class="filter-form">
    <form method="GET" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Pilih Tahun</label>
        <select name="year" class="form-select">
          <?php 
          for ($y = 2019; $y <= date("Y"); $y++) {
              $sel = ($y == $selected_year) ? "selected" : "";
              echo "<option value='$y' $sel>$y</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Cari Data</label>
        <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Nama / Alamat / Keperluan">
      </div>
      <div class="col-md-5 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">
          <i class="fa-solid fa-filter me-1"></i> Filter
        </button>
        <a href="rekap_tamu.php" class="btn btn-secondary me-2">
          <i class="fa-solid fa-rotate-right me-1"></i> Reset
        </a>
        <a href="rekap_tamu.php?year=<?= $selected_year ?>&search=<?= urlencode($search) ?>&download=csv" class="btn btn-success">
          <i class="fa-solid fa-download me-1"></i> Download CSV
        </a>
      </div>
    </form>
  </div>

  <!-- Tabel Data -->
  <table class="table table-striped table-dark">
    <thead>
      <tr>
        <th><i class="fa-solid fa-hashtag me-2"></i>No</th>
        <th><i class="fa-solid fa-user me-2"></i>Nama</th>
        <th><i class="fa-solid fa-building me-2"></i>Instansi</th>
        <th><i class="fa-solid fa-clipboard me-2"></i>Keperluan</th>
        <th><i class="fa-solid fa-calendar me-2"></i>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php 
        $row_number = $offset + 1;
        while ($row = mysqli_fetch_assoc($result)): 
        ?>
          <tr>
            <td><?= $row_number ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['keperluan']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
          </tr>
        <?php 
        $row_number++;
        endwhile; 
        ?>
      <?php else: ?>
        <tr>
          <td colspan="5" class="text-center">
            <i class="fa-solid fa-inbox fa-3x mb-3 opacity-50"></i><br>
            Tidak ada data tamu untuk tahun <?= $selected_year ?>
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
  
  <!-- Pagination -->
  <?php if ($total_pages > 1): ?>
  <nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">
      <!-- Previous Button -->
      <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
        <a class="page-link" href="?page=<?php echo $page - 1; ?>&year=<?= $selected_year ?>&search=<?= urlencode($search) ?>" tabindex="-1">
          <i class="fa-solid fa-chevron-left"></i> Previous
        </a>
      </li>
      
      <!-- Page Numbers -->
      <?php
      $start_page = max(1, $page - 2);
      $end_page = min($total_pages, $page + 2);
      
      for ($i = $start_page; $i <= $end_page; $i++):
      ?>
        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
          <a class="page-link" href="?page=<?php echo $i; ?>&year=<?= $selected_year ?>&search=<?= urlencode($search) ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
      
      <!-- Next Button -->
      <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
        <a class="page-link" href="?page=<?php echo $page + 1; ?>&year=<?= $selected_year ?>&search=<?= urlencode($search) ?>">
          Next <i class="fa-solid fa-chevron-right"></i>
        </a>
      </li>
    </ul>
  </nav>
  
  <!-- Pagination Info -->
  <div class="text-center text-muted">
    <small>
      <i class="fa-solid fa-info-circle me-1"></i>
      Menampilkan <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $total_records); ?> dari <?php echo $total_records; ?> data
    </small>
  </div>
  <?php endif; ?>
</div>

<script>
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

  // Optional: close sidebar when clicking outside of it
  window.addEventListener('click', (event) => {
    if (event.target !== sidebar && event.target !== sidebarToggle && !sidebar.contains(event.target)) {
      sidebar.style.width = '0';
      document.body.classList.remove('sidebar-open');
    }
  });
</script>

<script>
  const logoutBtn = document.getElementById('logoutBtn');
  logoutBtn.addEventListener('click', function(event) {
    event.preventDefault();
    if (confirm('Apakah Anda yakin ingin logout?')) {
      window.location.href = this.href;
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php include 'footer.php'; ?>