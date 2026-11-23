<?php
/**
 * Task adalah objek data tugas sekaligus tempat validasinya.
 * Property private tidak bisa diubah sembarangan dari luar class.
 */
class Task
{
    public const STATUS = ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'];

    public function __construct(
        private int $id = 0,
        private string $judul = '',
        private string $mataKuliah = '',
        private string $tenggat = '',
        private string $status = ''
    ) {
    }

    public static function dariBaris(array $baris): self
    {
        return new self(
            (int)($baris['id'] ?? 0),
            (string)($baris['judul'] ?? ''),
            (string)($baris['mata_kuliah'] ?? ''),
            (string)($baris['tenggat'] ?? ''),
            (string)($baris['status'] ?? '')
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function getMataKuliah(): string
    {
        return $this->mataKuliah;
    }

    public function getTenggat(): string
    {
        return $this->tenggat;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function statusValid(): bool
    {
        return in_array($this->status, self::STATUS, true);
    }

    public function isValid(): bool
    {
        return $this->judul !== ''
            && $this->mataKuliah !== ''
            && $this->tenggatValid()
            && $this->statusValid();
    }

    // Regex saja tidak cukup: 2026-99-99 lolos regex tapi ditolak MySQL.
    private function tenggatValid(): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $this->tenggat, $bagian)) {
            return false;
        }
        return checkdate((int)$bagian[2], (int)$bagian[3], (int)$bagian[1]);
    }

    public function dataUntukSimpan(): array
    {
        return [
            $this->judul,
            $this->mataKuliah,
            $this->tenggat,
            $this->status,
        ];
    }
}
