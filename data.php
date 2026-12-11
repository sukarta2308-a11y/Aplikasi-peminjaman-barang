<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/helper.php';

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$sql = "SELECT * FROM peminjaman WHERE 1=1";
$params = [];
if ($q !== '') {
    $sql .= " AND (nama_peminjam LIKE ? OR nama_barang LIKE ? OR kelas_bagian LIKE ?)";
    $like = "%{$q}%";
    array_push($params, $like, $like, $like);
}
if (in_array($status, ['Dipinjam','Kembali'], true)) {
    $sql .= " AND status = ?";
    $params[] = $status;
}
$sql .= " ORDER BY id_pinjam DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$pageTitle = 'Data Peminjaman';
require __DIR__ . '/partials/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
 <div><h1 class="h3 mb-1">Data Peminjaman</h1><p class="page-subtitle mb-0">Kelola transaksi peminjaman dan pengembalian barang.</p></div>
 <a href="tambah.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a>
</div>
<div class="card border-0 shadow-sm">
 <div class="card-body border-bottom">
  <form class="row g-2" method="get">
   <div class="col-md-6"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama peminjam, kelas, atau barang..."></div>
   <div class="col-md-3"><select class="form-select" name="status"><option value="">Semua Status</option><option value="Dipinjam" <?= $status==='Dipinjam'?'selected':'' ?>>Dipinjam</option><option value="Kembali" <?= $status==='Kembali'?'selected':'' ?>>Kembali</option></select></div>
   <div class="col-md-3 d-flex gap-2"><button class="btn btn-outline-primary flex-fill">Filter</button><a class="btn btn-outline-secondary" href="data.php">Reset</a></div>
  </form>
 </div>
 <div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
   <thead><tr><th>No.</th><th>Peminjam</th><th>Barang</th><th>Jumlah</th><th>Tgl. Pinjam</th><th>Rencana Kembali</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
   <tbody>
   <?php if (!$rows): ?><tr><td colspan="8" class="text-center py-5 text-secondary">Data tidak ditemukan.</td></tr><?php endif; ?>
   <?php foreach ($rows as $i=>$r):
     $late = $r['status']==='Dipinjam' && $r['rencana_kembali'] && $r['rencana_kembali'] < date('Y-m-d'); ?>
    <tr>
     <td><?= $i+1 ?></td>
     <td><strong><?= e($r['nama_peminjam']) ?></strong><div class="small text-secondary"><?= e($r['kelas_bagian']) ?></div></td>
     <td><?= e($r['nama_barang']) ?></td><td><?= (int)$r['jumlah'] ?></td>
     <td><?= e($r['tanggal_pinjam']) ?></td><td><?= e($r['rencana_kembali'] ?: '-') ?></td>
     <td><?php if($r['status']==='Kembali'): ?><span class="badge text-bg-success">Kembali</span><?php elseif($late): ?><span class="badge text-bg-danger">Terlambat</span><?php else: ?><span class="badge text-bg-warning">Dipinjam</span><?php endif; ?></td>
     <td class="text-end text-nowrap">
      <?php if($r['status']==='Dipinjam'): ?>
       <form method="post" action="kembali.php" class="d-inline" onsubmit="return confirm('Konfirmasi barang sudah dikembalikan?')">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id_pinjam'] ?>">
        <button class="btn btn-sm btn-success" title="Proses pengembalian"><i class="bi bi-check2-circle"></i> Kembali</button>
       </form>
      <?php endif; ?>
      <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$r['id_pinjam'] ?>" title="Edit"><i class="bi bi-pencil"></i></a>
      <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
       <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id_pinjam'] ?>">
       <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
      </form>
     </td>
    </tr>
   <?php endforeach; ?>
   </tbody>
  </table>
 </div>
 <div class="card-footer bg-white text-secondary small">Menampilkan <?= count($rows) ?> data.</div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
