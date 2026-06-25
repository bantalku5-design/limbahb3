<?php
// Karena login.php di-include dari index.php, maka config.php (dan $conn) sudah aktif.

// 1. Auto-create database users jika belum ada
if (isset($conn)) {
  $check = $conn->query("SHOW TABLES LIKE 'users'");
  if ($check && $check->num_rows == 0) {
    $conn->query("CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            nama_lengkap VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    // Buat user default
    $conn->query("INSERT INTO users (username, password, nama_lengkap) VALUES ('admin', MD5('admin123'), 'Administrator')");
  }
}

// 2. Proses Submit Login
$login_error = '';
if (isset($_POST['submit_login'])) {
  $username = trim($_POST['username']);
  $password = md5($_POST['password']);

  $stmt = $conn->prepare("SELECT id, nama_lengkap FROM users WHERE username=? AND password=?");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Daftarkan sesi
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    // Refresh halaman (akan otomatis masuk ke index.php dashboard)
    echo "<script>window.location.href='index.php';</script>";
    exit;
  } else {
    $login_error = "Username atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistem Penyimpanan Limbah B3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      border: none;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
    }
  </style>
</head>

<body>
  <div class="card login-card p-4">
    <div class="text-center mb-4">
      <!-- Logo PT Badak NGL -->
      <img src="pt_pertamina_pt_badak_ngl_logo.jfif" alt="Logo PT Badak NGL" height="70" class="mb-3 rounded shadow-sm">
      <h4 class="fw-bold text-dark mb-0">Limbah B3 Control</h4>
      <small class="text-muted">Silakan login untuk mengakses sistem</small>
    </div>

    <!-- Pesan Error Flash / Login -->
    <?php if ($login_error != ''): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $login_error ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <?php if (function_exists('showFlash')) {
      showFlash();
    } ?>

    <form action="" method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <input type="text" name="username" class="form-control" required placeholder="Masukkan username" autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
      </div>
      <button type="submit" name="submit_login" class="btn btn-success w-100 fw-bold py-2">Masuk</button>
    </form>
    <div class="text-center mt-3">
      <small class="text-muted">&copy; <?= date('Y') ?> PT Badak NGL</small>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>