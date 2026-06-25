<?php
require 'config.php';

// Set Header HTTP untuk memerintahkan browser mengunduh file sebagai Excel
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Limbah_B3_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Ambil Parameter Filter (Sama seperti halaman Laporan)
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT * FROM kemasan WHERE 1=1";
$params = [];
$types = "";

if ($search != '') {
  $query .= " AND (kode_kemasan LIKE ? OR jenis_limbah LIKE ? OR asal_b3 LIKE ?)";
  $search_param = "%$search%";
  $params[] = $search_param;
  $params[] = $search_param;
  $params[] = $search_param;
  $types .= "sss";
}

if ($filter_status != '') {
  $query .= " AND status = ?";
  $params[] = $filter_status;
  $types .= "s";
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!-- Tabel HTML Sederhana akan otomatis di-render menjadi baris/kolom di Excel -->
<table border="1">
  <thead>
    <tr style="background-color: #f2f2f2; font-weight: bold;">
      <th>No</th>
      <th>Kode Kemasan</th>
      <th>No Transmital</th>
      <th>Tanggal Masuk</th>
      <th>Jenis Limbah</th>
      <th>Asal B3</th>
      <th>Jenis Kemasan</th>
      <th>Lokasi Penyimpanan</th>
      <th>Berat (Ton)</th>
      <th>Status</th>
      <th>Petugas Input</th>
      <th>Tanggal Keluar</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1;
    if ($result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
    ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $row['kode_kemasan'] ?></td>
          <td><?= htmlspecialchars($row['no_transmital'] ?? '-') ?></td>
          <td><?= $row['tanggal_masuk'] ?></td>
          <td><?= htmlspecialchars($row['jenis_limbah']) ?></td>
          <td><?= htmlspecialchars($row['asal_b3']) ?></td>
          <td><?= htmlspecialchars($row['jenis_kemasan']) ?></td>
          <td><?= htmlspecialchars($row['lokasi_penyimpanan'] ?? '-') ?></td>
          <td><?= number_format($row['berat_ton'], 3) ?></td>
          <td><?= $row['status'] ?></td>
          <td><?= htmlspecialchars($row['diinput_oleh'] ?? 'Admin') ?></td>
          <td><?= $row['waktu_keluar'] ?? '-' ?></td>
        </tr>
      <?php
      endwhile;
    else:
      ?>
      <tr>
        <td colspan="12" align="center">Tidak ada data.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>