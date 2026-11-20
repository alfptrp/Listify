<?php
// Dashboard Listify: menampilkan data, form, filter, dan urutan.
require __DIR__ . '/config.php';

// Fungsi singkat supaya teks dari database aman ditampilkan di halaman.
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

$statuses = ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'];

// Jika URL memuat ?edit=id, ambil data tugas tersebut untuk diubah.
$editId = (int)($_GET['edit'] ?? 0);
$editData = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
    $stmt->execute([$editId]);
    $editData = $stmt->fetch();
}

// Filter dan urutan yang dipilih pengguna lewat URL.
$filterMk = trim($_GET['mata_kuliah'] ?? '');
$filterStatus = $_GET['status'] ?? '';
$urutan = (($_GET['urutan'] ?? '') === 'desc') ? 'DESC' : 'ASC';

$where = [];
$params = [];
if ($filterMk !== '') {
    $where[] = 'mata_kuliah = ?';
    $params[] = $filterMk;
}
if (in_array($filterStatus, $statuses, true)) {
    $where[] = 'status = ?';
    $params[] = $filterStatus;
}

$sql = 'SELECT * FROM tasks';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY tenggat ' . $urutan;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tugas = $stmt->fetchAll();

// Daftar mata kuliah untuk dropdown dan jumlah tugas per status.
$daftarMk = $pdo->query('SELECT DISTINCT mata_kuliah FROM tasks ORDER BY mata_kuliah')->fetchAll(PDO::FETCH_COLUMN);
$ringkasan = $pdo->query('SELECT status, COUNT(*) FROM tasks GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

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
    <header>
        <h1>Listify</h1>
        <p>Catat tugas kuliah, pantau tenggat, dan perbarui statusnya dalam satu tempat.</p>
    </header>

    <?php if (isset($pesanTeks[$pesan])): ?>
        <div class="notif <?= $pesan === 'gagal' ? 'gagal' : 'sukses' ?>">
            <?= e($pesanTeks[$pesan]) ?>
        </div>
    <?php endif; ?>

    <section class="ringkasan">
        <div><span>Total tugas</span><strong><?= array_sum($ringkasan) ?></strong></div>
        <?php foreach ($statuses as $s): ?>
            <div><span><?= e($s) ?></span><strong><?= $ringkasan[$s] ?? 0 ?></strong></div>
        <?php endforeach; ?>
    </section>

    <section class="panel">
        <h2><?= $editData ? 'Edit Tugas' : 'Tambah Tugas Baru' ?></h2>
        <form action="proses.php" method="post" class="form-tugas" id="form-tugas">
            <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
            <input type="hidden" name="id" value="<?= $editData ? (int)$editData['id'] : 0 ?>">

            <label>Judul tugas
                <input type="text" name="judul" required maxlength="255"
                       value="<?= $editData ? e($editData['judul']) : '' ?>"
                       placeholder="Contoh: Tugas Algoritma">
            </label>
            <label>Mata kuliah
                <input type="text" name="mata_kuliah" required maxlength="100"
                       value="<?= $editData ? e($editData['mata_kuliah']) : '' ?>"
                       placeholder="Contoh: Algoritma dan Struktur Data">
            </label>
            <label>Tenggat
                <input type="date" name="tenggat" required
                       value="<?= $editData ? e($editData['tenggat']) : '' ?>">
            </label>
            <label>Status
                <select name="status">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($editData && $editData['status'] === $s) ? 'selected' : '' ?>>
                            <?= e($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="tombol-form">
                <button type="submit"><?= $editData ? 'Simpan Perubahan' : 'Tambah Tugas' ?></button>
                <?php if ($editData): ?>
                    <a href="index.php" class="batal">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Daftar Tugas</h2>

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
                    <option value="asc" <?= $urutan === 'ASC' ? 'selected' : '' ?>>Terdekat dulu</option>
                    <option value="desc" <?= $urutan === 'DESC' ? 'selected' : '' ?>>Terjauh dulu</option>
                </select>
            </label>
            <button type="submit">Terapkan</button>
            <a href="index.php" class="batal">Reset</a>
        </form>

        <?php if (empty($tugas)): ?>
            <p class="kosong">Belum ada tugas yang cocok. Tambahkan tugas lewat form di atas.</p>
        <?php else: ?>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr><th>Mata Kuliah</th><th>Tugas</th><th>Tenggat</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tugas as $t): ?>
                            <?php $kelasStatus = strtolower(str_replace(' ', '-', $t['status'])); ?>
                            <tr>
                                <td><?= e($t['mata_kuliah']) ?></td>
                                <td><?= e($t['judul']) ?></td>
                                <td><?= e($t['tenggat']) ?></td>
                                <td>
                                    <form action="proses.php" method="post" class="form-status">
                                        <input type="hidden" name="aksi" value="status">
                                        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                        <select name="status" class="status status-<?= e($kelasStatus) ?>">
                                            <?php foreach ($statuses as $s): ?>
                                                <option value="<?= e($s) ?>" <?= $t['status'] === $s ? 'selected' : '' ?>>
                                                    <?= e($s) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="kecil">Simpan</button>
                                    </form>
                                </td>
                                <td class="aksi">
                                    <a href="index.php?edit=<?= (int)$t['id'] ?>">Edit</a>
                                    <form action="proses.php" method="post" class="form-hapus">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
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
