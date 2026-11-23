<?php
/**
 * Parent untuk repository: menyimpan koneksi dan menjalankan prepared statement.
 * Anak class tinggal menulis SQL yang spesifik untuk datanya.
 */
abstract class BaseRepository
{
    protected PDO $koneksi;

    public function __construct(Database $database)
    {
        $this->koneksi = $database->getKoneksi();
    }

    protected function jalankan(string $sql, array $parameter = []): PDOStatement
    {
        $statement = $this->koneksi->prepare($sql);
        $statement->execute($parameter);
        return $statement;
    }
}
