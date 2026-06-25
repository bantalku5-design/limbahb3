<!-- Include html5-qrcode library -->
<script src="https://unpkg.com/html5-qrcode"></script>

<div class="row justify-content-center">
  <div class="col-md-6 mb-4">
    <div class="card border-danger">
      <div class="card-header bg-danger text-white fw-bold">
        <i class="fa-solid fa-sign-out-alt me-1"></i> Form Pengeluaran Limbah
      </div>
      <div class="card-body">

        <!-- Scanner QR -->
        <div id="qr-reader" style="width:100%; margin-bottom: 20px;"></div>
        <hr>

        <!-- Form Input Manual / Otomatis dari Scanner -->
        <form action="action.php" method="POST" id="formKeluar">
          <div class="mb-3">
            <label class="form-label text-muted">Arahkan kamera ke QR Code label, atau ketik manual kode kemasan di bawah ini:</label>
            <input type="text" id="kode_kemasan" name="kode_kemasan" class="form-control form-control-lg text-center fw-bold" required placeholder="Contoh: B3-20231026-153022">
          </div>
          <button type="submit" name="limbah_keluar" class="btn btn-danger w-100 btn-lg">Keluarkan Limbah</button>
        </form>

      </div>
    </div>
  </div>
</div>

<script>
  // Konfigurasi QR Code Scanner
  function onScanSuccess(decodedText, decodedResult) {
    // Hentikan scan sementara agar tidak double submit
    html5QrcodeScanner.clear();

    // Isi input dan submit form otomatis
    document.getElementById('kode_kemasan').value = decodedText;
    document.getElementById('formKeluar').submit();
  }

  var html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", {
    fps: 10,
    qrbox: {
      width: 250,
      height: 250
    }
  });
  html5QrcodeScanner.render(onScanSuccess);
</script>