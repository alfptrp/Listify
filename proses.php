<?php
// proses.php: menerima POST, memilih aksi, memanggil repository, lalu redirect.
$repo = require __DIR__ . '/config/bootstrap.php';

$aksi       = $_POST['aksi'] ?? '';
$id         = (int)($_POST['id'] ?? 0);
$judul      = trim($_POST['judul'] ?? '');
$mataKuliah = trim($_POST['mata_kuliah'] ?? '');
$tenggat    = trim($_POST['tenggat'] ?? '');
$status     = $_POST['status'] ?? '';

$pesan = 'gagal';

try {
    switch ($aksi) {
        case 'tambah':
            $tugas = new Task(0, $judul, $mataKuliah, $tenggat, $status);
            if ($tugas->isValid()) {
                $repo->create($tugas);
                $pesan = 'ditambah';
            }
            break;

        case 'edit':
            $tugas = new Task($id, $judul, $mataKuliah, $tenggat, $status);
            if ($id > 0 && $tugas->isValid() && $repo->findById($id) !== null) {
                $repo->update($tugas);
                $pesan = 'diedit';
            }
            break;

        case 'status':
            if ($id > 0 && in_array($status, Task::STATUS, true) && $repo->findById($id) !== null) {
                $repo->updateStatus($id, $status);
                $pesan = 'status';
            }
            break;

        case 'hapus':
            if ($id > 0 && $repo->delete($id)) {
                $pesan = 'dihapus';
            }
            break;
    }
} catch (PDOException $e) {
    // Error database tidak ditampilkan ke pengguna; kembali ke dashboard dengan pesan gagal.
    $pesan = 'gagal';
}

// Filter aktif diteruskan kembali agar tampilan tidak ter-reset setelah aksi.
$paramMentah = [];
parse_str((string)($_POST['kembali'] ?? ''), $paramMentah);
$kunciDiizinkan = ['mata_kuliah', 'status', 'tenggat_preset', 'tenggat_dari', 'tenggat_sampai', 'urutan'];
$paramRedirect = [];
foreach ($kunciDiizinkan as $kunci) {
    $nilai = trim((string)($paramMentah[$kunci] ?? ''));
    if ($nilai !== '') {
        $paramRedirect[$kunci] = $nilai;
    }
}
$paramRedirect['pesan'] = $pesan;

// POST–Redirect–GET supaya refresh halaman tidak mengirim data dua kali.
header('Location: index.php?' . http_build_query($paramRedirect));
exit;
