<?php
session_start();
include 'koneksi.php';

// Redirect jika belum login
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbuku.php");
    exit();
}

// Tentukan tahun aktif (default tahun sekarang)
$year = isset($_GET['year']) ? intval($_GET['year']) : date("Y");

// Ambil data tamu terbaru (10 terakhir)
$tamu_result = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY tanggal DESC LIMIT 10");

// Ambil jumlah tamu per bulan
$grafik_query = "
  SELECT MONTH(tanggal) as bulan, COUNT(*) as jumlah
  FROM tamu
  WHERE YEAR(tanggal) = $year
  GROUP BY MONTH(tanggal)
  ORDER BY bulan ASC
";
$grafik_result = mysqli_query($koneksi, $grafik_query);

// Nama bulan Indonesia
$bulan_nama = [
  1 => "Januari", 2 => "Februari", 3 => "Maret", 4 => "April",
  5 => "Mei", 6 => "Juni", 7 => "Juli", 8 => "Agustus",
  9 => "September", 10 => "Oktober", 11 => "November", 12 => "Desember"
];

// Default semua bulan = 0
$jumlah_per_bulan = array_fill(1, 12, 0);

// Isi data dari query
while ($row = mysqli_fetch_assoc($grafik_result)) {
    $jumlah_per_bulan[(int)$row['bulan']] = (int)$row['jumlah'];
}

// Get summary statistics
$total_tamu = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tamu WHERE YEAR(tanggal) = $year");
$total_tamu_count = mysqli_fetch_assoc($total_tamu)['total'];

$today_tamu = mysqli_query($koneksi, "SELECT COUNT(*) as today FROM tamu WHERE DATE(tanggal) = CURDATE()");
$today_tamu_count = mysqli_fetch_assoc($today_tamu)['today'];

$this_month_tamu = mysqli_query($koneksi, "SELECT COUNT(*) as month FROM tamu WHERE YEAR(tanggal) = YEAR(CURDATE()) AND MONTH(tanggal) = MONTH(CURDATE())");
$this_month_count = mysqli_fetch_assoc($this_month_tamu)['month'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Laporan Tamu - Buku Tamu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

    /* Card Styling */
    .card {
      background: linear-gradient(135deg, rgba(135, 206, 235, 0.2), rgba(255, 255, 255, 0.1));
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      margin-bottom: 30px;
      overflow: hidden;
    }

    .card-header {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff) !important;
      color: white !important;
      font-weight: 600;
      text-shadow: 0 0 5px rgba(0,0,0,0.5);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .card-body {
      color: white;
    }

    /* Form Styling */
    .form-select, .form-control {
      background: rgba(255, 3, 3, 0.1);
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

    /* Statistics Cards */
    .stats-card {
      background: linear-gradient(135deg, rgba(255, 158, 196, 0.2), rgba(138, 182, 255, 0.2));
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
    }

    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(255, 158, 196, 0.3);
    }

    .stats-number {
      font-size: 2.5rem;
      font-weight: bold;
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: none;
    }

    .stats-label {
      color: rgba(255, 255, 255, 0.8);
      font-weight: 500;
      margin-top: 10px;
    }

    .stats-icon {
      font-size: 2rem;
      margin-bottom: 10px;
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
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

    .btn-success {
      background: linear-gradient(90deg, #28a745, #20c997);
      border: none;
      color: white !important;
      border-radius: 8px;
      font-weight: 500;
      transition: transform 0.3s ease;
    }

    .btn-success:hover {
      background: linear-gradient(90deg, #20c997, #28a745);
      transform: scale(1.05);
    }

    .btn-outline-success {
      border: 2px solid #28a745;
      color: #28a745 !important;
      background: transparent;
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-outline-success:hover {
      background: linear-gradient(90deg, #28a745, #20c997);
      color: white !important;
      transform: scale(1.05);
    }

    /* Chart Container */
    .chart-container {
      background: rgba(255, 0, 0, 0.05);
      border-radius: 15px;
      padding: 20px;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Year Selector Styling */
    .year-selector {
      background: linear-gradient(135deg, rgba(255, 158, 196, 0.2), rgba(138, 182, 255, 0.2));
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 30px;
    }

    /* Loading Animation */
    .loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .loading-overlay.show {
      opacity: 1;
      visibility: visible;
    }

    .loading-spinner {
      width: 50px;
      height: 50px;
      border: 5px solid rgba(255, 158, 196, 0.3);
      border-top: 5px solid #ff9ec4;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .gradient-shadow-text {
        font-size: 2rem;
      }
      .stats-number {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
  <div class="loading-spinner"></div>
</div>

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
  <h1 class="gradient-shadow-text" data-text="Laporan Tamu">Laporan Tamu</h1>
  
  <!-- Statistics Cards -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fa-solid fa-calendar-day"></i>
        </div>
        <div class="stats-number" id="todayCount"><?= $today_tamu_count ?></div>
        <div class="stats-label">Tamu Hari Ini</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fa-solid fa-calendar-week"></i>
        </div>
        <div class="stats-number" id="monthCount"><?= $this_month_count ?></div>
        <div class="stats-label">Tamu Bulan Ini</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fa-solid fa-calendar-alt"></i>
        </div>
        <div class="stats-number" id="yearCount"><?= $total_tamu_count ?></div>
        <div class="stats-label">Total Tamu <?= $year ?></div>
      </div>
    </div>
  </div>

  <!-- Year Selector -->
  <div class="year-selector">
    <form method="get" id="yearForm">
      <div class="row align-items-end">
        <div class="col-md-6">
          <label for="year" class="form-label">
            <i class="fa-solid fa-calendar me-2"></i>Pilih Tahun Laporan
          </label>
          <select name="year" id="year" class="form-select">
            <?php
            $tahun_sekarang = date("Y");
            for ($i = 2019; $i <= $tahun_sekarang; $i++): ?>
              <option value="<?= $i ?>" <?= $i == $year ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="col-md-6">
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-sync-alt me-2"></i>Update Laporan
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Grafik jumlah tamu per bulan -->
  <div class="card">
    <div class="card-header">
      <i class="fa-solid fa-chart-bar me-2"></i>Grafik Jumlah Tamu per Bulan (<?= $year ?>)
    </div>
    <div class="card-body text-center">
      <div class="chart-container">
        <div style="width: 100%; height: 400px; position: relative;">
          <canvas id="tamuChart"></canvas>
        </div>
      </div>
      <div class="mt-3">
        <button class="btn btn-outline-success me-2" id="downloadChart">
          <i class="fa-solid fa-download me-2"></i>Download PNG
        </button>
        <button class="btn btn-primary" id="toggleChartType">
          <i class="fa-solid fa-chart-line me-2"></i>Toggle Chart Type
        </button>
      </div>
    </div>
  </div>

  <!-- Data tamu terbaru -->
  <div class="card">
    <div class="card-header">
      <i class="fa-solid fa-users me-2"></i>Tamu Terbaru
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-dark">
          <thead>
            <tr>
              <th><i class="fa-solid fa-user me-2"></i>Nama</th>
              <th><i class="fa-solid fa-envelope me-2"></i>Email</th>
              <th><i class="fa-solid fa-building me-2"></i>Instansi</th>
              <th><i class="fa-solid fa-clipboard me-2"></i>Keperluan</th>
              <th><i class="fa-solid fa-calendar me-2"></i>Tanggal</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($tamu_result && mysqli_num_rows($tamu_result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($tamu_result)): ?>
              <tr>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td><?= htmlspecialchars($row['keperluan']) ?></td>
                <td><?= date("d/m/Y H:i", strtotime($row['tanggal'])) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center">
                <i class="fa-solid fa-inbox fa-3x mb-3 opacity-50"></i><br>
                Belum ada data tamu
              </td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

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

<script>
  // Chart Configuration
  const ctx = document.getElementById('tamuChart').getContext('2d');
  let currentChartType = 'bar';
  
  const chartData = {
    labels: <?= json_encode(array_values($bulan_nama)) ?>,
    datasets: [{
      label: 'Jumlah Tamu',
      data: <?= json_encode(array_values($jumlah_per_bulan)) ?>,
      backgroundColor: [
        'rgba(173, 216, 230, 0.7)',
        'rgba(138, 182, 255, 0.7)',
        'rgba(255, 182, 193, 0.7)',
        'rgba(173, 216, 230, 0.7)',
        'rgba(255, 158, 196, 0.7)',
        'rgba(138, 182, 255, 0.7)',
        'rgba(255, 182, 193, 0.7)',
        'rgba(173, 216, 230, 0.7)',
        'rgba(255, 158, 196, 0.7)',
        'rgba(138, 182, 255, 0.7)',
        'rgba(255, 182, 193, 0.7)',
        'rgba(173, 216, 230, 0.7)'
      ],
      borderColor: [
        '#ff9ec4', '#8ab6ff', '#ffb6c1', '#add8e6',
        '#ff9ec4', '#8ab6ff', '#ffb6c1', '#add8e6',
        '#ff9ec4', '#8ab6ff', '#ffb6c1', '#add8e6'
      ],
      borderWidth: 2,
      borderRadius: 8,
      tension: 0.4
    }]
  };

  let tamuChart = new Chart(ctx, {
    type: currentChartType,
    data: chartData,
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { 
          display: true,
          labels: {
            color: 'white',
            font: {
              size: 14,
              weight: 'bold'
            }
          }
        },
        title: { 
          display: true, 
          text: 'Statistik Kunjungan Tamu - <?= $year ?>',
          color: 'white',
          font: {
            size: 18,
            weight: 'bold'
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { 
            stepSize: 1,
            color: 'white',
            font: {
              weight: 'bold'
            }
          },
          grid: {
            color: 'rgba(255, 255, 255, 0.1)'
          }
        },
        x: {
          ticks: {
            color: 'white',
            font: {
              weight: 'bold'
            }
          },
          grid: {
            color: 'rgba(255, 255, 255, 0.1)'
          }
        }
      },
      animation: {
        duration: 2000,
        easing: 'easeOutBounce'
      }
    }
  });

  // Toggle Chart Type
  document.getElementById('toggleChartType').addEventListener('click', function() {
    const button = this;
    const icon = button.querySelector('i');
    
    showLoading();
    
    setTimeout(() => {
      if (currentChartType === 'bar') {
        currentChartType = 'line';
        icon.className = 'fa-solid fa-chart-bar me-2';
        button.innerHTML = '<i class="fa-solid fa-chart-bar me-2"></i>Show Bar Chart';
      } else {
        currentChartType = 'bar';
        icon.className = 'fa-solid fa-chart-line me-2';
        button.innerHTML = '<i class="fa-solid fa-chart-line me-2"></i>Toggle Chart Type';
      }
      
      tamuChart.destroy();
      tamuChart = new Chart(ctx, {
        type: currentChartType,
        data: chartData,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { 
              display: true,
              labels: {
                color: 'white',
                font: {
                  size: 14,
                  weight: 'bold'
                }
              }
            },
            title: { 
              display: true, 
              text: 'Statistik Kunjungan Tamu - <?= $year ?>',
              color: 'white',
              font: {
                size: 18,
                weight: 'bold'
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: { 
                stepSize: 1,
                color: 'white',
                font: {
                  weight: 'bold'
                }
              },
              grid: {
                color: 'rgba(255, 255, 255, 0.1)'
              }
            },
            x: {
              ticks: {
                color: 'white',
                font: {
                  weight: 'bold'
                }
              },
              grid: {
                color: 'rgba(255, 255, 255, 0.1)'
              }
            }
          },
          animation: {
            duration: 2000,
            easing: 'easeOutBounce'
          }
        }
      });
      
      hideLoading();
    }, 500);
  });

  // Download Chart PNG
  document.getElementById('downloadChart').addEventListener('click', function() {
    const link = document.createElement('a');
    link.href = tamuChart.toBase64Image();
    link.download = 'grafik_tamu_<?= $year ?>.png';
    link.click();
    
    // Show success notification
    showNotification('Grafik berhasil didownload!', 'success');
  });

  // Year Form with Loading
  document.getElementById('yearForm').addEventListener('submit', function() {
    showLoading();
  });

  // Auto-update statistics every 30 seconds
  setInterval(function() {
    updateStatistics();
  }, 30000);

  function updateStatistics() {
    fetch('get_stats.php')
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Animate number changes
          animateNumber('todayCount', data.today);
          animateNumber('monthCount', data.month);
          animateNumber('yearCount', data.year);
        }
      })
      .catch(error => {
        console.error('Error updating statistics:', error);
      });
  }

  function animateNumber(elementId, newValue) {
    const element = document.getElementById(elementId);
    const currentValue = parseInt(element.textContent);
    
    if (currentValue !== newValue) {
      let start = currentValue;
      const increment = newValue > start ? 1 : -1;
      const duration = 1000;
      const steps = Math.abs(newValue - start);
      const stepDuration = steps > 0 ? duration / steps : 0;
      
      const timer = setInterval(() => {
        start += increment;
        element.textContent = start;
        
        if (start === newValue) {
          clearInterval(timer);
          // Add flash effect
          element.parentElement.style.animation = 'pulse 0.5s ease-in-out';
          setTimeout(() => {
            element.parentElement.style.animation = '';
          }, 500);
        }
      }, stepDuration);
    }
  }

  function showLoading() {
    document.getElementById('loadingOverlay').classList.add('show');
  }

  function hideLoading() {
    document.getElementById('loadingOverlay').classList.remove('show');
  }

  function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        <i class="fa-solid fa-check-circle me-2"></i>${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
  }

  // Chart hover effects
  document.getElementById('tamuChart').addEventListener('mousemove', function(event) {
    this.style.cursor = 'pointer';
  });

  // Smooth page transitions
  document.addEventListener('DOMContentLoaded', function() {
    hideLoading();
    
    // Animate cards on load
    const cards = document.querySelectorAll('.card, .stats-card');
    cards.forEach((card, index) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';
      setTimeout(() => {
        card.style.transition = 'all 0.6s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, index * 200);
    });
  });

  // Add pulse animation for statistics
  const statsCards = document.querySelectorAll('.stats-card');
  statsCards.forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.animation = 'pulse 0.6s ease-in-out';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.animation = '';
    });
  });
</script>

<style>
  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
  }
  
  .alert {
    animation: slideInRight 0.5s ease-out;
  }
  
  @keyframes slideInRight {
    from {
      transform: translateX(100%);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php include 'footer.php'; ?>