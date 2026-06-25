<?php
// Inisialisasi Filter Pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Bangun Query Database Berdasarkan Filter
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

<div class="row mb-3">
  <div class="col-12">
    <h4 class="fw-bold"><i class="fa-solid fa-table me-2"></i> Laporan & Pencarian Data</h4>
  </div>
</div>

<div class="card mb-4 border-0 shadow-sm">
  <div class="card-header bg-white fw-bold d-flex flex-column flex-md-row justify-content-between align-items-md-center py-3">
    <span class="mb-2 mb-md-0"><i class="fa-solid fa-filter text-primary me-1"></i> Filter Pencarian</span>
    <!-- Tombol Download Excel dengan membawa parameter filter -->
    <a href="export.php?search=<?= urlencode($search) ?>&status=<?= urlencode($filter_status) ?>" class="btn btn-success btn-sm fw-bold px-3">
      <i class="fa-solid fa-file-excel me-1"></i> Download Excel
    </a>
  </div>
  <div class="card-body">
    <form action="index.php" method="GET" class="row g-3">
      <input type="hidden" name="page" value="laporan">
      <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Cari Kode / Jenis / Asal Limbah..." value="<?= htmlspecialchars($search) ?>">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">-- Semua Status --</option>
          <option value="Belum Penuh" <?= $filter_status == 'Belum Penuh' ? 'selected' : '' ?>>Belum Penuh</option>
          <option value="Penuh" <?= $filter_status == 'Penuh' ? 'selected' : '' ?>>Penuh (Siap Keluar)</option>
          <option value="Keluar" <?= $filter_status == 'Keluar' ? 'selected' : '' ?>>Sudah Keluar</option>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-search me-1"></i> Tampilkan</button>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle mb-0">
        <thead class="table-dark">
          <tr>
            <th>Kode Kemasan</th>
            <th>No Transmital</th>
            <th>Tgl Masuk</th>
            <th>Jenis Limbah</th>
            <th>Asal B3</th>
            <th>Kemasan & Lokasi</th>
            <th>Berat (Ton)</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><span class="badge bg-secondary"><?= $row['kode_kemasan'] ?></span></td>
                <td class="fw-bold"><?= htmlspecialchars($row['no_transmital'] ?? '-') ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_masuk'])) ?></td>
                <td class="fw-bold text-uppercase"><?= htmlspecialchars($row['jenis_limbah']) ?></td>
                <td><?= htmlspecialchars($row['asal_b3']) ?></td>
                <td>
                  <?= htmlspecialchars($row['jenis_kemasan']) ?><br>
                  <small class="text-muted"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($row['lokasi_penyimpanan'] ?? '-') ?></small>
                </td>
                <td class="text-danger fw-bold"><?= number_format($row['berat_ton'], 3) ?> T</td>
                <td>
                  <?php if ($row['status'] == 'Belum Penuh'): ?>
                    <span class="badge bg-warning text-dark">Belum Penuh</span>
                  <?php elseif ($row['status'] == 'Penuh'): ?>
                    <span class="badge bg-danger">Penuh</span>
                  <?php else: ?>
                    <span class="badge bg-success">Keluar</span>
                    <br><small class="text-muted" style="font-size:0.7em;"><?= date('d/m/Y H:i', strtotime($row['waktu_keluar'])) ?></small>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile;
          else: ?>
            <tr>
              <td colspan="8" class="text-center py-4 text-muted">Data tidak ditemukan sesuai filter.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>