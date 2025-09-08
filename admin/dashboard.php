<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbuku.php");
    exit();
}
// === Data Grafik: jumlah tamu per jam (hari ini) ===
$grafik_query = "
    SELECT HOUR(tanggal) as jam, COUNT(*) as jumlah
    FROM tamu
    WHERE DATE(tanggal) = CURDATE()
    GROUP BY HOUR(tanggal)
    ORDER BY jam ASC
";
$grafik_result = mysqli_query($koneksi, $grafik_query);

$jumlah_per_jam = array_fill(0, 24, 0); // jam 0–23
while ($row = mysqli_fetch_assoc($grafik_result)) {
    $jumlah_per_jam[(int)$row['jam']] = (int)$row['jumlah'];
}
// --- ambil tamu terbaru hari ini ---
$today = date("Y-m-d");
$tamu_hari_ini = mysqli_query(
    $koneksi,
    "SELECT * FROM tamu WHERE DATE(tanggal) = '$today' ORDER BY tanggal DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Buku Tamu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-pink: #ff9ec4;
      --primary-blue: #8ab6ff;
      --light-blue: #7cc8f8;
      --accent-purple: #e477bc;
      --dark-bg: #1a1a2e;
      --card-bg: rgba(255, 255, 255, 0.1);
      --glass-bg: rgba(255, 255, 255, 0.05);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      color: white;
      overflow-x: hidden;
      position: relative;
      padding-top: 50px;
    }

    /* Animated background particles */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at 20% 50%, rgba(255, 158, 196, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 80% 20%, rgba(138, 182, 255, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 40% 80%, rgba(124, 200, 248, 0.1) 0%, transparent 50%);
      z-index: -1;
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
    }

    .navbar-anime {
      background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
      transition: transform 0.3s;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1030;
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
      
      /* Hamburger button hover effect */
      #sidebarToggle:hover {
        background-color: rgba(255, 255, 255, 0.97) !important;
        border-color: rgba(255, 255, 255, 0.5) !important;
        transform: scale(1.1);
        transition: all 0.3s ease;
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
    /* Hero Section */
    .hero-section {
      padding: 60px 0;
      text-align: center;
      position: relative;
    }

    .hero-title {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 4rem;
      font-weight: 800;
      background: linear-gradient(45deg, var(--primary-pink), var(--light-blue));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 20px;
      animation: titleSlide 1s ease-out;
    }

    @keyframes titleSlide {
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .hero-subtitle {
      font-size: 1.3rem;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 40px;
      animation: subtitleSlide 1s ease-out 0.2s both;
    }

    @keyframes subtitleSlide {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Glass Morphism Cards */
    .glass-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      overflow: hidden;
      position: relative;
    }

    .glass-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--primary-pink), transparent);
      animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    .glass-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    /* Enhanced Statistics Cards */
    .stat-card {
      background: linear-gradient(135deg, rgba(255, 158, 196, 0.2), rgba(138, 182, 255, 0.2));
      backdrop-filter: blur(20px);
      border-radius: 25px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      overflow: hidden;
      position: relative;
      height: 100%;
    }

    .stat-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-pink), var(--primary-blue));
    }

    .stat-card:hover {
      transform: translateY(-15px) scale(1.02);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
    }

    .stat-header {
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 20px;
      padding: 20px 0 0 0;
    }

    .stat-number {
      font-family: 'Inter', sans-serif;
      font-size: 3.5rem;
      font-weight: 800;
      color: white;
      text-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
      margin: 20px 0;
      animation: numberPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes numberPop {
      0% {
        opacity: 0;
        transform: scale(0.5);
      }
      100% {
        opacity: 1;
        transform: scale(1);
      }
    }

    .stat-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
      opacity: 0.7;
    }

    /* Enhanced Progress Bars */
    .progress {
      height: 8px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    .progress-bar {
      background: linear-gradient(90deg, var(--primary-pink), var(--primary-blue));
      border-radius: 10px;
      transition: width 2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
    }

    .progress-bar::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
      animation: progressShine 2s infinite;
    }

    @keyframes progressShine {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    /* Chart Container */
    .chart-container {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 30px;
      margin: 40px 0;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .chart-title {
      color: var(--primary-pink);
      font-size: 1.5rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 30px;
      text-shadow: 0 0 20px rgba(255, 158, 196, 0.5);
    }

    /* Clock Section */
    .clock-card {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 40px;
      margin: 40px 0;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .live-clock {
      width: 200px;
      height: 200px;
      background: linear-gradient(135deg, var(--primary-pink), var(--primary-blue));
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 1.8rem;
      font-weight: bold;
      color: white;
      box-shadow: 0 0 40px rgba(255, 158, 196, 0.5);
      animation: clockPulse 3s ease-in-out infinite;
      position: relative;
      overflow: hidden;
    }

    @keyframes clockPulse {
      0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 40px rgba(255, 158, 196, 0.5);
      }
      50% {
        transform: scale(1.05);
        box-shadow: 0 0 60px rgba(255, 158, 196, 0.8);
      }
    }

    .live-clock::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      transform: rotate(45deg);
      animation: clockShine 4s infinite;
    }

    @keyframes clockShine {
      0% {
        transform: translateX(-100%) translateY(-100%) rotate(45deg);
      }
      100% {
        transform: translateX(100%) translateY(100%) rotate(45deg);
      }
    }

    /* Action Button */
    .btn-gradient {
      background: linear-gradient(45deg, var(--primary-pink), var(--primary-blue));
      border: none;
      padding: 15px 40px;
      border-radius: 50px;
      color: white;
      font-weight: 600;
      font-size: 1.1rem;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 10px 30px rgba(255, 158, 196, 0.4);
      position: relative;
      overflow: hidden;
    }

    .btn-gradient::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .btn-gradient:hover::before {
      left: 100%;
    }

    .btn-gradient:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 40px rgba(255, 158, 196, 0.6);
    }

    /* Table Styling */
    .table-container {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 30px;
      margin-top: 40px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .table {
      color: white;
      margin-bottom: 0;
    }

    .table thead th {
      border-bottom: 2px solid rgba(255, 255, 255, 0.2);
      color: var(--primary-pink);
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.9rem;
      letter-spacing: 0.5px;
    }

    .table tbody tr {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background: rgba(255, 255, 255, 0.05);
      transform: translateX(5px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }
      
      .stat-number {
        font-size: 2.5rem;
      }
      
      .live-clock {
        width: 150px;
        height: 150px;
        font-size: 1.4rem;
      }
      
      .sidebar-open .navbar-anime,
      .sidebar-open .main-content {
        transform: translateX(250px);
      }
    }

    /* Loading Animation */
    .loading-dots {
      display: flex;
      justify-content: center;
      gap: 8px;
      margin: 30px 0;
    }

    .dot {
      width: 12px;
      height: 12px;
      background: var(--primary-pink);
      border-radius: 50%;
      animation: dotPulse 1.4s ease-in-out infinite;
    }

    .dot:nth-child(2) { animation-delay: 0.2s; }
    .dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes dotPulse {
      0%, 60%, 100% {
        transform: scale(1);
        opacity: 1;
      }
      30% {
        transform: scale(0.8);
        opacity: 0.5;
      }
    }

    /* Scroll Animation */
    .animate-on-scroll {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease;
    }

    .animate-on-scroll.animated {
      opacity: 1;
      transform: translateY(0);
    }

          .wave-header {
        position: relative;
        width: 100%;
        overflow: hidden;
      }
      svg {
        display: block;
        width: 100%;
        height: auto;
      }

        @keyframes wave {
    0%, 60%, 100% {
      transform: translateY(0);
      opacity: 1;
    }
    30% {
      transform: translateY(-15px);
      opacity: 0.7;
    }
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

<div class="wave-header">
  <svg viewBox="0 0 1440 320">
    <defs>
      <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" style="stop-color:#ff9ec4; stop-opacity:1" />
        <stop offset="50%" style="stop-color:#8ab6ff; stop-opacity:1" />
        <stop offset="100%" style="stop-color:#72c7eb; stop-opacity:1" />
      </linearGradient>
    </defs>
    <path fill="url(#grad)" fill-opacity="1"
      d="M0,128L60,122.7C120,117,240,107,360,133.3C480,160,600,224,720,229.3C840,235,960,181,1080,160C1200,139,1320,149,1380,154.7L1440,160L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z">
    </path>
  </svg>
</div>


<div class="main-content">
  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <h1 class="hero-title">Selamat Datang di GuestZone</h1>
      <p class="hero-subtitle">Sistem manajemen tamu digital yang modern dan efisien</p>
      
      <div class="loading-dots">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
      </div>
      
      <a href="/buku_tamu/tamu/input_tamu.php" class="btn-gradient">
        <i class="fas fa-edit"></i>
        Mulai Catat Tamu
      </a>
    </div>
  </section>

  <!-- Statistics Cards -->
  <div class="container">
    <div class="row g-4 animate-on-scroll">
      <!-- Tamu Hari Ini -->
      <div class="col-lg-4 col-md-6">
        <div class="stat-card text-center p-4">
          <i class="fas fa-calendar-day stat-icon" style="color: var(--primary-pink);"></i>
          <div class="stat-header">Tamu Hari Ini</div>
          <?php
            $today = date('Y-m-d');
            $q_today = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM tamu WHERE DATE(tanggal)='$today'");
            $today_count = mysqli_fetch_assoc($q_today)['jml'] ?? 0;
          ?>
          <div class="stat-number"><?= $today_count ?></div>
          <div class="progress">
            <div class="progress-bar" style="width: <?= min(100, $today_count * 5) ?>%;"></div>
          </div>
        </div>
      </div>

      <!-- Tamu Bulan Ini -->
      <div class="col-lg-4 col-md-6">
        <div class="stat-card text-center p-4">
          <i class="fas fa-calendar-alt stat-icon" style="color: var(--primary-blue);"></i>
          <div class="stat-header">Tamu Bulan Ini</div>
          <?php
            $month = date('m');
            $year  = date('Y');
            $q_month = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM tamu WHERE MONTH(tanggal)='$month' AND YEAR(tanggal)='$year'");
            $month_count = mysqli_fetch_assoc($q_month)['jml'] ?? 0;
          ?>
          <div class="stat-number"><?= $month_count ?></div>
          <div class="progress">
            <div class="progress-bar" style="width: <?= min(100, $month_count / 10) ?>%;"></div>
          </div>
        </div>
      </div>

      <!-- Rata-rata Per Hari -->
      <div class="col-lg-4 col-md-6">
        <div class="stat-card text-center p-4">
          <i class="fas fa-chart-line stat-icon" style="color: var(--light-blue);"></i>
          <div class="stat-header">Rata-rata Per Hari</div>
          <?php
            $q_all = mysqli_query($koneksi, "SELECT COUNT(*) as jml, MIN(DATE(tanggal)) as first FROM tamu");
            $all = mysqli_fetch_assoc($q_all);
            $total = $all['jml'] ?? 0;
            $first_date = $all['first'] ?? date('Y-m-d');
            $days = max(1, (strtotime(date('Y-m-d')) - strtotime($first_date)) / 86400 + 1);
            $avg = round($total / $days);
          ?>
          <div class="stat-number"><?= $avg ?></div>
          <div class="progress">
            <div class="progress-bar" style="width: <?= min(100, $avg * 10) ?>%;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart Section -->
  <div class="container">
    <div class="chart-container animate-on-scroll">
      <h4 class="chart-title">
        <i class="fas fa-chart-area me-2"></i>
        Grafik Kunjungan Tamu Hari Ini
      </h4>
      <canvas id="tamuChart" style="max-height: 400px;"></canvas>
    </div>
  </div>

  <!-- Clock and Schedule Section -->
  <div class="container">
    <div class="clock-card animate-on-scroll">
      <div class="row align-items-center">
        <div class="col-lg-6 text-center">
          <div class="live-clock mx-auto" id="clock">00:00:00</div>
          <div class="mt-3">
            <h5 style="color: var(--primary-pink);">Waktu Real-time</h5>
            <p style="color: rgba(255,255,255,0.8);" id="date">Loading...</p>
          </div>
        </div>
        <div class="col-lg-6">
          <h4 style="color: var(--primary-blue); margin-bottom: 30px;">
            <i class="fas fa-clock me-2"></i>Jadwal Kunjungan Ideal
          </h4>
          <div class="schedule-list">
            <div class="schedule-item d-flex align-items-center mb-3 p-3" style="background: rgba(255,255,255,0.1); border-radius: 15px;">
              <i class="fas fa-sun" style="color: #FFD700; font-size: 1.5rem; margin-right: 15px;"></i>
              <div>
                <strong>08:00 - 10:00</strong>
                <br><small style="opacity: 0.8;">Jam Kerja Pagi</small>
              </div>
            </div>
            <div class="schedule-item d-flex align-items-center mb-3 p-3" style="background: rgba(255,255,255,0.1); border-radius: 15px;">
              <i class="fas fa-sun" style="color: #FF6B35; font-size: 1.5rem; margin-right: 15px;"></i>
              <div>
                <strong>13:00 - 15:00</strong>
                <br><small style="opacity: 0.8;">Jam Kerja Siang</small>
              </div>
            </div>
            <div class="schedule-item d-flex align-items-center mb-3 p-3" style="background: rgba(255,255,255,0.1); border-radius: 15px;">
              <i class="fas fa-moon" style="color: #4A90E2; font-size: 1.5rem; margin-right: 15px;"></i>
              <div>
                <strong>15:30 - 17:00</strong>
                <br><small style="opacity: 0.8;">Jam Kerja Sore</small>
              </div>
            </div>
          </div>
          <a href="tamu.php" class="btn-gradient mt-3">
            <i class="fas fa-list me-2"></i>Lihat Semua Tamu
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Guests Table -->
  <div class="container">
    <div class="table-container animate-on-scroll">
      <h4 class="text-center mb-4" style="color: var(--primary-pink);">
        <i class="fas fa-users me-2"></i>Tamu Terbaru Hari Ini
      </h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th><i class="fas fa-user me-2"></i>Nama</th>
              <th><i class="fas fa-envelope me-2"></i>Email</th>
              <th><i class="fas fa-phone me-2"></i>No HP</th>
              <th><i class="fas fa-briefcase me-2"></i>Keperluan</th>
              <th><i class="fas fa-clock me-2"></i>Waktu</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($tamu_hari_ini && mysqli_num_rows($tamu_hari_ini) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($tamu_hari_ini)): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar me-3" style="width: 40px; height: 40px; background: linear-gradient(45deg, var(--primary-pink), var(--primary-blue)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        <?= strtoupper(substr(htmlspecialchars($row['nama']), 0, 1)) ?>
                      </div>
                      <div>
                        <strong><?= htmlspecialchars($row['nama']) ?></strong>
                      </div>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['no_hp']) ?></td>
                  <td>
                    <span class="badge" style="background: linear-gradient(45deg, var(--primary-pink), var(--primary-blue)); padding: 8px 12px; border-radius: 15px;">
                      <?= htmlspecialchars($row['keperluan']) ?>
                    </span>
                  </td>
                  <td>
                    <div class="time-badge" style="background: rgba(255,255,255,0.1); padding: 5px 10px; border-radius: 10px; display: inline-block;">
                      <i class="fas fa-clock me-1"></i>
                      <?= date('H:i', strtotime($row['tanggal'])) ?>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center py-5">
                  <div style="opacity: 0.6;">
                    <i class="fas fa-inbox fa-3x mb-3" style="color: var(--primary-pink);"></i>
                    <p>Belum ada tamu yang berkunjung hari ini</p>
                    <a href="/buku_tamu/tamu/input_tamu.php" class="btn-gradient btn-sm">
                      <i class="fas fa-plus me-1"></i>Tambah Tamu
                    </a>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="container mb-5">
    <div class="glass-card p-4 text-center animate-on-scroll">
      <h4 style="color: var(--primary-pink); margin-bottom: 30px;">
        <i class="fas fa-bolt me-2"></i>Aksi Cepat
      </h4>
      <div class="row g-3">
        <div class="col-lg-3 col-md-6">
          <a href="tamu.php" class="btn btn-outline-light w-100" style="border-radius: 15px; padding: 15px; transition: all 0.3s ease;">
            <i class="fas fa-eye fa-2x mb-2 d-block"></i>
            <span>Lihat Semua Tamu</span>
          </a>
        </div>
        <div class="col-lg-3 col-md-6">
          <a href="rekap_tamu.php" class="btn btn-outline-light w-100" style="border-radius: 15px; padding: 15px; transition: all 0.3s ease;">
            <i class="fas fa-clipboard-list fa-2x mb-2 d-block"></i>
            <span>Rekap Kehadiran</span>
          </a>
        </div>
        <div class="col-lg-3 col-md-6">
          <a href="laporan.php" class="btn btn-outline-light w-100" style="border-radius: 15px; padding: 15px; transition: all 0.3s ease;">
            <i class="fas fa-file-download fa-2x mb-2 d-block"></i>
            <span>Download Laporan</span>
          </a>
        </div>
        <div class="col-lg-3 col-md-6">
          <a href="admin.php" class="btn btn-outline-light w-100" style="border-radius: 15px; padding: 15px; transition: all 0.3s ease;">
            <i class="fas fa-cogs fa-2x mb-2 d-block"></i>
            <span>Pengaturan</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

// Logout confirmation
const logoutBtn = document.getElementById('logoutBtn');
logoutBtn.addEventListener('click', function(event) {
  event.preventDefault();
  if (confirm('Apakah Anda yakin ingin logout?')) {
    window.location.href = this.href;
  }
});

// Clock functionality
function updateClock() {
  const now = new Date();
  
  const hours = now.getHours().toString().padStart(2, '0');
  const minutes = now.getMinutes().toString().padStart(2, '0');
  const seconds = now.getSeconds().toString().padStart(2, '0');
  const clock = `${hours}:${minutes}:${seconds}`;
  
  const options = { 
    weekday: 'long', 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric' 
  };
  const date = now.toLocaleDateString('id-ID', options);
  
  document.getElementById('clock').textContent = clock;
  document.getElementById('date').textContent = date;
}

setInterval(updateClock, 1000);
updateClock();

// Chart implementation
const ctx = document.getElementById('tamuChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: [...Array(24).keys()].map(i => `${i.toString().padStart(2, '0')}:00`),
    datasets: [{
      label: 'Jumlah Tamu',
      data: <?= json_encode(array_values($jumlah_per_jam)) ?>,
      borderColor: 'rgba(255, 158, 196, 1)',
      backgroundColor: 'rgba(255, 158, 196, 0.1)',
      tension: 0.4,
      fill: true,
      pointRadius: 6,
      pointHoverRadius: 8,
      pointBackgroundColor: 'rgba(138, 182, 255, 1)',
      pointBorderColor: 'rgba(255, 255, 255, 1)',
      pointBorderWidth: 2,
      borderWidth: 3
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { 
        display: false
      },
      tooltip: {
        backgroundColor: 'rgba(0, 0, 0, 0.8)',
        titleColor: '#ff9ec4',
        bodyColor: 'white',
        borderColor: 'rgba(255, 158, 196, 0.5)',
        borderWidth: 1,
        cornerRadius: 10,
        displayColors: false
      }
    },
    scales: {
      y: { 
        beginAtZero: true, 
        ticks: { 
          stepSize: 1,
          color: 'rgba(255, 255, 255, 0.8)'
        },
        grid: {
          color: 'rgba(255, 255, 255, 0.1)'
        }
      },
      x: { 
        ticks: { 
          color: 'rgba(255, 255, 255, 0.8)'
        },
        grid: {
          color: 'rgba(255, 255, 255, 0.1)'
        }
      }
    },
    elements: {
      line: {
        tension: 0.4
      }
    },
    interaction: {
      intersect: false,
      mode: 'index'
    }
  }
});

// Scroll animations
const animateOnScrollElements = document.querySelectorAll('.animate-on-scroll');

const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('animated');
    }
  });
}, observerOptions);

animateOnScrollElements.forEach(element => {
  observer.observe(element);
});

// Enhanced button hover effects
document.querySelectorAll('.btn-outline-light').forEach(btn => {
  btn.addEventListener('mouseenter', function() {
    this.style.background = 'rgba(255, 158, 196, 0.2)';
    this.style.borderColor = 'rgba(255, 158, 196, 0.5)';
    this.style.transform = 'translateY(-2px)';
  });
  
  btn.addEventListener('mouseleave', function() {
    this.style.background = '';
    this.style.borderColor = '';
    this.style.transform = '';
  });
});

// Progress bar animation on scroll
const progressBars = document.querySelectorAll('.progress-bar');
const progressObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const progressBar = entry.target;
      const width = progressBar.style.width;
      progressBar.style.width = '0%';
      setTimeout(() => {
        progressBar.style.width = width;
      }, 200);
    }
  });
}, { threshold: 0.5 });

progressBars.forEach(bar => {
  progressObserver.observe(bar);
});

// Add loading state for buttons
document.querySelectorAll('.btn-gradient').forEach(btn => {
  btn.addEventListener('click', function(e) {
    if (this.href && !this.href.includes('#')) {
      const originalText = this.innerHTML;
      this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
      this.style.pointerEvents = 'none';
      
      setTimeout(() => {
        this.innerHTML = originalText;
        this.style.pointerEvents = '';
      }, 1000);
    }
  });
});

// Add parallax effect to background
window.addEventListener('scroll', () => {
  const scrolled = window.pageYOffset;
  const parallax = document.querySelector('body::before');
  const speed = scrolled * 0.5;
});

console.log('🌸 GuestZone Dashboard loaded successfully!');
</script>

</body>
</html>
<?php include 'footer.php'; ?>