<?php
/**
 * Kontrak untuk semua repository tugas.
 * Halaman tidak perlu tahu query SQL apa yang dijalankan di baliknya.
 */
interface RepositoryInterface
{
    /** @return Task[] */
    public function findAll(array $filter = []): array;

    public function findById(int $id): ?Task;

    public function create(Task $task): int;

    public function update(Task $task): bool;

    public function delete(int $id): bool;

    public function updateStatus(int $id, string $status): bool;

    /** @return array<string, int> */
    public function countByStatus(): array;

    /** @return string[] */
    public function listMataKuliah(): array;
}
