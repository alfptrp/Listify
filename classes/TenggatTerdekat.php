<?php
class TenggatTerdekat implements SortingStrategyInterface
{
    public function urutkan(array $tugas): array
    {
        usort($tugas, static function (Task $a, Task $b): int {
            $hasil = strcmp($a->getTenggat(), $b->getTenggat());
            return $hasil !== 0 ? $hasil : $a->getId() <=> $b->getId();
        });
        return $tugas;
    }
}
