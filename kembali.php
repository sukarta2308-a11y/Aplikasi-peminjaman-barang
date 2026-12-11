<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/helper.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('data.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { flash('danger', 'ID peminjaman tidak valid.'); redirect('data.php'); }
$stmt = $pdo->prepare("UPDATE peminjaman SET status='Kembali', tanggal_kembali=CURDATE(), kondisi_kembali='Belum diperiksa' WHERE id_pinjam=? AND status='Dipinjam'");
$stmt->execute([$id]);
if ($stmt->rowCount()) flash('success', 'Pengembalian berhasil diproses. Status berubah menjadi Kembali.');
else flash('warning', 'Data tidak ditemukan atau barang sudah berstatus Kembali.');
redirect('data.php');
