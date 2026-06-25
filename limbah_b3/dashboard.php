<?php
// Query Statistik
$q_stats = $conn->query("
    SELECT 
        SUM(CASE WHEN status = 'Belum Penuh' THEN 1 ELSE 0 END) as belum_penuh,
        SUM(CASE WHEN status = 'Penuh' THEN 1 ELSE 0 END) as penuh,
        SUM(CASE WHEN status = 'Keluar' THEN 1 ELSE 0 END) as keluar,
        SUM(CASE WHEN status != 'Keluar' THEN berat_ton ELSE 0 END) as total_berat
    FROM kemasan
");
$stats = $q_stats->fetch_assoc();

// Breakdown Limbah
$q_breakdown = $conn->query("SELECT jenis_limbah, COUNT(kode_kemasan) as jml_kemasan, SUM(berat_ton) as total_berat FROM kemasan WHERE status != 'Keluar' GROUP BY jenis_limbah");
?>

<div class="row mb-4">
  <div class="col-12">
    <h3 class="fw-bold"><i class="fa-solid fa-chart-line me-2"></i> Dashboard Penyimpanan</h3>
    <p class="text-muted">Ringkasan status limbah B3 di gudang saat ini.</p>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card bg-primary text-white h-100">
      <div class="card-body">
        <h6 class="card-title">Total Berat B3 di Gudang</h6>
        <h2 class="fw-bold"><?= number_format($stats['total_berat'], 3) ?> <small class="fs-6">Ton</small></h2>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-warning text-dark h-100">
      <div class="card-body">
        <h6 class="card-title">Kemasan Belum Penuh</h6>
        <h2 class="fw-bold"><?= $stats['belum_penuh'] ?? 0 ?> <small class="fs-6">Unit</small></h2>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-danger text-white h-100">
      <div class="card-body">
        <h6 class="card-title">Kemasan Penuh (Siap Keluar)</h6>
        <h2 class="fw-bold"><?= $stats['penuh'] ?? 0 ?> <small class="fs-6">Unit</small></h2>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-success text-white h-100">
      <div class="card-body">
        <h6 class="card-title">Total Telah Dikeluarkan</h6>
        <h2 class="fw-bold"><?= $stats['keluar'] ?? 0 ?> <small class="fs-6">Unit</small></h2>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white fw-bold">
    Rincian Limbah Tersimpan (Belum Keluar)
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Jenis Limbah</th>
            <th>Jumlah Kemasan</th>
            <th>Total Berat (Ton)</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if ($q_breakdown->num_rows > 0):
            while ($row = $q_breakdown->fetch_assoc()):
          ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['jenis_limbah']) ?></td>
                <td><?= $row['jml_kemasan'] ?> Unit</td>
                <td><span class="badge bg-secondary"><?= number_format($row['total_berat'], 3) ?> Ton</span></td>
              </tr>
            <?php endwhile;
          else: ?>
            <tr>
              <td colspan="4" class="text-center">Tidak ada data limbah tersimpan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>