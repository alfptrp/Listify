<?php
class TenggatTerdekat implements SortingStrategyInterface
{
    public function urutkan(array $tugas): array
    {
        usort($tugas, static fn(Task $a, Task $b): int => strcmp($a->getTenggat(), $b->getTenggat()));
        return $tugas;
    }
}
