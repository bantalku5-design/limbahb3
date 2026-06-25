<?php
// Pastikan koneksi database terbaca
if (!isset($conn) || !$conn) {
  require_once 'config.php';
}
?>
<div class="row mb-3">
  <div class="col-12">
    <h4 class="fw-bold"><i class="fa-solid fa-users-cog me-2"></i> Manajemen User (Pengguna)</h4>
    <p class="text-muted">Tambahkan petugas atau admin baru untuk dapat mengakses sistem ini.</p>
  </div>
</div>

<div class="row">
  <!-- Form Input User -->
  <div class="col-md-4 mb-4">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-primary text-white fw-bold">
        <i class="fa-solid fa-user-plus me-1"></i> Tambah User Baru
      </div>
      <div class="card-body">
        <form action="action.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap Petugas</label>
            <input type="text" name="nama_lengkap" class="form-control" required placeholder="Contoh: Budi Santoso">
          </div>
          <div class="mb-3">
            <label class="form-label">Username Login</label>
            <input type="text" name="username" class="form-control" required placeholder="Gunakan huruf kecil tanpa spasi">
            <small class="text-muted">Untuk proses login</small>
          </div>
          <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
          </div>
          <button type="submit" name="tambah_user" class="btn btn-primary w-100">Simpan User</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Tabel Daftar User -->
  <div class="col-md-8">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white fw-bold text-dark">
        <i class="fa-solid fa-list me-1"></i> Daftar User Terdaftar
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped align-middle mb-0">
            <thead class="table-dark">
              <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Tanggal Dibuat</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $q_users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

              if ($q_users && $q_users->num_rows > 0):
                while ($row = $q_users->fetch_assoc()):
              ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['username']) ?></span></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                  </tr>
                <?php endwhile;
              else: ?>
                <tr>
                  <td colspan="4" class="text-center py-3">Belum ada data user.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>