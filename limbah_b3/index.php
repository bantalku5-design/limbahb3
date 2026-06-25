<?php
require 'config.php';

// Proteksi Halaman Aktif
if (!isset($_SESSION['user_id'])) {
  include 'login.php';
  exit;
}

// Routing sederhana: menentukan halaman mana yang akan dimuat
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Penyimpanan Limbah B3</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome untuk Ikon -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }

    .navbar {
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .card {
      border: none;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      border-radius: 10px;
    }

    @media print {
      .no-print {
        display: none !important;
      }

      body {
        background-color: white;
      }
    }
  </style>
</head>

<body>
  <!-- Navbar (Tidak dicetak saat print label) -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print">
    <div class="container">
      <a class="navbar-brand fw-bold text-warning d-flex align-items-center" href="?page=dashboard">
        <img src="pt_pertamina_pt_badak_ngl_logo.jfif" alt="PT Badak NGL" height="35" class="me-2 bg-white rounded p-1">
        Limbah B3 Control
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item">
            <a class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>" href="?page=dashboard">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $page == 'masuk' ? 'active' : '' ?>" href="?page=masuk">Limbah Masuk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $page == 'keluar' ? 'active' : '' ?>" href="?page=keluar">Limbah Keluar</a>
          </li>
          <li class="nav-item me-lg-3">
            <a class="nav-link <?= $page == 'laporan' ? 'active' : '' ?>" href="?page=laporan">Laporan Data</a>
          </li>
          <!-- Tambahan Menu Kelola User -->
          <li class="nav-item me-lg-3">
            <a class="nav-link <?= $page == 'users' ? 'active' : '' ?>" href="?page=users">Kelola User</a>
          </li>
          <li class="nav-item dropdown border-start ps-lg-3 border-secondary d-none d-lg-block">
            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-user-circle me-1"></i> <?= isset($_SESSION['nama_lengkap']) ? htmlspecialchars($_SESSION['nama_lengkap']) : 'Admin' ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
              <li>
                <a class="dropdown-item text-danger fw-bold" href="action.php?logout=true">
                  <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                </a>
              </li>
            </ul>
          </li>
          <!-- Tampilan Logout untuk Mobile -->
          <li class="nav-item d-lg-none mt-2">
            <a class="nav-link text-danger fw-bold" href="action.php?logout=true"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Konten Utama -->
  <div class="container mt-4">
    <?php showFlash(); ?>

    <?php
    // Memuat halaman berdasarkan parameter GET (Modularitas)
    $allowed_pages = ['dashboard', 'masuk', 'keluar', 'label', 'laporan', 'users'];
    if (in_array($page, $allowed_pages) && file_exists($page . '.php')) {
      include $page . '.php';
    } else {
      echo "<div class='alert alert-danger'>Halaman tidak ditemukan!</div>";
    }
    ?>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>