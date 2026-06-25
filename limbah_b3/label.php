<?php
if (!isset($_GET['kode'])) {
  echo "<div class='alert alert-danger'>Kode tidak diberikan.</div>";
  exit;
}

$kode = $_GET['kode'];
$stmt = $conn->prepare("SELECT * FROM kemasan WHERE kode_kemasan=?");
$stmt->bind_param("s", $kode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
  exit;
}
$data = $result->fetch_assoc();
?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <button onclick="window.print()" class="btn btn-dark w-100 mb-3 no-print">
      <i class="fa-solid fa-print"></i> Cetak Label (Print)
    </button>

    <!-- Desain Label B3 -->
    <div class="card border-dark border-3 rounded-0 p-2" style="background-color: white;">
      <div class="card-body text-center p-4">

        <!-- Simbol Peringatan diganti Logo -->
        <div class="mb-3">
          <img src="pt_pertamina_pt_badak_ngl_logo.jfif" alt="Logo PT Badak NGL" style="height: 80px;">
        </div>

        <h3 class="fw-bold mb-0 text-uppercase border-bottom border-dark border-2 pb-2 mb-3">LIMBAH B3</h3>

        <table class="table table-borderless text-start fw-bold mb-4">
          <tr>
            <td width="30%" class="text-muted">KODE</td>
            <td width="5%">:</td>
            <td class="fs-5"><?= $data['kode_kemasan'] ?></td>
          </tr>
          <tr>
            <td class="text-muted">NO TRANSMITAL</td>
            <td>:</td>
            <td class="fs-6"><?= htmlspecialchars($data['no_transmital'] ?? '-') ?></td>
          </tr>
          <tr>
            <td class="text-muted">TGL MASUK</td>
            <td>:</td>
            <td class="fs-6"><?= date('d M Y', strtotime($data['tanggal_masuk'])) ?></td>
          </tr>
          <tr>
            <td class="text-muted">JENIS</td>
            <td>:</td>
            <td class="fs-5 text-uppercase"><?= $data['jenis_limbah'] ?></td>
          </tr>
          <tr>
            <td class="text-muted">ASAL B3</td>
            <td>:</td>
            <td><?= $data['asal_b3'] ?></td>
          </tr>
          <tr>
            <td class="text-muted">KEMASAN</td>
            <td>:</td>
            <td><?= $data['jenis_kemasan'] ?></td>
          </tr>
          <tr>
            <td class="text-muted">LOKASI</td>
            <td>:</td>
            <td><?= htmlspecialchars($data['lokasi_penyimpanan'] ?? '-') ?></td>
          </tr>
          <tr>
            <td class="text-muted">BERAT</td>
            <td>:</td>
            <td class="fs-4 text-danger"><?= $data['berat_ton'] ?> TON</td>
          </tr>
        </table>

        <!-- QR Code di-generate langsung dari API -->
        <div class="mt-4 pt-3 border-top border-dark border-2">
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= urlencode($data['kode_kemasan']) ?>" alt="QR Code" class="img-fluid border p-1">
          <p class="mt-2 mb-0 small text-muted">Scan QR untuk proses pengeluaran (Checkout)</p>
        </div>

      </div>
    </div>

    <a href="index.php?page=masuk" class="btn btn-outline-secondary w-100 mt-3 no-print">Kembali ke Menu</a>
  </div>
</div>