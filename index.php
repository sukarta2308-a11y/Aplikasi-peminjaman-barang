<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/helper.php';

$total = (int)$pdo->query("SELECT COUNT(*) FROM peminjaman")->fetchColumn();
$dipinjam = (int)$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='Dipinjam'")->fetchColumn();
$kembali = (int)$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='Kembali'")->fetchColumn();
$terlambat = (int)$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='Dipinjam' AND rencana_kembali IS NOT NULL AND rencana_kembali < CURDATE()")->fetchColumn();

$stmt = $pdo->query("SELECT * FROM peminjaman ORDER BY created_at DESC, id_pinjam DESC LIMIT 8");
$terbaru = $stmt->fetchAll();

$pageTitle = 'Dashboard';
require __DIR__ . '/partials/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div><h1 class="h3 mb-1">Dashboard Peminjaman</h1><p class="text-secondary mb-0">Ringkasan aktivitas peminjaman dan pengembalian barang.</p></div>
  <a href="tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman</a>
</div>
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Total Transaksi</div><div class="stat-number"><?= $total ?></div><i class="bi bi-clipboard-data stat-icon"></i></div></div>
  <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Sedang Dipinjam</div><div class="stat-number text-warning"><?= $dipinjam ?></div><i class="bi bi-box-arrow-up-right stat-icon"></i></div></div>
  <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Sudah Kembali</div><div class="stat-number text-success"><?= $kembali ?></div><i class="bi bi-check-circle stat-icon"></i></div></div>
  <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-label">Terlambat</div><div class="stat-number text-danger"><?= $terlambat ?></div><i class="bi bi-clock-history stat-icon"></i></div></div>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center"><strong>Peminjaman Terbaru</strong><a href="data.php" class="btn btn-sm btn-outline-primary">Lihat semua</a></div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>No.</th><th>Peminjam</th><th>Barang</th><th>Tanggal Pinjam</th><th>Rencana Kembali</th><th>Status</th></tr></thead>
      <tbody>
      <?php if (!$terbaru): ?><tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data peminjaman.</td></tr><?php endif; ?>
      <?php foreach ($terbaru as $i => $row): ?>
        <tr>
          <td><?= $i + 1 ?></td><td><strong><?= e($row['nama_peminjam']) ?></strong><div class="small text-secondary"><?= e($row['kelas_bagian']) ?></div></td>
          <td><?= e($row['nama_barang']) ?> <span class="text-secondary">× <?= (int)$row['jumlah'] ?></span></td>
          <td><?= e($row['tanggal_pinjam']) ?></td><td><?= e($row['rencana_kembali'] ?: '-') ?></td>
          <td><span class="badge text-bg-<?= $row['status'] === 'Kembali' ? 'success' : 'warning' ?>"><?= e($row['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
