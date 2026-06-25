<?php
// Memulai sesi untuk flash messages
session_start();

// Konfigurasi Database
$host = 'localhost';
$user = 'root'; // Sesuaikan dengan username DB Anda
$pass = '';     // Sesuaikan dengan password DB Anda
$db   = 'db_limbah_b3';

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
  die("Koneksi Database Gagal: " . $conn->connect_error);
}

// Fungsi utilitas untuk notifikasi (Flash Message)
function setFlash($msg, $type = 'success')
{
  $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function showFlash()
{
  if (isset($_SESSION['flash'])) {
    echo '<div class="alert alert-' . $_SESSION['flash']['type'] . ' alert-dismissible fade show" role="alert">
                ' . $_SESSION['flash']['msg'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    unset($_SESSION['flash']);
  }
}
