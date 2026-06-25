<div class="row">
  <!-- Form Input Limbah -->
  <div class="col-md-4 mb-4">
    <div class="card">
      <div class="card-header bg-white fw-bold text-success">
        <i class="fa-solid fa-plus-circle me-1"></i> Catat Limbah Masuk
      </div>
      <div class="card-body">
        <form action="action.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" required value="<?= date('Y-m-d') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Transmital</label>
            <input type="text" name="no_transmital" class="form-control" required placeholder="Contoh: TRX-001/2026">
          </div>
          <div class="mb-3">
            <label class="form-label">Jenis Limbah B3</label>
            <select name="jenis_limbah" class="form-select" required>
              <option value="">-- Pilih Jenis Limbah --</option>
              <option value="Oli Bekas">Oli Bekas</option>
              <option value="Thinner Bekas">Thinner Bekas</option>
              <option value="Majun Terkontaminasi">Majun Terkontaminasi</option>
              <option value="Filter Bekas">Filter Bekas</option>
              <option value="Aki Bekas">Aki Bekas</option>
              <option value="Lampu TL Bekas">Lampu TL Bekas</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Asal B3</label>
            <select name="asal_b3" class="form-select" required>
              <option value="">-- Pilih Asal B3 --</option>
              <option value="Area Produksi">Area Produksi</option>
              <option value="Area Maintenance">Area Maintenance</option>
              <option value="Area Utility">Area Utility</option>
              <option value="Area Gudang">Area Gudang</option>
              <option value="Kantor">Kantor</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Pilih Jenis Kemasan</label>
            <select name="jenis_kemasan" class="form-select" required>
              <option value="">-- Pilih Kemasan --</option>
              <option value="Drum Metal">Drum Metal</option>
              <option value="Drum Plastik">Drum Plastik</option>
              <option value="Jumbo Bag">Jumbo Bag</option>
              <option value="Kantong">Kantong</option>
              <option value="Karton">Karton</option>
              <option value="Tangki Amdea">Tangki Amdea</option>
              <option value="Tangki Glycol">Tangki Glycol</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Lokasi Penyimpanan</label>
            <select name="lokasi_penyimpanan" class="form-select" required>
              <option value="">-- Pilih Lokasi Penyimpanan --</option>
              <option value="TPS B3 Blok A">TPS B3 Blok A</option>
              <option value="TPS B3 Blok B">TPS B3 Blok B</option>
              <option value="TPS B3 Blok C">TPS B3 Blok C</option>
              <option value="Gudang Transit">Gudang Transit</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Berat (Ton)</label>
            <input type="number" step="0.001" name="berat" class="form-control" required placeholder="0.000">
          </div>
          <button type="submit" name="tambah_limbah" class="btn btn-success w-100">Simpan & Kemas</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Tabel Kemasan Belum Penuh -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header bg-white fw-bold text-warning">
        <i class="fa-solid fa-box-open me-1"></i> Daftar Kemasan "Belum Penuh"
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Kode</th>
                <th>Jenis & Asal</th>
                <th>Kemasan</th>
                <th>Lokasi</th>
                <th>Berat</th>
                <th>Aksi Operator</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $q_belum = $conn->query("SELECT * FROM kemasan WHERE status='Belum Penuh' ORDER BY created_at DESC");
              if ($q_belum->num_rows > 0):
                while ($row = $q_belum->fetch_assoc()):
              ?>
                  <tr>
                    <td><span class="badge bg-dark"><?= $row['kode_kemasan'] ?></span></td>
                    <td>
                      <strong><?= htmlspecialchars($row['jenis_limbah']) ?></strong><br>
                      <small class="text-muted"><?= htmlspecialchars($row['asal_b3']) ?></small>
                    </td>
                    <td><?= $row['jenis_kemasan'] ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['lokasi_penyimpanan'] ?? '-') ?></span></td>
                    <td class="fw-bold text-danger"><?= $row['berat_ton'] ?> T</td>
                    <td>
                      <a href="action.php?tandai_penuh=<?= $row['kode_kemasan'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('Tandai kemasan ini sebagai PENUH?')">
                        <i class="fa-solid fa-lock"></i> Tandai Penuh
                      </a>
                    </td>
                  </tr>
                <?php endwhile;
              else: ?>
                <tr>
                  <td colspan="5" class="text-center">Tidak ada kemasan yang terbuka/belum penuh saat ini.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>