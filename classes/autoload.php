<?php
// Autoload sederhana tanpa Composer: nama class sama dengan nama file.
spl_autoload_register(static function (string $namaClass): void {
    $file = __DIR__ . '/' . $namaClass . '.php';
    if (is_file($file)) {
        require $file;
    }
});
