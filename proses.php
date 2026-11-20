<?php
// Tempat semua aksi tambah, edit, hapus, dan ubah status diproses.
require __DIR__ . '/config.php';

$statusValid = ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'];

$aksi       = $_POST['aksi'] ?? '';
$id         = (int)($_POST['id'] ?? 0);
$judul      = trim($_POST['judul'] ?? '');
$mataKuliah = trim($_POST['mata_kuliah'] ?? '');
$tenggat    = trim($_POST['tenggat'] ?? '');
$status     = $_POST['status'] ?? '';

$pesan = 'gagal';

// Tanggal harus berformat YYYY-MM-DD
$tenggatValid = (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $tenggat);

if ($aksi === 'tambah' && $judul !== '' && $mataKuliah !== '' && $tenggatValid && in_array($status, $statusValid, true)) {
    $stmt = $pdo->prepare('INSERT INTO tasks (judul, mata_kuliah, tenggat, status) VALUES (?, ?, ?, ?)');
    $stmt->execute([$judul, $mataKuliah, $tenggat, $status]);
    $pesan = 'ditambah';
} elseif ($aksi === 'edit' && $id > 0 && $judul !== '' && $mataKuliah !== '' && $tenggatValid && in_array($status, $statusValid, true)) {
    $stmt = $pdo->prepare('UPDATE tasks SET judul = ?, mata_kuliah = ?, tenggat = ?, status = ? WHERE id = ?');
    $stmt->execute([$judul, $mataKuliah, $tenggat, $status, $id]);
    $pesan = 'diedit';
} elseif ($aksi === 'status' && $id > 0 && in_array($status, $statusValid, true)) {
    $stmt = $pdo->prepare('UPDATE tasks SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    $pesan = 'status';
} elseif ($aksi === 'hapus' && $id > 0) {
    $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ?');
    $stmt->execute([$id]);
    $pesan = 'dihapus';
}

// Kembali ke dashboard supaya refresh halaman tidak mengirim data dua kali.
header('Location: index.php?pesan=' . $pesan);
exit;
