<?php
/**
 * Satu-satunya tempat SQL untuk tabel tasks.
 */
class TaskRepository extends BaseRepository
{
    public function findAll(array $filter = []): array
    {
        $where = [];
        $parameter = [];

        $mataKuliah = trim((string)($filter['mata_kuliah'] ?? ''));
        if ($mataKuliah !== '') {
            $where[] = 'mata_kuliah = ?';
            $parameter[] = $mataKuliah;
        }

        $status = (string)($filter['status'] ?? '');
        if (in_array($status, Task::STATUS, true)) {
            $where[] = 'status = ?';
            $parameter[] = $status;
        }

        $preset = (string)($filter['tenggat_preset'] ?? '');
        $hariIni = date('Y-m-d');
        if ($preset === 'terlambat') {
            $where[] = 'tenggat < ? AND status != ?';
            $parameter[] = $hariIni;
            $parameter[] = 'Selesai';
        } elseif ($preset === 'hari_ini') {
            $where[] = 'tenggat = ?';
            $parameter[] = $hariIni;
        } elseif ($preset === '7_hari') {
            $tujuhHariLagi = date('Y-m-d', strtotime('+7 days'));
            $where[] = 'tenggat BETWEEN ? AND ?';
            $parameter[] = $hariIni;
            $parameter[] = $tujuhHariLagi;
        }

        $tenggatDari = trim((string)($filter['tenggat_dari'] ?? ''));
        if ($tenggatDari !== '' && Task::tanggalValid($tenggatDari)) {
            $where[] = 'tenggat >= ?';
            $parameter[] = $tenggatDari;
        }

        $tenggatSampai = trim((string)($filter['tenggat_sampai'] ?? ''));
        if ($tenggatSampai !== '' && Task::tanggalValid($tenggatSampai)) {
            $where[] = 'tenggat <= ?';
            $parameter[] = $tenggatSampai;
        }

        $sql = 'SELECT * FROM tasks';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $baris = $this->jalankan($sql, $parameter)->fetchAll();
        return array_map([Task::class, 'dariBaris'], $baris);
    }

    public function findById(int $id): ?Task
    {
        $baris = $this->jalankan('SELECT * FROM tasks WHERE id = ?', [$id])->fetch();
        return $baris === false ? null : Task::dariBaris($baris);
    }

    public function create(Task $task): int
    {
        $this->jalankan(
            'INSERT INTO tasks (judul, mata_kuliah, tenggat, status) VALUES (?, ?, ?, ?)',
            $task->dataUntukSimpan()
        );
        return (int)$this->koneksi->lastInsertId();
    }

    public function update(Task $task): bool
    {
        $this->jalankan(
            'UPDATE tasks SET judul = ?, mata_kuliah = ?, tenggat = ?, status = ? WHERE id = ?',
            [...$task->dataUntukSimpan(), $task->getId()]
        );
        return true;
    }

    public function delete(int $id): bool
    {
        return $this->jalankan('DELETE FROM tasks WHERE id = ?', [$id])->rowCount() > 0;
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, Task::STATUS, true)) {
            return false;
        }
        $this->jalankan('UPDATE tasks SET status = ? WHERE id = ?', [$status, $id]);
        return true;
    }

    public function countByStatus(): array
    {
        return $this->koneksi
            ->query('SELECT status, COUNT(*) FROM tasks GROUP BY status')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function listMataKuliah(): array
    {
        return $this->koneksi
            ->query('SELECT DISTINCT mata_kuliah FROM tasks ORDER BY mata_kuliah')
            ->fetchAll(PDO::FETCH_COLUMN);
    }
}
