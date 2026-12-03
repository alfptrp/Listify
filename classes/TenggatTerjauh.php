<?php
class TenggatTerjauh implements SortingStrategyInterface
{
    public function urutkan(array $tugas): array
    {
        usort($tugas, static function (Task $a, Task $b): int {
            $hasil = strcmp($b->getTenggat(), $a->getTenggat());
            return $hasil !== 0 ? $hasil : $a->getId() <=> $b->getId();
        });
        return $tugas;
    }
}
