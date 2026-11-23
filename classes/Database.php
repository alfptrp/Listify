<?php
/**
 * Database hanya bertugas membuat dan menyimpan koneksi PDO.
 * Detail koneksi disembunyikan di property private.
 */
class Database
{
    private PDO $koneksi;

    public function __construct(array $konfigurasi)
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $konfigurasi['host'],
            $konfigurasi['nama'],
            $konfigurasi['charset']
        );

        $this->koneksi = new PDO($dsn, $konfigurasi['user'], $konfigurasi['sandi'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    public function getKoneksi(): PDO
    {
        return $this->koneksi;
    }
}
