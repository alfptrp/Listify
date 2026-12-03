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
$filterMk       = trim($_GET['mata_kuliah'] ?? '');
$filterStatus   = $_GET['status'] ?? '';
$filterPreset   = $_GET['tenggat_preset'] ?? '';
$filterDari     = trim($_GET['tenggat_dari'] ?? '');
$filterSampai   = trim($_GET['tenggat_sampai'] ?? '');
$urutanDesc     = ($_GET['urutan'] ?? '') === 'desc';

$presetValid = ['terlambat', 'hari_ini', '7_hari'];
if (!in_array($filterPreset, $presetValid, true)) {
    $filterPreset = '';
}
// "Terlambat" dan "Selesai" saling meniadakan, jadi status dilepas agar hasil tidak selalu kosong.
if ($filterPreset === 'terlambat' && $filterStatus === 'Selesai') {
    $filterStatus = '';
}
if ($filterDari !== '' && !Task::tanggalValid($filterDari)) {
    $filterDari = '';
}
if ($filterSampai !== '' && !Task::tanggalValid($filterSampai)) {
    $filterSampai = '';
}
// Rentang terbalik dicek juga di server, bukan hanya oleh script.js.
if ($filterDari !== '' && $filterSampai !== '' && $filterDari > $filterSampai) {
    $filterDari = '';
    $filterSampai = '';
}

$filter = [
    'mata_kuliah'    => $filterMk,
    'status'         => $filterStatus,
    'tenggat_preset' => $filterPreset,
    'tenggat_dari'   => $filterDari,
    'tenggat_sampai' => $filterSampai,
];

$filterAktif = array_filter([
    'mata_kuliah'    => $filterMk,
    'status'         => in_array($filterStatus, $statuses, true) ? $filterStatus : '',
    'tenggat_preset' => $filterPreset,
    'tenggat_dari'   => $filterDari,
    'tenggat_sampai' => $filterSampai,
    'urutan'         => $urutanDesc ? 'desc' : '',
], static fn($v): bool => $v !== '');
$queryFilter = http_build_query($filterAktif);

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
                <a href="index.php<?= $queryFilter !== '' ? '?' . e($queryFilter) : '' ?>" class="batal">Batal edit</a>
            <?php endif; ?>
        </div>
        <form action="proses.php" method="post" class="form-tugas" id="form-tugas">
            <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
            <input type="hidden" name="id" value="<?= $editData ? $editData->getId() : 0 ?>">
            <input type="hidden" name="kembali" value="<?= e($queryFilter) ?>">

            <label>Judul tugas
                <input type="text" name="judul" required maxlength="255"
                       value="<?= $editData ? e($editData->getJudul()) : '' ?>"
                       placeholder="Contoh: Tugas Algoritma">
            </label>
            <label>Mata kuliah
                <input type="text" name="mata_kuliah" list="daftar-mk" required maxlength="100"
                       value="<?= $editData ? e($editData->getMataKuliah()) : '' ?>"
                       placeholder="Contoh: Algoritma dan Struktur Data">
                <datalist id="daftar-mk">
                    <?php foreach ($daftarMk as $mk): ?>
                        <option value="<?= e($mk) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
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

        <form method="get" class="filter" id="form-filter">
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
            <label>Tenggat
                <select name="tenggat_preset">
                    <option value="">Semua tenggat</option>
                    <option value="terlambat" <?= $filterPreset === 'terlambat' ? 'selected' : '' ?>>Terlambat</option>
                    <option value="hari_ini" <?= $filterPreset === 'hari_ini' ? 'selected' : '' ?>>Hari ini</option>
                    <option value="7_hari" <?= $filterPreset === '7_hari' ? 'selected' : '' ?>>7 hari ke depan</option>
                </select>
            </label>
            <label>Dari tanggal
                <input type="date" name="tenggat_dari" value="<?= e($filterDari) ?>">
            </label>
            <label>Sampai tanggal
                <input type="date" name="tenggat_sampai" value="<?= e($filterSampai) ?>">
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
                            <?php
                            $kelasStatus = strtolower(str_replace(' ', '-', $t->getStatus()));
                            $labelTenggat = $t->getLabelTenggat();
                            $linkEdit = 'index.php?' . http_build_query(array_merge($filterAktif, ['edit' => $t->getId()]));
                            ?>
                            <tr>
                                <td><?= e($t->getMataKuliah()) ?></td>
                                <td class="judul-tugas"><?= e($t->getJudul()) ?></td>
                                <td class="kolom-tenggat">
                                    <span><?= e($t->getTenggatFormat()) ?></span>
                                    <?php if ($labelTenggat !== null): ?>
                                        <span class="badge-tenggat badge-<?= e($labelTenggat['kelas']) ?>">
                                            <?= e($labelTenggat['teks']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="proses.php" method="post" class="form-status">
                                        <input type="hidden" name="aksi" value="status">
                                        <input type="hidden" name="id" value="<?= $t->getId() ?>">
                                        <input type="hidden" name="kembali" value="<?= e($queryFilter) ?>">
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
<<<<<<< Updated upstream
                                    <a href="index.php?edit=<?= $t->getId() ?>" class="edit">Edit</a>
=======
                                    <a href="<?= e($linkEdit) ?>">Edit</a>
>>>>>>> Stashed changes
                                    <form action="proses.php" method="post" class="form-hapus">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= $t->getId() ?>">
                                        <input type="hidden" name="kembali" value="<?= e($queryFilter) ?>">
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