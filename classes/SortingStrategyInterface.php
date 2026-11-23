<?php
/**
 * Kontrak urutan tugas. Dua implementasinya dipilih sesuai pilihan pengguna.
 */
interface SortingStrategyInterface
{
    /** @param Task[] $tugas @return Task[] */
    public function urutkan(array $tugas): array;
}
