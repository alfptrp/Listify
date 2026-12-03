<?php
// Satu tempat untuk merakit object yang dipakai index.php dan proses.php.
date_default_timezone_set('Asia/Makassar');
require_once __DIR__ . '/../classes/autoload.php';

try {
    $database = new Database(require __DIR__ . '/database.php');
} catch (PDOException $e) {
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL berjalan dan database listify sudah dibuat.');
}

return new TaskRepository($database);
