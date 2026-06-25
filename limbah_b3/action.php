<?php
require 'config.php';

// ===================================================================
// PROSES LOGOUT (PERBAIKAN TOTAL)
// ===================================================================
if (isset($_GET['logout'])) {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }

  // Hapus data spesifik login agar proteksi index.php langsung aktif
  unset($_SESSION['user_id']);
  unset($_SESSION['nama_lengkap']);

  // Set notifikasi sukses untuk ditampilkan di halaman login
  setFlash("Anda telah berhasil logout dari sistem.", "success");

  // Paksa browser kembali ke halaman utama (yang otomatis mengunci ke form login)
  echo "<script>window.location.href='index.php';</script>";
  exit;
}

// ===================================================================
// PROSES TAMBAH USER BARU
// ===================================================================
if (isset($_POST['tambah_user'])) {
  $username = trim($_POST['username']);
  $password = md5($_POST['password']);
  $nama_lengkap = trim($_POST['nama_lengkap']);

  $cek = $conn->prepare("SELECT username FROM users WHERE username=?");
  $cek->bind_param("s", $username);
  $cek->execute();
  $result = $cek->get_result();

  if ($result->num_rows > 0) {
    setFlash("Gagal! Username <b>$username</b> sudah digunakan. Pilih username lain.", "danger");
  } else {
    $insert = $conn->prepare("INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $username, $password, $nama_lengkap);

    if ($insert->execute()) {
      setFlash("User baru bernama <b>$nama_lengkap</b> berhasil ditambahkan.", "success");
    } else {
      setFlash("Terjadi kesalahan sistem saat menambah user.", "danger");
    }
  }

  echo "<script>window.location.href='index.php?page=users';</script>";
  exit;
}

// ===================================================================
// 1. PROSES LIMBAH MASUK
// ===================================================================
if (isset($_POST['tambah_limbah'])) {
  $tanggal_masuk = $_POST['tanggal_masuk'];
  $no_transmital = trim($_POST['no_transmital']);
  $jenis_limbah = $_POST['jenis_limbah'];
  $asal_b3 = $_POST['asal_b3'];
  $jenis_kemasan = $_POST['jenis_kemasan'];
  $lokasi_penyimpanan = $_POST['lokasi_penyimpanan'];
  $berat = (float) $_POST['berat'];

  $petugas = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Sistem';

  // VALIDASI: Cek No Transmital dan Tanggal
  $cek_trans = $conn->prepare("SELECT tanggal_masuk FROM kemasan WHERE no_transmital LIKE CONCAT('%', ?, '%') LIMIT 1");
  $cek_trans->bind_param("s", $no_transmital);
  $cek_trans->execute();
  $res_trans = $cek_trans->get_result();

  if ($res_trans->num_rows > 0) {
    $row_trans = $res_trans->fetch_assoc();
    if ($row_trans['tanggal_masuk'] != $tanggal_masuk) {
      setFlash("Gagal! Nomor Transmital <b>$no_transmital</b> sudah pernah digunakan untuk tanggal <b>" . $row_trans['tanggal_masuk'] . "</b>. Tanggal masuk harus sama!", "danger");
      echo "<script>window.location.href='index.php?page=masuk';</script>";
      exit;
    }
  }

  $stmt = $conn->prepare("SELECT kode_kemasan, asal_b3, no_transmital FROM kemasan WHERE jenis_limbah=? AND jenis_kemasan=? AND status='Belum Penuh' LIMIT 1");
  $stmt->bind_param("ss", $jenis_limbah, $jenis_kemasan);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $kode = $row['kode_kemasan'];

    $asal_baru = $row['asal_b3'];
    if (strpos($asal_baru, $asal_b3) === false) {
      $asal_baru .= ', ' . $asal_b3;
    }

    $trans_baru = $row['no_transmital'];
    if (strpos($trans_baru, $no_transmital) === false) {
      $trans_baru .= ', ' . $no_transmital;
    }

    $update = $conn->prepare("UPDATE kemasan SET berat_ton = berat_ton + ?, asal_b3 = ?, no_transmital = ? WHERE kode_kemasan=?");
    $update->bind_param("dsss", $berat, $asal_baru, $trans_baru, $kode);
    $update->execute();

    setFlash("Berhasil menambahkan <b>$berat Ton</b> ke kemasan <b>$kode</b> yang belum penuh.");
  } else {
    $kode = 'B3-' . date('Ymd-His');

    $insert = $conn->prepare("INSERT INTO kemasan (kode_kemasan, jenis_limbah, asal_b3, jenis_kemasan, lokasi_penyimpanan, tanggal_masuk, no_transmital, berat_ton, diinput_oleh) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insert->bind_param("sssssssds", $kode, $jenis_limbah, $asal_b3, $jenis_kemasan, $lokasi_penyimpanan, $tanggal_masuk, $no_transmital, $berat, $petugas);
    $insert->execute();

    setFlash("Kemasan baru berhasil dibuat dengan kode <b>$kode</b> oleh petugas <b>$petugas</b>.");
  }
  echo "<script>window.location.href='index.php?page=masuk';</script>";
  exit;
}

// ===================================================================
// 2. PROSES TANDAI KEMASAN PENUH
// ===================================================================
if (isset($_GET['tandai_penuh'])) {
  $kode = $_GET['tandai_penuh'];

  $stmt = $conn->prepare("UPDATE kemasan SET status='Penuh' WHERE kode_kemasan=?");
  $stmt->bind_param("s", $kode);

  if ($stmt->execute()) {
    setFlash("Kemasan <b>$kode</b> telah ditandai PENUH. Silakan cetak label.");
    echo "<script>window.location.href='index.php?page=label&kode=$kode';</script>";
  } else {
    setFlash("Gagal menandai kemasan.", "danger");
    echo "<script>window.location.href='index.php?page=masuk';</script>";
  }
  exit;
}

// ===================================================================
// 3. PROSES LIMBAH KELUAR
// ===================================================================
if (isset($_POST['limbah_keluar'])) {
  $kode = trim($_POST['kode_kemasan']);

  $stmt = $conn->prepare("SELECT status FROM kemasan WHERE kode_kemasan=?");
  $stmt->bind_param("s", $kode);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['status'] == 'Penuh') {
      $update = $conn->prepare("UPDATE kemasan SET status='Keluar', waktu_keluar=NOW() WHERE kode_kemasan=?");
      $update->bind_param("s", $kode);
      $update->execute();
      setFlash("Limbah dengan kode <b>$kode</b> berhasil dikeluarkan dari penyimpanan.");
    } else if ($row['status'] == 'Keluar') {
      setFlash("Kemasan <b>$kode</b> sudah dikeluarkan sebelumnya.", "warning");
    } else {
      setFlash("Kemasan <b>$kode</b> masih 'Belum Penuh'. Harap tandai penuh terlebih dahulu.", "danger");
    }
  } else {
    setFlash("Kode kemasan <b>$kode</b> tidak ditemukan dalam sistem.", "danger");
  }
  echo "<script>window.location.href='index.php?page=keluar';</script>";
  exit;
}
