<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/helper.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('data.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { flash('danger', 'ID peminjaman tidak valid.'); redirect('data.php'); }
$stmt = $pdo->prepare("DELETE FROM peminjaman WHERE id_pinjam=?");
$stmt->execute([$id]);
flash($stmt->rowCount() ? 'success' : 'warning', $stmt->rowCount() ? 'Data peminjaman berhasil dihapus.' : 'Data tidak ditemukan.');
redirect('data.php');
