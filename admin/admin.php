<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: loginbuku.php");
    exit();
}

// Handle toggle level request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_id'])) {
    $toggle_id = intval($_POST['toggle_id']);
    // Get current level
    $result = mysqli_query($koneksi, "SELECT level FROM admin WHERE id = $toggle_id");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $current_level = strtolower(trim($row['level']));
        // Toggle level
        $new_level = ($current_level === 'on') ? 'off' : 'on';
        // Update level in database
        $update_result = mysqli_query($koneksi, "UPDATE admin SET level = '$new_level' WHERE id = $toggle_id");
        if (!$update_result) {
            $_SESSION['toggle_error'] = "Gagal mengubah status level admin.";
        } else {
            $_SESSION['toggle_success'] = "Status level admin berhasil diubah menjadi '$new_level'.";
        }
    } else {
        $_SESSION['toggle_error'] = "Admin tidak ditemukan.";
    }
    // Redirect to avoid form resubmission
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin - Buku Tamu</title>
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

/* Interactive Controls */
.controls-panel {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 20px;
  padding: 20px;
  margin-bottom: 30px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.search-container {
  position: relative;
  margin-bottom: 20px;
}

.search-input {
  background: rgba(255, 255, 255, 0.9);
  border: 2px solid transparent;
  border-radius: 50px;
  padding: 12px 50px 12px 20px;
  width: 100%;
  font-size: 16px;
  color: #333;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.search-input:focus {
  outline: none;
  border-color: #ff9ec4;
  box-shadow: 0 0 20px rgba(255, 158, 196, 0.3);
  transform: scale(1.02);
}

.search-icon {
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: #ff9ec4;
  font-size: 18px;
}

.filter-buttons {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.filter-btn {
  background: linear-gradient(135deg, #ff9ec4, #8ab6ff);
  border: none;
  color: white;
  padding: 8px 20px;
  border-radius: 25px;
  font-weight: 500;
  transition: all 0.3s ease;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}

.filter-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  transition: left 0.5s;
}

.filter-btn:hover::before {
  left: 100%;
}

.filter-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(255, 158, 196, 0.4);
}

.filter-btn.active {
  background: linear-gradient(135deg, #ff5e9c, #6a94f0);
  box-shadow: 0 0 20px rgba(255, 158, 196, 0.5);
}

/* Enhanced Table Styles */
@keyframes shimmer {
  0% {
    background-position: -100% 0;
  }
  100% {
    background-position: 200% 0;
  }
}

.admin-table-container {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  padding: 0;
  overflow: hidden;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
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
  animation: shimmer 8s infinite linear;
  margin: 0;
  color: white;
}

table.table thead th {
  background: linear-gradient(90deg, #ff9ec4, #8ab6ff);
  text-shadow: 1px 1px 2px #87ceeb;
  padding: 18px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  position: relative;
}

table.table thead th::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 2px;
  background: linear-gradient(90deg, transparent, white, transparent);
  animation: headerGlow 3s ease-in-out infinite;
}

@keyframes headerGlow {
  0%, 100% { opacity: 0.3; }
  50% { opacity: 1; }
}

table.table tbody tr {
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  cursor: pointer;
}

table.table tbody tr:hover {
  background: linear-gradient(90deg, rgba(255, 158, 196, 0.3), rgba(138, 182, 255, 0.3));
  transform: scale(1.02) translateY(-2px);
  box-shadow: 0 8px 25px rgba(255, 158, 196, 0.2);
}

table.table tbody td {
  vertical-align: middle;
  text-shadow: 0 0 3px rgba(0, 0, 0, 0.5);
  padding: 20px 18px;
  position: relative;
}

/* Admin Card Style for rows */
table.table tbody tr {
  position: relative;
  overflow: hidden;
}

table.table tbody tr::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
  transition: left 0.6s ease;
}

table.table tbody tr:hover::before {
  left: 100%;
}

/* Enhanced Status Badges */
.status-badge {
  padding: 8px 16px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 1px;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.3s ease;
}

.status-badge.status-on {
  background: linear-gradient(45deg, #00ff87, #60efff);
  color: #003d47;
  box-shadow: 0 0 20px rgba(0, 255, 135, 0.3);
}

.status-badge.status-off {
  background: linear-gradient(45deg, #ff6b6b, #ffa726);
  color: white;
  box-shadow: 0 0 20px rgba(255, 107, 107, 0.3);
}

.status-badge::before {
  content: '';
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: currentColor;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.5; transform: scale(1.2); }
}

/* Enhanced Action Buttons */
.action-buttons {
  display: flex;
  gap: 10px;
  justify-content: center;
}

.btn-toggle {
  background: linear-gradient(45deg, #667eea, #764ba2);
  border: none;
  color: white;
  padding: 10px 20px;
  border-radius: 25px;
  font-weight: 500;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-toggle::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  transition: left 0.5s;
}

.btn-toggle:hover {
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
  background: linear-gradient(45deg, #764ba2, #667eea);
}

.btn-toggle:hover::before {
  left: 100%;
}

.btn-detail {
  background: linear-gradient(45deg, #ff9ec4, #8ab6ff);
  border: none;
  color: white;
  padding: 10px 15px;
  border-radius: 50%;
  transition: all 0.3s ease;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(255, 158, 196, 0.3);
}

.btn-detail:hover {
  transform: rotate(360deg) scale(1.1);
  box-shadow: 0 8px 25px rgba(255, 158, 196, 0.5);
}

/* Loading Animation */
.loading-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
}

.loading-overlay.active {
  opacity: 1;
  visibility: visible;
}

.loading-spinner {
  width: 50px;
  height: 50px;
  border: 3px solid rgba(255, 158, 196, 0.3);
  border-top: 3px solid #ff9ec4;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* No Results Message */
.no-results {
  text-align: center;
  padding: 60px 20px;
  color: rgba(255, 255, 255, 0.7);
}

.no-results i {
  font-size: 4rem;
  margin-bottom: 20px;
  color: rgba(255, 158, 196, 0.5);
}

/* Stats Cards */
.stats-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: linear-gradient(135deg, rgba(255, 158, 196, 0.2), rgba(138, 182, 255, 0.2));
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 15px;
  padding: 20px;
  text-align: center;
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(255, 158, 196, 0.2);
}

.stat-value {
  font-size: 2.5rem;
  font-weight: bold;
  color: white;
  text-shadow: 0 0 10px rgba(255, 158, 196, 0.5);
}

.stat-label {
  font-size: 0.9rem;
  color: rgba(255, 255, 255, 0.8);
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* Live gradient animation for Registrasi Admin button */
a.btn-primary.mb-3 {
  background: linear-gradient(270deg, #ff9ec4, #8ab6ff, #ff9ec4);
  background-size: 600% 600%;
  animation: gradientAnimation 8s ease infinite;
  color: white !important;
  font-weight: 600;
  box-shadow: 0 4px 15px rgba(255, 158, 196, 0.6);
  border: none;
  transition: box-shadow 0.3s ease;
  padding: 12px 30px;
  border-radius: 25px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

a.btn-primary.mb-3:hover, a.btn-primary.mb-3:focus {
  box-shadow: 0 8px 30px rgba(255, 158, 196, 0.8);
  color: white !important;
  text-decoration: none;
  transform: translateY(-2px);
}

@keyframes gradientAnimation {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

.gradient-shadow-text {
  position: relative;
  font-size: 3rem;
  font-weight: bold;
  text-transform: uppercase;
  color: white;
  z-index: 1;
  margin-bottom: 30px;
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

/* Modal Styles */
.modal-content {
  background: linear-gradient(135deg, rgba(255, 158, 196, 0.95), rgba(138, 182, 255, 0.95));
  backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 20px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.modal-header {
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.modal-title {
  color: white;
  text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
}

.btn-close {
  filter: invert(1);
}

/* Responsive Design */
@media (max-width: 768px) {
  .controls-panel {
    padding: 15px;
  }
  
  .filter-buttons {
    justify-content: center;
  }
  
  .stats-container {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .action-buttons {
    flex-direction: column;
    align-items: center;
  }
  
  table.table tbody td {
    padding: 15px 10px;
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

  <div class="main-content">
    <h1 class="gradient-shadow-text" data-text="Admin Management">Admin Management</h1>
    
    <!-- Stats Cards -->
    <div class="stats-container">
      <?php
      $current_admin_id = intval($_SESSION['admin_id']);
      
      // Get statistics
      $total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM admin WHERE id != $current_admin_id");
      $total_admins = mysqli_fetch_assoc($total_query)['total'];
      
      $active_query = mysqli_query($koneksi, "SELECT COUNT(*) as active FROM admin WHERE id != $current_admin_id AND level = 'on'");
      $active_admins = mysqli_fetch_assoc($active_query)['active'];
      
      $inactive_query = mysqli_query($koneksi, "SELECT COUNT(*) as inactive FROM admin WHERE id != $current_admin_id AND level = 'off'");
      $inactive_admins = mysqli_fetch_assoc($inactive_query)['inactive'];
      ?>
      
      <div class="stat-card">
        <div class="stat-value"><?php echo $total_admins; ?></div>
        <div class="stat-label">Total Admins</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?php echo $active_admins; ?></div>
        <div class="stat-label">Active</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?php echo $inactive_admins; ?></div>
        <div class="stat-label">Inactive</div>
      </div>
    </div>

    <a href="register_admin.php" class="btn btn-primary mb-3">
      <i class="fas fa-user-plus me-2"></i>Registrasi Admin
    </a>
    
    <!-- Interactive Controls Panel -->
    <div class="controls-panel">
      <div class="search-container">
        <input type="text" id="searchInput" class="search-input" placeholder="Cari admin berdasarkan username...">
        <i class="fas fa-search search-icon"></i>
      </div>
      
      <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">
          <i class="fas fa-users me-1"></i> Semua
        </button>
        <button class="filter-btn" data-filter="on">
          <i class="fas fa-toggle-on me-1"></i> Aktif
        </button>
        <button class="filter-btn" data-filter="off">
          <i class="fas fa-toggle-off me-1"></i> Nonaktif
        </button>
      </div>
    </div>
    
    <!-- Enhanced Table Container -->
    <div class="admin-table-container position-relative">
      <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
      </div>
      
      <table class="table" id="adminTable">
        <thead>
          <tr>
            <th><i class="fas fa-hashtag me-2"></i>No</th>
            <th><i class="fas fa-user me-2"></i>Username</th>
            <th><i class="fas fa-toggle-on me-2"></i>Status</th>
            <th><i class="fas fa-cogs me-2"></i>Actions</th>
          </tr>
        </thead>
        <tbody id="adminTableBody">
          <?php
          // Pagination settings
          $limit = 5;
          $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
          $offset = ($page - 1) * $limit;
          
          // Get total records
          $count_query = "SELECT COUNT(*) as total FROM admin WHERE id != $current_admin_id";
          $count_result = mysqli_query($koneksi, $count_query);
          $total_records = mysqli_fetch_assoc($count_result)['total'];
          $total_pages = ceil($total_records / $limit);
          
          // Get paginated data
          $query = "SELECT * FROM admin WHERE id != $current_admin_id LIMIT $limit OFFSET $offset";
          $result = mysqli_query($koneksi, $query);
          
          if ($result && mysqli_num_rows($result) > 0) {
              $row_number = $offset + 1;
              while ($admin = mysqli_fetch_assoc($result)) {
                  $level_class = strtolower(trim($admin['level'])) === 'on' ? 'status-on' : 'status-off';
                  $level_icon = strtolower(trim($admin['level'])) === 'on' ? 'fas fa-check-circle' : 'fas fa-times-circle';
                  $level_text = strtolower(trim($admin['level'])) === 'on' ? 'Active' : 'Inactive';
                  $button_label = strtolower(trim($admin['level'])) === 'on' ? 'Turn Off' : 'Turn On';
                  $button_icon = strtolower(trim($admin['level'])) === 'on' ? 'fas fa-toggle-off' : 'fas fa-toggle-on';
                  
                  echo "<tr class='admin-row' data-username='" . htmlspecialchars($admin['username']) . "' data-level='" . htmlspecialchars($admin['level']) . "'>";
                  echo "<td><span class='row-number'>" . $row_number . "</span></td>";
                  echo "<td>";
                  echo "<div class='d-flex align-items-center'>";
                  echo "<div class='admin-avatar me-3'>";
                  echo "<i class='fas fa-user-circle fa-2x' style='color: #ff9ec4;'></i>";
                  echo "</div>";
                  echo "<div>";
                  echo "<div class='admin-username'>" . htmlspecialchars($admin['username']) . "</div>";
                  echo "<small class='text-muted'>ID: " . htmlspecialchars($admin['id']) . "</small>";
                  echo "</div>";
                  echo "</div>";
                  echo "</td>";
                  echo "<td>";
                  echo "<span class='status-badge $level_class'>";
                  echo "<i class='$level_icon'></i> $level_text";
                  echo "</span>";
                  echo "</td>";
                  echo "<td>";
                  echo "<div class='action-buttons'>";
                  echo "<button class='btn-detail' onclick='showAdminDetail(" . json_encode($admin) . ")' title='View Details'>";
                  echo "<i class='fas fa-eye'></i>";
                  echo "</button>";
                  echo "<form method='POST' style='margin:0; display: inline;' onsubmit=\"return confirmToggle('" . htmlspecialchars($admin['username']) . "', '$level_text');\">";
                  echo "<input type='hidden' name='toggle_id' value='" . htmlspecialchars($admin['id']) . "' />";
                  echo "<button type='submit' class='btn-toggle' title='Toggle Status'>";
                  echo "<i class='$button_icon me-1'></i> $button_label";
                  echo "</button>";
                  echo "</form>";
                  echo "</div>";
                  echo "</td>";
                  echo "</tr>";
                  $row_number++;
              }
          } else {
              echo "<tr class='no-data-row'>";
              echo "<td colspan='4'>";
              echo "<div class='no-results'>";
              echo "<i class='fas fa-users-slash'></i>";
              echo "<h4>No Admin Data Found</h4>";
              echo "<p>Belum ada data admin yang tersedia</p>";
              echo "</div>";
              echo "</td>";
              echo "</tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
    
    <!-- Enhanced Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Page navigation" class="mt-4">
      <ul class="pagination justify-content-center">
        <!-- Previous Button -->
        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
          <a class="page-link" href="?page=<?php echo $page - 1; ?>" tabindex="-1">
            <i class="fas fa-chevron-left"></i> Previous
          </a>
        </li>
        
        <!-- Page Numbers -->
        <?php
        $start_page = max(1, $page - 2);
        $end_page = min($total_pages, $page + 2);
        
        if ($start_page > 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
            if ($start_page > 2) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }
        
        for ($i = $start_page; $i <= $end_page; $i++):
        ?>
          <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; 
        
        if ($end_page < $total_pages) {
            if ($end_page < $total_pages - 1) {
                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a></li>';
        }
        ?>
        
        <!-- Next Button -->
        <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
          <a class="page-link" href="?page=<?php echo $page + 1; ?>">
            Next <i class="fas fa-chevron-right"></i>
          </a>
        </li>
      </ul>
    </nav>
    
    <!-- Pagination Info -->
    <div class="text-center mt-3">
      <small class="text-light">
        <i class="fas fa-info-circle me-1"></i>
        Menampilkan <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $total_records); ?> dari <?php echo $total_records; ?> data admin
      </small>
    </div>
    <?php endif; ?>
  </div>

<!-- Admin Detail Modal -->
<div class="modal fade" id="adminDetailModal" tabindex="-1" aria-labelledby="adminDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="adminDetailModalLabel">
          <i class="fas fa-user-circle me-2"></i>Detail Admin
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="adminDetailContent">
        <!-- Content will be populated by JavaScript -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i>Close
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Success/Error Notifications -->
<?php if (isset($_SESSION['toggle_success'])): ?>
<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 100px; right: 20px; z-index: 9999; min-width: 300px;">
  <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['toggle_success']; ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['toggle_success']); endif; ?>

<?php if (isset($_SESSION['toggle_error'])): ?>
<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 100px; right: 20px; z-index: 9999; min-width: 300px;">
  <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['toggle_error']; ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['toggle_error']); endif; ?>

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

// Search functionality
const searchInput = document.getElementById('searchInput');
const adminRows = document.querySelectorAll('.admin-row');

searchInput.addEventListener('input', function() {
  const searchTerm = this.value.toLowerCase();
  const loadingOverlay = document.getElementById('loadingOverlay');
  
  // Show loading animation
  loadingOverlay.classList.add('active');
  
  setTimeout(() => {
    let hasResults = false;
    
    adminRows.forEach(row => {
      const username = row.dataset.username.toLowerCase();
      if (username.includes(searchTerm)) {
        row.style.display = '';
        hasResults = true;
        // Add highlight effect
        row.style.animation = 'none';
        setTimeout(() => {
          row.style.animation = 'searchHighlight 0.5s ease';
        }, 10);
      } else {
        row.style.display = 'none';
      }
    });
    
    // Show no results message if needed
    const noDataRow = document.querySelector('.no-data-row');
    if (!hasResults && searchTerm !== '') {
      if (!document.querySelector('.no-search-results')) {
        const tbody = document.getElementById('adminTableBody');
        const noResultsRow = document.createElement('tr');
        noResultsRow.className = 'no-search-results';
        noResultsRow.innerHTML = `
          <td colspan="4">
            <div class="no-results">
              <i class="fas fa-search"></i>
              <h4>No Results Found</h4>
              <p>Tidak ada admin yang ditemukan dengan kata kunci "<strong>${searchTerm}</strong>"</p>
            </div>
          </td>
        `;
        tbody.appendChild(noResultsRow);
      }
    } else {
      const noSearchResults = document.querySelector('.no-search-results');
      if (noSearchResults) {
        noSearchResults.remove();
      }
    }
    
    // Hide loading animation
    loadingOverlay.classList.remove('active');
  }, 300);
});

// Filter functionality
const filterButtons = document.querySelectorAll('.filter-btn');

filterButtons.forEach(button => {
  button.addEventListener('click', function() {
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    // Update active button
    filterButtons.forEach(btn => btn.classList.remove('active'));
    this.classList.add('active');
    
    const filter = this.dataset.filter;
    
    // Show loading animation
    loadingOverlay.classList.add('active');
    
    setTimeout(() => {
      let hasResults = false;
      
      adminRows.forEach(row => {
        const level = row.dataset.level.toLowerCase().trim();
        
        if (filter === 'all' || level === filter) {
          row.style.display = '';
          hasResults = true;
          // Add filter effect
          row.style.transform = 'scale(0.95)';
          setTimeout(() => {
            row.style.transform = 'scale(1)';
          }, 100);
        } else {
          row.style.display = 'none';
        }
      });
      
      // Remove any existing no-search-results
      const noSearchResults = document.querySelector('.no-search-results');
      if (noSearchResults) {
        noSearchResults.remove();
      }
      
      // Hide loading animation
      loadingOverlay.classList.remove('active');
    }, 300);
  });
});

// Admin detail modal
function showAdminDetail(admin) {
  const modal = new bootstrap.Modal(document.getElementById('adminDetailModal'));
  const content = document.getElementById('adminDetailContent');
  
  const statusClass = admin.level.toLowerCase().trim() === 'on' ? 'status-on' : 'status-off';
  const statusIcon = admin.level.toLowerCase().trim() === 'on' ? 'fas fa-check-circle' : 'fas fa-times-circle';
  const statusText = admin.level.toLowerCase().trim() === 'on' ? 'Active' : 'Inactive';
  
  content.innerHTML = `
    <div class="text-center mb-4">
      <div class="admin-avatar-large mb-3">
        <i class="fas fa-user-circle fa-5x" style="color: #ff9ec4;"></i>
      </div>
      <h4 class="text-white">${admin.username}</h4>
      <span class="status-badge ${statusClass}">
        <i class="${statusIcon}"></i> ${statusText}
      </span>
    </div>
    
    <div class="row">
      <div class="col-md-6">
        <div class="detail-item mb-3">
          <label class="detail-label">Admin ID</label>
          <div class="detail-value">${admin.id}</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="detail-item mb-3">
          <label class="detail-label">Username</label>
          <div class="detail-value">${admin.username}</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="detail-item mb-3">
          <label class="detail-label">Level Status</label>
          <div class="detail-value">${admin.level}</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="detail-item mb-3">
          <label class="detail-label">Account Type</label>
          <div class="detail-value">Administrator</div>
        </div>
      </div>
    </div>
    
    <div class="mt-4 text-center">
      <small class="text-light">
        <i class="fas fa-info-circle me-1"></i>
        Detail informasi admin sistem
      </small>
    </div>
  `;
  
  modal.show();
}

// Enhanced confirmation dialog
function confirmToggle(username, currentStatus) {
  const newStatus = currentStatus === 'Active' ? 'nonaktif' : 'aktif';
  const icon = currentStatus === 'Active' ? '🔴' : '🟢';
  
  return confirm(`${icon} Konfirmasi Perubahan Status\n\nApakah Anda yakin ingin mengubah status admin "${username}" menjadi ${newStatus}?\n\nPerubahan ini akan langsung berlaku dan mempengaruhi akses admin tersebut ke sistem.`);
}

// Logout confirmation
const logoutBtn = document.getElementById('logoutBtn');
logoutBtn.addEventListener('click', function(event) {
  event.preventDefault();
  if (confirm('🚪 Konfirmasi Logout\n\nApakah Anda yakin ingin keluar dari sistem?\n\nAnda perlu login kembali untuk mengakses halaman ini.')) {
    window.location.href = this.href;
  }
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
  @keyframes searchHighlight {
    0% { background: rgba(255, 158, 196, 0.3); }
    100% { background: transparent; }
  }
  
  .detail-label {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.7);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
    display: block;
  }
  
  .detail-value {
    color: white;
    font-weight: 500;
    background: rgba(255, 255, 255, 0.1);
    padding: 8px 12px;
    border-radius: 8px;
    border-left: 3px solid #ff9ec4;
  }
  
  .admin-avatar-large {
    animation: avatarPulse 2s ease-in-out infinite;
  }
  
  @keyframes avatarPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
  }
  
  .pagination .page-link {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    margin: 0 2px;
    border-radius: 8px;
    transition: all 0.3s ease;
  }
  
  .pagination .page-link:hover {
    background: linear-gradient(45deg, #ff9ec4, #8ab6ff);
    border-color: #ff9ec4;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(255, 158, 196, 0.3);
  }
  
  .pagination .page-item.active .page-link {
    background: linear-gradient(45deg, #ff9ec4, #8ab6ff);
    border-color: #ff9ec4;
    box-shadow: 0 0 20px rgba(255, 158, 196, 0.4);
  }
  
  .alert {
    border: none;
    border-radius: 15px;
    backdrop-filter: blur(15px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    animation: slideInRight 0.5s ease;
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
  
  .row-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    background: linear-gradient(45deg, #ff9ec4, #8ab6ff);
    color: white;
    border-radius: 50%;
    font-weight: bold;
    font-size: 14px;
  }
`;
document.head.appendChild(style);

// Auto-hide alerts after 5 seconds
setTimeout(() => {
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    if (alert) {
      const bsAlert = new bootstrap.Alert(alert);
      bsAlert.close();
    }
  });
}, 5000);
</script>

<!-- Auto Cleanup Script -->
<script>
let cleanupInterval;
let lastCleanupTime = null;

function performAutoCleanup() {
    fetch('auto_cleanup_admin.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.deleted_count > 0) {
            showNotification(`🧹 Auto-cleanup: ${data.deleted_count} admin dengan status 'off' telah dihapus`, 'info');
            setTimeout(() => {
                location.reload();
            }, 2000);
        }
        lastCleanupTime = new Date();
        updateCleanupStatus();
    })
    .catch(error => {
        console.error('Error during auto-cleanup:', error);
    });
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

function updateCleanupStatus() {
    const statusElement = document.getElementById('cleanup-status');
    if (statusElement && lastCleanupTime) {
        const now = new Date();
        const diff = Math.floor((now - lastCleanupTime) / 1000);
        statusElement.innerHTML = `
            <small class="text-muted">
                <i class="fas fa-broom me-1"></i>
                Auto-cleanup: ${diff}s ago
            </small>
        `;
    }
}

function startAutoCleanup() {
    performAutoCleanup();
    cleanupInterval = setInterval(performAutoCleanup, 60000);
    setInterval(updateCleanupStatus, 1000);
}

document.addEventListener('DOMContentLoaded', function() {
    startAutoCleanup();
});

window.addEventListener('beforeunload', function() {
    if (cleanupInterval) {
        clearInterval(cleanupInterval);
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Enhanced Status Display -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1000;">
  <div id="cleanup-status" class="mb-2">
    <small class="text-muted">
      <i class="fas fa-broom me-1"></i>
      Auto-cleanup aktif (1 menit)
    </small>
  </div>
  <div class="text-end">
    <small class="text-muted">
      <i class="fas fa-users me-1"></i>
      <?php echo $total_records; ?> total admins
    </small>
  </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>