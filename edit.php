<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/helper.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { flash('danger', 'ID peminjaman tidak valid.'); redirect('data.php'); }
$stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE id_pinjam=?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) { flash('danger', 'Data peminjaman tidak ditemukan.'); redirect('data.php'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = array_merge($data, $_POST);
    $nama = trim($_POST['nama_peminjam'] ?? '');
    $kelas = trim($_POST['kelas_bagian'] ?? '');
    $barang = trim($_POST['nama_barang'] ?? '');
    $jumlah = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT);
    $tgl = $_POST['tanggal_pinjam'] ?? '';
    $rencana = $_POST['rencana_kembali'] ?? '';
    if ($nama === '' || $barang === '' || !$jumlah || $jumlah < 1 || $tgl === '') $errors[] = 'Lengkapi data wajib dengan benar.';
    if ($rencana !== '' && $rencana < $tgl) $errors[] = 'Rencana tanggal kembali tidak boleh sebelum tanggal pinjam.';
    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE peminjaman SET nama_peminjam=?, kelas_bagian=?, nama_barang=?, jumlah=?, kondisi_pinjam=?, tanggal_pinjam=?, rencana_kembali=?, keterangan=? WHERE id_pinjam=?");
        $stmt->execute([$nama, $kelas ?: null, $barang, $jumlah, $_POST['kondisi_pinjam'] ?? 'Baik', $tgl, $rencana ?: null, trim($_POST['keterangan'] ?? '') ?: null, $id]);
        flash('success', 'Data peminjaman berhasil diperbarui.');
        redirect('data.php');
    }
}
$pageTitle = 'Edit Peminjaman';
require __DIR__ . '/partials/header.php';
?>
<div class="mb-3"><h1 class="h3 mb-1">Edit Peminjaman</h1><p class="page-subtitle">Perbarui informasi transaksi peminjaman.</p></div>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
<?php if($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="post">
 <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="row g-3">
 <div class="col-md-6"><label class="form-label required">Nama Peminjam</label><input class="form-control" name="nama_peminjam" required maxlength="100" value="<?= e($data['nama_peminjam'] ?? '') ?>"></div>
 <div class="col-md-6"><label class="form-label">Kelas / Bagian</label><input class="form-control" name="kelas_bagian" maxlength="60" value="<?= e($data['kelas_bagian'] ?? '') ?>" placeholder="Contoh: XI RPL B"></div>
 <div class="col-md-6"><label class="form-label required">Nama Barang</label><input class="form-control" name="nama_barang" required maxlength="120" value="<?= e($data['nama_barang'] ?? '') ?>"></div>
 <div class="col-md-6"><label class="form-label required">Jumlah</label><input class="form-control" type="number" name="jumlah" min="1" required value="<?= e($data['jumlah'] ?? 1) ?>"></div>
 <div class="col-md-6"><label class="form-label required">Tanggal Pinjam</label><input class="form-control" type="date" name="tanggal_pinjam" required value="<?= e($data['tanggal_pinjam'] ?? date('Y-m-d')) ?>"></div>
 <div class="col-md-6"><label class="form-label">Rencana Tanggal Kembali</label><input class="form-control" type="date" name="rencana_kembali" value="<?= e($data['rencana_kembali'] ?? '') ?>"></div>
 <div class="col-md-6"><label class="form-label">Kondisi Saat Dipinjam</label><select class="form-select" name="kondisi_pinjam"><?php foreach(['Baik','Rusak Ringan','Rusak'] as $v): ?><option value="<?= e($v) ?>" <?= ($data['kondisi_pinjam'] ?? 'Baik')===$v?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
 <div class="col-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="3"><?= e($data['keterangan'] ?? '') ?></textarea></div>
</div>
 <div class="d-flex gap-2 mt-4"><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button><a href="data.php" class="btn btn-light">Batal</a></div>
</form></div></div>
<?php require __DIR__ . '/partials/footer.php'; ?>
