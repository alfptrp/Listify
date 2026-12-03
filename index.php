<?php
// Dashboard Listify: menerima GET, memanggil object, lalu menampilkan HTML.
$repo = require __DIR__ . '/config/bootstrap.php';

function e($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

$statuses = Task::STATUS;

// ?edit=id dipakai untuk mengisi ulang form saat mengubah tugas.
$editId = (int)($_GET['edit'] ?? 0);
$editData = $editId > 0 ? $repo->findById($editId) : null;

// Filter dan urutan berasal dari URL.
$filterMk = trim($_GET['mata_kuliah'] ?? '');
$filterStatus = $_GET['status'] ?? '';
$urutanDesc = ($_GET['urutan'] ?? '') === 'desc';

$filter = ['mata_kuliah' => $filterMk, 'status' => $filterStatus];
$tugas = $repo->findAll($filter);
$strategi = $urutanDesc ? new TenggatTerjauh() : new TenggatTerdekat();
$tugas = $strategi->urutkan($tugas);

$daftarMk = $repo->listMataKuliah();
$ringkasan = $repo->countByStatus();

$pesan = $_GET['pesan'] ?? '';
$pesanTeks = [
    'ditambah' => 'Tugas berhasil ditambahkan.',
    'diedit'   => 'Tugas berhasil diubah.',
    'dihapus'  => 'Tugas berhasil dihapus.',
    'status'   => 'Status berhasil diperbarui.',
    'gagal'    => 'Data belum lengkap atau tidak valid.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listify — Pengelola Tugas Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header class="header">
        <div>
            <span class="eyebrow">PEMROGRAMAN BERORIENTASI OBJEK</span>
            <h1>Listify</h1>
            <p>Catat tugas kuliah, pantau tenggat, dan perbarui statusnya dalam satu tempat.</p>
        </div>
        <span class="header-badge">Alat bantu pribadi</span>
    </header>

    <?php if (isset($pesanTeks[$pesan])): ?>
        <div class="notif <?= $pesan === 'gagal' ? 'gagal' : 'sukses' ?>" role="status">
            <?= e($pesanTeks[$pesan]) ?>
        </div>
    <?php endif; ?>

    <section class="ringkasan" aria-label="Ringkasan tugas">
        <div class="card-total"><span>Total tugas</span><strong><?= array_sum($ringkasan) ?></strong></div>
        <?php foreach ($statuses as $s): ?>
            <div class="card-<?= e(strtolower(str_replace(' ', '-', $s))) ?>">
                <span><?= e($s) ?></span>
                <strong><?= $ringkasan[$s] ?? 0 ?></strong>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2><?= $editData ? 'Edit Tugas' : 'Tambah Tugas Baru' ?></h2>
            <?php if ($editData): ?>
                <a href="index.php" class="batal">Batal edit</a>
            <?php endif; ?>
        </div>
        <form action="proses.php" method="post" class="form-tugas" id="form-tugas">
            <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
            <input type="hidden" name="id" value="<?= $editData ? $editData->getId() : 0 ?>">

            <label>Judul tugas
                <input type="text" name="judul" required maxlength="255"
                       value="<?= $editData ? e($editData->getJudul()) : '' ?>"
                       placeholder="Contoh: Tugas Algoritma">
            </label>
            <label>Mata kuliah
                <input type="text" name="mata_kuliah" required maxlength="100"
                       value="<?= $editData ? e($editData->getMataKuliah()) : '' ?>"
                       placeholder="Contoh: Algoritma dan Struktur Data">
            </label>
            <label>Tenggat
                <input type="date" name="tenggat" required
                       value="<?= $editData ? e($editData->getTenggat()) : '' ?>">
            </label>
            <label>Status
                <select name="status">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($editData && $editData->getStatus() === $s) ? 'selected' : '' ?>>
                            <?= e($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="tombol-form">
                <button type="submit"><?= $editData ? 'Simpan Perubahan' : 'Tambah Tugas' ?></button>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Daftar Tugas</h2>
            <span class="jumlah"><?= count($tugas) ?> ditampilkan</span>
        </div>

        <form method="get" class="filter">
            <label>Mata kuliah
                <select name="mata_kuliah">
                    <option value="">Semua mata kuliah</option>
                    <?php foreach ($daftarMk as $mk): ?>
                        <option value="<?= e($mk) ?>" <?= $filterMk === $mk ? 'selected' : '' ?>><?= e($mk) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Status
                <select name="status">
                    <option value="">Semua status</option>
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= e($s) ?>" <?= $filterStatus === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Urutan tenggat
                <select name="urutan">
                    <option value="asc" <?= !$urutanDesc ? 'selected' : '' ?>>Terdekat dulu</option>
                    <option value="desc" <?= $urutanDesc ? 'selected' : '' ?>>Terjauh dulu</option>
                </select>
            </label>
            <div class="tombol-filter">
                <button type="submit">Terapkan</button>
                <a href="index.php" class="batal">Reset</a>
            </div>
        </form>

        <?php if (empty($tugas)): ?>
            <div class="kosong">
                <strong>Belum ada tugas yang cocok.</strong>
                <span>Tambahkan tugas lewat form di atas, atau ubah filter yang sedang dipakai.</span>
            </div>
        <?php else: ?>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr><th>Mata Kuliah</th><th>Tugas</th><th>Tenggat</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tugas as $t): ?>
                            <?php $kelasStatus = strtolower(str_replace(' ', '-', $t->getStatus())); ?>
                            <tr>
                                <td><?= e($t->getMataKuliah()) ?></td>
                                <td class="judul-tugas"><?= e($t->getJudul()) ?></td>
                                <td><?= e($t->getTenggat()) ?></td>
                                <td>
                                    <form action="proses.php" method="post" class="form-status">
                                        <input type="hidden" name="aksi" value="status">
                                        <input type="hidden" name="id" value="<?= $t->getId() ?>">
                                        <select name="status" class="status status-<?= e($kelasStatus) ?>">
                                            <?php foreach ($statuses as $s): ?>
                                                <option value="<?= e($s) ?>" <?= $t->getStatus() === $s ? 'selected' : '' ?>>
                                                    <?= e($s) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="kecil">Simpan</button>
                                    </form>
                                </td>
                                <td class="aksi">
                                    <a href="index.php?edit=<?= $t->getId() ?>" class="edit">Edit</a>
                                    <form action="proses.php" method="post" class="form-hapus">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= $t->getId() ?>">
                                        <button type="submit" class="hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <footer>Listify — alat bantu pribadi, bukan pengganti LMS kampus.</footer>
</div>
<script src="script.js"></script>
</body>
</html>