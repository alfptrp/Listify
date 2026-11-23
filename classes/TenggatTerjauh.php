<?php
class TenggatTerjauh implements SortingStrategyInterface
{
    public function urutkan(array $tugas): array
    {
        usort($tugas, static fn(Task $a, Task $b): int => strcmp($b->getTenggat(), $a->getTenggat()));
        return $tugas;
    }
}
