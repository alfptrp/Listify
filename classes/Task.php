<?php
/**
 * Task adalah objek data tugas sekaligus tempat validasinya.
 * Property private tidak bisa diubah sembarangan dari luar class.
 */
class Task
{
    public const STATUS = ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'];

    private const NAMA_BULAN = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    ];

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

    public function getTenggatFormat(): string
    {
        if (!self::tanggalValid($this->tenggat)) {
            return $this->tenggat;
        }
        [$tahun, $bulan, $hari] = explode('-', $this->tenggat);
        $namaBulan = self::NAMA_BULAN[$bulan] ?? $bulan;
        return $hari . ' ' . $namaBulan . ' ' . $tahun;
    }

    public function getLabelTenggat(?string $hariIni = null): ?array
    {
        if ($this->status === 'Selesai' || !self::tanggalValid($this->tenggat)) {
            return null;
        }

        $acuan = new DateTimeImmutable($hariIni ?? date('Y-m-d'));
        $target = new DateTimeImmutable($this->tenggat);
        $selisih = (int)$acuan->diff($target)->format('%r%a');

        if ($selisih < 0) {
            return ['teks' => 'Terlambat', 'kelas' => 'terlambat'];
        }
        if ($selisih === 0) {
            return ['teks' => 'Hari ini', 'kelas' => 'hari-ini'];
        }
        if ($selisih <= 3) {
            return ['teks' => 'Segera', 'kelas' => 'segera'];
        }
        return null;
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
            && self::tanggalValid($this->tenggat)
            && $this->statusValid();
    }

    // Regex saja tidak cukup: 2026-99-99 lolos regex tapi ditolak MySQL.
    public static function tanggalValid(string $tanggal): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggal, $bagian)) {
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
